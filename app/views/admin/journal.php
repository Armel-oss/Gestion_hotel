<h2>Journal d'activité</h2>

<p>Historique des actions effectuées sur l'application.</p>

<?php
$filtres = $filtres ?? [
    'action' => '',
    'utilisateur' => '',
    'date_debut' => '',
    'date_fin' => '',
    'page' => 1,
];
$parametresPagination = array_filter([
    'action' => $filtres['action'],
    'utilisateur' => $filtres['utilisateur'],
    'date_debut' => $filtres['date_debut'],
    'date_fin' => $filtres['date_fin'],
], static fn ($valeur) => $valeur !== '');
?>

<form method="get" action="/admin/journal" aria-label="Filtrer le journal">
    <label for="journal-action">Action</label>
    <input id="journal-action" name="action" type="text"
        value="<?= htmlspecialchars($filtres['action'], ENT_QUOTES, 'UTF-8') ?>"
        placeholder="Ex. connexion_echouee">

    <label for="journal-utilisateur">Utilisateur</label>
    <input id="journal-utilisateur" name="utilisateur" type="search"
        value="<?= htmlspecialchars($filtres['utilisateur'], ENT_QUOTES, 'UTF-8') ?>"
        placeholder="Nom de l'utilisateur">

    <label for="journal-date-debut">Du</label>
    <input id="journal-date-debut" name="date_debut" type="date"
        value="<?= htmlspecialchars($filtres['date_debut'], ENT_QUOTES, 'UTF-8') ?>">

    <label for="journal-date-fin">Au</label>
    <input id="journal-date-fin" name="date_fin" type="date"
        value="<?= htmlspecialchars($filtres['date_fin'], ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit">Filtrer</button>
    <a href="/admin/journal">Réinitialiser</a>
</form>

<?php if (empty($journaux)): ?>
    <p>Aucune activité ne correspond aux filtres.</p>
<?php else: ?>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Date</th>
                <th>Utilisateur</th>
                <th>Action</th>
                <th>Entité</th>
                <th>Détails</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($journaux as $journal): ?>
                <tr>
                    <td><?= htmlspecialchars($journal['date_action'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($journal['utilisateur'] ?? 'Inconnu', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($journal['action'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?= htmlspecialchars($journal['entite'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        #<?= htmlspecialchars((string) ($journal['entite_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td><?= htmlspecialchars($journal['details'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<?php if ($pages > 1): ?>
    <div>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php $parametresPagination['page'] = $i; ?>
            <a href="/admin/journal?<?= htmlspecialchars(http_build_query($parametresPagination), ENT_QUOTES, 'UTF-8') ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>
