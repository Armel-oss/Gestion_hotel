<?php

function construireFilAriane(?string $chemin = null, ?string $role = null): array
{
    $urlDemandee = $chemin ?? ($_SERVER['REQUEST_URI'] ?? '/');
    $path = parse_url($urlDemandee, PHP_URL_PATH);

    if (!is_string($path) || $path === '') {
        $path = '/';
    }

    $path = rtrim($path, '/') ?: '/';

    if ($role === null && session_status() === PHP_SESSION_ACTIVE) {
        $utilisateur = $_SESSION['utilisateur'] ?? null;
        $role = is_array($utilisateur) ? ($utilisateur['role'] ?? null) : null;
    }

    // Les pages publiques et d'authentification n'ont pas de fil d'Ariane.
    if ($path === '/' || strpos($path, '/auth/') === 0) {
        return [];
    }

    $racines = [
        'admin' => [
            'label' => 'Tableau de bord',
            'url' => '/admin/dashboard',
        ],
        'receptionniste' => [
            'label' => 'Tableau de bord',
            'url' => '/receptionniste/dashboard',
        ],
        'client' => [
            'label' => 'Mon espace',
            'url' => '/client/dashboard',
        ],
    ];

    $racine = $racines[$role] ?? [
        'label' => 'Accueil',
        'url' => '/',
    ];

    $base = [$racine];

    $etape = static function (string $label, ?string $url = null): array {
        return [
            'label' => $label,
            'url' => $url,
        ];
    };

    // Les différentes pages de tableau de bord.
    $urlsTableauDeBord = array_column($racines, 'url');

    if (
        $path === '/dashboard'
        || in_array($path, $urlsTableauDeBord, true)
    ) {
        return [$etape('Tableau de bord')];
    }

    // Profil utilisateur.
    if ($path === '/profil' || $path === '/client/profil') {
        return array_merge($base, [
            $etape('Mon profil'),
        ]);
    }

    // Chambres.
    if ($path === '/chambres') {
        return array_merge($base, [
            $etape('Chambres'),
        ]);
    }

    if ($path === '/chambres/ajouter') {
        return array_merge($base, [
            $etape('Chambres', '/chambres'),
            $etape('Ajouter'),
        ]);
    }

    if (preg_match('#^/chambres/([0-9]+)/modifier$#', $path, $match)) {
        $id = (int) $match[1];

        return array_merge($base, [
            $etape('Chambres', '/chambres'),
            $etape('Chambre n°' . $id, '/chambres/' . $id),
            $etape('Modifier'),
        ]);
    }

    if (preg_match('#^/chambres/([0-9]+)$#', $path, $match)) {
        $id = (int) $match[1];

        return array_merge($base, [
            $etape('Chambres', '/chambres'),
            $etape('Chambre n°' . $id),
        ]);
    }

    // Clients.
    if ($path === '/clients') {
        return array_merge($base, [
            $etape('Clients'),
        ]);
    }

    if ($path === '/clients/ajouter') {
        return array_merge($base, [
            $etape('Clients', '/clients'),
            $etape('Ajouter'),
        ]);
    }

    if (preg_match('#^/clients/([0-9]+)/modifier$#', $path, $match)) {
        $id = (int) $match[1];

        return array_merge($base, [
            $etape('Clients', '/clients'),
            $etape('Client n°' . $id, '/clients/' . $id),
            $etape('Modifier'),
        ]);
    }

    if (preg_match('#^/clients/([0-9]+)$#', $path, $match)) {
        $id = (int) $match[1];

        return array_merge($base, [
            $etape('Clients', '/clients'),
            $etape('Client n°' . $id),
        ]);
    }

    // Réservations pour l'administration et la réception.
    if ($path === '/reservations') {
        return array_merge($base, [
            $etape('Réservations'),
        ]);
    }

    if ($path === '/reservations/ajouter') {
        return array_merge($base, [
            $etape('Réservations', '/reservations'),
            $etape('Ajouter'),
        ]);
    }

    if (preg_match('#^/reservations/([0-9]+)/modifier$#', $path, $match)) {
        $id = (int) $match[1];

        return array_merge($base, [
            $etape('Réservations', '/reservations'),
            $etape('Réservation n°' . $id, '/reservations/' . $id),
            $etape('Modifier'),
        ]);
    }

    if (preg_match('#^/reservations/([0-9]+)$#', $path, $match)) {
        $id = (int) $match[1];

        return array_merge($base, [
            $etape('Réservations', '/reservations'),
            $etape('Réservation n°' . $id),
        ]);
    }

    // Espace réservations du client.
    if ($path === '/client/reservations') {
        return array_merge($base, [
            $etape('Mes réservations'),
        ]);
    }

    if ($path === '/client/reservations/ajouter') {
        return array_merge($base, [
            $etape('Mes réservations', '/client/reservations'),
            $etape('Réserver une chambre'),
        ]);
    }

    if (preg_match('#^/client/reservations/([0-9]+)$#', $path, $match)) {
        $id = (int) $match[1];

        return array_merge($base, [
            $etape('Mes réservations', '/client/reservations'),
            $etape('Réservation n°' . $id),
        ]);
    }

    // Route inconnue ou sans fil défini.
    return [];
}