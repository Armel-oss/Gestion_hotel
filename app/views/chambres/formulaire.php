<?php
$numero = $chambre['numero'] ?? '';
$typeId = $chambre['type_id'] ?? '';
$prix = $chambre['prix'] ?? '';
$statut = $chambre['statut'] ?? 'disponible';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Formulaire chambre</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>
        <?= $chambre === null ? 'Ajouter une chambre' : 'Modifier une chambre' ?>
    </h1>

    <!-- Afficher les erreurs -->
    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($action) ?>" method="POST">

        <div>
            <label>Numéro de chambre :</label>
            <input
                type="text"
                name="numero"
                value="<?= htmlspecialchars($numero) ?>"
                required
            >
        </div>

        <br>

        <div>
            <label>Type de chambre :</label>

            <select name="type_id" required>
                <option value="">Choisir un type</option>

                <?php foreach ($types as $type): ?>
                    <option
                        value="<?= $type['id'] ?>"
                        <?= (string) $typeId === (string) $type['id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($type['libelle']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <div>
            <label>Prix :</label>
            <input
                type="number"
                name="prix"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars((string) $prix) ?>"
                required
            >
        </div>

        <br>

        <div>
            <label>Statut :</label>

            <select name="statut" required>
                <option value="disponible" <?= $statut === 'disponible' ? 'selected' : '' ?>>
                    Disponible
                </option>

                <option value="occupee" <?= $statut === 'occupee' ? 'selected' : '' ?>>
                    Occupée
                </option>

                <option value="maintenance" <?= $statut === 'maintenance' ? 'selected' : '' ?>>
                    Maintenance
                </option>
            </select>
        </div>

        <br>

        <button type="submit">Enregistrer</button>

        <a class="button-secondary" href="/chambres">Annuler</a>

    </form>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
