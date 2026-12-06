<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil</title>
    <link rel="stylesheet" href="/css/auth.css">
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

        <p><strong>Rôle :</strong>
            <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Compte créé le :</strong>
            <?= htmlspecialchars($user['cree_le'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    </main>
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
