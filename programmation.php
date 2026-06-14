<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'Programmation - CinéNova';
if (isset($_GET['date'])) {
    $date = $_GET['date'];
} else {
    $date = date('Y-m-d');
}

$sql = "SELECT s.date_seance, s.heure_seance, s.version_film,
               f.titre, f.id_film, sa.nom_salle
        FROM seance s
        JOIN film f ON s.id_film = f.id_film
        JOIN salle sa ON s.id_salle = sa.id_salle
        WHERE s.date_seance = :date AND f.publie = 1
        ORDER BY s.heure_seance";
$stmt = $pdo->prepare($sql);
$stmt->execute(['date' => $date]);
$seances = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<h2>Programmation</h2>

<form method="get">
    <label for="date">Choisir une date</label>
    <input type="date" name="date" id="date" value="<?= e($date) ?>">
    <button type="submit">Afficher</button>
</form>

<?php if ($seances): ?>
    <ul>
        <?php foreach ($seances as $seance): ?>
            <li>
                <?= substr(e($seance['heure_seance']), 0, 5) ?> -
                <a href="film.php?id=<?= (int)$seance['id_film'] ?>"><?= e($seance['titre']) ?></a>
                - <?= e($seance['nom_salle']) ?>
                - <?= e($seance['version_film']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune séance pour cette date.</p>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
