<?php

namespace app\controllers;

use Flight;
use app\models\DashboardModel;

class DashboardController
{
    public static function index()
    {
        $periode = $_GET['periode'] ?? 'mois';

        // Vérifier la période choisie
        if (!in_array($periode, ['mois', 'trimestre', 'annee'], true)) {
            $periode = 'mois';
        }

        $donnees = DashboardModel::obtenirDonnees($periode);

        Flight::render('dashboard/index', [
            'statistiques' => $donnees['statistiques'],
            'revenusParMois' => $donnees['revenusParMois'],
            'periode' => $periode
        ]);
    }
}