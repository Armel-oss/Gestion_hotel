<?php

namespace app\controllers;

use app\middlewares\SecurityHeadersMiddleware;
use app\models\User;
use flight\Engine;
use app\models\AuditLogModel;
use app\utils\Mailer;

class AuthController
{
    private Engine $app;
    private User $users;
    private Mailer $mailer;



    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->users = new User($app->db());
        $this->mailer = new Mailer(
            $app->get('mail_config'), 
            $app->get('app_url')
        );
    }

    public function register(): void
    {
        $data = \Flight::request()->data->getData();

        $nomInput = $data['nom'] ?? '';
        $emailInput = $data['email'] ?? '';
        $passwordInput = $data['mot_de_passe'] ?? '';

        $nom = is_string($nomInput) ? trim($nomInput) : '';
        $email = is_string($emailInput)
            ? strtolower(trim($emailInput))
            : '';
        $motDePasse = is_string($passwordInput) ? $passwordInput : '';
        $errors = [];

        if ($nom === '') {
            $errors['nom'] = 'Veuillez saisir votre nom.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
        } elseif ($this->users->findByEmail($email) !== null) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if (strlen($motDePasse) < 8) {
            $errors['mot_de_passe'] =
                'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if ($errors !== []) {
            $this->app->render('auth/register', [
                'values' => ['nom' => $nom, 'email' => $email],
                'errors' => $errors,
            ]);
            return;
        }

        try {
            $this->users->createUser($nom, $email, $motDePasse);
        } catch (\Throwable $e) {
            error_log('Échec de la création du compte : ' . $e->getMessage());
            $this->app->render('auth/register', [
                'values' => ['nom' => $nom, 'email' => $email],
                'errors' => [
                    'general' => 'La création du compte a échoué. Veuillez réessayer.',
                ],
            ]);
            return;
        }

        $this->startSession();
        $_SESSION['flash_message'] = 'Votre compte a été créé. Vous pouvez vous connecter.';
        $this->app->redirect('/auth/connexion');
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

            AuditLogModel::enregistrer(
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
        if (!password_verify($motDePasse, $user['mot_de_passe_hash'])) {
                   // Mot de passe incorrect
            AuditLogModel::enregistrer(
                (int) $user['id'],
                'connexion_echouee',
                'utilisateur',
                (int) $user['id'],
                'Échec d’authentification'
            );

            $this->app->render('auth/login', [
                'email' => $email,
                'errors' => [
                    'mot_de_passe' => 'Mot de passe incorrect.',
                ],
            ]);
            return;
        }
        // Mot de passe incorrect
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
                unset($_SESSION['utilisateur']);
                $this->app->render('auth/login', [
                    'email' => $email,
                    'errors' => [
                        'general' => 'Le rôle de ce compte n’est pas reconnu. Contactez un administrateur.',
                    ],
                ]);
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
        $this->app->render('auth/register', [
            'values' => ['nom' => '', 'email' => ''],
            'errors' => [],
        ]);
    }
    public function showLogin(): void
    {
        $this->startSession();
        $message = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);

        $this->app->render('auth/login', [
            'email' => '',
            'errors' => [],
            'message' => $message,
        ]);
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
    public function showForgotPassword(): void
{
    $this->startSession();

    $_SESSION['forgot_password_csrf'] = bin2hex(random_bytes(32));

    $this->app->render('auth/forgot-password', [
        'csrfToken' => $_SESSION['forgot_password_csrf'],
        'message' => null,
        'error' => null,
    ]);
}

    public function sendResetLink(): void
    {
        $this->startSession();

        $data = \Flight::request()->data->getData();
        $csrfToken = $data['csrf_token'] ?? '';
        $sessionToken = $_SESSION['forgot_password_csrf'] ?? '';

        if (
            !is_string($csrfToken)
            || !is_string($sessionToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $csrfToken)
        ) {
            $this->app->render('auth/forgot-password', [
                'csrfToken' => bin2hex(random_bytes(32)),
                'message' => null,
                'error' => 'Le formulaire a expiré. Veuillez réessayer.',
            ]);
            return;
        }

        unset($_SESSION['forgot_password_csrf']);

        $emailInput = $data['email'] ?? '';
        $email = is_string($emailInput)
            ? strtolower(trim($emailInput))
            : '';

        $message =
            'Si un compte correspond à cette adresse, un lien sera envoyé.';

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $user = $this->users->findByEmail($email);

            if ($user !== null) {
                $token = bin2hex(random_bytes(32));
                $tokenHash = hash('sha256', $token);

                $this->users->createResetToken(
                    (int) $user['id'],
                    $tokenHash
                );

                try {
                    $this->mailer->sendResetLink($user['email'], $token);
                } catch (\Throwable $e) {
                    $this->users->deleteResetToken($tokenHash);

                    // Ne pas afficher les détails SMTP au visiteur.
                    error_log('Échec de l’envoi du lien de réinitialisation.');
                }
            }
        }

        $_SESSION['forgot_password_csrf'] = bin2hex(random_bytes(32));

        $this->app->render('auth/forgot-password', [
            'csrfToken' => $_SESSION['forgot_password_csrf'],
            'message' => $message,
            'error' => null,
        ]);
    }

    public function showResetPassword(): void
    {
        $this->startSession();

        $token = $_GET['token'] ?? '';
        $token = is_string($token) ? $token : '';

        if (
            !preg_match('/\A[a-f0-9]{64}\z/', $token)
            || !$this->users->isValidResetToken(hash('sha256', $token))
        ) {
            $this->renderResetPassword('', [
                'jeton' => 'Ce lien est invalide ou a expiré.',
            ]);
            return;
        }

        $this->renderResetPassword($token, []);
    }

    public function resetPassword(): void
    {
        $this->startSession();

        $data = \Flight::request()->data->getData();

        $tokenInput = $data['token'] ?? '';
        $token = is_string($tokenInput) ? $tokenInput : '';

        $csrfInput = $data['csrf_token'] ?? '';
        $sessionToken = $_SESSION['password_reset_csrf'] ?? '';

        if (
            !is_string($csrfInput)
            || !is_string($sessionToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $csrfInput)
        ) {
            $this->renderResetPassword($token, [
                'general' => 'Le formulaire a expiré. Veuillez réessayer.',
            ]);
            return;
        }

        $password = $data['nouveau_mot_de_passe'] ?? '';
        $confirmation = $data['confirmation_mot_de_passe'] ?? '';
        $errors = [];

        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            $errors['jeton'] = 'Ce lien est invalide ou a expiré.';
        }

        if (!is_string($password) || strlen($password) < 8) {
            $errors['nouveau_mot_de_passe'] =
                'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if (!is_string($confirmation) || $confirmation !== $password) {
            $errors['confirmation_mot_de_passe'] =
                'Les deux mots de passe ne correspondent pas.';
        }

        if ($errors !== []) {
            $this->renderResetPassword($token, $errors);
            return;
        }

        $success = $this->users->resetPasswordWithToken(
            hash('sha256', $token),
            $password
        );

        if (!$success) {
            $this->renderResetPassword('', [
                'jeton' => 'Ce lien est invalide ou a expiré.',
            ]);
            return;
        }

        unset($_SESSION['password_reset_csrf']);
        $_SESSION['flash_message'] = 'Votre mot de passe a été modifié.';
        $this->app->redirect('/auth/connexion');
    }

    private function renderResetPassword(string $token, array $errors): void
    {
        $_SESSION['password_reset_csrf'] = bin2hex(random_bytes(32));

        $this->app->render('auth/reset-password', [
            'token' => $token,
            'errors' => $errors,
            'csrfToken' => $_SESSION['password_reset_csrf'],
        ]);
    }
}
