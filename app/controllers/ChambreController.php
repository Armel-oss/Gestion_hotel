<?php

namespace app\controllers;

use app\models\ChambreModel;
use Flight;

class ChambreController
{
    public function liste()
    {
        // Récupérer les valeurs envoyées par le formulaire
        $filtres = [
            'recherche' => trim($_GET['recherche'] ?? ''),
            'type_id' => (int) ($_GET['type_id'] ?? 0),
            'statut' => $_GET['statut'] ?? '',
            'tri' => $_GET['tri'] ?? 'numero',
            'ordre' => $_GET['ordre'] ?? 'ASC',
            'page' => max(1, (int) ($_GET['page'] ?? 1))
        ];

        // Récupérer les chambres filtrées
        $resultats = ChambreModel::obtenirToutes($filtres);

        // Envoyer les données à la vue
        Flight::render('chambres/liste', [
            'chambres' => $resultats['chambres'],
            'total' => $resultats['total'],
            'pages' => $resultats['pages'],
            'pageActuelle' => $resultats['pageActuelle'],
            'filtres' => $filtres,
            'types' => ChambreModel::obtenirTypes()
        ]);
    }
}