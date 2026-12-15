<?php
$values = isset($values) && is_array($values) ? $values : [];
$errors = isset($errors) && is_array($errors) ? $errors : [];
$nomValue = isset($values['nom']) && is_string($values['nom']) ? $values['nom'] : '';
$emailValue = isset($values['email']) && is_string($values['email']) ? $values['email'] : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <link rel="stylesheet" href="/css/auth.css">
    <script src="/js/auth-password.js" defer nonce="<?= htmlspecialchars((string) \Flight::get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>"></script>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <main class="auth-card">
        <h1>Créer un compte</h1>
        <p class="auth-subtitle">Rejoignez notre espace hôtelier.</p>

        <?php if (isset($errors['general'])): ?>
            <p class="field-error" role="alert">
                <?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="auth-form" action="/auth/inscription" method="post">
            <div class="form-field">
                <label for="nom">Nom</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= htmlspecialchars($nomValue, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Votre nom"
                    autocomplete="name"
                    aria-invalid="<?= isset($errors['nom']) ? 'true' : 'false' ?>"
                    <?php if (isset($errors['nom'])): ?>aria-describedby="nom-error"<?php endif; ?>
                    required
                >
                <?php if (isset($errors['nom'])): ?>
                    <small class="field-error" id="nom-error" role="alert">
                        <?= htmlspecialchars($errors['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </small>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($emailValue, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="vous@exemple.com"
                    autocomplete="email"
                    aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                    <?php if (isset($errors['email'])): ?>aria-describedby="email-error"<?php endif; ?>
                    required
                >
                <?php if (isset($errors['email'])): ?>
                    <small class="field-error" id="email-error" role="alert">
                        <?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?>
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
                        autocomplete="new-password"
                        minlength="8"
                        data-password-input
                        aria-invalid="<?= isset($errors['mot_de_passe']) ? 'true' : 'false' ?>"
                        <?php if (isset($errors['mot_de_passe'])): ?>aria-describedby="mot-de-passe-error"<?php endif; ?>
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
                <?php if (isset($errors['mot_de_passe'])): ?>
                    <small class="field-error" id="mot-de-passe-error" role="alert">
                        <?= htmlspecialchars($errors['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?>
                    </small>
                <?php endif; ?>
            </div>

            <button class="auth-submit" type="submit">S’inscrire</button>
        </form>

        <p class="auth-footer">Déjà un compte ? <a href="/auth/connexion">Se connecter</a></p>
    </main>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
