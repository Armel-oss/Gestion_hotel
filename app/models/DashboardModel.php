<?php

namespace app\models;

use Flight;
use DateTimeImmutable;

class DashboardModel
{
    public static function obtenirDonnees($periode)
    {
        $db = Flight::db();

        // Déterminer la période
        $aujourdHui = new DateTimeImmutable('today');

        if ($periode === 'trimestre') {
            $mois = (int) $aujourdHui->format('n');
            $debutMois = (int) (floor(($mois - 1) / 3) * 3) + 1;

            $debut = $aujourdHui->setDate(
                (int) $aujourdHui->format('Y'),
                $debutMois,
                1
            );
            $fin = $debut->modify('+3 months');
        } elseif ($periode === 'annee') {
            $debut = $aujourdHui->setDate(
                (int) $aujourdHui->format('Y'),
                1,
                1
            );
            $fin = $debut->modify('+1 year');
        } else {
            $periode = 'mois';
            $debut = $aujourdHui->modify('first day of this month');
            $fin = $debut->modify('+1 month');
        }

        $dateDebut = $debut->format('Y-m-d');
        $dateFin = $fin->format('Y-m-d');

        // =====================================
        // 1. STATISTIQUES DES CHAMBRES
        // =====================================

        $sqlChambres = "
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN statut = 'occupee' THEN 1 ELSE 0 END) AS occupees,
                SUM(CASE WHEN statut = 'disponible' THEN 1 ELSE 0 END) AS disponibles,
                SUM(CASE WHEN statut = 'maintenance' THEN 1 ELSE 0 END) AS maintenance
            FROM chambres
            WHERE supprime_le IS NULL
        ";

        $resultat = $db->fetchAll($sqlChambres);

        $chambres = $resultat[0];

        $totalChambres = (int) $chambres['total'];
        $occupees = (int) $chambres['occupees'];
        $disponibles = (int) $chambres['disponibles'];
        $maintenance = (int) $chambres['maintenance'];

        $tauxOccupation = 0;

        if ($totalChambres > 0) {
            $tauxOccupation = round(
                ($occupees / $totalChambres) * 100,
                2
            );
        }

        // =====================================
        // 2. ARRIVEES ET DEPARTS DU JOUR
        // =====================================

        $sqlMouvements = "
            SELECT
                SUM(
                    CASE WHEN date_arrivee = :date_arrivee
                    THEN 1 ELSE 0 END
                ) AS arrivees,

                SUM(
                    CASE WHEN date_depart = :date_depart
                    THEN 1 ELSE 0 END
                ) AS departs

            FROM reservations

            INNER JOIN clients
                ON clients.id = reservations.client_id

            INNER JOIN chambres
                ON chambres.id = reservations.chambre_id

            WHERE reservations.supprime_le IS NULL
            AND clients.supprime_le IS NULL
            AND chambres.supprime_le IS NULL
            AND reservations.statut = 'confirmee'
        ";

        $resultatMouvements = $db->fetchAll($sqlMouvements, [
            ':date_arrivee' => $aujourdHui->format('Y-m-d'),
            ':date_depart' => $aujourdHui->format('Y-m-d')
        ]);

        $arrivees = (int) ($resultatMouvements[0]['arrivees'] ?? 0);
        $departs = (int) ($resultatMouvements[0]['departs'] ?? 0);

        // =====================================
        // 3. REVENUS DE LA PERIODE
        // =====================================

        $sqlRevenus = "
            SELECT COALESCE(SUM(paiements.montant), 0) AS total
            FROM paiements

            INNER JOIN reservations
                ON reservations.id = paiements.reservation_id

            INNER JOIN clients
                ON clients.id = reservations.client_id

            INNER JOIN chambres
                ON chambres.id = reservations.chambre_id

            WHERE reservations.supprime_le IS NULL
            AND clients.supprime_le IS NULL
            AND chambres.supprime_le IS NULL
            AND paiements.date_paiement >= :debut
            AND paiements.date_paiement < :fin
        ";

        $resultatRevenus = $db->fetchAll($sqlRevenus, [
            ':debut' => $dateDebut,
            ':fin' => $dateFin
        ]);

        $revenus = (float) $resultatRevenus[0]['total'];

        // =====================================
        // 4. REVENUS PAR MOIS POUR LE GRAPHIQUE
        // =====================================

        $sqlGraphique = "
            SELECT
                strftime('%Y-%m', paiements.date_paiement) AS mois,
                SUM(paiements.montant) AS total

            FROM paiements

            INNER JOIN reservations
                ON reservations.id = paiements.reservation_id

            INNER JOIN clients
                ON clients.id = reservations.client_id

            INNER JOIN chambres
                ON chambres.id = reservations.chambre_id

            WHERE reservations.supprime_le IS NULL
            AND clients.supprime_le IS NULL
            AND chambres.supprime_le IS NULL
            AND paiements.date_paiement >= :debut
            AND paiements.date_paiement < :fin

            GROUP BY strftime('%Y-%m', paiements.date_paiement)
            ORDER BY mois ASC
        ";

        $resultatGraphique = $db->fetchAll($sqlGraphique, [
            ':debut' => $dateDebut,
            ':fin' => $dateFin
        ]);

        // Préparer tous les mois, même ceux sans revenus
        $revenusParMois = [];

        $moisActuel = $debut;

        while ($moisActuel < $fin) {
            $cle = $moisActuel->format('Y-m');

            $revenusParMois[$cle] = [
                'mois' => $moisActuel->format('m/Y'),
                'total' => 0
            ];

            $moisActuel = $moisActuel->modify('+1 month');
        }

        foreach ($resultatGraphique as $ligne) {
            if (isset($revenusParMois[$ligne['mois']])) {
                $revenusParMois[$ligne['mois']]['total'] =
                    (float) $ligne['total'];
            }
        }

        // =====================================
        // 5. ALERTES
        // =====================================

        return [
            'periode' => $periode,

            'statistiques' => [
                'totalChambres' => $totalChambres,
                'occupees' => $occupees,
                'disponibles' => $disponibles,
                'maintenance' => $maintenance,
                'tauxOccupation' => $tauxOccupation,
                'arrivees' => $arrivees,
                'departs' => $departs,
                'revenus' => $revenus
            ],

            'revenusParMois' => array_values($revenusParMois)
        ];
    }
}   