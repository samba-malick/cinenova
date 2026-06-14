<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'Films - CinéNova';

$sql = "SELECT f.id_film, f.titre, f.duree, f.realisateur, g.nom_genre
        FROM film f
        JOIN genre g ON f.id_genre = g.id_genre
        WHERE f.publie = 1
        ORDER BY f.titre";
$films = $pdo->query($sql)->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<h2>Films à l’affiche</h2>

<?php if ($films): ?>
    <?php foreach ($films as $film): ?>
        <div class="bloc">
            <h3><?= e($film['titre']) ?></h3>
            <p><strong>Genre :</strong> <?= e($film['nom_genre']) ?></p>
            <p><strong>Durée :</strong> <?= (int)$film['duree'] ?> min</p>
            <p><strong>Réalisateur :</strong> <?= e($film['realisateur']) ?></p>
            <a href="film.php?id=<?= (int)$film['id_film'] ?>">Voir la fiche</a>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucun film publié.</p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
