<?php
require_once 'verif_admin.php';
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('Film introuvable.');
}

$stmt = $pdo->prepare("SELECT * FROM film WHERE id_film = :id");
$stmt->execute(['id' => $id]);
$film = $stmt->fetch();

if (!$film) {
    die('Film introuvable.');
}

$genres = $pdo->query("SELECT id_genre, nom_genre FROM genre ORDER BY nom_genre")->fetchAll();
$erreur = '';

if (estPost()) {
    $titre = isset($_POST['titre']) ? $_POST['titre']: '');
    $synopsis = isset($_POST['synopsis']) ? $_POST['synopsis'] : '';
    $duree = isset($_POST['duree']) ? $_POST['duree'] : '';
    $dateSortie = isset($_POST['dateSortie']) ? trim($_POST['dateSortie']) : 'VF';
    $realisateur = isset($_POST['realisateur']) ? (int)$_POST['realisateur'] : 0;
    $idGenre = isset($_POST['idGenre']) ? (int)$_POST['idGenre'] : 0;

    $publie = isset($_POST['publie']) ? 1 : 0;

    if ($titre === '' || $synopsis === '' || $duree <= 0 || $idGenre <= 0) {
        $erreur = 'Veuillez remplir correctement les champs obligatoires.';
    } else {
        $sql = "UPDATE film
                SET titre = :titre,
                    synopsis = :synopsis,
                    duree = :duree,
                    date_sortie = :date_sortie,
                    realisateur = :realisateur,
                    id_genre = :id_genre,
                    publie = :publie
                WHERE id_film = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'titre' => $titre,
            'synopsis' => $synopsis,
            'duree' => $duree,
            'date_sortie' => $dateSortie,
            'realisateur' => $realisateur,
            'id_genre' => $idGenre,
            'publie' => $publie,
            'id' => $id
        ]);

        rediriger('films.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un film</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="conteneur-admin">
    <h2>Modifier un film</h2>

    <?php if ($erreur): ?>
        <p class="message-erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre" value="<?= e($film['titre']) ?>" required>

        <label for="synopsis">Synopsis</label>
        <textarea name="synopsis" id="synopsis" required><?= e($film['synopsis']) ?></textarea>

        <label for="duree">Durée (minutes)</label>
        <input type="number" name="duree" id="duree" min="1" value="<?= (int)$film['duree'] ?>" required>

        <label for="date_sortie">Date de sortie</label>
        <input type="date" name="date_sortie" id="date_sortie" value="<?= e($film['date_sortie']) ?>">

        <label for="realisateur">Réalisateur</label>
        <input type="text" name="realisateur" id="realisateur" value="<?= e($film['realisateur']) ?>">

        <label for="id_genre">Genre</label>
        <select name="id_genre" id="id_genre" required>
            <?php foreach ($genres as $genre): ?>
                <option value="<?= (int)$genre['id_genre'] ?>" <?= ((int)$genre['id_genre'] === (int)$film['id_genre']) ? 'selected' : '' ?>>
                    <?= e($genre['nom_genre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>
            <input type="checkbox" name="publie" <?= $film['publie'] ? 'checked' : '' ?>> Publier le film
        </label>

        <button type="submit">Mettre à jour</button>
    </form>

    <p><a href="films.php">Retour</a></p>
</div>
</body>
</html>
