<?php

namespace app\controllers;

use app\models\ChambreModel;
use Flight;
use app\models\AuditLogModel;

class ChambreController
{

    
    // Afficher la liste
    public function liste()
    {
        $filtres = [
            'recherche' => trim($_GET['recherche'] ?? ''),
            'type_id' => (int) ($_GET['type_id'] ?? 0),
            'statut' => $_GET['statut'] ?? '',
            'tri' => $_GET['tri'] ?? 'numero',
            'ordre' => $_GET['ordre'] ?? 'ASC',
            'page' => max(1, (int) ($_GET['page'] ?? 1))
        ];

        $resultats = ChambreModel::obtenirToutes($filtres);

        Flight::render('chambres/liste', [
            'chambres' => $resultats['chambres'],
            'total' => $resultats['total'],
            'pages' => $resultats['pages'],
            'pageActuelle' => $resultats['pageActuelle'],
            'filtres' => $filtres,
            'types' => ChambreModel::obtenirTypes(),
            'nonce' => Flight::get('csp_nonce')
        ]);
    }

    // Afficher le détail
    public function detail($id)
    {
        $chambre = ChambreModel::obtenirParId((int) $id);

        if ($chambre === null) {
            Flight::halt(404, 'Chambre introuvable');
        }

        $reservations = ChambreModel::obtenirReservations((int) $id);

        Flight::render('chambres/detail', [
            'chambre' => $chambre,
            'reservations' => $reservations
        ]);
    }

    // Afficher le formulaire d'ajout
    public function formulaireAjout()
    {
        Flight::render('chambres/formulaire', [
            'chambre' => null,
            'types' => ChambreModel::obtenirTypes(),
            'erreurs' => [],
            'action' => '/chambres/ajouter'
        ]);
    }

    // Afficher le formulaire de modification
    public function formulaireModification($id)
    {
        $chambre = ChambreModel::obtenirParId((int) $id);

        if ($chambre === null) {
            Flight::halt(404, 'Chambre introuvable');
        }

        // Récupérer aussi le type_id pour sélectionner le bon type
        $chambreComplete = Flight::db()->fetchAll(
            "SELECT * FROM chambres WHERE id = :id",
            [':id' => (int) $id]
        );

        $chambre['type_id'] = $chambreComplete[0]['type_id'];

        Flight::render('chambres/formulaire', [
            'chambre' => $chambre,
            'types' => ChambreModel::obtenirTypes(),
            'erreurs' => [],
            'action' => '/chambres/' . (int) $id . '/modifier'
        ]);
    }

    // Traiter l'ajout
    public function enregistrer()
    {
        $donnees = $this->recupererDonnees();
        $erreurs = $this->validerDonnees($donnees);

        if (!empty($erreurs)) {
            Flight::render('chambres/formulaire', [
                'chambre' => $donnees,
                'types' => ChambreModel::obtenirTypes(),
                'erreurs' => $erreurs,
                'action' => '/chambres/ajouter'
            ]);
            return;
        }

        try {
            ChambreModel::ajouter($donnees);
            Flight::redirect('/chambres');
        } catch (\Throwable $e) {
            $erreurs[] = "Ce numéro de chambre existe déjà ou une erreur est survenue.";

            Flight::render('chambres/formulaire', [
                'chambre' => $donnees,
                'types' => ChambreModel::obtenirTypes(),
                'erreurs' => $erreurs,
                'action' => '/chambres/ajouter'
            ]);
        }
    }

    // Traiter la modification
    public function modifier($id)
    {
        $donnees = $this->recupererDonnees();
        $erreurs = $this->validerDonnees($donnees);

        if (!empty($erreurs)) {
            $donnees['id'] = (int) $id;

            Flight::render('chambres/formulaire', [
                'chambre' => $donnees,
                'types' => ChambreModel::obtenirTypes(),
                'erreurs' => $erreurs,
                'action' => '/chambres/' . (int) $id . '/modifier'
            ]);
            return;
        }

        // Vérifier que la chambre existe
        if (ChambreModel::obtenirParId((int) $id) === null) {
            Flight::halt(404, 'Chambre introuvable');
        }

        try {
            ChambreModel::modifier((int) $id, $donnees);
            Flight::redirect('/chambres');
        } catch (\Throwable $e) {
            $erreurs[] = "Ce numéro de chambre existe déjà ou une erreur est survenue.";

            $donnees['id'] = (int) $id;

            Flight::render('chambres/formulaire', [
                'chambre' => $donnees,
                'types' => ChambreModel::obtenirTypes(),
                'erreurs' => $erreurs,
                'action' => '/chambres/' . (int) $id . '/modifier'
            ]);
        }
    }

