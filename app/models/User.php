<?php
namespace app\models;

use PDO;
use RuntimeException;

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function createUser(string $nom, string $email, string $password): int
    {
        $roleStatement = $this->db->prepare('SELECT id FROM roles WHERE nom = :role LIMIT 1');
        $roleStatement->execute([':role' => 'client']);
        $roleId = $roleStatement->fetchColumn();
        if ($roleId === false) {
            throw new RuntimeException('Role "client" not found in the database.');
        }
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role_id) VALUES (:nom, :email, :mot_de_passe_hash, :role_id)');
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $statement->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':mot_de_passe_hash' => $hashedPassword,
                ':role_id' => $roleId
            ]);

            $userId = (int) $this->db->lastInsertId();
            $existingClientStatement = $this->db->prepare(
                'SELECT id FROM clients WHERE lower(trim(email)) = lower(trim(:email)) AND utilisateur_id IS NULL AND supprime_le IS NULL ORDER BY id'
            );
            $existingClientStatement->execute([':email' => $email]);
            $existingClientIds = $existingClientStatement->fetchAll(PDO::FETCH_COLUMN);

            // Ne pas rattacher le compte à une fiche arbitraire si plusieurs
            // fiches actives partagent la même adresse e-mail.
            if (count($existingClientIds) === 1) {
                $clientStatement = $this->db->prepare(
                    'UPDATE clients SET utilisateur_id = :utilisateur_id, nom = :nom, email = :email WHERE id = :id'
                );
                $clientStatement->execute([
                    ':utilisateur_id' => $userId,
                    ':nom' => $nom,
                    ':email' => $email,
                    ':id' => (int) $existingClientIds[0],
                ]);
            } else {
                $clientStatement = $this->db->prepare(
                    'INSERT INTO clients (utilisateur_id, nom, email) VALUES (:utilisateur_id, :nom, :email)'
                );
                $clientStatement->execute([
                    ':utilisateur_id' => $userId,
                    ':nom' => $nom,
                    ':email' => $email,
                ]);
            }

            $this->db->commit();
            return $userId;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT utilisateurs.id,utilisateurs.nom,utilisateurs.email,utilisateurs.mot_de_passe_hash,roles.nom AS role FROM utilisateurs INNER JOIN roles ON utilisateurs.role_id = roles.id WHERE lower(trim(utilisateurs.email)) = lower(trim(:email)) LIMIT 1');
        $statement->execute([':email' => $email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;

    }
    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT utilisateurs.id,utilisateurs.nom,utilisateurs.email,utilisateurs.cree_le,utilisateurs.mot_de_passe_hash,roles.nom AS role FROM utilisateurs INNER JOIN roles ON utilisateurs.role_id = roles.id WHERE utilisateurs.id = :id LIMIT 1');
        $statement->execute([':id' => $id]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public function updatePassword(int $id, string $password): void
    {
        $statement = $this->db->prepare(
            'UPDATE utilisateurs SET mot_de_passe_hash = :mot_de_passe_hash WHERE id = :id'
        );
        $statement->execute([
            ':mot_de_passe_hash' => password_hash($password, PASSWORD_DEFAULT),
            ':id' => $id,
        ]);
    }
    public function updateProfil(int $id, string $nom, string $email): void
    {
        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare(
                'UPDATE utilisateurs SET nom = :nom, email = :email WHERE id = :id'
            );
            $statement->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':id' => $id,
            ]);

            // Garder la fiche client synchronisée avec le compte de connexion.
            $clientStatement = $this->db->prepare(
                'UPDATE clients SET nom = :nom, email = :email WHERE utilisateur_id = :id'
            );
            $clientStatement->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':id' => $id,
            ]);

            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
    public function createResetToken(int $userId, string $tokenHash): void
    {
        $delete = $this->db->prepare(
            'DELETE FROM jetons_reinitialisation WHERE utilisateur_id = :id'
        );
        $delete->execute([':id' => $userId]);

        $insert = $this->db->prepare(
            "INSERT INTO jetons_reinitialisation
                (utilisateur_id, jeton_hash, expire_le)
             VALUES (:id, :hash, datetime('now', '+1 hour'))"
        );
        $insert->execute([
            ':id' => $userId,
            ':hash' => $tokenHash,
        ]);
    }

    public function isValidResetToken(string $tokenHash): bool
    {
        $query = $this->db->prepare(
            "SELECT 1
             FROM jetons_reinitialisation
             WHERE jeton_hash = :hash
               AND expire_le > datetime('now')
             LIMIT 1"
        );
        $query->execute([':hash' => $tokenHash]);

        return $query->fetchColumn() !== false;
    }

    public function deleteResetToken(string $tokenHash): void
    {
        $query = $this->db->prepare(
            'DELETE FROM jetons_reinitialisation WHERE jeton_hash = :hash'
        );
        $query->execute([':hash' => $tokenHash]);
    }

    public function resetPasswordWithToken(
        string $tokenHash,
        string $newPassword
    ): bool {
        $this->db->beginTransaction();

        try {
            $query = $this->db->prepare(
                "SELECT utilisateur_id
                 FROM jetons_reinitialisation
                 WHERE jeton_hash = :hash
                   AND expire_le > datetime('now')
                 LIMIT 1"
            );
            $query->execute([':hash' => $tokenHash]);
            $userId = $query->fetchColumn();

            if ($userId === false) {
                $this->db->rollBack();
                return false;
            }

            $update = $this->db->prepare(
                'UPDATE utilisateurs
                 SET mot_de_passe_hash = :password
                 WHERE id = :id'
            );
            $update->execute([
                ':password' => password_hash($newPassword, PASSWORD_DEFAULT),
                ':id' => (int) $userId,
            ]);

            $this->deleteResetToken($tokenHash);
            $this->db->commit();

            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
    public function modifierRole(int $id, string $nouveauRole): ?array
    {
        // Vérifier que le rôle existe
        $roleStatement = $this->db->prepare(
            'SELECT id, nom FROM roles WHERE nom = :nom'
        );

        $roleStatement->execute([
            ':nom' => $nouveauRole
        ]);

        $role = $roleStatement->fetch(PDO::FETCH_ASSOC);

        if (!$role) {
            return null;
        }

        // Récupérer l'ancien rôle de l'utilisateur
        $userStatement = $this->db->prepare(
            'SELECT roles.nom AS ancien_role
         FROM utilisateurs
         INNER JOIN roles ON utilisateurs.role_id = roles.id
         WHERE utilisateurs.id = :id'
        );

        $userStatement->execute([
            ':id' => $id
        ]);

        $utilisateur = $userStatement->fetch(PDO::FETCH_ASSOC);

        if (!$utilisateur) {
            return null;
        }

        $ancienRole = $utilisateur['ancien_role'];

        // Modifier le rôle
        $updateStatement = $this->db->prepare(
            'UPDATE utilisateurs
         SET role_id = :role_id
         WHERE id = :id'
        );

        $updateStatement->execute([
            ':role_id' => $role['id'],
            ':id' => $id
        ]);
        
        return [
            'ancien_role' => $ancienRole,
            'nouveau_role' => $nouveauRole
        ];
    }
}


?>
