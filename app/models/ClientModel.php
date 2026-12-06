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

        // =====================================
        // 1. RECHERCHE
        // =====================================

        if ($filtres['recherche'] !== '') {

            $conditions[] = "(
                clients.nom LIKE :recherche
                OR clients.telephone LIKE :recherche
                OR clients.email LIKE :recherche
            )";

            $parametres[':recherche'] = '%' . $filtres['recherche'] . '%';
        }

        // =====================================
        // 2. FILTRE PAR COORDONNEES
        // =====================================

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
            FROM clients
            $where
        ";

        $resultatTotal = $db->fetchAll($sqlTotal, $parametres);

        $total = (int) $resultatTotal[0]['total'];

        // =====================================
        // 5. TRI
        // =====================================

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

        // =====================================
        // 8. RETOURNER LES RESULTATS
        // =====================================

        return [
            'clients' => $clients,
            'total' => $total,
            'pages' => $pages,
            'pageActuelle' => $page
        ];
    }
}