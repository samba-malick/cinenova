<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('Film introuvable.');
}

$sqlFilm = "SELECT f.*, g.nom_genre
            FROM film f
            JOIN genre g ON f.id_genre = g.id_genre
            WHERE f.id_film = :id AND f.publie = 1";
$stmtFilm = $pdo->prepare($sqlFilm);
$stmtFilm->execute(['id' => $id]);
$film = $stmtFilm->fetch();

if (!$film) {
    die('Film introuvable.');
}

$titrePage = $film['titre'] . ' - CinéNova';

$sqlSeances = "SELECT s.date_seance, s.heure_seance, s.version_film, sa.nom_salle
               FROM seance s
               JOIN salle sa ON s.id_salle = sa.id_salle
               WHERE s.id_film = :id
               ORDER BY s.date_seance, s.heure_seance";
$stmtSeances = $pdo->prepare($sqlSeances);
$stmtSeances->execute(['id' => $id]);
$seances = $stmtSeances->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<h2><?= e($film['titre']) ?></h2>

<p><strong>Genre :</strong> <?= e($film['nom_genre']) ?></p>
<p><strong>Durée :</strong> <?= (int)$film['duree'] ?> min</p>
<p><strong>Date de sortie :</strong> <?= e($film['date_sortie']) ?></p>
<p><strong>Réalisateur :</strong> <?= e($film['realisateur']) ?></p>
<p><strong>Synopsis :</strong><br><?= nl2br(e($film['synopsis'])) ?></p>

<h3>Séances</h3>

<?php if ($seances): ?>
    <ul>
        <?php foreach ($seances as $seance): ?>
            <li>
                <?= e($seance['date_seance']) ?> à <?= substr(e($seance['heure_seance']), 0, 5) ?>
                - <?= e($seance['nom_salle']) ?>
                - <?= e($seance['version_film']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune séance prévue.</p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
