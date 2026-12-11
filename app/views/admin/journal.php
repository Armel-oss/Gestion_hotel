<h2>Journal d'activité</h2>

<p>Historique des actions effectuées sur l'application.</p>

<?php if (empty($journaux)): ?>
    <p>Aucune activité enregistrée.</p>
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
                    <td><?= htmlspecialchars($journal['date_action'] ?? '') ?></td>
                    <td><?= htmlspecialchars($journal['utilisateur'] ?? 'Inconnu') ?></td>
                    <td><?= htmlspecialchars($journal['action'] ?? '') ?></td>
                    <td>
                        <?= htmlspecialchars($journal['entite'] ?? '') ?>
                        #<?= htmlspecialchars((string) ($journal['entite_id'] ?? '')) ?>
                    </td>
                    <td><?= htmlspecialchars($journal['details'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<?php if ($pages > 1): ?>
    <div>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a href="/admin/journal?page=<?= $i ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>