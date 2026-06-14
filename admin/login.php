<?php
session_start();

require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$message = '';

if (estPost()) {
    if (isset($_POST['login'])) {
    $login = trim($_POST['login']);
} else {
    $login = '';
}

if (isset($_POST['mot_de_passe'])) {
    $motDePasse = $_POST['mot_de_passe'];
} else {
    $motDePasse = '';
}

    $sql = "SELECT * FROM utilisateur WHERE login = :login AND actif = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['login' => $login]);
    $utilisateur = $stmt->fetch();

    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        $_SESSION['admin_id'] = $utilisateur['id_utilisateur'];
        $_SESSION['admin_login'] = $utilisateur['login'];
        rediriger('dashboard.php');
    } else {
        $message = 'Identifiants invalides.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="conteneur-admin">
        <h2>Connexion administrateur</h2>

        <?php if ($message): ?>
            <p class="message-erreur"><?= e($message) ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="login">Login</label>
            <input type="text" name="login" id="login" required>

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe" required>

            <button type="submit">Se connecter</button>
        </form>

        <p><a href="../index.php">Retour au site</a></p>
    </div>
</body>
</html>
