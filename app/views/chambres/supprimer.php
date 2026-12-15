<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chambres supprimées</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="page-content">
        <p class="eyebrow">Gestion des chambres</p>
        <h1>Chambres supprimées</h1>
        <p class="page-description">
            Consultez les chambres retirées de la liste active et, si nécessaire,
            supprimez-les définitivement.
        </p>

        <p>
            <a class="button-secondary" href="/chambres">Retour aux chambres</a>
        </p>

        <?php if (empty($chambres)): ?>
            <p class="empty-state">Aucune chambre supprimée.</p>
        <?php else: ?>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Numéro</th>
                            <th scope="col">Date de suppression</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chambres as $chambre): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $chambre['numero'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $chambre['supprime_le'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <form class="inline-form" method="post"
                                        action="/chambres/<?= (int) $chambre['id'] ?>/restaurer">
                                        <button class="button-secondary" type="submit">
                                            Restaurer
                                        </button>
                                    </form>

                                    <form class="inline-form" method="post"
                                        action="/chambres/<?= (int) $chambre['id'] ?>/supprimer-definitivement">
                                        <button class="button-danger" type="submit">
                                            Supprimer définitivement
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>