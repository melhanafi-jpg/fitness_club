<?php

require_once 'includes/config.php';
require_once 'includes/fonctions.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$limite = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$total = $pdo->query(
    "SELECT COUNT(*) FROM inscriptions"
)->fetchColumn();

$pages = max(1, ceil($total / $limite));

if ($page < 1) {
    $page = 1;
}

if ($page > $pages) {
    $page = $pages;
}

$offset = ($page - 1) * $limite;

$sql = "SELECT i.id, i.nom, i.email, i.age,
               a.nom AS abonnement, a.prix,
               i.date_inscription
        FROM inscriptions i
        JOIN abonnements a ON i.id_abonnement = a.id
        ORDER BY i.date_inscription DESC, i.id DESC
        LIMIT :limite OFFSET :offset";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<div class="container">

    <h1>Administration</h1>

       <form method="post" action="logout.php">
        <?= champ_csrf() ?>
        <button type="submit" class="btn btn-danger">Déconnexion</button>
    </form>

    <h2>Liste des inscriptions</h2>

    <p>Total des inscriptions : <?= $total ?></p>

    <table class="table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Age</th>
                <th>Abonnement</th>
                <th>Prix</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if (count($inscriptions) > 0): ?>

            <?php foreach ($inscriptions as $i): ?>

                <tr>
                    <td><?= $i['id'] ?></td>

                    <td><?= e($i['nom']) ?></td>

                    <td><?= e($i['email']) ?></td>

                    <td><?= e($i['age']) ?></td>

                    <td><?= e($i['abonnement']) ?></td>

                    <td><?= e($i['prix']) ?> DH</td>

                    <td><?= e($i['date_inscription']) ?></td>

                    <td>

                        <a href="modifier.php?id=<?= $i['id'] ?>"
                           class="btn btn-primary">
                            Modifier
                        </a>

                        <form action="supprimer.php"
                              method="POST"
                              style="display:inline;">
                              <?= champ_csrf() ?>

                            <input type="hidden"
                                   name="id"
                                   value="<?= $i['id'] ?>">

                            <button type="submit"
                                    class="btn btn-danger"
                                    onclick="return confirm('Confirmer la suppression ?')">
                                Supprimer
                            </button>

                        </form>

                    </td>
                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">
                    Aucune inscription disponible.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

    <div class="pagination">

        <?php if ($page > 1): ?>

            <a href="admin.php?page=<?= $page - 1 ?>">
                Précédent
            </a>

        <?php endif; ?>

        <?php for ($p = 1; $p <= $pages; $p++): ?>

            <a href="admin.php?page=<?= $p ?>">
                <?= $p ?>
            </a>

        <?php endfor; ?>

        <?php if ($page < $pages): ?>

            <a href="admin.php?page=<?= $page + 1 ?>">
                Suivant
            </a>

        <?php endif; ?>

    </div>

</div>

<?php
require_once 'includes/footer.php';
?>