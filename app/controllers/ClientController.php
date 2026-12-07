<?php

namespace app\controllers;

use app\models\ClientModel;
use Flight;

class ClientController
{
    public function liste()
    {
        // 1. Récupérer les paramètres GET
        $filtres = [
            'recherche' => trim($_GET['recherche'] ?? ''),
            'coordonnees' => $_GET['coordonnees'] ?? '',
            'tri' => $_GET['tri'] ?? 'nom',
            'ordre' => $_GET['ordre'] ?? 'ASC',
            'page' => max(1, (int) ($_GET['page'] ?? 1))
        ];

        // 2. Récupérer les résultats du modèle
        $resultats = ClientModel::obtenirToutes($filtres);

        // 3. Envoyer les données à la vue
        Flight::render('client/liste', [
            'clients' => $resultats['clients'],
            'total' => $resultats['total'],
            'pages' => $resultats['pages'],
            'pageActuelle' => $resultats['pageActuelle'],
            'filtres' => $filtres,
            'nonce' => Flight::get('csp_nonce')

        ]);
    }
    public function detail($id)
    {
        $client = ClientModel::obtenirParId((int) $id);

        if ($client === null) {
            Flight::halt(404, 'Client introuvable');
        }

        $reservations = ClientModel::obtenirReservations((int) $id);

        Flight::render('client/detail', [
            'client' => $client,
            'reservations' => $reservations
        ]);
    }
    // Afficher le formulaire d'ajout
    public function formulaireAjout()
    {
        Flight::render('client/formulaire', [
            'client' => null,
            'erreurs' => [],
            'action' => '/clients/ajouter'
        ]);
    }

    // Afficher le formulaire de modification
    public function formulaireModification($id)
    {
        $client = ClientModel::obtenirParId((int) $id);

        if ($client === null) {
            Flight::halt(404, 'Client introuvable');
        }

        Flight::render('client/formulaire', [
            'client' => $client,
            'erreurs' => [],
            'action' => '/clients/' . (int) $id . '/modifier'
        ]);
    }

    // Traiter l'ajout
    public function enregistrer()
    {
        $donnees = $this->recupererDonnees();
        $erreurs = $this->validerDonnees($donnees);

        if (!empty($erreurs)) {
            Flight::render('client/formulaire', [
                'client' => $donnees,
                'erreurs' => $erreurs,
                'action' => '/clients/ajouter'
            ]);
            return;
        }

        try {
            ClientModel::ajouter($donnees);
            Flight::redirect('/clients');
        } catch (\Throwable $e) {
            $erreurs[] = "Une erreur est survenue pendant l'enregistrement.";

            Flight::render('client/formulaire', [
                'client' => $donnees,
                'erreurs' => $erreurs,
                'action' => '/clients/ajouter'
            ]);
        }
    }

    // Traiter la modification
    public function modifier($id)
    {
        $donnees = $this->recupererDonnees();
        $erreurs = $this->validerDonnees($donnees);

        if (!empty($erreurs)) {
            Flight::render('client/formulaire', [
                'client' => $donnees,
                'erreurs' => $erreurs,
                'action' => '/clients/' . (int) $id . '/modifier'
            ]);
            return;
        }

        if (ClientModel::obtenirParId((int) $id) === null) {
            Flight::halt(404, 'Client introuvable');
        }

        try {
            ClientModel::modifier((int) $id, $donnees);
            Flight::redirect('/clients');
        } catch (\Throwable $e) {
            $erreurs[] = "Une erreur est survenue pendant la modification.";

            Flight::render('client/formulaire', [
                'client' => $donnees,
                'erreurs' => $erreurs,
                'action' => '/clients/' . (int) $id . '/modifier'
            ]);
        }
    }

    // Récupérer les données du formulaire
    private function recupererDonnees()
    {
        return [
            'nom' => trim($_POST['nom'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'email' => trim($_POST['email'] ?? '')
        ];
    }

    // Valider les données
    private function validerDonnees($donnees)
    {
        $erreurs = [];

        if ($donnees['nom'] === '') {
            $erreurs[] = "Le nom du client est obligatoire.";
        }

        if (
            $donnees['email'] !== ''
            && !filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)
        ) {
            $erreurs[] = "L'adresse email n'est pas valide.";
        }

        return $erreurs;
    }

    public function supprimerLogiqueClient($id)
    {
        $id = (int) $id;

        // Vérifier que le client existe
        $client = ClientModel::obtenirParId($id);

        if ($client === null) {
            Flight::halt(404, 'Client introuvable');
        }

        // Vérifier si le client possède des réservations
        if (ClientModel::aReservationsActives($id)) {
            Flight::halt(
                400,
                'Impossible de supprimer ce client : il possède des réservations.'
            );
        }

        ClientModel::supprimer($id);

        Flight::redirect('/clients');
    }



}