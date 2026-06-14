<?php
require_once __DIR__ . '/config/connexion.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = 'Recherche - CinéNova';
if (isset($_GET['motcle'])) {
    $motcle = trim($_GET['motcle']);
} else {
    $motcle = '';
}
$films = [];

if ($motcle !== '') {
    $sql = "SELECT f.id_film, f.titre, g.nom_genre
            FROM film f
            JOIN genre g ON f.id_genre = g.id_genre
            WHERE f.publie = 1 AND f.titre LIKE :motcle
            ORDER BY f.titre";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['motcle' => '%' . $motcle . '%']);
    $films = $stmt->fetchAll();
}

include __DIR__ . '/includes/header.php';
?>

<h2>Recherche de films</h2>

<form method="get">
    <label for="motcle">Titre du film</label>
    <input type="text" name="motcle" id="motcle" value="<?= e($motcle) ?>">
    <button type="submit">Rechercher</button>
</form>

<?php if ($motcle !== ''): ?>
    <h3>Résultats</h3>

    <?php if ($films): ?>
        <ul>
            <?php foreach ($films as $film): ?>
                <li>
                    <a href="film.php?id=<?= (int)$film['id_film'] ?>"><?= e($film['titre']) ?></a>
                    - <?= e($film['nom_genre']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Aucun résultat trouvé.</p>
    <?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
