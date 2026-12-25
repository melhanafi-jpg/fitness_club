<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}
$erreur = '';
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    $identifiant = trim($_POST['identifiant'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($identifiant === '' || $mot_de_passe === '') {
        $erreur = "Remplis tous les champs.";
    } else {

        $sql = "SELECT id, identifiant, mot_de_passe
                FROM administrateurs
                WHERE identifiant = :identifiant";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'identifiant' => $identifiant
        ]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {

            session_regenerate_id(true);
            $_SESSION['admin'] = $admin['identifiant'];

            header("Location: admin.php");
            exit();

        } else {
            $erreur = "Identifiant ou mot de passe incorrect.";
        }
    }
}

$titre = 'Connexion administrateur';
require_once __DIR__ . '/includes/header.php';
?>

<h1>Connexion administrateur</h1>

<?php if ($erreur !== ''): ?>
    <p class="alert error"><?= e($erreur) ?></p>
<?php endif; ?>

<form action="login.php" method="POST">
    <?= champ_csrf() ?>

    <label for="identifiant">Identifiant</label>
    <input type="text"
           id="identifiant"
           name="identifiant"
           value="<?= e($identifiant) ?>"
           required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password"
           id="mot_de_passe"
           name="mot_de_passe"
           required>

    <button type="submit" class="btn btn-primary">
        Se connecter
    </button>

</form>

<?php
require_once __DIR__ . '/includes/footer.php';
?>