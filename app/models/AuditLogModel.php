<?php

namespace app\models;

use Flight;

class AuditLogModel
{
    public static function enregistrer(
        ?int $utilisateurId,
        string $action,
        ?string $entite = null,
        ?int $entiteId = null,
        ?string $details = null
    ): void {
        $db = Flight::db();

        // Les détails d'un audit ne doivent jamais contenir de secret.
        $details = self::nettoyerDetails($details);

        $sql = "
            INSERT INTO audit_log (
                utilisateur_id,
                action,
                entite,
                entite_id,
                details
            ) VALUES (
                :utilisateur_id,
                :action,
                :entite,
                :entite_id,
                :details
            )
        ";

        $db->runQuery($sql, [
            ':utilisateur_id' => $utilisateurId,
            ':action' => $action,
            ':entite' => $entite,
            ':entite_id' => $entiteId,
            ':details' => $details
        ]);
    }
    public static function obtenirToutes(array $filtres): array
    {
        $db = Flight::db();
        $conditions = [];
        $parametres = [];

        if ($filtres['action'] !== '') {
            $conditions[] = 'audit_log.action = :action';
            $parametres[':action'] = $filtres['action'];
        }

        if ($filtres['utilisateur'] !== '') {
            $conditions[] = 'utilisateurs.nom LIKE :utilisateur';
            $parametres[':utilisateur'] = '%' . $filtres['utilisateur'] . '%';
        }

        if ($filtres['date_debut'] !== '') {
            $conditions[] = 'date(audit_log.date_action) >= :date_debut';
            $parametres[':date_debut'] = $filtres['date_debut'];
        }

        if ($filtres['date_fin'] !== '') {
            $conditions[] = 'date(audit_log.date_action) <= :date_fin';
            $parametres[':date_fin'] = $filtres['date_fin'];
        }

        $where = $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions);

        $sqlTotal = "
            SELECT COUNT(*) AS total
            FROM audit_log
            LEFT JOIN utilisateurs
                ON audit_log.utilisateur_id = utilisateurs.id
            {$where}
        ";

        $resultatTotal = $db->fetchAll($sqlTotal, $parametres);
        $total = (int) $resultatTotal[0]['total'];

        $limite = 10;
        $page = max(1, (int) $filtres['page']);
        $pages = max(1, (int) ceil($total / $limite));
        $page = min($page, $pages);
        $decalage = ($page - 1) * $limite;

        $sql = "
            SELECT
                audit_log.id,
                audit_log.utilisateur_id,
                utilisateurs.nom AS utilisateur,
                audit_log.action,
                audit_log.entite,
                audit_log.entite_id,
                audit_log.details,
                audit_log.date_action
            FROM audit_log
            LEFT JOIN utilisateurs
                ON audit_log.utilisateur_id = utilisateurs.id
            {$where}
            ORDER BY audit_log.date_action DESC
            LIMIT {$limite} OFFSET {$decalage}
        ";

        return [
            'journaux' => $db->fetchAll($sql, $parametres),
            'total' => $total,
            'pages' => $pages,
            'pageActuelle' => $page,
        ];
    }

private static function nettoyerDetails(?string $details): ?string
{
    if ($details === null || $details === '') {
        return $details;
    }

    // En cas d'appel futur avec un secret, on ne conserve aucun fragment de sa valeur.
    if (preg_match('/mot[\s_-]*de[\s_-]*passe|password|token|secret|authorization|bearer|csrf/i', $details)) {
        return '[Donnée sensible masquée]';
    }

    return mb_substr($details, 0, 1000);
}
}
