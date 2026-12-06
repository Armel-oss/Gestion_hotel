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
            'filtres' => $filtres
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
}