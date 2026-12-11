<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Chambres supprimées</h2>

<p>     Cette page permet à l'administrateur de consulter les chambres     supprimées logiquement et de les supprimer définitivement</p>

<a href="/chambres">Retour aux chambres</a>

<?php if (empty($chambres)): ?>


<p>Aucune chambre supprimée.</p>


<?php else: ?>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Numéro</th>
            <th>Date de suppression</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($chambres as $chambre): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($chambre['numero']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($chambre['supprime_le']) ?>
                </td>

                <td>
                    <form
                        method="POST"
                        action="/chambres/<?= (int) $chambre['id'] ?>/supprimer-definitivement"
                    >
                        <button type="submit">
                            Supprimer définitivement
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php endif; ?>

</body>
</html>