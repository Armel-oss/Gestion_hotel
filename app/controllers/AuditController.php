<?php

namespace app\controllers;

use app\models\AuditLogModel;
use Flight;

class AuditController
{
    public function index()
    {
        $filtres = [
            'action' => trim((string) ($_GET['action'] ?? '')),
            'utilisateur' => trim((string) ($_GET['utilisateur'] ?? '')),
            'date_debut' => trim((string) ($_GET['date_debut'] ?? '')),
            'date_fin' => trim((string) ($_GET['date_fin'] ?? '')),
            'page' => max(1, (int) ($_GET['page'] ?? 1)),
        ];

        foreach (['date_debut', 'date_fin'] as $champDate) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtres[$champDate])) {
                $filtres[$champDate] = '';
            }
        }

        $resultats = AuditLogModel::obtenirToutes($filtres);

        Flight::render('admin/journal', array_merge($resultats, [
            'filtres' => $filtres,
        ]));
    }
}
