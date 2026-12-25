<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM inscriptions WHERE id = ?');
$stmt->execute([$id]);
$ligne = $stmt->fetch();
if (!$ligne) {
    http_response_code(404);
    exit('Inscription introuvable.');
}

$erreurs = [];
$nom = $ligne['nom'];
$email = $ligne['email'];
$age = $ligne['age'];
$choix = $ligne['id_abonnement'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    foreach (['nom', 'email', 'age', 'abonnement'] as $champ) {
        if (!is_string($_POST[$champ] ?? '')) {
            $_POST[$champ] = '';
        }
    }
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = $_POST['age'] ?? '';
    $choix = $_POST['abonnement'] ?? '';

    if ($nom === '' || mb_strlen($nom) > 100) $erreurs[] = 'Nom invalide.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $erreurs[] = 'E-mail invalide.';
    if (filter_var($age, FILTER_VALIDATE_INT) === false || (int)$age < 16 || (int)$age > 100) $erreurs[] = 'Âge invalide.';
    if (!isset($abonnements[$choix])) $erreurs[] = 'Abonnement invalide.';

    if (!$erreurs) {
        $stmt = $pdo->prepare('UPDATE inscriptions SET nom = ?, email = ?, age = ?, id_abonnement = ? WHERE id = ?');
        $stmt->execute([$nom, $email, (int)$age, (int)$choix, $id]);
        header('Location: admin.php');
        exit;
    }
}

$titre = 'Modifier une inscription';
include __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><h1>Modifier une inscription</h1></section>
<section class="form-panel">
<?php if ($erreurs): ?><div class="alert error"><?= e(implode(' ', $erreurs)) ?></div><?php endif; ?>
<form method="post">
  <?= champ_csrf() ?>
  <label>Nom complet<input name="nom" value="<?= e($nom) ?>" maxlength="100" required></label>
  <label>E-mail<input type="email" name="email" value="<?= e($email) ?>" maxlength="150" required></label>
  <label>Âge<input type="number" name="age" value="<?= e($age) ?>" min="16" max="100" required></label>
  <label>Abonnement<select name="abonnement" required>
    <?php foreach ($abonnements as $code => $offre): ?>
      <option value="<?= (int)$code ?>" <?= (string)$choix === (string)$code ? 'selected' : '' ?>><?= e($offre['nom']) ?></option>
    <?php endforeach; ?>
  </select></label>
  <button class="btn" type="submit">Enregistrer</button>
  <a href="admin.php">Annuler</a>
</form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>