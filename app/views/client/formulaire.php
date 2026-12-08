<?php
$nom = $client['nom'] ?? '';
$telephone = $client['telephone'] ?? '';
$email = $client['email'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Formulaire client</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>
        <?= $client === null ? 'Ajouter un client' : 'Modifier un client' ?>
    </h1>

    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($action) ?>" method="POST">

        <div>
            <label>Nom :</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
        </div>

        <br>

        <div>
            <label>Téléphone :</label>
            <input type="text" name="telephone" value="<?= htmlspecialchars($telephone) ?>">
        </div>

        <br>

        <div>
            <label>Email :</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
        </div>

        <br>

        <button type="submit">Enregistrer</button>

        <a class="button-secondary" href="/clients">Annuler</a>

    </form>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>
