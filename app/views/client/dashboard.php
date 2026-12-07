<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Espace client</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="page-content client-dashboard">
        <p class="eyebrow">Espace client</p>
        <h1>Bienvenue, <?= htmlspecialchars($_SESSION['utilisateur']['nom'] ?? 'Client', ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Consultez vos réservations ou choisissez une chambre pour votre prochain séjour.</p>

        <div class="action-cards">
            <a class="action-card" href="/client/reservations/ajouter">
                <span class="action-card-icon" aria-hidden="true">＋</span>
                <span>
                    <strong>Réserver une chambre</strong>
                    <small>Choisir une chambre et vos dates de séjour</small>
                </span>
            </a>
            <a class="action-card" href="/client/reservations">
                <span class="action-card-icon" aria-hidden="true">▤</span>
                <span>
                    <strong>Mes réservations</strong>
                    <small>Retrouver les réservations liées à votre compte</small>
                </span>
            </a>
            <a class="action-card" href="/profil">
                <span class="action-card-icon" aria-hidden="true">○</span>
                <span>
                    <strong>Mon profil</strong>
                    <small>Voir vos informations et changer votre mot de passe</small>
                </span>
            </a>
        </div>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
