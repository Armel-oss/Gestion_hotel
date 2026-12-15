<?php


namespace app\api\v1;

use app\api\Reponse;
use app\models\ReservationModel;
use Flight;
use flight\Engine;

class ControllerV1
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public static function lister(): void
    {
        $liste = ReservationModel::listeApi();
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        $reservation = ReservationModel::obtenirParId($id);
        if ($reservation === null) {
            Flight::json(['erreur' => 'Réservation introuvable'], 404);
            return;
        }
        Flight::json($reservation);
    }
    public static function creer(): void
    {
        $donnees = json_decode(Flight::request()->getBody(), true);
        if (!is_array($donnees)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
        $erreurs = ReservationModel::valider($donnees);
        // array key parce que c'est une tableau associatif
        if (!empty($erreurs)) {
            $champ = array_key_first($erreurs);

            Reponse::erreur($champ . ' : ' . $erreurs[$champ], 400);
            return;
        }

        try {
            $resultat = ReservationModel::ajouter($donnees);
            if ($resultat->rowCount() !== 1) {
                Reponse::erreur('Impossible de créer la réservation', 400);
                return;
            }

            $id = (int) Flight::db()->lastInsertId();

            Flight::response()->header('Location', "/api/v1/commandes/$id");
            Flight::json(ReservationModel::obtenirParId($id), 201);
        } catch (\Throwable $e) {
            Reponse::erreur('Impossible de créer la réservation', 400);
        }
    }

    public static function mettreAJour(int $id): void
    {
        $donnees = json_decode(Flight::request()->getBody(), true);
        if (!is_array($donnees)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        if (ReservationModel::obtenirParId($id) === null) {
            Reponse::erreur('Réservation introuvable', 404);
            return;
        }

        $erreurs = ReservationModel::valider($donnees, $id);

        if (!empty($erreurs)) {
            $champ = array_key_first($erreurs);

            Reponse::erreur($champ . ' : ' . $erreurs[$champ], 400);
            return;
        }

        try {
            $resultat = ReservationModel::modifier($id, $donnees);
            if ($resultat === false) {
                Reponse::erreur('Impossible de mettre à jour la réservation', 400);
                return;
            }
            Flight::json(ReservationModel::obtenirParId($id));
        } catch (\Throwable $e) {
            Reponse::erreur('Impossible de mettre à jour la réservation', 400);
        }
    }

    public static function supprimer(int $id): void
    {
        if (ReservationModel::obtenirParId($id) === null) {
            Reponse::erreur('Réservation introuvable', 404);
            return;
        }

        $resultat = ReservationModel::supprimer($id);
        if ($resultat->rowCount() !== 1) {
            Reponse::erreur('Impossible de supprimer la réservation', 400);
            return;
        }
        Flight::json(['message' => 'Réservation supprimée avec succès']);
    }

    
}
