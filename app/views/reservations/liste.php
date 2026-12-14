<?php
var_dump($_SESSION['utilisateur']);

$role = $_SESSION['utilisateur']['role'] ?? null;
$estAdmin = $role === 'admin';
$clientReservation = $clientReservation ?? ($role === 'client');
$baseReservations = $clientReservation ? '/client/reservations' : '/reservations';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des réservations</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <h1>Liste des réservations</h1>

    <!-- =====================================
         RECHERCHE, FILTRE ET TRI
    ====================================== -->

    <form method="GET" action="<?= $baseReservations ?>">

        <!-- Recherche -->
        <input type="text" name="recherche" placeholder="Nom du client ou numéro de chambre"
            value="<?= htmlspecialchars($filtres['recherche']) ?>">

        <!-- Filtre par statut -->
        <select name="statut">

            <option value="">Tous les statuts</option>

            <option value="confirmee" <?= $filtres['statut'] === 'confirmee' ? 'selected' : '' ?>>
                Confirmée
            </option>

            <option value="annulee" <?= $filtres['statut'] === 'annulee' ? 'selected' : '' ?>>
                Annulée
            </option>

            <option value="terminee" <?= $filtres['statut'] === 'terminee' ? 'selected' : '' ?>>
                Terminée
            </option>

        </select>

        <!-- Tri -->
        <select name="tri">

            <option value="arrivee" <?= $filtres['tri'] === 'arrivee' ? 'selected' : '' ?>>
                Date d'arrivée
            </option>

            <option value="depart" <?= $filtres['tri'] === 'depart' ? 'selected' : '' ?>>
                Date de départ
            </option>

            <option value="statut" <?= $filtres['tri'] === 'statut' ? 'selected' : '' ?>>
                Statut
            </option>

            <option value="client" <?= $filtres['tri'] === 'client' ? 'selected' : '' ?>>
                Nom du client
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

        <a href="<?= $baseReservations ?>">Réinitialiser</a>

    </form>

    <hr>

    <p>
        Nombre total de réservations : <?= $total ?>
    </p>

    <!-- =====================================
         AFFICHAGE DES RESERVATIONS
    ====================================== -->

    <?php if (empty($reservations)): ?>

        <p>Aucune réservation trouvée.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Chambre</th>
                    <th>Prix</th>
                    <th>Date d'arrivée</th>
                    <th>Date de départ</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($reservations as $reservation): ?>

                    <tr>

                        <td>
                            <?= (int) $reservation['id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($reservation['nom_client']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($reservation['numero_chambre']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars((string) $reservation['prix']) ?> Ar
                        </td>

                        <td>
                            <?= htmlspecialchars($reservation['date_arrivee']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($reservation['date_depart']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($reservation['statut']) ?>
                        </td>
                        <td>
                            <a href="<?= $baseReservations ?>/<?= $reservation['id'] ?>">Voir détail</a>
                            <?php if (!$clientReservation): ?>
                                <a href="/reservations/<?= $reservation['id'] ?>/modifier">Modifier</a>
                            <?php endif; ?>
                            <?php if ($estAdmin && !$clientReservation): ?>
                                <form method="POST" action="/reservations/<?= $reservation['id'] ?>/supprimer"
                                    class="form-suppression">

                                    <button type="submit">Supprimer</button>

                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

    <?php if ($clientReservation): ?>
        <p><a class="button-link" href="/client/reservations/ajouter">Réserver une chambre</a></p>
    <?php elseif ($role === 'receptionniste'): ?>
        <p><a class="button-link" href="/reservations/ajouter">Ajouter une réservation</a></p>
    <?php endif; ?>

    <!-- =====================================
         PAGINATION
    ====================================== -->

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