    // Récupérer les valeurs envoyées par le formulaire
    private function recupererDonnees()
    {
        return [
            'numero' => trim($_POST['numero'] ?? ''),
            'type_id' => (int) ($_POST['type_id'] ?? 0),
            'prix' => trim($_POST['prix'] ?? ''),
            'statut' => $_POST['statut'] ?? ''
        ];
    }

    // Vérifier les données côté serveur
    private function validerDonnees($donnees)
    {
        $erreurs = [];

        if ($donnees['numero'] === '') {
            $erreurs[] = "Le numéro de chambre est obligatoire.";
        }

        $types = ChambreModel::obtenirTypes();
        $typeExiste = false;

        foreach ($types as $type) {
            if ((int) $type['id'] === $donnees['type_id']) {
                $typeExiste = true;
                break;
            }
        }

        if (!$typeExiste) {
            $erreurs[] = "Veuillez choisir un type de chambre valide.";
        }

        if ($donnees['prix'] === '' || !is_numeric($donnees['prix']) || (float) $donnees['prix'] < 0) {
            $erreurs[] = "Le prix doit être un nombre positif ou égal à zéro.";
        }

        $statutsAutorises = ['disponible', 'occupee', 'maintenance'];

        if (!in_array($donnees['statut'], $statutsAutorises, true)) {
            $erreurs[] = "Veuillez choisir un statut valide.";
        }

        return $erreurs;
    }
    public function supprimerLogiqueChambre($id)
    {
        $id = (int) $id;

        // Vérifier que la chambre existe
        $chambre = ChambreModel::obtenirParId($id);

        if ($chambre === null) {
            Flight::halt(404, 'Chambre introuvable');
        }

        // Vérifier si la chambre possède des réservations
        if (ChambreModel::aReservationsActives($id)) {
            Flight::halt(
                400,
                'Impossible de supprimer cette chambre : elle possède des réservations.'
            );
        }

        // Effectuer la suppression logique
        ChambreModel::supprimer($id);

        // Enregistrer la suppression dans le journal
        $utilisateurId = (int) $_SESSION['utilisateur']['id'];

        AuditLogModel::enregistrer(
            $utilisateurId,
            'suppression_logique',
            'chambre',
            $id,
            'Suppression logique de la chambre ' . $chambre['numero']
        );

        Flight::redirect('/chambres');
    }
    public function supprimerDefinitivementChambre($id)
    {
        $id = (int) $id;

        // Vérifier que la chambre existe
        $chambre = ChambreModel::obtenirPourSuppressionDefinitive($id);

        if ($chambre === null) {
            Flight::halt(404, 'Chambre introuvable');
        }

        // Vérifier que la chambre a déjà été supprimée logiquement
        if ($chambre['supprime_le'] === null) {
            Flight::halt(
                400,
                'La chambre doit d’abord être supprimée logiquement.'
            );
        }

        // Conserver l'historique des réservations
        if (ChambreModel::aDesReservations($id)) {
            Flight::halt(
                400,
                'Impossible de supprimer définitivement cette chambre : des réservations la référencent.'
            );
        }

        // Supprimer définitivement la chambre
        ChambreModel::supprimerDefinitivement($id);

        // Enregistrer l'action dans le journal
        $utilisateurId = (int) $_SESSION['utilisateur']['id'];

        AuditLogModel::enregistrer(
            $utilisateurId,
            'suppression_definitive',
            'chambre',
            $id,
            'Suppression définitive de la chambre ' . $chambre['numero']
        );

        Flight::redirect('/chambres');
    }
    // Afficher les chambres supprimées
    public function listeChambresSupprimees()
    {
        $chambres = ChambreModel::obtenirChambresSupprimees();

        Flight::render('chambres/supprimer', [
            'chambres' => $chambres
        ]);
    }
    // Restaurer une chambre
    public function restaurerChambre($id)
    {
        $id = (int) $id;

        $chambre = ChambreModel::obtenirPourSuppressionDefinitive($id);

        if ($chambre === null || $chambre['supprime_le'] === null) {
            Flight::halt(404, 'Chambre supprimée introuvable.');
        }

        ChambreModel::restaurer($id);

        $utilisateurId = (int) $_SESSION['utilisateur']['id'];

        AuditLogModel::enregistrer(
            $utilisateurId,
            'restauration',
            'chambre',
            $id,
            'Restauration de la chambre ' . $chambre['numero']
        );

        Flight::redirect('/chambres/supprimees');
    }

}