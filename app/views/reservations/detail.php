<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détail réservation</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>

    <h1>Détail de la réservation</h1>

    <h2>Informations de la réservation</h2>

    <p>Numéro : <?= $reservation['id'] ?></p>
    <p>Date d'arrivée : <?= htmlspecialchars($reservation['date_arrivee']) ?></p>
    <p>Date de départ : <?= htmlspecialchars($reservation['date_depart']) ?></p>
    <p>Statut : <?= htmlspecialchars($reservation['statut']) ?></p>

    <hr>

    <h2>Informations du client</h2>

    <p>
        Nom :
        <a href="/clients/<?= $reservation['client_id'] ?>">
            <?= htmlspecialchars($reservation['nom_client']) ?>
        </a>
    </p>

    <p>Téléphone : <?= htmlspecialchars($reservation['telephone'] ?? '') ?></p>
    <p>Email : <?= htmlspecialchars($reservation['email'] ?? '') ?></p>

    <hr>

    <h2>Informations de la chambre</h2>

    <p>
        Numéro :
        <a href="/chambres/<?= $reservation['chambre_id'] ?>">
            <?= htmlspecialchars($reservation['numero_chambre']) ?>
        </a>
    </p>

    <p>Type : <?= htmlspecialchars($reservation['type_chambre']) ?></p>
    <p>Prix par nuit : <?= number_format($reservation['prix'], 0, ',', ' ') ?> Ar</p>

    <hr>

    <h2>Historique des paiements</h2>

    <?php if (empty($paiements)): ?>

        <p>Aucun paiement enregistré.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <tr>
                <th>Date</th>
                <th>Montant</th>
                <th>Mode de paiement</th>
            </tr>

            <?php foreach ($paiements as $paiement): ?>
                <tr>
                    <td><?= htmlspecialchars($paiement['date_paiement']) ?></td>
                    <td><?= number_format($paiement['montant'], 0, ',', ' ') ?> Ar</td>
                    <td><?= htmlspecialchars($paiement['mode'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php endif; ?>

    <br>

    <a href="/reservations">Retour à la liste des réservations</a>

</body>

</html>