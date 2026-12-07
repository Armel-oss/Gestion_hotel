<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détail client</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>Détail du client</h1>

    <h2>Informations principales</h2>

    <p>Nom : <?= htmlspecialchars($client['nom']) ?></p>
    <p>Téléphone : <?= htmlspecialchars($client['telephone'] ?? '') ?></p>
    <p>Email : <?= htmlspecialchars($client['email'] ?? '') ?></p>

    <hr>

    <h2>Historique des séjours</h2>

    <?php if (empty($reservations)): ?>

        <p>Ce client n'a aucune réservation.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <tr>
                <th>Chambre</th>
                <th>Date d'arrivée</th>
                <th>Date de départ</th>
                <th>Prix par nuit</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>

            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= htmlspecialchars($reservation['numero_chambre']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_arrivee']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_depart']) ?></td>
                    <td><?= number_format($reservation['prix'], 0, ',', ' ') ?> Ar</td>
                    <td><?= htmlspecialchars($reservation['statut']) ?></td>
                    <td>
                        <a href="/reservations/<?= $reservation['id'] ?>">
                            Voir réservation
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php endif; ?>

    <br>

    <a class="back-button" href="/clients">Retour à la liste des clients</a>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>
