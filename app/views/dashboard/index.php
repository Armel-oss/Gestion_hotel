<?php
$role = $_SESSION['utilisateur']['role'] ?? null;
$totalChambres = $statistiques['totalChambres'];

$maximumRevenu = 1;

foreach ($revenusParMois as $ligne) {
    if ($ligne['total'] > $maximumRevenu) {
        $maximumRevenu = $ligne['total'];
    }
}

$largeurOccupees = 0;
$largeurDisponibles = 0;
$largeurMaintenance = 0;

if ($totalChambres > 0) {
    $largeurOccupees = ($statistiques['occupees'] / $totalChambres) * 300;
    $largeurDisponibles = ($statistiques['disponibles'] / $totalChambres) * 300;
    $largeurMaintenance = ($statistiques['maintenance'] / $totalChambres) * 300;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>Tableau de bord</h1>

    <p>
        Date : <?= date('d/m/Y') ?>
    </p>

    <!-- CHOIX DE LA PERIODE -->

    <form method="GET" action="/dashboard">

        <label>Période :</label>

        <select name="periode">
            <option value="mois" <?= $periode === 'mois' ? 'selected' : '' ?>>
                Ce mois
            </option>

            <option value="trimestre" <?= $periode === 'trimestre' ? 'selected' : '' ?>>
                Ce trimestre
            </option>

            <option value="annee" <?= $periode === 'annee' ? 'selected' : '' ?>>
                Cette année
            </option>
        </select>

        <button type="submit">Afficher</button>

    </form>


    <hr>

    <!-- INDICATEURS -->

    <h2>Indicateurs clés</h2>

    <table border="1" cellpadding="12">

        <tr>
            <th>Nombre de chambres</th>
            <th>Taux d'occupation</th>
            <th>Arrivées du jour</th>
            <th>Départs du jour</th>
            <th>Revenus</th>
        </tr>

        <tr>
            <td>
                <?= $statistiques['totalChambres'] ?>
            </td>

            <td>
                <?= $statistiques['tauxOccupation'] ?> %
            </td>

            <td>
                <?= $statistiques['arrivees'] ?>
            </td>

            <td>
                <?= $statistiques['departs'] ?>
            </td>

            <td>
                <?= number_format($statistiques['revenus'], 0, ',', ' ') ?> Ar
            </td>
        </tr>

    </table>

    <p>
        Le taux d'occupation est calculé à partir du statut actuel des chambres.
        Les arrivées et départs concernent les réservations confirmées du jour.
        Les revenus correspondent aux paiements enregistrés pendant la période choisie.
    </p>


    <hr>

    <!-- GRAPHIQUE DES CHAMBRES -->

    <h2>Répartition des chambres</h2>

    <p>Répartition selon le statut actuel des chambres :</p>

    <svg width="320" height="35" viewBox="0 0 300 30">

        <rect
            x="0"
            y="5"
            width="<?= $largeurOccupees ?>"
            height="20"
            fill="#3498db"
        />

        <rect
            x="<?= $largeurOccupees ?>"
            y="5"
            width="<?= $largeurDisponibles ?>"
            height="20"
            fill="#2ecc71"
        />

        <rect
            x="<?= $largeurOccupees + $largeurDisponibles ?>"
            y="5"
            width="<?= $largeurMaintenance ?>"
            height="20"
            fill="#e67e22"
        />

    </svg>

    <ul>
        <li>
            Occupées : <?= $statistiques['occupees'] ?>
        </li>

        <li>
            Disponibles : <?= $statistiques['disponibles'] ?>
        </li>

        <li>
            En maintenance : <?= $statistiques['maintenance'] ?>
        </li>
    </ul>


    <hr>

    <!-- GRAPHIQUE DES REVENUS -->

    <h2>Revenus par mois</h2>

    <p>
        Période :
        <?= htmlspecialchars($periode) ?>
    </p>

    <?php foreach ($revenusParMois as $ligne): ?>

        <?php
        $largeur = ($ligne['total'] / $maximumRevenu) * 300;
        ?>

        <p>
            <?= htmlspecialchars($ligne['mois']) ?>
        </p>

        <svg width="320" height="25" viewBox="0 0 300 20">

            <rect
                x="0"
                y="0"
                width="<?= $largeur ?>"
                height="18"
                fill="#3498db"
            />

        </svg>

        <p>
            <?= number_format($ligne['total'], 0, ',', ' ') ?> Ar
        </p>

    <?php endforeach; ?>


    <hr>

    <!-- ALERTES -->

    <h2>Alertes</h2>

    <?php if ($statistiques['maintenance'] > 0): ?>

        <p>
            ⚠️ <?= $statistiques['maintenance'] ?>
            chambre(s) en maintenance.
        </p>

    <?php else: ?>

        <p>Aucune chambre en maintenance.</p>

    <?php endif; ?>

    <?php if ($statistiques['arrivees'] > 0): ?>

        <p>
            📌 <?= $statistiques['arrivees'] ?>
            arrivée(s) prévue(s) aujourd'hui.
        </p>

    <?php else: ?>

        <p>Aucune arrivée prévue aujourd'hui.</p>

    <?php endif; ?>


    <hr>

    <!-- RACCOURCIS -->

    <h2>Actions rapides</h2>

    <ul>
        <?php if ($role === 'receptionniste'): ?>
            <li>
                <a href="/reservations/ajouter">Réserver pour un client</a>
            </li>
        <?php endif; ?>

        <li>
            <a href="/clients/ajouter">Ajouter un client</a>
        </li>

        <?php if ($role === 'admin'): ?>
            <li>
                <a href="/chambres/ajouter">Ajouter une chambre</a>
            </li>
        <?php endif; ?>

        <li>
            <a href="/reservations">Voir les réservations</a>
        </li>

        <li>
            <a href="/clients">Voir les clients</a>
        </li>

        <li>
            <a href="/chambres">Voir les chambres</a>
        </li>

    </ul>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
