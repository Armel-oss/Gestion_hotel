<?php
$message = $message ?? null;
$error = $error ?? null;
$csrfToken = $csrfToken ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="auth-card">
        <h1>Mot de passe oublié</h1>
        <p>Saisissez l’adresse e-mail liée à votre compte.</p>

        <?php if ($message): ?>
            <p role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="/auth/mot-de-passe-oublie" method="post">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                autocomplete="email"
                required
            >
            <button class="auth-submit" type="submit">Envoyer le lien</button>
        </form>
        <p><a href="/auth/connexion">Retour à la connexion</a></p>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>