<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détail chambre</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>Détail de la chambre</h1>

    <h2>Informations principales</h2>

    <p>Numéro : <?= htmlspecialchars($chambre['numero']) ?></p>
    <p>Type : <?= htmlspecialchars($chambre['type_chambre']) ?></p>
    <p>Capacité : <?= $chambre['capacite'] ?> personne(s)</p>
    <p>Prix : <?= number_format($chambre['prix'], 0, ',', ' ') ?> Ar</p>
    <p>Statut : <?= htmlspecialchars($chambre['statut']) ?></p>

    <hr>

    <h2>Historique des réservations</h2>

    <?php if (empty($reservations)): ?>

        <p>Aucune réservation pour cette chambre.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <tr>
                <th>Client</th>
                <th>Date d'arrivée</th>
                <th>Date de départ</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>

            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= htmlspecialchars($reservation['nom_client']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_arrivee']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_depart']) ?></td>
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

    <a class="back-button" href="/chambres">Retour à la liste des chambres</a>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
