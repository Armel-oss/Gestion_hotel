<?php

namespace app\controllers;

use app\models\AuditLogModel;
use Flight;

class AuditController
{
    public function index()
    {
        // Récupérer la page demandée
        $page = max(1, (int) ($_GET['page'] ?? 1));

        // Nombre de journaux par page
        $limite = 10;

        // Calculer le décalage
        $decalage = ($page - 1) * $limite;

        // Récupérer les journaux
        $journaux = AuditLogModel::obtenirJournaux($limite, $decalage);

        // Compter le nombre total de journaux
        $total = AuditLogModel::compterJournaux();

        // Calculer le nombre total de pages
        $pages = max(1, (int) ceil($total / $limite));

        Flight::render('admin/journal', [
            'journaux' => $journaux,
            'pageActuelle' => $page,
            'pages' => $pages
        ]);
    }
}