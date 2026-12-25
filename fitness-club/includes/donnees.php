<?php
$abonnements = [];
foreach ($pdo->query('SELECT id, nom, duree, prix, description FROM abonnements ORDER BY id')->fetchAll() as $offre) {
    $abonnements[$offre['id']] = $offre;
}
