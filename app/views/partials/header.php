<?php
$currentUser = session_status() === PHP_SESSION_ACTIVE
    ? ($_SESSION['utilisateur'] ?? null)
    : null;
$currentRole = is_array($currentUser)
    ? ($currentUser['role'] ?? null)
    : null;

$roleLabels = [
    'admin' => 'Administration',
    'receptionniste' => 'Réception',
    'client' => 'Espace client',
];
$homeUrls = [
    'admin' => '/admin/dashboard',
    'receptionniste' => '/receptionniste/dashboard',
    'client' => '/client/dashboard',
];
$homeUrl = $homeUrls[$currentRole] ?? '/';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$backUrl = $requestPath === $homeUrl
    ? '/profil'
    : $homeUrl;
    
?>
<header class="site-header">
    <?php include __DIR__ . '/filAriane.php'; ?>
    <div class="site-header-content">
        <a class="site-brand" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">
            <span class="brand-mark" aria-hidden="true">H</span>
            <span>Gestion Hôtel</span>
        </a>

        <div class="site-header-right">
            <?php if (is_array($currentUser)): ?>
                <span class="role-badge"><?= htmlspecialchars($roleLabels[$currentRole] ?? 'Compte', ENT_QUOTES, 'UTF-8') ?></span>
                <nav class="site-nav" aria-label="Navigation principale">
                    <?php if ($currentRole === 'admin'): ?>
                        <a href="/admin/dashboard">Tableau de bord</a>
                        <a href="/chambres">Chambres</a>
                        <a href="/clients">Clients</a>
                        <a href="/reservations">Réservations</a>
                        <a href="/chambres/journal">Journal</a>
                        <a href="/chambres/supprimees">Chambres supprimées</a>

                    <?php elseif ($currentRole === 'receptionniste'): ?>
                        <a href="/receptionniste/dashboard">Tableau de bord</a>
                        <a href="/chambres">Chambres</a>


                        <a href="/clients">Clients</a>
                        <a href="/reservations">Réservations</a>
                        <a class="nav-primary" href="/reservations/ajouter">Réserver pour un client</a>
                    <?php elseif ($currentRole === 'client'): ?>
                        <a href="/client/dashboard">Mon espace</a>
                        <a href="/client/reservations">Mes réservations</a>
                        <a class="nav-primary" href="/client/reservations/ajouter">Réserver une chambre</a>
                        <a href="/profil">Mon profil</a>
                    <?php endif; ?>
                </nav>
                <div class="header-utilities">
                    <a class="back-link" href="<?= htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') ?>">← Retour</a>
                    <form class="logout-form" action="/auth/deconnexion" method="post">
                        <button class="nav-button" type="submit">Déconnexion</button>
                    </form>
                </div>
            <?php else: ?>
                <nav class="site-nav" aria-label="Navigation principale">
                    <a href="/auth/connexion">Connexion</a>
                    <a class="nav-primary" href="/auth/inscription">Inscription</a>
                </nav>
                <a class="back-link" href="/">← Retour</a>
            <?php endif; ?>
        </div>
    </div>
</header>
