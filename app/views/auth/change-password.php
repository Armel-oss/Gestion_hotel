<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier le mot de passe</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <main class="auth-card">
        <h1>Modifier le mot de passe</h1>
        <p class="auth-subtitle">Confirmez votre ancien mot de passe pour enregistrer le nouveau.</p>

        <?php if (!empty($errors['general'])): ?>
            <p class="field-error" role="alert">
                <?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="auth-form" action="/auth/mot-de-passe" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-field">
                <label for="ancien_mot_de_passe">Ancien mot de passe</label>
                <input id="ancien_mot_de_passe" name="ancien_mot_de_passe" type="password"
                    autocomplete="current-password" required aria-invalid="<?= isset($errors['ancien_mot_de_passe']) ? 'true' : 'false' ?>">
                <?php if (!empty($errors['ancien_mot_de_passe'])): ?>
                    <span class="field-error"><?= htmlspecialchars($errors['ancien_mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                <input id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" type="password"
                    autocomplete="new-password" minlength="8" required aria-invalid="<?= isset($errors['nouveau_mot_de_passe']) ? 'true' : 'false' ?>">
                <?php if (!empty($errors['nouveau_mot_de_passe'])): ?>
                    <span class="field-error"><?= htmlspecialchars($errors['nouveau_mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="confirmation_mot_de_passe">Confirmer le nouveau mot de passe</label>
                <input id="confirmation_mot_de_passe" name="confirmation_mot_de_passe" type="password"
                    autocomplete="new-password" minlength="8" required aria-invalid="<?= isset($errors['confirmation_mot_de_passe']) ? 'true' : 'false' ?>">
                <?php if (!empty($errors['confirmation_mot_de_passe'])): ?>
                    <span class="field-error"><?= htmlspecialchars($errors['confirmation_mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>

            <button class="auth-submit" type="submit">Enregistrer le nouveau mot de passe</button>
        </form>

        <p class="auth-footer"><a href="/profil">Retour au profil</a></p>
    </main>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
