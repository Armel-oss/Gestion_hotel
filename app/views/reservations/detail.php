<?php
$clientReservation = $clientReservation ?? false;
$baseReservations = $clientReservation ? '/client/reservations' : '/reservations';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détail réservation</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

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
        <?php if ($clientReservation): ?>
            <?= htmlspecialchars($reservation['nom_client']) ?>
        <?php else: ?>
            <a href="/clients/<?= $reservation['client_id'] ?>">
                <?= htmlspecialchars($reservation['nom_client']) ?>
            </a>
        <?php endif; ?>
    </p>

    <p>Téléphone : <?= htmlspecialchars($reservation['telephone'] ?? '') ?></p>
    <p>Email : <?= htmlspecialchars($reservation['email'] ?? '') ?></p>

    <hr>

    <h2>Informations de la chambre</h2>

    <p>
        Numéro :
        <?php if ($clientReservation): ?>
            <?= htmlspecialchars($reservation['numero_chambre']) ?>
        <?php else: ?>
            <a href="/chambres/<?= $reservation['chambre_id'] ?>">
                <?= htmlspecialchars($reservation['numero_chambre']) ?>
            </a>
        <?php endif; ?>
    </p>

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

    <hr>

    <h2>Historique des changements de statut</h2>

    <?php if (empty($historiqueStatuts)): ?>

        <p>Aucun changement de statut enregistré.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <tr>
                <th>Ancien statut</th>
                <th>Nouveau statut</th>
                <th>Utilisateur</th>
                <th>Date du changement</th>
            </tr>

            <?php foreach ($historiqueStatuts as $historique): ?>
                <tr>
                    <td><?= htmlspecialchars($historique['ancien_statut'] ?? 'Création') ?></td>
                    <td><?= htmlspecialchars($historique['nouveau_statut']) ?></td>
                    <td><?= htmlspecialchars($historique['utilisateur'] ?? 'Inconnu') ?></td>
                    <td><?= htmlspecialchars($historique['date_changement']) ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

    <?php endif; ?>
    <br>

    <a class="back-button" href="<?= $baseReservations ?>">Retour à mes réservations</a>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>