<?php

use app\api\v1\ControllerV1;
use app\api\v2\ControllerV2;
use app\api\DeprecationMiddleware;

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes', [ControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id:[0-9]+', [ControllerV1::class, 'lire']);
    Flight::route('POST /commandes', [ControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id:[0-9]+', [ControllerV1::class, 'mettreAJour']);
    Flight::route('DELETE /commandes/@id:[0-9]+', [ControllerV1::class, 'supprimer']);
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes', [ControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id:[0-9]+', [ControllerV2::class, 'lire']);
    Flight::route('POST /commandes', [ControllerV2::class, 'creer']);
    Flight::route('PUT /commandes/@id:[0-9]+', [ControllerV2::class, 'mettreAJour']);
    Flight::route('DELETE /commandes/@id:[0-9]+', [ControllerV2::class, 'supprimer']);
});

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes', [ControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id:[0-9]+', [ControllerV2::class, 'lire']);
    Flight::route('POST /commandes', [ControllerV2::class, 'creer']);
    Flight::route('PUT /commandes/@id:[0-9]+', [ControllerV2::class, 'mettreAJour']);
    Flight::route('DELETE /commandes/@id:[0-9]+', [ControllerV2::class, 'supprimer']);
});



