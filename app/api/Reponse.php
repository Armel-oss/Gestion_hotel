<?php

namespace app\api;

use Flight;

final class Reponse
{
    public static function ok($donnees, int $statut = 200): void
    {
        Flight::json($donnees, $statut);
    }

    public static function succes($donnees, int $statut = 200): void
    {
        Flight::json($donnees, $statut);
    }

    public static function erreur(string $message, int $statut): void
    {
        Flight::json(['erreur' => $message], $statut);
    }
}
