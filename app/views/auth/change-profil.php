<?php
$nom = $values['nom'] ?? '';
$email = $values['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier mon profil</title>
    <link rel="stylesheet" href="/css/auth.css">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="auth-card">
        <h1>Modifier mon profil</h1>
        <p class="auth-subtitle">Modifiez le nom et l’adresse e-mail de votre compte.</p>

        <?php if (!empty($errors['general'])): ?>
            <p class="field-error" role="alert">
                <?= htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="auth-form" action="/auth/change-profil" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-field">
                <label for="nom">Nom</label>
                <input
                    id="nom"
                    name="nom"
                    type="text"
                    autocomplete="name"
                    value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                    required
                    aria-invalid="<?= isset($errors['nom']) ? 'true' : 'false' ?>"
                >
                <?php if (!empty($errors['nom'])): ?>
                    <span class="field-error">
                        <?= htmlspecialchars($errors['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="email">Adresse e-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                    required
                    aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                >
                <?php if (!empty($errors['email'])): ?>
                    <span class="field-error">
                        <?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <button class="auth-submit" type="submit">Enregistrer les modifications</button>
        </form>

        <p class="auth-footer"><a href="/profil">Retour au profil</a></p>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
