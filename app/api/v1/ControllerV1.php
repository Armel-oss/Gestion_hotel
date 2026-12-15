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

        $erreur = self::validerDonnees($donnees);
        if ($erreur !== null) {
            Reponse::erreur($erreur, 400);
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

        $erreur = self::validerDonnees($donnees, $id);
        if ($erreur !== null) {
            Reponse::erreur($erreur, 400);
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

    private static function validerDonnees(array $donnees, ?int $reservationId = null): ?string
    {
        foreach (['client_id', 'chambre_id'] as $champ) {
            if (!isset($donnees[$champ]) || filter_var($donnees[$champ], FILTER_VALIDATE_INT) === false || (int) $donnees[$champ] < 1) {
                return "Le champ $champ doit être un identifiant valide.";
            }
            $donnees[$champ] = (int) $donnees[$champ];
        }

        foreach (['date_arrivee', 'date_depart'] as $champ) {
            if (!isset($donnees[$champ]) || !is_string($donnees[$champ])) {
                return "Le champ $champ est obligatoire.";
            }
        }

        $arrivee = \DateTime::createFromFormat('!Y-m-d', $donnees['date_arrivee']);
        $depart = \DateTime::createFromFormat('!Y-m-d', $donnees['date_depart']);
        if (
            $arrivee === false || $depart === false
            || $arrivee->format('Y-m-d') !== $donnees['date_arrivee']
            || $depart->format('Y-m-d') !== $donnees['date_depart']
            || $depart <= $arrivee
        ) {
            return 'Les dates de la réservation sont invalides.';
        }

        if (!isset($donnees['statut']) || !in_array($donnees['statut'], ['confirmee', 'annulee', 'terminee'], true)) {
            return 'Le statut de la réservation est invalide.';
        }

        $clientExiste = false;
        foreach (ReservationModel::obtenirClients() as $client) {
            if ((int) $client['id'] === (int) $donnees['client_id']) {
                $clientExiste = true;
                break;
            }
        }
        if (!$clientExiste) {
            return 'Le client indiqué est introuvable.';
        }

        $chambre = null;
        foreach (ReservationModel::obtenirChambres() as $chambreDisponible) {
            if ((int) $chambreDisponible['id'] === (int) $donnees['chambre_id']) {
                $chambre = $chambreDisponible;
                break;
            }
        }
        if ($chambre === null || $chambre['statut'] === 'maintenance') {
            return 'La chambre indiquée est introuvable ou indisponible.';
        }

        if (
            $donnees['statut'] === 'confirmee'
            && !ReservationModel::chambreDisponible(
                (int) $donnees['chambre_id'],
                $donnees['date_arrivee'],
                $donnees['date_depart'],
                $reservationId
            )
        ) {
            return 'La chambre est déjà réservée pendant cette période.';
        }

        return null;
    }

}
