<?php
$filtres = isset($filtres) && is_array($filtres) ? $filtres : [
    'action' => '',
    'utilisateur' => '',
    'date_debut' => '',
    'date_fin' => '',
    'page' => 1,
];
$journaux = isset($journaux) && is_array($journaux) ? $journaux : [];
$pages = max(1, (int) ($pages ?? 1));
$pageActuelle = max(1, (int) ($pageActuelle ?? 1));
$parametresPagination = array_filter([
    'action' => $filtres['action'] ?? '',
    'utilisateur' => $filtres['utilisateur'] ?? '',
    'date_debut' => $filtres['date_debut'] ?? '',
    'date_fin' => $filtres['date_fin'] ?? '',
], static fn ($valeur) => $valeur !== '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Journal d’activité</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="page-content">
        <p class="eyebrow">Administration</p>
        <h1>Journal d’activité</h1>
        <p class="page-description">Historique des actions effectuées sur l’application.</p>

        <form class="filter-form journal-filters" method="get" action="/admin/journal" aria-label="Filtrer le journal">
            <label for="journal-action">
                Action
                <input
                    id="journal-action"
                    name="action"
                    type="text"
                    value="<?= htmlspecialchars((string) ($filtres['action'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Ex. connexion_echouee"
                >
            </label>

            <label for="journal-utilisateur">
                Utilisateur
                <input
                    id="journal-utilisateur"
                    name="utilisateur"
                    type="search"
                    value="<?= htmlspecialchars((string) ($filtres['utilisateur'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Nom de l’utilisateur"
                >
            </label>

            <label for="journal-date-debut">
                Du
                <input
                    id="journal-date-debut"
                    name="date_debut"
                    type="date"
                    value="<?= htmlspecialchars((string) ($filtres['date_debut'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                >
            </label>

            <label for="journal-date-fin">
                Au
                <input
                    id="journal-date-fin"
                    name="date_fin"
                    type="date"
                    value="<?= htmlspecialchars((string) ($filtres['date_fin'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                >
            </label>

            <div class="filter-actions">
                <button type="submit">Filtrer</button>
                <a class="button-secondary" href="/admin/journal">Réinitialiser</a>
            </div>
        </form>

        <?php if ($journaux === []): ?>
            <p class="empty-state">Aucune activité ne correspond aux filtres.</p>
        <?php else: ?>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Utilisateur</th>
                            <th scope="col">Action</th>
                            <th scope="col">Entité</th>
                            <th scope="col">Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($journaux as $journal): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) ($journal['date_action'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($journal['utilisateur'] ?? 'Inconnu'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="activity-tag"><?= htmlspecialchars((string) ($journal['action'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td>
                                    <?= htmlspecialchars((string) ($journal['entite'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                    <?php if (isset($journal['entite_id'])): ?>
                                        #<?= (int) $journal['entite_id'] ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars((string) ($journal['details'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if ($pages > 1): ?>
            <nav class="pagination" aria-label="Pagination du journal">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <?php $parametresPagination['page'] = $i; ?>
                    <a
                        href="/admin/journal?<?= htmlspecialchars(http_build_query($parametresPagination), ENT_QUOTES, 'UTF-8') ?>"
                        <?= $i === $pageActuelle ? 'aria-current="page"' : '' ?>
                    ><?= $i ?></a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
