<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Hôtel</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <main class="auth-card welcome-card">
        <h1>Bienvenue</h1>
        <?php if (!empty($message)): ?>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <p>Bienvenue dans l’application de gestion de l’hôtel.</p>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
