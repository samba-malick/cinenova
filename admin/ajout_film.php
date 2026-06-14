<?php
require_once 'verif_admin.php';
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$genres = $pdo->query("SELECT id_genre, nom_genre FROM genre ORDER BY nom_genre")->fetchAll();
$erreur = '';

if (estPost()) {
    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $synopsis = isset($_POST['synopsis']) ? trim($_POST['synopsis']) : '';
    $duree = isset($_POST['duree']) ? (int)$_POST['duree'] : 0;
    $realisateur = isset($_POST['realisateur']) ? trim($_POST['realisateur']) : '';
    $idGenre = isset($_POST['id_genre']) ? (int)$_POST['id_genre'] : 0;
    $publie = isset($_POST['publie']) ? 1 : 0;

    if ($titre === '' || $synopsis === '' || $duree <= 0 || $idGenre <= 0) {
        $erreur = 'Veuillez remplir correctement les champs obligatoires.';
    } else {
        $sql = "INSERT INTO film (titre, synopsis, duree, date_sortie, realisateur, id_genre, publie)
                VALUES (:titre, :synopsis, :duree, :date_sortie, :realisateur, :id_genre, :publie)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'titre' => $titre,
            'synopsis' => $synopsis,
            'duree' => $duree,
            'date_sortie' => $dateSortie,
            'realisateur' => $realisateur,
            'id_genre' => $idGenre,
            'publie' => $publie
        ]);

        rediriger('films.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un film</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="conteneur-admin">
    <h2>Ajouter un film</h2>

    <?php if ($erreur): ?>
        <p class="message-erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre" required>

        <label for="synopsis">Synopsis</label>
        <textarea name="synopsis" id="synopsis" required></textarea>

        <label for="duree">Durée (minutes)</label>
        <input type="number" name="duree" id="duree" min="1" required>

        <label for="date_sortie">Date de sortie</label>
        <input type="date" name="date_sortie" id="date_sortie">

        <label for="realisateur">Réalisateur</label>
        <input type="text" name="realisateur" id="realisateur">

        <label for="id_genre">Genre</label>
        <select name="id_genre" id="id_genre" required>
            <option value="">Choisir un genre</option>
            <?php foreach ($genres as $genre): ?>
                <option value="<?= (int)$genre['id_genre'] ?>"><?= e($genre['nom_genre']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>
            <input type="checkbox" name="publie" checked> Publier le film
        </label>

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="films.php">Retour</a></p>
</div>
</body>
</html>
