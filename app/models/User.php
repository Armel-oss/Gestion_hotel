<?php
namespace app\models;

use PDO;
use RuntimeException;

class User {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function createUser(string $nom,string $email,string $password): int {
        $roleStatement = $this->db->prepare('SELECT id FROM roles WHERE nom = :role LIMIT 1');
        $roleStatement->execute([':role'=>'client']);
        $roleId = $roleStatement->fetchColumn();
        if ($roleId === false) {
            throw new RuntimeException('Role "client" not found in the database.');
        }
        $statement = $this->db->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role_id) VALUES (:nom, :email, :mot_de_passe_hash, :role_id)');
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $statement->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe_hash' => $hashedPassword,
            ':role_id' => $roleId
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function findByEmail(string $email): ?array {
        $statement = $this->db->prepare('SELECT utilisateurs.id,utilisateurs.nom,utilisateurs.email,utilisateurs.mot_de_passe_hash,roles.nom AS role FROM utilisateurs INNER JOIN roles ON utilisateurs.role_id = roles.id WHERE utilisateurs.email = :email LIMIT 1');
        $statement->execute([':email' => $email]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
        
    }
    public function findById(int $id): ?array {
        $statement = $this->db->prepare('SELECT utilisateurs.id,utilisateurs.nom,utilisateurs.email,utilisateurs.cree_le,utilisateurs.mot_de_passe_hash,roles.nom AS role FROM utilisateurs INNER JOIN roles ON utilisateurs.role_id = roles.id WHERE utilisateurs.id = :id LIMIT 1');
        $statement->execute([':id' => $id]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public function updatePassword(int $id, string $password): void {
        $statement = $this->db->prepare(
            'UPDATE utilisateurs SET mot_de_passe_hash = :mot_de_passe_hash WHERE id = :id'
        );
        $statement->execute([
            ':mot_de_passe_hash' => password_hash($password, PASSWORD_DEFAULT),
            ':id' => $id,
        ]);
    }

}


?>
