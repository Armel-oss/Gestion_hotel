<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\AuthController;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('/', function (Router $router) use ($app) {

$router->group('/auth', function (Router $router) {
    $router->get('/inscription', [AuthController::class, 'showRegister']);
    $router->post('/inscription', [AuthController::class, 'register']);

    $router->get('/connexion', [AuthController::class, 'showLogin']);
    $router->post('/connexion', [AuthController::class, 'login']);
	$router->post('/deconnexion', [AuthController::class, 'logout']);
	$router->get('/mot-de-passe', [AuthController::class, 'showChangePassword']);
	$router->post('/mot-de-passe', [AuthController::class, 'changePassword']);
});

// Profil commun à tous les rôles ; le contrôleur vérifie la session.
$router->get('/profil', [AuthController::class, 'showProfile']);


// Route pour les clients
$router->group('/client', function (Router $router) {
	$router->get('/dashboard', function () {

	});
});


// Route pour les admins


// Route pour les réceptionnistes

}, [SecurityHeadersMiddleware::class]);
