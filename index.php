<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'Accueil - CinéNova';

$sql = "SELECT f.id_film, f.titre, f.affiche, g.nom_genre
        FROM film f
        JOIN genre g ON f.id_genre = g.id_genre
        WHERE f.publie = 1
        ORDER BY f.coup_de_coeur DESC, f.titre ASC
        LIMIT 6";
$films = $pdo->query($sql)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<h2>Bienvenue au cinéma CinéNova</h2>
<p>Consultez nos films à l’affiche et notre programmation sur plusieurs semaines.</p>

<h3>Films à l’affiche</h3>

<div class="grille-films">
    <?php foreach ($films as $film): ?>
        <div class="carte-film">
            <h4><?= e($film['titre']) ?></h4>
            <p><?= e($film['nom_genre']) ?></p>
            <a href="film.php?id=<?= (int)$film['id_film'] ?>">Voir la fiche</a>
        </div>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
