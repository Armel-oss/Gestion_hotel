<?php

namespace app\models;

use Flight;

class ReservationModel
{
    public static function obtenirToutes($filtres)
    {
        $db = Flight::db();

        $conditions = [];
        $parametres = [];



        if ($filtres['recherche'] !== '') {

            $conditions[] = "(
                clients.nom LIKE :recherche
                OR chambres.numero LIKE :recherche
            )";

            $parametres[':recherche'] = '%' . $filtres['recherche'] . '%';
        }



        $statutsAutorises = [
            'confirmee',
            'annulee',
            'terminee'
        ];

        if (in_array($filtres['statut'], $statutsAutorises, true)) {

            $conditions[] = "reservations.statut = :statut";

            $parametres[':statut'] = $filtres['statut'];
        }



        $where = '';

        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }



        $sqlTotal = "
            SELECT COUNT(*) AS total
            FROM reservations

            INNER JOIN clients
                ON reservations.client_id = clients.id

            INNER JOIN chambres
                ON reservations.chambre_id = chambres.id

            $where
        ";

        $resultatTotal = $db->fetchAll($sqlTotal, $parametres);

        $total = (int) $resultatTotal[0]['total'];


        $colonnesTri = [
            'arrivee' => 'reservations.date_arrivee',
            'depart' => 'reservations.date_depart',
            'statut' => 'reservations.statut',
            'client' => 'clients.nom'
        ];

        $tri = $filtres['tri'];

        if (!isset($colonnesTri[$tri])) {
            $tri = 'arrivee';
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
                reservations.id,
                reservations.date_arrivee,
                reservations.date_depart,
                reservations.statut,
                clients.nom AS nom_client,
                chambres.numero AS numero_chambre,
                chambres.prix

            FROM reservations

            INNER JOIN clients
                ON reservations.client_id = clients.id

            INNER JOIN chambres
                ON reservations.chambre_id = chambres.id

            $where

            ORDER BY {$colonnesTri[$tri]} $ordre

            LIMIT $limite OFFSET $decalage
        ";

        $reservations = $db->fetchAll($sql, $parametres);


        return [
            'reservations' => $reservations,
            'total' => $total,
            'pages' => $pages,
            'pageActuelle' => $page
        ];
    }
    // Récupérer une réservation avec le client et la chambre
    public static function obtenirParId($id)
    {
        $db = Flight::db();

        $sql = "
        SELECT
            reservations.id,
            reservations.date_arrivee,
            reservations.date_depart,
            reservations.statut,
            clients.id AS client_id,
            clients.nom AS nom_client,
            clients.telephone,
            clients.email,
            chambres.id AS chambre_id,
            chambres.numero AS numero_chambre,
            chambres.prix,
            types_chambre.libelle AS type_chambre
        FROM reservations

        INNER JOIN clients
            ON reservations.client_id = clients.id

        INNER JOIN chambres
            ON reservations.chambre_id = chambres.id

        INNER JOIN types_chambre
            ON chambres.type_id = types_chambre.id

        WHERE reservations.id = :id
    ";

        $resultats = $db->fetchAll($sql, [':id' => $id]);

        if (empty($resultats)) {
            return null;
        }

        return $resultats[0];
    }

    // Récupérer les paiements d'une réservation
    public static function obtenirPaiements($id)
    {
        $db = Flight::db();

        $sql = "
        SELECT
            id,
            montant,
            date_paiement,
            mode
        FROM paiements
        WHERE reservation_id = :id
        ORDER BY date_paiement DESC
    ";

        return $db->fetchAll($sql, [':id' => $id]);
    }
}