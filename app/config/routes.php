<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\ChambreController;
use app\controllers\ClientController;
use app\controllers\ReservationController;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$router->get('/', function () use ($app) {
		$app->render('welcome', ['message' => 'You are gonna do great things!']);
	});

	$router->get('/hello-world/@name', function ($name) {
		echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
	});

	$router->group('/api', function () use ($router) {
		$router->get('/users', [ApiExampleController::class, 'getUsers']);
		$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
		$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	});

	$router->get('/chambres', [ChambreController::class, 'liste']);
	$router->get('/clients', [ClientController::class, 'liste']);
	$router->get('/reservations', [ReservationController::class, 'liste']);
	$router->get('/chambres/@id', [ChambreController::class, 'detail']);

	$router->get('/clients/@id', [ClientController::class, 'detail']);

	$router->get('/reservations/@id', [ReservationController::class, 'detail']);


}, [SecurityHeadersMiddleware::class]);