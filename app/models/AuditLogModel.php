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
}