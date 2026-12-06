<?php

namespace app\controllers;

use app\models\ReservationModel;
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
            'filtres' => $filtres
        ]);
    }
    public function detail($id)
    {
        $reservation = ReservationModel::obtenirParId((int) $id);

        if ($reservation === null) {
            Flight::halt(404, 'Réservation introuvable');
        }

        $paiements = ReservationModel::obtenirPaiements((int) $id);

        Flight::render('reservations/detail', [
            'reservation' => $reservation,
            'paiements' => $paiements
        ]);
    }
}