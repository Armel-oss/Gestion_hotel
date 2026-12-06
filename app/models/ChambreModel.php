<?php

namespace app\models;

use Flight;

class ChambreModel
{
    // Récupérer les chambres selon les filtres
    public static function obtenirToutes($filtres)
    {
        $db = Flight::db();

        $conditions = [];
        $parametres = [];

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

        // Construction de la condition WHERE
        $where = '';

        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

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

        // Sécuriser le tri avec une liste autorisée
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
        $page = max(1, $filtres['page']);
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
            'pages' => max(1, (int) ceil($total / $limite)),
            'pageActuelle' => $page
        ];
    }

    // Récupérer les types pour le filtre
    public static function obtenirTypes()
    {
        $db = Flight::db();

        return $db->fetchAll("
            SELECT id, libelle
            FROM types_chambre
            ORDER BY libelle ASC
        ");
    }
    
}