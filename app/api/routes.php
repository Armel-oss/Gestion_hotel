<?php

use app\api\v1\ControllerV1;

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes', [ControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id:[0-9]+', [ControllerV1::class, 'lire']);
    Flight::route('POST /commandes', [ControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id:[0-9]+', [ControllerV1::class, 'mettreAJour']);
    Flight::route('DELETE /commandes/@id:[0-9]+', [ControllerV1::class, 'supprimer']);
});


