<?php
$token = $token ?? '';
$csrfToken = $csrfToken ?? '';
$errors = isset($errors) && is_array($errors) ? $errors : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réinitialiser le mot de passe</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="auth-card">
        <h1>Choisir un nouveau mot de passe</h1>

        <?php foreach ($errors as $error): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>

        <?php if ($token !== '' && !isset($errors['jeton'])): ?>
            <form action="/auth/reinitialiser-mot-de-passe" method="post">
                <input
                    type="hidden"
                    name="token"
                    value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>"
                >
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                <input
                    type="password"
                    id="nouveau_mot_de_passe"
                    name="nouveau_mot_de_passe"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
                <input
                    type="password"
                    id="confirmation_mot_de_passe"
                    name="confirmation_mot_de_passe"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

                <button class="auth-submit" type="submit">
                    Modifier le mot de passe
                </button>
            </form>
        <?php endif; ?>

        <p><a href="/auth/connexion">Retour à la connexion</a></p>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>