<?php

namespace app\models;

use Flight;

class ChambreModel
{
    // Récupérer les chambres actives selon les filtres
    public static function obtenirToutes($filtres)
    {
        $db = Flight::db();

        $conditions = [];
        $parametres = [];

        $conditions[] = "chambres.supprime_le IS NULL";

        // Recherche par numéro
        if ($filtres['recherche'] !== '') {
            $conditions[] = "chambres.numero LIKE :recherche";
            $parametres[':recherche'] = '%' . $filtres['recherche'] . '%';
        }

        // Filtre par type
        if ($filtres['type_id'] > 0) {
            $conditions[] = "chambres.type_id = :type_id";
            $parametres[':type_id'] = $filtres['type_id'];
        }

        // Filtre par statut
        if ($filtres['statut'] !== '') {
            $conditions[] = "chambres.statut = :statut";
            $parametres[':statut'] = $filtres['statut'];
        }

        $where = ' WHERE ' . implode(' AND ', $conditions);

        // Compter les résultats
        $sqlTotal = "
            SELECT COUNT(*) AS total
            FROM chambres
            INNER JOIN types_chambre
                ON chambres.type_id = types_chambre.id
            $where
        ";

        $resultatTotal = $db->fetchAll($sqlTotal, $parametres);
        $total = (int) $resultatTotal[0]['total'];

        // Tri
        $colonnesTri = [
            'numero' => 'chambres.numero',
            'prix' => 'chambres.prix',
            'capacite' => 'types_chambre.capacite'
        ];

        $tri = $filtres['tri'];

        if (!isset($colonnesTri[$tri])) {
            $tri = 'numero';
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

        // Récupérer les chambres
        $sql = "
            SELECT
                chambres.id,
                chambres.numero,
                chambres.prix,
                chambres.statut,
                types_chambre.libelle AS type_chambre,
                types_chambre.capacite
            FROM chambres
            INNER JOIN types_chambre
                ON chambres.type_id = types_chambre.id
            $where
            ORDER BY {$colonnesTri[$tri]} $ordre
            LIMIT $limite OFFSET $decalage
        ";

        $chambres = $db->fetchAll($sql, $parametres);

        return [
            'chambres' => $chambres,
            'total' => $total,
            'pages' => $pages,
            'pageActuelle' => $page
        ];
    }

    // Récupérer les types de chambre
    public static function obtenirTypes()
    {
        $db = Flight::db();

        return $db->fetchAll("
            SELECT id, libelle
            FROM types_chambre
            ORDER BY libelle ASC
        ");
    }

    // Récupérer une chambre active par son identifiant
    public static function obtenirParId($id)
    {
        $db = Flight::db();

        $sql = "
            SELECT
                chambres.id,
                chambres.numero,
                chambres.prix,
                chambres.statut,
                types_chambre.libelle AS type_chambre,
                types_chambre.capacite
            FROM chambres
            INNER JOIN types_chambre
                ON chambres.type_id = types_chambre.id
            WHERE chambres.id = :id
            AND chambres.supprime_le IS NULL
        ";

        $resultats = $db->fetchAll($sql, [':id' => $id]);

        if (empty($resultats)) {
            return null;
        }

        return $resultats[0];
    }

    // Récupérer les réservations actives d'une chambre
    public static function obtenirReservations($id)
    {
        $db = Flight::db();

        $sql = "
            SELECT
                reservations.id,
                reservations.date_arrivee,
                reservations.date_depart,
                reservations.statut,
                clients.nom AS nom_client
            FROM reservations
            INNER JOIN clients
                ON reservations.client_id = clients.id
            WHERE reservations.chambre_id = :id
            AND reservations.supprime_le IS NULL
            AND clients.supprime_le IS NULL
            ORDER BY reservations.date_arrivee DESC
        ";

        return $db->fetchAll($sql, [':id' => $id]);
    }

    // Ajouter une chambre
    public static function ajouter($donnees)
    {
        $db = Flight::db();

        $sql = "
            INSERT INTO chambres (numero, type_id, prix, statut)
            VALUES (:numero, :type_id, :prix, :statut)
        ";

        return $db->runQuery($sql, [
            ':numero' => $donnees['numero'],
            ':type_id' => $donnees['type_id'],
            ':prix' => $donnees['prix'],
            ':statut' => $donnees['statut']
        ]);
    }

    // Modifier une chambre active
    public static function modifier($id, $donnees)
    {
        $db = Flight::db();

        $sql = "
            UPDATE chambres
            SET
                numero = :numero,
                type_id = :type_id,
                prix = :prix,
                statut = :statut
            WHERE id = :id
            AND supprime_le IS NULL
        ";

        return $db->runQuery($sql, [
            ':numero' => $donnees['numero'],
            ':type_id' => $donnees['type_id'],
            ':prix' => $donnees['prix'],
            ':statut' => $donnees['statut'],
            ':id' => $id
        ]);
    }

    public static function aReservationsActives($id)
    {
        $db = Flight::db();

        $sql = "
        SELECT COUNT(*) AS total
        FROM reservations
        WHERE chambre_id = :id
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
            UPDATE chambres
            SET supprime_le = CURRENT_TIMESTAMP
            WHERE id = :id
            AND supprime_le IS NULL
        ";

        return $db->runQuery($sql, [
            ':id' => $id
        ]);
    }
    // Récupérer une chambre, même si elle est déjà supprimée logiquement
    public static function obtenirPourSuppressionDefinitive($id)
    {
        $db = Flight::db();

        $resultats = $db->fetchAll(
            "SELECT id, numero, supprime_le FROM chambres WHERE id = :id",
            [':id' => $id]
        );

        return empty($resultats) ? null : $resultats[0];
    }

    // Vérifier si une réservation référence cette chambre
    public static function aDesReservations($id)
    {
        $db = Flight::db();

        $resultats = $db->fetchAll(
            "SELECT COUNT(*) AS total FROM reservations WHERE chambre_id = :id",
            [':id' => $id]
        );

        return (int) $resultats[0]['total'] > 0;
    }

    // Suppression définitive, uniquement après suppression logique
    public static function supprimerDefinitivement($id)
    {
        $db = Flight::db();

        return $db->runQuery(
            "DELETE FROM chambres WHERE id = :id AND supprime_le IS NOT NULL",
            [':id' => $id]
        );
    }
    // Récupérer les chambres supprimées logiquement
    public static function obtenirChambresSupprimees()
    {
        $db = Flight::db();

        $sql = "
        SELECT id, numero, supprime_le
        FROM chambres
        WHERE supprime_le IS NOT NULL
        ORDER BY supprime_le DESC
    ";

        return $db->fetchAll($sql);
    }
    // Restaurer une chambre supprimée logiquement
    public static function restaurer($id)
    {
        $db = Flight::db();

        $sql = "
        UPDATE chambres
        SET supprime_le = NULL
        WHERE id = :id
        AND supprime_le IS NOT NULL
    ";

        return $db->runQuery($sql, [
            ':id' => $id
        ]);
    }
    // getall chambres
    public static function listeChambres() {
        $db = Flight::db();
        $sql = "
            SELECT id, numero, prix, statut
            FROM chambres
            WHERE supprime_le IS NULL
            ORDER BY numero ASC
        ";
        return $db->fetchAll($sql);
    }
}