<?php

namespace app\controllers;

use app\middlewares\SecurityHeadersMiddleware;
use app\models\User;
use flight\Engine;
use app\models\AuditLogModel;
class AuthController
{
    private Engine $app;
    private User $users;

    private AuditLogModel $auditLog;


    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->users = new User($app->db());
        $this->auditLog = new AuditLogModel($app->db());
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
        $emailInput = $data['email'] ?? '';
        $passwordInput = $data['mot_de_passe'] ?? '';

        $email = is_string($emailInput)
            ? strtolower(trim($emailInput))
            : '';
        $motDePasse = is_string($passwordInput) ? $passwordInput : '';
        $errors = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
        }

        if ($motDePasse === '') {
            $errors['mot_de_passe'] = 'Veuillez saisir votre mot de passe.';
        }

        if ($errors !== []) {
            $this->app->render('auth/login', [
                'email' => $email,
                'errors' => $errors,
            ]);
            return;
        }

        $user = $this->users->findByEmail($email);

        // Adresse e-mail inconnue
        if ($user === null) {

            $this->auditLog->enregistrer(
                null,
                'connexion_echouee',
                'utilisateur',
                null,
                'Adresse e-mail inconnue'
            );

            $this->app->render('auth/login', [
                'email' => $email,
                'errors' => [
                    'email' => 'Aucun compte ne correspond à cette adresse e-mail.',
                ],
            ]);
            return;
        }
        // Mot de passe incorrect
        if (!password_verify($motDePasse, $user['mot_de_passe_hash'])) {
            $this->auditLog->enregistrer(
                (int) $user['id'],
                'connexion_echouee',
                'utilisateur',
                (int) $user['id'],
                'Mot de passe incorrect'
            );

            $this->app->render('auth/login', [
                'email' => $email,
                'errors' => [
                    'mot_de_passe' => 'Mot de passe incorrect.',
                ],
            ]);
            return;
        }
        if (!password_verify($motDePasse, $user['mot_de_passe_hash'])) {

            $this->auditLog->enregistrer(
                (int) $user['id'],
                'connexion_echouee',
                'utilisateur',
                (int) $user['id'],
                'Mot de passe incorrect'
            );

            $this->app->render('auth/login', [
                'email' => $email,
                'errors' => [
                    'mot_de_passe' => 'Mot de passe incorrect.',
                ],
            ]);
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
        $this->startSession();
        $this->app->render('auth/register');
    }
    public function showLogin(): void
    {
        $this->startSession();
        $this->app->render('auth/login');
    }
    public function logout(): void
    {
        $this->startSession();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        $this->app->redirect('/auth/connexion');
    }

    public function showProfile(): void
    {
        $this->startSession();
        $sessionUser = $_SESSION['utilisateur'] ?? null;

        if (!is_array($sessionUser) || !isset($sessionUser['id'])) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        $user = $this->users->findById((int) $sessionUser['id']);
        if ($user === null) {
            $this->app->redirect('/auth/connexion');
            return;
        }
        $message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);
        $this->app->render('auth/profile', [
            'user' => $user,
            'message' => $message,
        ]);
    }

    public function showChangeProfile(): void
    {
        $this->startSession();
        $sessionUser = $_SESSION['utilisateur'] ?? null;

        if (!is_array($sessionUser) || !isset($sessionUser['id'])) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        $user = $this->users->findById((int) $sessionUser['id']);
        if ($user === null) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        $this->rendreFormulaireProfil([
            'nom' => $user['nom'],
            'email' => $user['email'],
        ], []);
    }

    public function updateProfile(): void
    {
        $this->startSession();
        $sessionUser = $_SESSION['utilisateur'] ?? null;

        if (!is_array($sessionUser) || !isset($sessionUser['id'])) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        $userId = (int) $sessionUser['id'];
        $user = $this->users->findById($userId);
        if ($user === null) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        $data = \Flight::request()->data->getData();
        $nomInput = $data['nom'] ?? '';
        $emailInput = $data['email'] ?? '';
        $submittedToken = $data['csrf_token'] ?? '';
        $nom = is_string($nomInput) ? trim($nomInput) : '';
        $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';
        $errors = [];

        $sessionToken = $_SESSION['profile_csrf_token'] ?? '';
        if (
            !is_string($submittedToken)
            || !is_string($sessionToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $submittedToken)
        ) {
            $errors['general'] = 'Le formulaire a expiré. Veuillez réessayer.';
        }

        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
        } else {
            $existingUser = $this->users->findByEmail($email);
            if ($existingUser !== null && (int) $existingUser['id'] !== $userId) {
                $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }

        if ($errors !== []) {
            $this->rendreFormulaireProfil([
                'nom' => $nom,
                'email' => $email,
            ], $errors);
            return;
        }

        try {
            $this->users->updateProfil($userId, $nom, $email);
        } catch (\Throwable $e) {
            $this->rendreFormulaireProfil([
                'nom' => $nom,
                'email' => $email,
            ], [
                'general' => 'La mise à jour du profil a échoué. Vérifiez que cette adresse e-mail est disponible.',
            ]);
            return;
        }

        $_SESSION['utilisateur']['nom'] = $nom;
        $_SESSION['utilisateur']['email'] = $email;
        unset($_SESSION['profile_csrf_token']);
        $_SESSION['flash_message'] = 'Votre profil a été modifié.';
        $this->app->redirect('/profil');
    }

    private function rendreFormulaireProfil(array $values, array $errors): void
    {
        $_SESSION['profile_csrf_token'] = bin2hex(random_bytes(32));
        $this->app->render('auth/change-profil', [
            'values' => $values,
            'errors' => $errors,
            'csrfToken' => $_SESSION['profile_csrf_token'],
        ]);
    }

    public function showChangePassword(): void
    {
        $this->startSession();
        $sessionUser = $_SESSION['utilisateur'] ?? null;

        if (!is_array($sessionUser) || !isset($sessionUser['id'])) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $this->app->render('auth/change-password', [
            'errors' => [],
            'csrfToken' => $_SESSION['csrf_token'],
        ]);
    }

    public function changePassword(): void
    {
        $this->startSession();
        $sessionUser = $_SESSION['utilisateur'] ?? null;

        if (!is_array($sessionUser) || !isset($sessionUser['id'])) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        $data = \Flight::request()->data->getData();
        $ancienMotDePasse = $data['ancien_mot_de_passe'] ?? '';
        $nouveauMotDePasse = $data['nouveau_mot_de_passe'] ?? '';
        $confirmation = $data['confirmation_mot_de_passe'] ?? '';
        $errors = [];

        if (!is_string($ancienMotDePasse) || $ancienMotDePasse === '') {
            $errors['ancien_mot_de_passe'] = 'Veuillez saisir votre ancien mot de passe.';
        }

        if (!is_string($nouveauMotDePasse) || strlen($nouveauMotDePasse) < 8) {
            $errors['nouveau_mot_de_passe'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }

        if (!is_string($confirmation) || $confirmation !== $nouveauMotDePasse) {
            $errors['confirmation_mot_de_passe'] = 'Les deux mots de passe ne correspondent pas.';
        }

        $user = $this->users->findById((int) $sessionUser['id']);
        if ($user === null) {
            $this->app->redirect('/auth/connexion');
            return;
        }

        if (
            is_string($ancienMotDePasse) && $ancienMotDePasse !== ''
            && !password_verify($ancienMotDePasse, $user['mot_de_passe_hash'])
        ) {
            $errors['ancien_mot_de_passe'] = 'L’ancien mot de passe est incorrect.';
        }

        if ($errors !== []) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $this->app->render('auth/change-password', [
                'errors' => $errors,
            ]);
            return;
        }

        $this->users->updatePassword((int) $sessionUser['id'], $nouveauMotDePasse);
        unset($_SESSION['csrf_token']);
        $_SESSION['flash_message'] = 'Votre mot de passe a été modifié.';
        $this->app->redirect('/profil');
    }
}
