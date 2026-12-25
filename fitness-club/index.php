<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
$titre = "Accueil";
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-content">
    <span class="eyebrow">FITNESS CLUB</span>
    <h1>Votre énergie<br><span>Vos objectifs</span></h1>
    <p>Un espace motivant, des équipements modernes et des abonnements adaptés à votre rythme</p>
    <a class="btn" href="inscription.php">Rejoindre le club</a>
  </div>
  <div class="hero-card">
    <div class="hero-circle">FC</div>
    <h2>Commencez aujourd'hui</h2>
    <p>Chaque séance vous rapproche de vos objectifs</p>
  </div>
</section>
<section class="section">
  <div class="section-heading"><span class="eyebrow">POURQUOI NOUS CHOISIR</span><h2>Tout pour progresser</h2></div>
  <div class="cards">
    <article class="card"><div class="card-icon">01</div><h3>Équipements modernes</h3><p>Des espaces adaptés à différents types d'entraînement</p></article>
    <article class="card"><div class="card-icon">02</div><h3>Accompagnement</h3><p>Progressez à votre rythme avec des conseils adaptés</p></article>
    <article class="card"><div class="card-icon">03</div><h3>Abonnements flexibles</h3><p>Choisissez la durée qui correspond à vos besoins</p></article>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>