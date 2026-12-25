<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

$titre = "Créer un compte";
$erreurs = [];
$succes = false;
$nom = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    // Refuse les valeurs qui ne sont pas du texte
    foreach (['nom', 'email', 'motdepasse', 'confirmation'] as $champ) {
        if (!is_string($_POST[$champ] ?? '')) {
            $_POST[$champ] = '';
        }
    }
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motdepasse = $_POST['motdepasse'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($nom === '' || mb_strlen($nom) > 100) $erreurs[] = "Nom invalide.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $erreurs[] = "E-mail invalide.";
    if (strlen($motdepasse) < 8 || strlen($motdepasse) > 72) $erreurs[] = "Le mot de passe doit contenir entre 8 et 72 octets.";
    if ($motdepasse !== $confirmation) $erreurs[] = "Les mots de passe ne correspondent pas.";

    if (!$erreurs) {
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreurs[] = "Cette adresse e-mail est déjà utilisée.";
        } else {
            $hash = password_hash($motdepasse, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $hash]);
            $succes = true;
            $nom = $email = '';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><h1>Créer un compte</h1></section>
<section class="form-panel narrow">
<?php if ($succes): ?><div class="alert success">Compte créé avec succès.</div><?php endif; ?>
<?php if ($erreurs): ?><div class="alert error"><ul><?php foreach ($erreurs as $erreur): ?><li><?= e($erreur) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post">
  <?= champ_csrf() ?>
  <label>Nom complet<input name="nom" value="<?= e($nom) ?>" maxlength="100" required></label>
  <label>E-mail<input type="email" name="email" value="<?= e($email) ?>" maxlength="150" required></label>
  <label>Mot de passe<input type="password" name="motdepasse" autocomplete="new-password" required></label>
  <label>Confirmer le mot de passe<input type="password" name="confirmation" autocomplete="new-password" required></label>
  <button class="btn" type="submit">Créer mon compte</button>
</form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>