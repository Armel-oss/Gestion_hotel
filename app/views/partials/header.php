<?php
$currentUser = session_status() === PHP_SESSION_ACTIVE
    ? ($_SESSION['utilisateur'] ?? null)
    : null;
$currentRole = is_array($currentUser)
    ? ($currentUser['role'] ?? null)
    : null;
?>
<header class="site-header">
    <div class="site-header-content">
        <a class="site-brand" href="/auth/connexion">Gestion Hôtel</a>

        <nav class="site-nav" aria-label="Navigation principale">
            <?php if ($currentRole === 'admin'): ?>
                <a href="/admin/dashboard">Administration</a>
            <?php elseif ($currentRole === 'receptionniste'): ?>
                <a href="/receptionniste/dashboard">Réception</a>
            <?php elseif ($currentRole === 'client'): ?>
                <a href="/client/dashboard">Espace client</a>
            <?php endif; ?>

            <?php if (is_array($currentUser)): ?>
                <a href="/profil">Mon profil</a>
                <form class="logout-form" action="/auth/deconnexion" method="post">
                    <button class="nav-button" type="submit">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="/auth/connexion">Connexion</a>
                <a class="nav-signup" href="/auth/inscription">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
