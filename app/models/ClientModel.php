<?php

namespace app\models;

use Flight;

class ClientModel
{
    public static function obtenirToutes($filtres)
    {
        $db = Flight::db();

        $conditions = [];
        $parametres = [];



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


        $where = '';

        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }



        $sqlTotal = "
            SELECT COUNT(*) AS total
            FROM clients
            $where
        ";

        $resultatTotal = $db->fetchAll($sqlTotal, $parametres);

        $total = (int) $resultatTotal[0]['total'];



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



        $limite = 5;

        $page = max(1, (int) $filtres['page']);

        $pages = max(1, (int) ceil($total / $limite));

        if ($page > $pages) {
            $page = $pages;
        }

        $decalage = ($page - 1) * $limite;



        $sql = "
            SELECT
                clients.id,
                clients.nom,
                clients.telephone,
                clients.email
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
    // Récupérer un client par son identifiant
    public static function obtenirParId($id)
    {
        $db = Flight::db();

        $sql = "
        SELECT id, nom, telephone, email
        FROM clients
        WHERE id = :id
    ";

        $resultats = $db->fetchAll($sql, [':id' => $id]);

        if (empty($resultats)) {
            return null;
        }

        return $resultats[0];
    }

    // Récupérer les réservations d'un client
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

        $db->runQuery($sql, [
            ':nom' => $donnees['nom'],
            ':telephone' => $donnees['telephone'],
            ':email' => $donnees['email']
        ]);
    }

    // Modifier un client
    public static function modifier($id, $donnees)
    {
        $db = Flight::db();

        $sql = "
        UPDATE clients
        SET nom = :nom,
            telephone = :telephone,
            email = :email
        WHERE id = :id
    ";

        $db->runQuery($sql, [
            ':nom' => $donnees['nom'],
            ':telephone' => $donnees['telephone'],
            ':email' => $donnees['email'],
            ':id' => $id
        ]);
    }
}