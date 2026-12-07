<?php $estAdmin = ($_SESSION['utilisateur']['role'] ?? null) === 'admin'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des chambres</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>Liste des chambres</h1>

    <!-- Recherche et filtres -->
    <form method="GET" action="/chambres">

        <label>Rechercher par numéro :</label>
        <input type="text" name="recherche" placeholder="Exemple : 101"
            value="<?= htmlspecialchars($filtres['recherche']) ?>">

        <label>Type :</label>
        <select name="type_id">
            <option value="0">Tous les types</option>

            <?php foreach ($types as $type): ?>
                <option value="<?= $type['id'] ?>" <?= $filtres['type_id'] == $type['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($type['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Statut :</label>
        <select name="statut">
            <option value="">Tous les statuts</option>

            <option value="disponible" <?= $filtres['statut'] === 'disponible' ? 'selected' : '' ?>>
                Disponible
            </option>

            <option value="occupee" <?= $filtres['statut'] === 'occupee' ? 'selected' : '' ?>>
                Occupée
            </option>

            <option value="maintenance" <?= $filtres['statut'] === 'maintenance' ? 'selected' : '' ?>>
                Maintenance
            </option>
        </select>

        <br><br>

        <label>Trier par :</label>
        <select name="tri">
            <option value="numero" <?= $filtres['tri'] === 'numero' ? 'selected' : '' ?>>
                Numéro
            </option>

            <option value="prix" <?= $filtres['tri'] === 'prix' ? 'selected' : '' ?>>
                Prix
            </option>

            <option value="capacite" <?= $filtres['tri'] === 'capacite' ? 'selected' : '' ?>>
                Capacité
            </option>
        </select>

        <select name="ordre">
            <option value="ASC" <?= strtoupper($filtres['ordre']) === 'ASC' ? 'selected' : '' ?>>
                Croissant
            </option>

            <option value="DESC" <?= strtoupper($filtres['ordre']) === 'DESC' ? 'selected' : '' ?>>
                Décroissant
            </option>
        </select>

        <button type="submit">Rechercher</button>

        <a href="/chambres">Réinitialiser</a>

    </form>

    <hr>

    <p>Nombre de chambres trouvées : <?= $total ?></p>

    <!-- Liste des chambres -->
    <?php if (empty($chambres)): ?>

        <p>Aucune chambre trouvée.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">

            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Type</th>
                    <th>Capacité</th>
                    <th>Prix / nuit</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($chambres as $chambre): ?>

                    <tr>
                        <td><?= htmlspecialchars($chambre['numero']) ?></td>

                        <td><?= htmlspecialchars($chambre['type_chambre']) ?></td>

                        <td><?= htmlspecialchars($chambre['capacite']) ?></td>

                        <td><?= number_format($chambre['prix'], 0, ',', ' ') ?> Ar</td>

                        <td><?= htmlspecialchars($chambre['statut']) ?></td>
                        <td>
                            <a href="/chambres/<?= $chambre['id'] ?>">Détail</a>

                            <?php if ($estAdmin): ?>
                                <a href="/chambres/<?= $chambre['id'] ?>/modifier">Modifier</a>
                                <form method="POST" action="/chambres/<?= $chambre['id'] ?>/supprimer" class="form-suppression">
                                    <button type="submit">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>


            </tbody>

        </table>

    <?php endif; ?>

    <?php if ($estAdmin): ?>
        <p><a class="button-link" href="/chambres/ajouter">Ajouter une chambre</a></p>
    <?php endif; ?>

    <!-- Pagination -->
    <br>

    <?php if ($pages > 1): ?>

        <?php if ($pageActuelle > 1): ?>

            <?php
            $parametresPrecedents = $filtres;
            $parametresPrecedents['page'] = $pageActuelle - 1;
            ?>

            <a href="/chambres?<?= htmlspecialchars(http_build_query($parametresPrecedents)) ?>">
                Précédent
            </a>

        <?php endif; ?>

        Page <?= $pageActuelle ?> / <?= $pages ?>

        <?php if ($pageActuelle < $pages): ?>

            <?php
            $parametresSuivants = $filtres;
            $parametresSuivants['page'] = $pageActuelle + 1;
            ?>

            <a href="/chambres?<?= htmlspecialchars(http_build_query($parametresSuivants)) ?>">
                Suivant
            </a>

        <?php endif; ?>

    <?php endif; ?>
    <script nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>" src="/assets/js/suppression.js"></script>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>
