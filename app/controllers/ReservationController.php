<?php

namespace app\controllers;

use app\models\ReservationModel;
use app\models\ClientModel;
use Flight;

class ReservationController
{
    public function liste()
    {
        // 1. Récupérer les paramètres GET
        $filtres = [
            'recherche' => trim($_GET['recherche'] ?? ''),
            'statut' => $_GET['statut'] ?? '',
            'tri' => $_GET['tri'] ?? 'arrivee',
            'ordre' => $_GET['ordre'] ?? 'ASC',
            'page' => max(1, (int) ($_GET['page'] ?? 1))
        ];

        // 2. Récupérer les résultats
        $resultats = ReservationModel::obtenirToutes($filtres);

        // 3. Envoyer les données à la vue
        Flight::render('reservations/liste', [
            'reservations' => $resultats['reservations'],
            'total' => $resultats['total'],
            'pages' => $resultats['pages'],
            'pageActuelle' => $resultats['pageActuelle'],
            'filtres' => $filtres,
            'nonce' => Flight::get('csp_nonce')

        ]);
    }

    public function listeClient()
    {
        $client = $this->obtenirClientConnecte();
        if ($client === null) {
            return;
        }

        $filtres = [
            'recherche' => trim($_GET['recherche'] ?? ''),
            'statut' => $_GET['statut'] ?? '',
            'tri' => $_GET['tri'] ?? 'arrivee',
            'ordre' => $_GET['ordre'] ?? 'ASC',
            'page' => max(1, (int) ($_GET['page'] ?? 1))
        ];

        $resultats = ReservationModel::obtenirToutes($filtres, (int) $client['id']);

        Flight::render('reservations/liste', [
            'reservations' => $resultats['reservations'],
            'total' => $resultats['total'],
            'pages' => $resultats['pages'],
            'pageActuelle' => $resultats['pageActuelle'],
            'filtres' => $filtres,
            'nonce' => Flight::get('csp_nonce'),
            'clientReservation' => true,
        ]);
    }

    public function detail($id)
    {
        $reservation = ReservationModel::obtenirParId((int) $id);

        if ($reservation === null) {
            Flight::halt(404, 'Réservation introuvable');
        }

        $paiements = ReservationModel::obtenirPaiements((int) $id);

        $historiqueStatuts = ReservationModel::obtenirHistoriqueStatuts((int) $id);

        Flight::render('reservations/detail', [
            'reservation' => $reservation,
            'paiements' => $paiements,
            'historiqueStatuts' => $historiqueStatuts,
            'clientReservation' => false,
        ]);
    }

    public function detailClient($id)
    {
        $client = $this->obtenirClientConnecte();

        if ($client === null) {
            return;
        }

        $reservation = ReservationModel::obtenirParId((int) $id, (int) $client['id']);

        if ($reservation === null) {
            Flight::halt(404, 'Réservation introuvable');
            return;
        }

        Flight::render('reservations/detail', [
            'reservation' => $reservation,
            'paiements' => ReservationModel::obtenirPaiements((int) $id),
            'historiqueStatuts' => ReservationModel::obtenirHistoriqueStatuts((int) $id),
            'clientReservation' => true,
        ]);
    }

    public function formulaireAjout()
    {
        Flight::render('reservations/formulaire', [
            'reservation' => null,
            'clients' => ReservationModel::obtenirClients(),
            'chambres' => ReservationModel::obtenirChambres(),
            'erreurs' => [],
            'action' => '/reservations/ajouter',
            'clientReservation' => false,
        ]);
    }

    public function formulaireAjoutClient()
    {
        $client = $this->obtenirClientConnecte();
        if ($client === null) {
            return;
        }

        $this->afficherFormulaireClient($client, null, []);
    }

    public function enregistrerClient()
    {
        $client = $this->obtenirClientConnecte();
        if ($client === null) {
            return;
        }

        $donnees = $this->recupererDonnees();
        $donnees['client_id'] = (int) $client['id'];
        $donnees['statut'] = 'confirmee';
        $erreurs = ReservationModel::valider($donnees);

        if (!empty($erreurs)) {
            $this->afficherFormulaireClient($client, $donnees, $erreurs);
            return;
        }

        try {
            ReservationModel::ajouter($donnees);
            Flight::redirect('/client/reservations');
        } catch (\Throwable $e) {
            $erreurs[] = "Une erreur est survenue pendant l'enregistrement.";
            $this->afficherFormulaireClient($client, $donnees, $erreurs);
        }
    }

