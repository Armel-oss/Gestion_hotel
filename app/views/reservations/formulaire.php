<?php
$clientId = $reservation['client_id'] ?? '';
$chambreId = $reservation['chambre_id'] ?? '';
$dateArrivee = $reservation['date_arrivee'] ?? '';
$dateDepart = $reservation['date_depart'] ?? '';
$statut = $reservation['statut'] ?? 'confirmee';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire réservation</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>

    <h1>
        <?= $reservation === null ? 'Ajouter une réservation' : 'Modifier une réservation' ?>
    </h1>

    <!-- Affichage des erreurs -->
    <?php if (!empty($erreurs)): ?>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($action) ?>" method="POST">

        <!-- Choix du client -->
        <div>
            <label for="client_id">Client :</label>

            <select name="client_id" id="client_id" required>
                <option value="">Sélectionnez un client</option>

                <?php foreach ($clients as $client): ?>
                    <option
                        value="<?= $client['id'] ?>"
                        <?= (string) $clientId === (string) $client['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($client['nom']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <!-- Choix de la chambre -->
        <div>
            <label for="chambre_id">Chambre :</label>

            <select name="chambre_id" id="chambre_id" required>
                <option value="">Sélectionnez une chambre</option>

                <?php foreach ($chambres as $chambre): ?>
                    <option
                        value="<?= $chambre['id'] ?>"
                        <?= (string) $chambreId === (string) $chambre['id'] ? 'selected' : '' ?>
                        <?= $chambre['statut'] === 'maintenance' ? 'disabled' : '' ?>>

                        Chambre <?= htmlspecialchars($chambre['numero']) ?>
                        - <?= number_format($chambre['prix'], 0, ',', ' ') ?> Ar
                        (<?= htmlspecialchars($chambre['statut']) ?>)

                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <br>

        <!-- Date d'arrivée -->
        <div>
            <label for="date_arrivee">Date d'arrivée :</label>

            <input
                type="date"
                name="date_arrivee"
                id="date_arrivee"
                value="<?= htmlspecialchars($dateArrivee) ?>"
                required>
        </div>

        <br>

        <!-- Date de départ -->
        <div>
            <label for="date_depart">Date de départ :</label>

            <input
                type="date"
                name="date_depart"
                id="date_depart"
                value="<?= htmlspecialchars($dateDepart) ?>"
                required>
        </div>

        <br>

        <!-- Statut -->
        <div>
            <label for="statut">Statut :</label>

            <select name="statut" id="statut" required>

                <option value="confirmee" <?= $statut === 'confirmee' ? 'selected' : '' ?>>
                    Confirmée
                </option>

                <option value="annulee" <?= $statut === 'annulee' ? 'selected' : '' ?>>
                    Annulée
                </option>

                <option value="terminee" <?= $statut === 'terminee' ? 'selected' : '' ?>>
                    Terminée
                </option>

            </select>
        </div>

        <br>

        <button type="submit">Enregistrer la réservation</button>

        <a href="/reservations">Annuler</a>

    </form>

</body>

</html>