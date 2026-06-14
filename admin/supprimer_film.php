<?php
require_once 'verif_admin.php';
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM film WHERE id_film = :id");
    $stmt->execute(['id' => $id]);
}

rediriger('films.php');
