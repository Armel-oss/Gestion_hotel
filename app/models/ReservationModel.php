<?php

namespace app\models;

use Flight;

class ReservationModel
{
    public static function liste(): array {
        return self::listeApi();
    }
    public static function listeApi(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $sql = "SELECT reservations.id, reservations.client_id, reservations.chambre_id,
                       reservations.date_arrivee, reservations.date_depart, reservations.statut,
                       chambres.prix
            FROM reservations
            INNER JOIN chambres ON reservations.chambre_id = chambres.id
            WHERE reservations.supprime_le IS NULL";
        $parametres = [];
        if ($statut !== null) {
            $sql .= " AND reservations.statut = :statut";
            $parametres[':statut'] = $statut;
        }
        $sql .= " ORDER BY reservations.id ASC";
        if ($limite !== null) {
            $limite = max(1, $limite);
            $decalage = max(0, $decalage);
            $sql .= " LIMIT $limite OFFSET $decalage";
        }
        return Flight::db()->fetchAll($sql, $parametres);
    }
    public static function compter(?string $statut = null): int
    {
        $sql = "SELECT COUNT(*) AS total
                FROM reservations
                WHERE supprime_le IS NULL";
        $parametres = [];

        if ($statut !== null) {
            $sql .= " AND statut = :statut";
            $parametres[':statut'] = $statut;
        }
        $resultat = Flight::db()->fetchAll($sql, $parametres);
        return (int) $resultat[0]['total'];
    }

    // Récupérer les réservations actives selon les filtres
    public static function obtenirToutes($filtres, ?int $clientId = null)
    {
        $db = Flight::db();

        $conditions = [];
        $parametres = [];

        $conditions[] = "reservations.supprime_le IS NULL";
        $conditions[] = "clients.supprime_le IS NULL";
        $conditions[] = "chambres.supprime_le IS NULL";

        if ($clientId !== null) {
            $conditions[] = 'reservations.client_id = :client_id';
            $parametres[':client_id'] = $clientId;
        }

        // Recherche par client ou chambre
        if ($filtres['recherche'] !== '') {
            $conditions[] = "(
                clients.nom LIKE :recherche
                OR chambres.numero LIKE :recherche
            )";

            $parametres[':recherche'] = '%' . $filtres['recherche'] . '%';
        }

        // Filtre par statut
        $statutsAutorises = [
            'confirmee',
            'annulee',
            'terminee'
        ];

        if (in_array($filtres['statut'], $statutsAutorises, true)) {
            $conditions[] = "reservations.statut = :statut";
            $parametres[':statut'] = $filtres['statut'];
        }

        $where = ' WHERE ' . implode(' AND ', $conditions);

        // Compter les réservations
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

        // Tri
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

        // Pagination
        $limite = 5;
        $page = max(1, (int) $filtres['page']);
        $pages = max(1, (int) ceil($total / $limite));

        if ($page > $pages) {
            $page = $pages;
        }

        $decalage = ($page - 1) * $limite;

        // Récupérer les réservations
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

    // Récupérer une réservation active avec son client et sa chambre
    public static function obtenirParId($id, ?int $clientId = null)
    {
        $db = Flight::db();

        $clientCondition = '';
        $parametres = [':id' => $id];
        if ($clientId !== null) {
            $clientCondition = 'AND reservations.client_id = :client_id';
            $parametres[':client_id'] = $clientId;
        }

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
            AND reservations.supprime_le IS NULL
            AND clients.supprime_le IS NULL
            AND chambres.supprime_le IS NULL
            $clientCondition
        ";

        $resultats = $db->fetchAll($sql, $parametres);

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
                paiements.id,
                paiements.montant,
                paiements.date_paiement,
                paiements.mode
            FROM paiements

            INNER JOIN reservations
                ON paiements.reservation_id = reservations.id

            WHERE paiements.reservation_id = :id
            AND reservations.supprime_le IS NULL

            ORDER BY paiements.date_paiement DESC
        ";

        return $db->fetchAll($sql, [':id' => $id]);
    }

