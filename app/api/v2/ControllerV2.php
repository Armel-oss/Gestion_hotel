<?php
// app/api/v2/ControllerV2.php
namespace app\api\v2;

use app\models\ReservationModel;
use app\api\v2\ReservationPresenterV2;
use Flight;

class ControllerV2
{
    private const STATUTS = ['confirmee', 'annulee', 'terminee'];

    // Format d'erreur v2 (changement n°6)
    private static function erreur(string $code, string $message, int $http, array $champs = []): void
    {
        $erreur = ['code' => $code, 'message' => $message];
        if (!empty($champs)) {
            $erreur['champs'] = $champs;
        }
        Flight::json(['erreur' => $erreur], $http);
    }

    private static function corps(): ?array
    {
        $donnees = json_decode(Flight::request()->getBody(), true);
        return is_array($donnees) ? $donnees : null;
    }

    public static function lister(): void
    {
        $query  = Flight::request()->query;
        $page   = max(1, (int) ($query['page'] ?? 1));
        $limite = max(1, min(100, (int) ($query['limite'] ?? 10)));
        $statut = $query['statut'] ?? null;

        if ($statut !== null && !in_array($statut, self::STATUTS, true)) {
            self::erreur('VALIDATION', 'Paramètre invalide', 400, [
                'statut' => 'Valeurs : ' . implode(', ', self::STATUTS),
            ]);
            return;
        }

        $lignes = ReservationModel::listeApi($statut, $limite, ($page - 1) * $limite, true);
        $total  = ReservationModel::compter($statut);

        Flight::json([
            'data' => array_map([ReservationPresenterV2::class, 'presenter'], $lignes),
            'meta' => ['page' => $page, 'limite' => $limite, 'total' => $total],
        ]);
    }

    public static function lire(int $id): void
    {
        $reservation = ReservationModel::obtenirParId($id);
        if ($reservation === null) {
            self::erreur('INTROUVABLE', 'Réservation introuvable', 404);
            return;
        }
        Flight::json(['data' => ReservationPresenterV2::presenter($reservation)]);
    }

    public static function creer(): void
    {
        $donnees = self::corps();
        if ($donnees === null) {
            self::erreur('JSON_INVALIDE', 'Corps JSON invalide', 400);
            return;
        }

        $erreurs = ReservationModel::valider($donnees);
        if (!empty($erreurs)) {
            self::erreur('VALIDATION', 'Données invalides', 400, $erreurs);
            return;
        }

        try {
            $resultat = ReservationModel::ajouter($donnees);
            if ($resultat->rowCount() !== 1) {
                self::erreur('ECHEC', 'Impossible de créer la réservation', 400);
                return;
            }

            $id = (int) Flight::db()->lastInsertId();
            Flight::response()->header('Location', "/api/v2/commandes/$id");
            Flight::json(
                ['data' => ReservationPresenterV2::presenter(ReservationModel::obtenirParId($id))],
                201
            );
        } catch (\Throwable $e) {
            self::erreur('ECHEC', 'Impossible de créer la réservation', 400);
        }
    }

    public static function mettreAJour(int $id): void
    {
        $donnees = self::corps();
        if ($donnees === null) {
            self::erreur('JSON_INVALIDE', 'Corps JSON invalide', 400);
            return;
        }

        if (ReservationModel::obtenirParId($id) === null) {
            self::erreur('INTROUVABLE', 'Réservation introuvable', 404);
            return;
        }

        $erreurs = ReservationModel::valider($donnees, $id);
        if (!empty($erreurs)) {
            self::erreur('VALIDATION', 'Données invalides', 400, $erreurs);
            return;
        }

        try {
            if (ReservationModel::modifier($id, $donnees) === false) {
                self::erreur('ECHEC', 'Impossible de mettre à jour la réservation', 400);
                return;
            }
            Flight::json(['data' => ReservationPresenterV2::presenter(ReservationModel::obtenirParId($id))]);
        } catch (\Throwable $e) {
            self::erreur('ECHEC', 'Impossible de mettre à jour la réservation', 400);
        }
    }

    public static function supprimer(int $id): void
    {
        if (ReservationModel::obtenirParId($id) === null) {
            self::erreur('INTROUVABLE', 'Réservation introuvable', 404);
            return;
        }

        $resultat = ReservationModel::supprimer($id);
        if ($resultat->rowCount() !== 1) {
            self::erreur('ECHEC', 'Impossible de supprimer la réservation', 400);
            return;
        }
        Flight::json(['data' => ['message' => 'Réservation supprimée avec succès']]);
    }
}