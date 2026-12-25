<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';
$titre = "Inscription";
$erreurs = [];
$succes = false;
$nom = $email = $age = "";
$choix = $_GET['abonnement'] ?? '';
$choix = is_string($choix) ? $choix : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    foreach (['nom', 'email', 'age', 'abonnement'] as $champ) {
        if (!is_string($_POST[$champ] ?? '')) {
            $_POST[$champ] = '';
        }
    }
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $choix = $_POST['abonnement'] ?? '';

    if ($nom === '' || mb_strlen($nom) > 100) {
        $erreurs[] = "Veuillez saisir un nom valide.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $erreurs[] = "Adresse e-mail invalide.";
    }
    if (filter_var($age, FILTER_VALIDATE_INT) === false || (int)$age < 16 || (int)$age > 100) {
        $erreurs[] = "L'âge doit être compris entre 16 et 100 ans.";
    }
    if (!isset($abonnements[$choix])) {
        $erreurs[] = "Veuillez choisir un abonnement.";
    }

    if (!$erreurs) {
        $stmt = $pdo->prepare("INSERT INTO inscriptions (nom, email, age, id_abonnement) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $email, (int)$age, (int)$choix]);
        $succes = true;
        $nom = $email = $age = "";
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <h1>Inscription</h1>
    <p>Remplissez le formulaire pour enregistrer votre demande.</p>
</section>

<section class="form-panel">
    <?php if ($succes): ?>
        <div class="alert success">Inscription enregistrée avec succès !</div>
    <?php endif; ?>

    <?php if ($erreurs): ?>
        <div class="alert error">
            <ul>
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="inscription.php" id="form-inscription">
        <?= champ_csrf() ?>
        <label>Nom complet
            <input type="text" name="nom" value="<?= e($nom) ?>" maxlength="100" required>
        </label>
        <label>Adresse e-mail
            <input type="email" name="email" value="<?= e($email) ?>" maxlength="150" required>
        </label>
        <label>Âge
            <input type="number" name="age" value="<?= e($age) ?>" min="16" max="100" required>
        </label>
        <label>Abonnement
            <select name="abonnement" id="abonnement" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($abonnements as $code => $offre): ?>
                    <option value="<?= e($code) ?>" <?= (string)$choix === (string)$code ? 'selected' : '' ?>>
                        <?= e($offre['nom']) ?> — <?= number_format($offre['prix'], 0, ',', ' ') ?> DH
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <p id="prix-selectionne" class="price-hint" aria-live="polite"></p>
        <button class="btn" type="submit">Valider mon inscription</button>
    </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>