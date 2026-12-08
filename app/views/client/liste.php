<?php $estAdmin = ($_SESSION['utilisateur']['role'] ?? null) === 'admin'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des clients</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>Liste des clients</h1>

    <!-- =====================================
         RECHERCHE, FILTRE ET TRI
    ====================================== -->

    <form method="GET" action="/clients">

        <!-- Recherche -->
        <input type="text" name="recherche" placeholder="Nom, téléphone ou email"
            value="<?= htmlspecialchars($filtres['recherche']) ?>">

        <!-- Filtre -->
        <select name="coordonnees">

            <option value="">Toutes les coordonnées</option>

            <option value="avec" <?= $filtres['coordonnees'] === 'avec' ? 'selected' : '' ?>>
                Avec coordonnées
            </option>

            <option value="sans" <?= $filtres['coordonnees'] === 'sans' ? 'selected' : '' ?>>
                Sans coordonnées
            </option>

        </select>

        <!-- Tri -->
        <select name="tri">

            <option value="nom" <?= $filtres['tri'] === 'nom' ? 'selected' : '' ?>>
                Nom
            </option>

            <option value="telephone" <?= $filtres['tri'] === 'telephone' ? 'selected' : '' ?>>
                Téléphone
            </option>

            <option value="email" <?= $filtres['tri'] === 'email' ? 'selected' : '' ?>>
                Email
            </option>

        </select>

        <!-- Ordre -->
        <select name="ordre">

            <option value="ASC" <?= $filtres['ordre'] === 'ASC' ? 'selected' : '' ?>>
                Croissant
            </option>

            <option value="DESC" <?= $filtres['ordre'] === 'DESC' ? 'selected' : '' ?>>
                Décroissant
            </option>

        </select>

        <button type="submit">Rechercher</button>

        <a href="/clients">Réinitialiser</a>

    </form>

    <hr>

    <p>
        Nombre total de clients : <?= $total ?>
    </p>

    <!-- =====================================
         AFFICHAGE DES CLIENTS
    ====================================== -->

    <?php if (empty($clients)): ?>

        <p>Aucun client trouvé.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($clients as $client): ?>

                    <tr>

                        <td><?= (int) $client['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($client['nom']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($client['telephone'] ?? '') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($client['email'] ?? '') ?>
                        </td>
                        <td>
                            <a href="/clients/<?= $client['id'] ?>">Voir détail</a>
                            <a href="/clients/<?= $client['id'] ?>/modifier">Modifier</a>
                            <?php if ($estAdmin && empty($client['utilisateur_id'])): ?>
                                <form method="POST" action="/clients/<?= $client['id'] ?>/supprimer" class="form-suppression">
                                    <button type="submit">Supprimer</button>
                                </form>
                            <?php elseif ($estAdmin): ?>
                                <span title="Cette fiche est liée à un compte de connexion.">Compte associé</span>
                            <?php endif; ?>

                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>
    <?php endif; ?>

    <p><a class="button-link" href="/clients/ajouter">Ajouter un client</a></p>



    <div>

        <?php if ($pageActuelle > 1): ?>

            <a href="?<?= http_build_query(array_merge($filtres, [
                'page' => $pageActuelle - 1
            ])) ?>">
                Précédent
            </a>

        <?php endif; ?>

        <span>
            Page <?= $pageActuelle ?> / <?= $pages ?>
        </span>

        <?php if ($pageActuelle < $pages): ?>

            <a href="?<?= http_build_query(array_merge($filtres, [
                'page' => $pageActuelle + 1
            ])) ?>">
                Suivant
            </a>

        <?php endif; ?>

    </div>
    <script nonce="<?= htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8') ?>" src="/assets/js/suppression.js"></script>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>
