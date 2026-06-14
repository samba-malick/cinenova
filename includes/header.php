<?php
if (!isset($titrePage)) {
    $titrePage = 'CinéNova';
}
require_once __DIR__ . '/fonctions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= e($titrePage) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <h1>CinéNova</h1>
    <?php include __DIR__ . '/menu.php'; ?>
</header>
<main>
