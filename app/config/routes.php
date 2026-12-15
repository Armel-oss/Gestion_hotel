<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\ChambreController;
use app\controllers\ClientController;
use app\controllers\DashboardController;
use app\controllers\ReservationController;
use app\controllers\AuditController;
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

$router->group('/', function (Router $router) use ($app, $autoriserRoles) {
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
		$router->get('/change-profil', [AuthController::class, 'showChangeProfile']);
		$router->post('/change-profil', [AuthController::class, 'updateProfile']);
		$router->get('/mot-de-passe-oublie',[AuthController::class, 'showForgotPassword']);
		$router->post('/mot-de-passe-oublie',[AuthController::class, 'sendResetLink']);
		$router->get('/reinitialiser-mot-de-passe',[AuthController::class, 'showResetPassword']);
		$router->post('/reinitialiser-mot-de-passe',[AuthController::class, 'resetPassword']);

	});

	$router->get('/profil', [AuthController::class, 'showProfile']);

	// Toutes les routes concernant les chambres sont regroupées ici.
	$router->group('/chambres', function (Router $router) use ($autoriserRoles) {
		$router->group('', function (Router $router) {
			$router->get('/ajouter', [ChambreController::class, 'formulaireAjout']);
			$router->post('/ajouter', [ChambreController::class, 'enregistrer']);
		}, [$autoriserRoles(['admin'])]);

		$router->group('', function (Router $router) {
			$router->get('', [ChambreController::class, 'liste']);
		}, [$autoriserRoles(['admin', 'receptionniste'])]);

		$router->group('', function (Router $router) {
			$router->get('/@id/modifier', [ChambreController::class, 'formulaireModification']);
			$router->post('/@id/modifier', [ChambreController::class, 'modifier']);
			$router->post('/@id/supprimer', [ChambreController::class, 'supprimerLogiqueChambre']);
			$router->post('/@id/supprimer-definitivement',[ChambreController::class, 'supprimerDefinitivementChambre']);
			$router->get('/supprimees',[ChambreController::class, 'listeChambresSupprimees']);
			$router->post('/@id:[0-9]+/restaurer', [ChambreController::class, 'restaurerChambre']);
			$router->get('/journal', [AuditController::class, 'index']);
		}, [$autoriserRoles(['admin'])]);

		$router->group('', function (Router $router) {
			$router->get('/@id', [ChambreController::class, 'detail']);
		}, [$autoriserRoles(['admin', 'receptionniste'])]);
	});

	// Toutes les routes concernant les clients sont regroupées ici.
	$router->group('/clients', function (Router $router) use ($autoriserRoles) {
		$router->group('', function (Router $router) {
			$router->get('', [ClientController::class, 'liste']);
			$router->get('/ajouter', [ClientController::class, 'formulaireAjout']);
			$router->post('/ajouter', [ClientController::class, 'enregistrer']);
			$router->get('/@id:[0-9]+/modifier', [ClientController::class, 'formulaireModification']);
			$router->post('/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
			$router->get('/@id', [ClientController::class, 'detail']);
		}, [$autoriserRoles(['admin', 'receptionniste'])]);

		$router->group('', function (Router $router) {
			$router->post('/@id:[0-9]+/supprimer', [ClientController::class, 'supprimerLogiqueClient']);
		}, [$autoriserRoles(['admin'])]);
	});

	// Toutes les routes concernant les réservations sont regroupées ici.
	$router->group('/reservations', function (Router $router) use ($autoriserRoles) {
		$router->group('', function (Router $router) {
			$router->get('', [ReservationController::class, 'liste']);
			$router->get('/@id:[0-9]+/modifier', [ReservationController::class, 'formulaireModification']);
			$router->post('/@id:[0-9]+/modifier', [ReservationController::class, 'modifier']);
		}, [$autoriserRoles(['admin', 'receptionniste'])]);

		$router->group('', function (Router $router) {
			$router->get('/ajouter', [ReservationController::class, 'formulaireAjout']);
			$router->post('/ajouter', [ReservationController::class, 'enregistrer']);
		}, [$autoriserRoles(['receptionniste'])]);

		$router->group('', function (Router $router) {
			$router->get('/@id', [ReservationController::class, 'detail']);
		}, [$autoriserRoles(['admin', 'receptionniste'])]);

		$router->group('', function (Router $router) {
			$router->post('/@id:[0-9]+/supprimer', [ReservationController::class, 'supprimerLogiqueReservation']);
		}, [$autoriserRoles(['admin'])]);
	});

	$router->group('', function (Router $router) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
	}, [$autoriserRoles(['admin', 'receptionniste'])]);

	$router->group('/admin', function (Router $router) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
		$router->get('/journal', [AuditController::class, 'index']);
	}, [$autoriserRoles(['admin'])]);

	$router->group('/receptionniste', function (Router $router) {
		$router->get('/dashboard', [DashboardController::class, 'index']);
	}, [$autoriserRoles(['receptionniste'])]);

	$router->group('/api', function (Router $router) {
		$router->get('/users', [ApiExampleController::class, 'getUsers']);
		$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
		$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	}, [$autoriserRoles(['admin'])]);

	// L’ancienne destination de connexion dirige chaque compte vers son espace.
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

	// L’espace client regroupe son tableau de bord, son profil et ses réservations.
	$router->group('/client', function (Router $router) use ($app) {
		$router->get('/dashboard', function () use ($app) {
			$app->render('client/dashboard');
		});

		$router->get('/profil', [AuthController::class, 'showProfile']);

		$router->group('/reservations', function (Router $router) {
			$router->get('', [ReservationController::class, 'listeClient']);
			$router->get('/ajouter', [ReservationController::class, 'formulaireAjoutClient']);
			$router->post('/ajouter', [ReservationController::class, 'enregistrerClient']);
			$router->get('/@id:[0-9]+', [ReservationController::class, 'detailClient']);
		});
	}, [$autoriserRoles(['client'])]);
}, [SecurityHeadersMiddleware::class]);
