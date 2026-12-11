<?php

namespace app\models;

use PDO;

class AuditLogModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function enregistrer(
        ?int $utilisateurId,
        string $action,
        ?string $entite = null,
        ?int $entiteId = null,
        ?string $details = null
    ): void {

        $sql = "INSERT INTO audit_log (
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
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':utilisateur_id' => $utilisateurId,
            ':action' => $action,
            ':entite' => $entite,
            ':entite_id' => $entiteId,
            ':details' => $details
        ]);
    }
}