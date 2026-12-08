<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>
    <main class="auth-card">
        <h1>Mon profil</h1>

        <p><strong>Nom :</strong>
            <?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>E-mail :</strong>
            <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><a href="/auth/change-profil">Modifier mon nom et mon e-mail</a></p>

        <p><strong>Rôle :</strong>
            <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Compte créé le :</strong>
            <?= htmlspecialchars($user['cree_le'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Mot de passe :</strong>
            <a href="/auth/mot-de-passe">Modifier le mot de passe</a>
        </p>

        <?php if (!empty($message)): ?>
            <p class="success-message" role="status">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>
    </main>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
