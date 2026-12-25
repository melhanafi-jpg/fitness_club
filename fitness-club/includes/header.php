<?php
$titre = $titre ?? 'FITNESS CLUB';
$page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titre) ?> | FITNESS CLUB</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <a class="logo" href="index.php">
    <span>FC</span> FITNESS CLUB
  </a>

  <button class="menu-toggle" id="menu-toggle"
          aria-label="Ouvrir le menu" aria-expanded="false">☰</button>

  <nav class="nav" id="navigation">
    <a class="<?= $page === 'index.php' ? 'active' : '' ?>"
       href="index.php">Accueil</a>

    <a class="<?= $page === 'catalogue.php' ? 'active' : '' ?>"
       href="catalogue.php">Abonnements</a>

    <a class="<?= $page === 'apropos.php' ? 'active' : '' ?>"
       href="apropos.php">À propos</a>

    <a class="<?= $page === 'contact.php' ? 'active' : '' ?>"
       href="contact.php">Contact</a>

    <a class="<?= $page === 'inscription.php' ? 'active' : '' ?>"
       href="inscription.php">Inscription</a>

    <a class="<?= $page === 'login.php' || $page === 'admin.php' ? 'active' : '' ?>"
       href="login.php">Administration</a>

    <a class="nav-cta" href="register.php">Créer un compte</a>
  </nav>
</header>

<main class="container">