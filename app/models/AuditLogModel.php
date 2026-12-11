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
public static function obtenirJournaux(int $limite, int $decalage): array
{
    $db = Flight::db();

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
        ORDER BY audit_log.date_action DESC
        LIMIT :limite OFFSET :decalage
    ";

    return $db->fetchAll($sql, [
        ':limite' => $limite,
        ':decalage' => $decalage
    ]);
}
public static function compterJournaux(): int
{
    $db = Flight::db();

    $resultat = $db->fetchAll(
        "SELECT COUNT(*) AS total FROM audit_log"
    );

    return (int) $resultat[0]['total'];
}
}