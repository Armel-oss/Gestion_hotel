<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\ChambreController;
use app\controllers\ClientController;
use app\controllers\ReservationController;
use app\controllers\DashboardController;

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

	$router->get('/chambres/ajouter', [ChambreController::class, 'formulaireAjout']);
	$router->post('/chambres/ajouter', [ChambreController::class, 'enregistrer']);

	// Formulaire de modification
	$router->get('/chambres/@id/modifier', [ChambreController::class, 'formulaireModification']);
	$router->post('/chambres/@id/modifier', [ChambreController::class, 'modifier']);
	$router->post('/chambres/@id/supprimer', [ChambreController::class, 'supprimerLogiqueChambre']);


	$router->get('/chambres/@id', [ChambreController::class, 'detail']);


	$router->get('/clients', [ClientController::class, 'liste']);


	$router->get('/clients/ajouter', [ClientController::class, 'formulaireAjout']);
	$router->post('/clients/ajouter', [ClientController::class, 'enregistrer']);

	$router->get('/clients/@id:[0-9]+/modifier', [ClientController::class, 'formulaireModification']);
	$router->post('/clients/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
	$router->post('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'supprimerLogiqueClient']);


	$router->get('/clients/@id', [ClientController::class, 'detail']);


	$router->get('/reservations', [ReservationController::class, 'liste']);

	$router->get('/reservations/ajouter', [ReservationController::class, 'formulaireAjout']);
	$router->post('/reservations/ajouter', [ReservationController::class, 'enregistrer']);

	$router->get('/reservations/@id:[0-9]+/modifier', [ReservationController::class, 'formulaireModification']);
	$router->post('/reservations/@id:[0-9]+/modifier', [ReservationController::class, 'modifier']);
	$router->get('/reservations/@id', [ReservationController::class, 'detail']);
	$router->post('/reservations/@id:[0-9]+/supprimer', [ReservationController::class, 'supprimerLogiqueReservation']);

	$router->get('/dashboard', [DashboardController::class, 'index']);






}, [SecurityHeadersMiddleware::class]);