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

$autoriserRoles = static function (array $roles) {
	return static function (array $params) use ($roles): bool {
		$utilisateur = $_SESSION['utilisateur'] ?? null;

		if (!is_array($utilisateur) || !isset($utilisateur['id'])) {
			\Flight::halt(401, 'Authentification requise');
			return false;
		}

		return in_array($utilisateur['role'] ?? null, $roles, true);
	};
};

$enregistrerRoutesListes = static function (Router $router): void {
	$router->get('/chambres', [ChambreController::class, 'liste']);
	$router->get('/clients', [ClientController::class, 'liste']);
	$router->get('/reservations', [ReservationController::class, 'liste']);
};

$enregistrerRoutesDetails = static function (Router $router): void {
	$router->get('/chambres/@id', [ChambreController::class, 'detail']);
	$router->get('/clients/@id', [ClientController::class, 'detail']);
	$router->get('/reservations/@id', [ReservationController::class, 'detail']);
};

$enregistrerRoutesClients = static function (Router $router): void {
	$router->get('/clients/ajouter', [ClientController::class, 'formulaireAjout']);
	$router->post('/clients/ajouter', [ClientController::class, 'enregistrer']);
	$router->get('/clients/@id:[0-9]+/modifier', [ClientController::class, 'formulaireModification']);
	$router->post('/clients/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
};

$enregistrerRoutesChambresAdmin = static function (Router $router): void {
	$router->get('/chambres/ajouter', [ChambreController::class, 'formulaireAjout']);
	$router->post('/chambres/ajouter', [ChambreController::class, 'enregistrer']);
	$router->get('/chambres/@id/modifier', [ChambreController::class, 'formulaireModification']);
	$router->post('/chambres/@id/modifier', [ChambreController::class, 'modifier']);
};

$enregistrerRoutesReservations = static function (Router $router): void {
	$router->get('/reservations/@id:[0-9]+/modifier', [ReservationController::class, 'formulaireModification']);
	$router->post('/reservations/@id:[0-9]+/modifier', [ReservationController::class, 'modifier']);
};

$enregistrerRoutesCreationReservation = static function (Router $router): void {
	$router->get('/reservations/ajouter', [ReservationController::class, 'formulaireAjout']);
	$router->post('/reservations/ajouter', [ReservationController::class, 'enregistrer']);
};

$enregistrerRoutesSuppressionAdmin = static function (Router $router): void {
	$router->post('/chambres/@id/supprimer', [ChambreController::class, 'supprimerLogiqueChambre']);
	$router->post('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'supprimerLogiqueClient']);
	$router->post('/reservations/@id:[0-9]+/supprimer', [ReservationController::class, 'supprimerLogiqueReservation']);
};

$router->group('/', function (Router $router) use (
	$app,
	$autoriserRoles,
	$enregistrerRoutesListes,
	$enregistrerRoutesDetails,
	$enregistrerRoutesClients,
	$enregistrerRoutesChambresAdmin,
	$enregistrerRoutesReservations,
	$enregistrerRoutesCreationReservation,
	$enregistrerRoutesSuppressionAdmin
) {
	$router->get('/', function () use ($app) {
		$app->render('welcome', ['message' => 'Bienvenue dans l’application de gestion de l’hôtel.']);
	});

	$router->get('/hello-world/@name', function ($name) {
		echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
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

	// Anciennes URL métier conservées et protégées par rôle.
	$router->group('', function (Router $router) use (
		$enregistrerRoutesListes,
		$enregistrerRoutesClients,
		$enregistrerRoutesReservations
	) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
		$enregistrerRoutesListes($router);
		$enregistrerRoutesClients($router);
		$enregistrerRoutesReservations($router);
	}, [$autoriserRoles(['admin', 'receptionniste'])]);

	$router->group('', function (Router $router) use ($enregistrerRoutesChambresAdmin, $enregistrerRoutesSuppressionAdmin) {
		$enregistrerRoutesChambresAdmin($router);
		$enregistrerRoutesSuppressionAdmin($router);
	}, [$autoriserRoles(['admin'])]);

	$router->group('', function (Router $router) use ($enregistrerRoutesCreationReservation) {
		$enregistrerRoutesCreationReservation($router);
	}, [$autoriserRoles(['receptionniste'])]);

	$router->group('', function (Router $router) use ($enregistrerRoutesDetails) {
		$enregistrerRoutesDetails($router);
	}, [$autoriserRoles(['admin', 'receptionniste'])]);

	$router->group('/api', function (Router $router) {
		$router->get('/users', [ApiExampleController::class, 'getUsers']);
		$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
		$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	}, [$autoriserRoles(['admin'])]);

	$router->group('/admin', function (Router $router) use (
		$enregistrerRoutesListes,
		$enregistrerRoutesClients,
		$enregistrerRoutesChambresAdmin,
		$enregistrerRoutesReservations,
		$enregistrerRoutesSuppressionAdmin,
		$enregistrerRoutesDetails
	) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
		$enregistrerRoutesListes($router);
		$enregistrerRoutesClients($router);
		$enregistrerRoutesChambresAdmin($router);
		$enregistrerRoutesReservations($router);
		$enregistrerRoutesSuppressionAdmin($router);
		$enregistrerRoutesDetails($router);
	}, [$autoriserRoles(['admin'])]);

	$router->group('/receptionniste', function (Router $router) use (
		$enregistrerRoutesListes,
		$enregistrerRoutesClients,
		$enregistrerRoutesCreationReservation,
		$enregistrerRoutesReservations,
		$enregistrerRoutesDetails
	) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
		$enregistrerRoutesListes($router);
		$enregistrerRoutesClients($router);
		$enregistrerRoutesCreationReservation($router);
		$enregistrerRoutesReservations($router);
		$enregistrerRoutesDetails($router);
	}, [$autoriserRoles(['receptionniste'])]);

	$router->get('/client', function () {
		$utilisateur = $_SESSION['utilisateur'] ?? null;
		$destinations = [
			'admin' => '/admin/dashboard',
			'receptionniste' => '/receptionniste/dashboard',
			'client' => '/client/dashboard',
		];
		$destination = is_array($utilisateur)
			? ($destinations[$utilisateur['role'] ?? ''] ?? '/auth/connexion')
			: '/auth/connexion';
		\Flight::redirect($destination);
	});

	$router->group('/client', function (Router $router) use ($app) {
		$router->get('/dashboard', function () use ($app) {
			$app->render('client/dashboard');
		});
		$router->get('/reservations', [ReservationController::class, 'listeClient']);
		$router->get('/reservations/ajouter', [ReservationController::class, 'formulaireAjoutClient']);
		$router->post('/reservations/ajouter', [ReservationController::class, 'enregistrerClient']);
		$router->get('/reservations/@id:[0-9]+', [ReservationController::class, 'detailClient']);
		$router->get('/profil', [AuthController::class, 'showProfile']);
	}, [$autoriserRoles(['client'])]);
}, [SecurityHeadersMiddleware::class]);
