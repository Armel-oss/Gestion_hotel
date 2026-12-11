<?php

namespace app\models;

use Flight;

class ClientModel
{
    public static function obtenirPourUtilisateurId(int $utilisateurId)
    {
        $db = Flight::db();
        $resultats = $db->fetchAll(
            'SELECT id, nom, telephone, email FROM clients WHERE utilisateur_id = :utilisateur_id AND supprime_le IS NULL LIMIT 1',
            [':utilisateur_id' => $utilisateurId]
        );

        return $resultats[0] ?? null;
    }

    public static function obtenirUtilisateurIdAssocie(int $clientId): ?int
    {
        $db = Flight::db();
        $resultats = $db->fetchAll(
            'SELECT utilisateur_id FROM clients WHERE id = :id LIMIT 1',
            [':id' => $clientId]
        );

        $utilisateurId = $resultats[0]['utilisateur_id'] ?? null;
        return $utilisateurId === null ? null : (int) $utilisateurId;
    }

    public static function emailUtilisateurUtiliseParAutreCompte(int $utilisateurId, string $email): bool
    {
        $db = Flight::db();
        $resultats = $db->fetchAll(
            'SELECT COUNT(*) AS total
             FROM utilisateurs
             WHERE lower(trim(email)) = lower(trim(:email))
               AND id <> :utilisateur_id',
            [
                ':email' => $email,
                ':utilisateur_id' => $utilisateurId,
            ]
        );

        return (int) ($resultats[0]['total'] ?? 0) > 0;
    }

    // Récupérer les clients actifs selon les filtres
    public static function obtenirToutes($filtres)
    {
        $db = Flight::db();

        $conditions = [];
        $parametres = [];

        $conditions[] = "clients.supprime_le IS NULL";

        if ($filtres['recherche'] !== '') {
            $conditions[] = "(
                clients.nom LIKE :recherche
                OR clients.telephone LIKE :recherche
                OR clients.email LIKE :recherche
            )";

            $parametres[':recherche'] = '%' . $filtres['recherche'] . '%';
        }

        if ($filtres['coordonnees'] === 'avec') {
            $conditions[] = "(
                clients.telephone IS NOT NULL
                OR clients.email IS NOT NULL
            )";
        }

        if ($filtres['coordonnees'] === 'sans') {
            $conditions[] = "(
                clients.telephone IS NULL
                AND clients.email IS NULL
            )";
        }

        $where = ' WHERE ' . implode(' AND ', $conditions);

        // Compter les clients
        $sqlTotal = "
            SELECT COUNT(*) AS total
            FROM clients
            $where
        ";

        $resultatTotal = $db->fetchAll($sqlTotal, $parametres);
        $total = (int) $resultatTotal[0]['total'];

        // Tri
        $colonnesTri = [
            'nom' => 'clients.nom',
            'telephone' => 'clients.telephone',
            'email' => 'clients.email'
        ];

        $tri = $filtres['tri'];

        if (!isset($colonnesTri[$tri])) {
            $tri = 'nom';
        }

        $ordre = strtoupper($filtres['ordre']);

        if ($ordre !== 'DESC') {
            $ordre = 'ASC';
        }

        // Pagination
        $limite = 5;
        $page = max(1, (int) $filtres['page']);
        $pages = max(1, (int) ceil($total / $limite));

        if ($page > $pages) {
            $page = $pages;
        }

        $decalage = ($page - 1) * $limite;

        // Récupérer les clients
        $sql = "
            SELECT
                clients.id,
                clients.nom,
                clients.telephone,
                clients.email,
                clients.utilisateur_id
            FROM clients
            $where
            ORDER BY {$colonnesTri[$tri]} $ordre
            LIMIT $limite OFFSET $decalage
        ";

        $clients = $db->fetchAll($sql, $parametres);

        return [
            'clients' => $clients,
            'total' => $total,
            'pages' => $pages,
            'pageActuelle' => $page
        ];
    }

    // Récupérer un client actif par son identifiant
    public static function obtenirParId($id)
    {
        $db = Flight::db();

        $sql = "
            SELECT id, nom, telephone, email
            FROM clients
            WHERE id = :id
            AND supprime_le IS NULL
        ";

        $resultats = $db->fetchAll($sql, [':id' => $id]);

        if (empty($resultats)) {
            return null;
        }

        return $resultats[0];
    }

    // Récupérer les réservations actives d'un client
    public static function obtenirReservations($id)
    {
        $db = Flight::db();

        $sql = "
            SELECT
                reservations.id,
                reservations.date_arrivee,
                reservations.date_depart,
                reservations.statut,
                chambres.numero AS numero_chambre,
                chambres.prix
            FROM reservations
            INNER JOIN chambres
                ON reservations.chambre_id = chambres.id
            WHERE reservations.client_id = :id
            AND reservations.supprime_le IS NULL
            AND chambres.supprime_le IS NULL
            ORDER BY reservations.date_arrivee DESC
        ";

        return $db->fetchAll($sql, [':id' => $id]);
    }

    // Ajouter un client
    public static function ajouter($donnees)
    {
        $db = Flight::db();

        $sql = "
            INSERT INTO clients (nom, telephone, email)
            VALUES (:nom, :telephone, :email)
        ";

        return $db->runQuery($sql, [
            ':nom' => $donnees['nom'],
            ':telephone' => $donnees['telephone'],
            ':email' => $donnees['email']
        ]);
    }

    // Modifier un client actif
    public static function modifier($id, $donnees)
    {
        $db = Flight::db();

        $sql = "
            UPDATE clients
            SET nom = :nom,
                telephone = :telephone,
                email = :email
            WHERE id = :id
            AND supprime_le IS NULL
        ";

        $db->beginTransaction();

        try {
            $utilisateurId = self::obtenirUtilisateurIdAssocie((int) $id);
            $resultat = $db->runQuery($sql, [
                ':nom' => $donnees['nom'],
                ':telephone' => $donnees['telephone'],
                ':email' => $donnees['email'],
                ':id' => $id
            ]);

            if ($utilisateurId !== null) {
                $db->runQuery(
                    'UPDATE utilisateurs
                     SET nom = :nom, email = :email
                     WHERE id = :id',
                    [
                        ':nom' => $donnees['nom'],
                        ':email' => $donnees['email'],
                        ':id' => $utilisateurId,
                    ]
                );
            }

            $db->commit();
            return $resultat;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

      public static function aReservationsActives($id)
    {
        $db = Flight::db();

        $sql = "
            SELECT COUNT(*) AS total
            FROM reservations
            WHERE client_id = :id
            AND supprime_le IS NULL
        ";

        $resultat = $db->fetchAll($sql, [
            ':id' => $id
        ]);

        return (int) $resultat[0]['total'] > 0;
    }



    // Suppression logique
    public static function supprimer($id)
    {
        $db = Flight::db();

        $sql = "
            UPDATE clients
            SET supprime_le = CURRENT_TIMESTAMP
            WHERE id = :id
            AND supprime_le IS NULL
            AND utilisateur_id IS NULL
        ";

        return $db->runQuery($sql, [
            ':id' => $id
        ]);
    }
}
