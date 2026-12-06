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

        // =====================================
        // 1. RECHERCHE
        // =====================================

        if ($filtres['recherche'] !== '') {

            $conditions[] = "(
                clients.nom LIKE :recherche
                OR chambres.numero LIKE :recherche
            )";

            $parametres[':recherche'] = '%' . $filtres['recherche'] . '%';
        }

        // =====================================
        // 2. FILTRE PAR STATUT
        // =====================================

        $statutsAutorises = [
            'confirmee',
            'annulee',
            'terminee'
        ];

        if (in_array($filtres['statut'], $statutsAutorises, true)) {

            $conditions[] = "reservations.statut = :statut";

            $parametres[':statut'] = $filtres['statut'];
        }

        // =====================================
        // 3. CONSTRUCTION DU WHERE
        // =====================================

        $where = '';

        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        // =====================================
        // 4. COMPTER LES RESULTATS
        // =====================================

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

        // =====================================
        // 5. TRI
        // =====================================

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

        // =====================================
        // 6. PAGINATION
        // =====================================

        $limite = 5;

        $page = max(1, (int) $filtres['page']);

        $pages = max(1, (int) ceil($total / $limite));

        if ($page > $pages) {
            $page = $pages;
        }

        $decalage = ($page - 1) * $limite;

        // =====================================
        // 7. REQUETE PRINCIPALE
        // =====================================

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

        // =====================================
        // 8. RETOURNER LES RESULTATS
        // =====================================

        return [
            'reservations' => $reservations,
            'total' => $total,
            'pages' => $pages,
            'pageActuelle' => $page
        ];
    }
}