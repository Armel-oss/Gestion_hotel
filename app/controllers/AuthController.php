<?php

namespace app\controllers;

use app\middlewares\SecurityHeadersMiddleware;
use app\models\User;
use flight\Engine;

class AuthController
{
    private Engine $app;
    private User $users;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->users = new User($app->db());
    }

    public function register(): void
    {
        $data = \Flight::request()->data->getData();

        $nom = $data['nom'] ?? null;
        $email = $data['email'] ?? null;
        $motDePasse = $data['mot_de_passe'] ?? null;

        if (
            !is_string($nom) ||
            !is_string($email) ||
            !is_string($motDePasse)
        ) {
            $this->app->json(['erreur' => 'Données invalides.'], 400);
            return;
        }

        $nom = trim($nom);
        $email = strtolower(trim($email));

        if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->app->json(
                ['erreur' => 'Le nom ou l’adresse e-mail est invalide.'],
                400
            );
            return;
        }

        if (strlen($motDePasse) < 8) {
            $this->app->json(
                ['erreur' => 'Le mot de passe doit contenir au moins 8 caractères.'],
                400
            );
            return;
        }

        if ($this->users->findByEmail($email) !== null) {
            $this->app->json(
                ['erreur' => 'Cette adresse e-mail est déjà utilisée.'],
                409
            );
            return;
        }

        $userId = $this->users->createUser($nom, $email, $motDePasse);

        $this->app->json([
            'message' => 'Compte créé.',
            'utilisateur_id' => $userId,
        ], 201);
    }

    public function login(): void
    {
        $data = \Flight::request()->data->getData();
        $email = $data['email'] ?? null;
        $motDePasse = $data['mot_de_passe'] ?? null;

        if (!is_string($email) || !is_string($motDePasse)) {
            $this->app->json(['erreur' => 'Identifiants invalides.'], 400);
            return;
        }
        $email = strtolower(trim($email));
        $user = $this->users->findByEmail($email);

        // Même message pour un e-mail inconnu ou un mot de passe incorrect.
        if (
            $user === null ||
            !password_verify($motDePasse, $user['mot_de_passe_hash'])
        ) {
            $this->app->json(['erreur' => 'Identifiants invalides.'], 401);
            return;
        }
        $this->startSession();
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id' => (int) $user['id'],
            'nom' => $user['nom'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        switch ($user['role']) {
            case 'admin':

            case 'receptionniste':

            case 'client':
                $destination = '/client';
                break;
            default:
                $this->app->json(['erreur' => 'Rôle utilisateur inconnu.'], 500);
                return;
        }
        $this->app->redirect($destination);
    }

    private function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS'])
                    && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }
    public function showRegister(): void
    {
        $this->app->render('auth/register');
    }
    public function showLogin(): void
    {
        $this->app->render('auth/login');
    }
    public function logout(): void
    {
        $this->startSession();
        session_unset();
        session_destroy();
        $this->app->redirect('/auth/connexion');
    }

    public function showProfile():void {
        $this->startSession();
        $sessionUser = $_SESSION['utilisateur'] ?? null;

        if(!is_array($sessionUser) || !isset($sessionUser['id'])) {
            $this->app->redirect('/auth/connexion');
            return;
        }
        
        $user = $this->users->findById((int)$sessionUser['id']);
        if($user === null) {
            $this->app->redirect('/auth/connexion');
            return;
        }
        $this->app->render('auth/profile', ['user' => $user]);
    }
}