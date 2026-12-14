<?php
$emailValue = isset($email) && is_string($email) ? $email : '';
$errors = isset($errors) && is_array($errors) ? $errors : [];
$emailError = $errors['email'] ?? null;
$passwordError = $errors['mot_de_passe'] ?? null;
$generalError = $errors['general'] ?? null;
$message = isset($message) && is_string($message) ? $message : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="stylesheet" href="/css/auth.css">
    <script src="/js/auth-password.js" defer nonce="<?= htmlspecialchars((string) \Flight::get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>"></script>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <main class="auth-card">
        <h1>Connexion</h1>
        <p class="auth-subtitle">Connectez-vous à votre compte.</p>

        <?php if ($message): ?>
            <p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if ($generalError): ?>
            <p class="field-error" role="alert">
                <?= htmlspecialchars($generalError, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form id="login-form" class="auth-form"  action="/auth/connexion" method="post">
            <div class="form-field">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="admin@example.test"
                    placeholder="vous@exemple.com"
                    autocomplete="email"
                    aria-invalid="<?= $emailError ? 'true' : 'false' ?>"
                    <?php if ($emailError): ?>aria-describedby="email-error"<?php endif; ?>
                    required
                >
                <?php if ($emailError): ?>
                    <small class="field-error" id="email-error" role="alert">
                        <?= htmlspecialchars($emailError, ENT_QUOTES, 'UTF-8') ?>
                    </small>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="password-field">
                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        autocomplete="current-password"
                        data-password-input
                        value="12345678"
                        aria-invalid="<?= $passwordError ? 'true' : 'false' ?>"
                        <?php if ($passwordError): ?>aria-describedby="password-error"<?php endif; ?>
                        required
                    >
                    <button class="password-toggle" type="button" data-password-toggle="mot_de_passe" aria-label="Afficher le mot de passe" aria-pressed="false" title="Afficher le mot de passe">
                        <svg viewBox="0 0 24 24" aria-hidden="true" data-eye-open>
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg viewBox="0 0 24 24" aria-hidden="true" data-eye-closed hidden>
                            <path d="M3 3 21 21M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.8 10.8 0 0 0 4-.8"></path>
                        </svg>
                    </button>
                </div>
                <?php if ($passwordError): ?>
                    <small class="field-error" id="password-error" role="alert">
                        <?= htmlspecialchars($passwordError, ENT_QUOTES, 'UTF-8') ?>
                    </small>
                <?php endif; ?>
            </div>

            <button class="auth-submit" id="login-submit" type="submit">
                <span id="login-submit-label">Se connecter</span>
                <span class="loading-spinner" id="login-spinner" aria-hidden="true" hidden></span>
            </button>
            <span class="visually-hidden" id="login-status" aria-live="polite"></span>
        </form>

        <p class="auth-footer">Pas encore de compte ? <a href="/auth/inscription">Créer un compte</a></p>
        <p>
            <a href="/auth/mot-de-passe-oublie">Mot de passe oublié ?</a>
        </p>
    </main>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