    public function formulaireModification($id)
    {
        $reservation = ReservationModel::obtenirParId((int) $id);

        if ($reservation === null) {
            Flight::halt(404, 'Réservation introuvable');
        }

        Flight::render('reservations/formulaire', [
            'reservation' => $reservation,
            'clients' => ReservationModel::obtenirClients(),
            'chambres' => ReservationModel::obtenirChambres(),
            'erreurs' => [],
            'action' => '/reservations/' . (int) $id . '/modifier'
        ]);
    }

    public function modifier($id)
    {
        $reservation = ReservationModel::obtenirParId((int) $id);

        if ($reservation === null) {
            Flight::halt(404, 'Réservation introuvable');
        }

        $donnees = $this->recupererDonnees();
        if ($reservation['statut'] !== $donnees['statut']) {
            if (
                !$this->transitionStatutAutorisee(
                    $reservation['statut'],
                    $donnees['statut']
                )
            ) {
                Flight::render('reservations/formulaire', [
                    'reservation' => $donnees,
                    'clients' => ReservationModel::obtenirClients(),
                    'chambres' => ReservationModel::obtenirChambres(),
                    'erreurs' => [
                        "Vous n'êtes pas autorisé à effectuer ce changement de statut."
                    ],
                    'action' => '/reservations/' . (int) $id . '/modifier'
                ]);
                return;
            }
        }
        $erreurs = ReservationModel::valider($donnees, (int) $id);

        if (!empty($erreurs)) {
            Flight::render('reservations/formulaire', [
                'reservation' => $donnees,
                'clients' => ReservationModel::obtenirClients(),
                'chambres' => ReservationModel::obtenirChambres(),
                'erreurs' => $erreurs,
                'action' => '/reservations/' . (int) $id . '/modifier'
            ]);
            return;
        }

        try {
            ReservationModel::modifier((int) $id, $donnees);
            Flight::redirect('/reservations');
        } catch (\Throwable $e) {
            $erreurs[] = "Une erreur est survenue pendant la modification.";

            Flight::render('reservations/formulaire', [
                'reservation' => $donnees,
                'clients' => ReservationModel::obtenirClients(),
                'chambres' => ReservationModel::obtenirChambres(),
                'erreurs' => $erreurs,
                'action' => '/reservations/' . (int) $id . '/modifier'
            ]);
        }
    }
    public function enregistrer()
    {
        $donnees = $this->recupererDonnees();
        $erreurs =ReservationModel::valider($donnees);

        if (!empty($erreurs)) {
            Flight::render('reservations/formulaire', [
                'reservation' => $donnees,
                'clients' => ReservationModel::obtenirClients(),
                'chambres' => ReservationModel::obtenirChambres(),
                'erreurs' => $erreurs,
                'action' => '/reservations/ajouter'
            ]);
            return;
        }

        try {
            ReservationModel::ajouter($donnees);
            Flight::redirect('/reservations');
        } catch (\Throwable $e) {
            $erreurs[] = "Une erreur est survenue pendant l'enregistrement.";

            Flight::render('reservations/formulaire', [
                'reservation' => $donnees,
                'clients' => ReservationModel::obtenirClients(),
                'chambres' => ReservationModel::obtenirChambres(),
                'erreurs' => $erreurs,
                'action' => '/reservations/ajouter'
            ]);
        }
    }

    private function recupererDonnees()
    {
        return [
            'client_id' => (int) ($_POST['client_id'] ?? 0),
            'chambre_id' => (int) ($_POST['chambre_id'] ?? 0),
            'date_arrivee' => trim($_POST['date_arrivee'] ?? ''),
            'date_depart' => trim($_POST['date_depart'] ?? ''),
            'statut' => trim($_POST['statut'] ?? '')
        ];
    }

    private function afficherFormulaireClient($client, ?array $reservation, array $erreurs): void
    {
        Flight::render('reservations/formulaire', [
            'reservation' => $reservation,
            'clients' => [$client],
            'client' => $client,
            'clientId' => (int) $client['id'],
            'clientReservation' => true,
            'chambres' => ReservationModel::obtenirChambres(),
            'erreurs' => $erreurs,
            'action' => '/client/reservations/ajouter',
        ]);
    }

