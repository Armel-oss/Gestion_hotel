<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\ChambreController;
use app\controllers\ClientController;
use app\controllers\DashboardController;
use app\controllers\ReservationController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$enregistrerRoutesGestion = static function (Router $router, bool $autoriserSuppression): void {
	$router->get('/chambres', [ChambreController::class, 'liste']);
	$router->get('/chambres/ajouter', [ChambreController::class, 'formulaireAjout']);
	$router->post('/chambres/ajouter', [ChambreController::class, 'enregistrer']);
	$router->get('/chambres/@id/modifier', [ChambreController::class, 'formulaireModification']);
	$router->post('/chambres/@id/modifier', [ChambreController::class, 'modifier']);
	$router->get('/chambres/@id', [ChambreController::class, 'detail']);

	$router->get('/clients', [ClientController::class, 'liste']);
	$router->get('/clients/ajouter', [ClientController::class, 'formulaireAjout']);
	$router->post('/clients/ajouter', [ClientController::class, 'enregistrer']);
	$router->get('/clients/@id:[0-9]+/modifier', [ClientController::class, 'formulaireModification']);
	$router->post('/clients/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
	$router->get('/clients/@id', [ClientController::class, 'detail']);

	$router->get('/reservations', [ReservationController::class, 'liste']);
	$router->get('/reservations/ajouter', [ReservationController::class, 'formulaireAjout']);
	$router->post('/reservations/ajouter', [ReservationController::class, 'enregistrer']);
	$router->get('/reservations/@id:[0-9]+/modifier', [ReservationController::class, 'formulaireModification']);
	$router->post('/reservations/@id:[0-9]+/modifier', [ReservationController::class, 'modifier']);
	$router->get('/reservations/@id', [ReservationController::class, 'detail']);

	if ($autoriserSuppression) {
		$router->post('/chambres/@id/supprimer', [ChambreController::class, 'supprimerLogiqueChambre']);
		$router->post('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'supprimerLogiqueClient']);
		$router->post('/reservations/@id:[0-9]+/supprimer', [ReservationController::class, 'supprimerLogiqueReservation']);
	}
};

$router->group('/', function (Router $router) use ($app, $enregistrerRoutesGestion) {
	$router->get('/', function () use ($app) {
		$app->render('welcome', ['message' => 'Bienvenue dans l’application de gestion de l’hôtel.']);
	});

	$router->get('/hello-world/@name', function ($name) {
		echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
	});

	$router->group('/api', function (Router $router) {
		$router->get('/users', [ApiExampleController::class, 'getUsers']);
		$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
		$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	});

	$router->group('/auth', function (Router $router) {
		$router->get('/inscription', [AuthController::class, 'showRegister']);
		$router->post('/inscription', [AuthController::class, 'register']);
		$router->get('/connexion', [AuthController::class, 'showLogin']);
		$router->post('/connexion', [AuthController::class, 'login']);
		$router->post('/deconnexion', [AuthController::class, 'logout']);
		$router->get('/mot-de-passe', [AuthController::class, 'showChangePassword']);
		$router->post('/mot-de-passe', [AuthController::class, 'changePassword']);
	});

	$router->get('/profil', [AuthController::class, 'showProfile']);
	$router->get('/dashboard', [DashboardController::class, 'index']);

	// Routes communes conservées pour les liens déjà utilisés par les vues métier.
	$enregistrerRoutesGestion($router, true);

	$router->group('/admin', function (Router $router) use ($enregistrerRoutesGestion) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
		$enregistrerRoutesGestion($router, true);
	});

	$router->group('/receptionniste', function (Router $router) use ($enregistrerRoutesGestion) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
		$enregistrerRoutesGestion($router, false);
	});

	// L’ancienne destination de connexion reste disponible.
	$router->get('/client', [DashboardController::class, 'index']);
	$router->group('/client', function (Router $router) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
	});
}, [SecurityHeadersMiddleware::class]);
