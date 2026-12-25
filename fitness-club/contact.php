<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
$titre = "Contact";
$erreurs = [];
$succes = false;
$nom = $email = $message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    foreach (['nom', 'email', 'message'] as $champ) {
        if (!is_string($_POST[$champ] ?? '')) {
            $_POST[$champ] = '';
        }
    }
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($nom === '' || mb_strlen($nom) > 100) $erreurs[] = "Veuillez saisir un nom valide.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $erreurs[] = "Adresse e-mail invalide.";
    if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) $erreurs[] = "Le message doit contenir entre 10 et 2000 caractères.";

    if (!$erreurs) {
        $stmt = $pdo->prepare("INSERT INTO contacts (nom, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $email, $message]);
        $succes = true;
        $nom = $email = $message = "";
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">ÉCRIVEZ-NOUS</span><h1>Contact</h1><p>Une question ? Envoyez-nous un message.</p></section>
<section class="form-panel">
<?php if ($succes): ?><div class="alert success">Votre message a bien été enregistré.</div><?php endif; ?>
<?php if ($erreurs): ?><div class="alert error"><ul><?php foreach ($erreurs as $erreur): ?><li><?= e($erreur) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="contact.php">
  <?= champ_csrf() ?>
  <label>Nom<input name="nom" value="<?= e($nom) ?>" required maxlength="100"></label>
  <label>E-mail<input type="email" name="email" value="<?= e($email) ?>" required maxlength="150"></label>
  <label>Message<textarea name="message" rows="5" required maxlength="2000"><?= e($message) ?></textarea></label>
  <button class="btn" type="submit">Envoyer le message</button>
</form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>