    private function obtenirClientConnecte()
    {
        $utilisateur = $_SESSION['utilisateur'] ?? null;
        if (!is_array($utilisateur) || !isset($utilisateur['id'])) {
            Flight::halt(403, 'Accès refusé');
            return null;
        }

        $client = ClientModel::obtenirPourUtilisateurId((int) $utilisateur['id']);
        if ($client === null) {
            Flight::halt(403, 'Aucun profil client n’est associé à ce compte');
            return null;
        }

        return $client;
    }

    // Valider les données
    private function validerDonnees($donnees, $reservationId = null)
    {
        $erreurs = [];

        // Vérifier le client
        $clientExiste = false;

        foreach (ReservationModel::obtenirClients() as $client) {
            if ((int) $client['id'] === $donnees['client_id']) {
                $clientExiste = true;
                break;
            }
        }

        if (!$clientExiste) {
            $erreurs[] = "Veuillez choisir un client valide.";
        }

        // Vérifier la chambre
        $chambreExiste = false;

        foreach (ReservationModel::obtenirChambres() as $chambre) {
            if ((int) $chambre['id'] === $donnees['chambre_id']) {
                $chambreExiste = true;

                if ($chambre['statut'] === 'maintenance') {
                    $erreurs[] = "Cette chambre est en maintenance.";
                }

                break;
            }
        }

        if (!$chambreExiste) {
            $erreurs[] = "Veuillez choisir une chambre valide.";
        }

        // Vérifier les dates
        if ($donnees['date_arrivee'] === '') {
            $erreurs[] = "La date d'arrivée est obligatoire.";
        }

        if ($donnees['date_depart'] === '') {
            $erreurs[] = "La date de départ est obligatoire.";
        }

        if (
            $donnees['date_arrivee'] !== ''
            && $donnees['date_depart'] !== ''
        ) {
            $arrivee = \DateTime::createFromFormat('!Y-m-d', $donnees['date_arrivee']);
            $depart = \DateTime::createFromFormat('!Y-m-d', $donnees['date_depart']);

            if (
                $arrivee === false
                || $depart === false
                || $arrivee->format('Y-m-d') !== $donnees['date_arrivee']
                || $depart->format('Y-m-d') !== $donnees['date_depart']
            ) {
                $erreurs[] = "Les dates saisies ne sont pas valides.";
            } elseif ($depart <= $arrivee) {
                $erreurs[] = "La date de départ doit être après la date d'arrivée.";
            }
        }

        // Vérifier le statut
        $statutsAutorises = ['confirmee', 'annulee', 'terminee'];

        if (!in_array($donnees['statut'], $statutsAutorises, true)) {
            $erreurs[] = "Veuillez choisir un statut valide.";
        }
        // Vérifier la disponibilité de la chambre
        if (
            $chambreExiste
            && $donnees['date_arrivee'] !== ''
            && $donnees['date_depart'] !== ''
            && isset($arrivee, $depart)
            && $arrivee !== false
            && $depart !== false
            && $depart > $arrivee
            && $donnees['statut'] === 'confirmee'
        ) {
            $disponible = ReservationModel::chambreDisponible(
                $donnees['chambre_id'],
                $donnees['date_arrivee'],
                $donnees['date_depart'],
                $reservationId
            );

            if (!$disponible) {
                $erreurs[] = "Cette chambre est déjà réservée pendant cette période.";
            }
        }
        return $erreurs;

    }
    // Suppression logique
    public function supprimerLogiqueReservation($id)
    {
        $id = (int) $id;

        // Vérifier que la réservation existe
        $reservation = ReservationModel::obtenirParId($id);

        if ($reservation === null) {
            Flight::halt(404, 'Réservation introuvable');
        }

        // Effectuer la suppression logique
        ReservationModel::supprimer($id);

        Flight::redirect('/reservations');
    }

    private function transitionStatutAutorisee(string $ancienStatut, string $nouveauStatut): bool
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;

        if ($role !== 'admin' && $role !== 'receptionniste') {
            return false;
        }

        $transitions = [
            'en_attente' => ['confirmee', 'annulee'],
            'confirmee' => ['annulee', 'terminee'],
            'annulee' => [],
            'terminee' => []
        ];

        if (!isset($transitions[$ancienStatut])) {
            return false;
        }

        return in_array($nouveauStatut, $transitions[$ancienStatut], true);
    }
}
