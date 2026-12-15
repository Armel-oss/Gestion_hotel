<?php

use app\api\v1\ControllerV1;

Flight::group('/api/v1', function () {
    Flight::route('GET /chambres', [ControllerV1::class, 'lister']);
    Flight::route('GET /chambres/@id:[0-9]+', [ControllerV1::class, 'lire']);
});


