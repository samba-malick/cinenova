<?php
require_once 'verif_admin.php';
require_once __DIR__ . '/../includes/fonctions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="conteneur-admin">
        <h2>Tableau de bord</h2>
        <p>Bienvenue <?= e($_SESSION['admin_login']) ?></p>

        <ul>
            <li><a href="films.php">Gérer les films</a></li>
            <li><a href="seances.php">Gérer les séances</a></li>
            <li><a href="logout.php">Déconnexion</a></li>
        </ul>
    </div>
</body>
</html>
