<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
$titre = "Catalogue";
include __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">NOS FORMULES</span><h1>Catalogue des abonnements</h1><p>Choisissez la formule qui vous convient</p></section>
<div class="cards pricing">
<?php foreach ($abonnements as $code => $offre): ?>
  <article class="card price-card">
    <span class="eyebrow"><?= e($offre['duree']) ?></span>
    <h2><?= e($offre['nom']) ?></h2>
    <p class="price"><?= number_format($offre['prix'], 0, ',', ' ') ?> <small>DH</small></p>
    <p><?= e($offre['description']) ?></p>
    <a class="btn btn-outline" href="inscription.php?abonnement=<?= e($code) ?>">Choisir cette formule</a>
  </article>
<?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>