    // Récupérer les clients actifs pour le formulaire
    public static function obtenirClients()
    {
        $db = Flight::db();

        return $db->fetchAll("
            SELECT id, nom
            FROM clients
            WHERE supprime_le IS NULL
            ORDER BY nom ASC
        ");
    }

    // Récupérer les chambres actives pour le formulaire
    public static function obtenirChambres()
    {
        $db = Flight::db();

        return $db->fetchAll("
            SELECT id, numero, prix, statut
            FROM chambres
            WHERE supprime_le IS NULL
            ORDER BY numero ASC
        ");
    }

    // Ajouter une réservation
    public static function ajouter($donnees)
    {
        $db = Flight::db();

        $sql = "
            INSERT INTO reservations (
                client_id,
                chambre_id,
                date_arrivee,
                date_depart,
                statut
            )
            VALUES (
                :client_id,
                :chambre_id,
                :date_arrivee,
                :date_depart,
                :statut
            )
        ";

        return $db->runQuery($sql, [
            ':client_id' => $donnees['client_id'],
            ':chambre_id' => $donnees['chambre_id'],
            ':date_arrivee' => $donnees['date_arrivee'],
            ':date_depart' => $donnees['date_depart'],
            ':statut' => $donnees['statut']
        ]);
    }

    // Modifier une réservation active
    // Modifier une réservation active
// Modifier une réservation active
    public static function modifier($id, $donnees)
    {
        $db = Flight::db();

        // Récupérer l'ancienne réservation avant modification
        $ancienneReservation = self::obtenirParId((int) $id);

        if ($ancienneReservation === null) {
            return false;
        }

        $sql = "
        UPDATE reservations
        SET
            client_id = :client_id,
            chambre_id = :chambre_id,
            date_arrivee = :date_arrivee,
            date_depart = :date_depart,
            statut = :statut
        WHERE id = :id
        AND supprime_le IS NULL
    ";

        $resultat = $db->runQuery($sql, [
            ':client_id' => $donnees['client_id'],
            ':chambre_id' => $donnees['chambre_id'],
            ':date_arrivee' => $donnees['date_arrivee'],
            ':date_depart' => $donnees['date_depart'],
            ':statut' => $donnees['statut'],
            ':id' => $id
        ]);

        // Enregistrer uniquement si le statut a changé
        if ($ancienneReservation['statut'] !== $donnees['statut']) {

            $utilisateurId = $_SESSION['utilisateur']['id'] ?? null;

            self::enregistrerHistoriqueStatut(
                (int) $id,
                $ancienneReservation['statut'],
                $donnees['statut'],
                $utilisateurId !== null ? (int) $utilisateurId : null
            );
        }

        return $resultat;
    }

    // Vérifier si une chambre est disponible
    public static function chambreDisponible($chambreId, $dateArrivee, $dateDepart, $reservationId = null)
    {
        $db = Flight::db();

        $sql = "
            SELECT COUNT(*) AS total
            FROM reservations
            WHERE chambre_id = :chambre_id
            AND statut = 'confirmee'
            AND supprime_le IS NULL
            AND date_arrivee < :date_depart
            AND date_depart > :date_arrivee
        ";

        $parametres = [
            ':chambre_id' => $chambreId,
            ':date_arrivee' => $dateArrivee,
            ':date_depart' => $dateDepart
        ];

        if ($reservationId !== null) {
            $sql .= " AND id != :reservation_id";
            $parametres[':reservation_id'] = $reservationId;
        }

        $resultat = $db->fetchAll($sql, $parametres);

        return (int) $resultat[0]['total'] === 0;
    }

    // Suppression logique
    public static function supprimer($id)
    {
        $db = Flight::db();

        $sql = "
            UPDATE reservations
            SET supprime_le = CURRENT_TIMESTAMP
            WHERE id = :id
            AND supprime_le IS NULL
        ";

        return $db->runQuery($sql, [
            ':id' => $id
        ]);
    }

    public static function valider(array $data, ?int $reservationId = null): array
    {
        $erreurs = [];

        // Vérifier le client
        if (empty($data['client_id'])) {
            $erreurs['client_id'] = 'Client obligatoire';
        } else {
            $clientExiste = false;

            foreach (self::obtenirClients() as $client) {
                if ((int) $client['id'] === (int) $data['client_id']) {
                    $clientExiste = true;
                    break;
                }
            }

            if (!$clientExiste) {
                $erreurs['client_id'] = 'Client introuvable';
            }
        }

        // Vérifier la chambre
        $chambreExiste = false;

        if (!empty($data['chambre_id'])) {
            foreach (self::obtenirChambres() as $chambre) {
                if ((int) $chambre['id'] === (int) $data['chambre_id']) {
                    $chambreExiste = true;

                    if ($chambre['statut'] === 'maintenance') {
                        $erreurs['chambre_id'] = 'Chambre en maintenance';
                    }

                    break;
                }
            }
        }

        if (empty($data['chambre_id'])) {
            $erreurs['chambre_id'] = 'Chambre obligatoire';
        } elseif (!$chambreExiste) {
            $erreurs['chambre_id'] = 'Chambre introuvable';
        }

        // Vérifier les dates
        $datesValides = true;

        foreach (['date_arrivee', 'date_depart'] as $champ) {
            $date = $data[$champ] ?? '';

            if (!is_string($date) || $date === '') {
                $erreurs[$champ] = 'Date obligatoire';
                $datesValides = false;
                continue;
            }

            $dateValide = \DateTime::createFromFormat('!Y-m-d', $date);

            if (
                $dateValide === false
                || $dateValide->format('Y-m-d') !== $date
            ) {
                $erreurs[$champ] = 'Format attendu : AAAA-MM-JJ';
                $datesValides = false;
            }
        }

        // Vérifier l'ordre des dates
        if ($datesValides) {
            $arrivee = \DateTime::createFromFormat('!Y-m-d', $data['date_arrivee']);
            $depart = \DateTime::createFromFormat('!Y-m-d', $data['date_depart']);

            if ($depart <= $arrivee) {
                $erreurs['date_depart'] = 'Doit être apres la date d’arrive';
                $datesValides = false;
            }
        }

        // Vérifier le statut
        $statutsAutorises = ['confirmee', 'annulee', 'terminee'];
        $statut = $data['statut'] ?? '';

        if (!in_array($statut, $statutsAutorises, true)) {
            $erreurs['statut'] = 'Statut invalide';
        }

        // Vérifier la disponibilité
        if (
            $chambreExiste
            && $datesValides
            && $statut === 'confirmee'
        ) {
            if (
                !self::chambreDisponible(
                    (int) $data['chambre_id'],
                    $data['date_arrivee'],
                    $data['date_depart'],
                    $reservationId
                )
            ) {
                $erreurs['chambre_id'] = 'Chambre deja reserve pendant cette periode';
            }
        }

        return $erreurs;
    }
    public static function enregistrerHistoriqueStatut(
        int $reservationId,
        ?string $ancienStatut,
        string $nouveauStatut,
        ?int $utilisateurId
    ): void {
        $db = Flight::db();

        $sql = "
        INSERT INTO historique_statuts_reservation (
            reservation_id,
            ancien_statut,
            nouveau_statut,
            utilisateur_id
        ) VALUES (
            :reservation_id,
            :ancien_statut,
            :nouveau_statut,
            :utilisateur_id
        )
    ";

        $db->runQuery($sql, [
            ':reservation_id' => $reservationId,
            ':ancien_statut' => $ancienStatut,
            ':nouveau_statut' => $nouveauStatut,
            ':utilisateur_id' => $utilisateurId
        ]);
    }

    public static function obtenirHistoriqueStatuts($reservationId): array
    {
        $db = Flight::db();

        $sql = "
        SELECT
            h.ancien_statut,
            h.nouveau_statut,
            h.date_changement,
            u.nom AS utilisateur
        FROM historique_statuts_reservation h
        LEFT JOIN utilisateurs u
            ON h.utilisateur_id = u.id
        WHERE h.reservation_id = :reservation_id
        ORDER BY h.date_changement ASC, h.id ASC
    ";

        return $db->fetchAll($sql, [
            ':reservation_id' => $reservationId
        ]);
    }
}
