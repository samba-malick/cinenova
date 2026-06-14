<?php
require_once 'verif_admin.php';
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$sql = "SELECT f.id_film, f.titre, g.nom_genre, f.publie
        FROM film f
        JOIN genre g ON f.id_genre = g.id_genre
        ORDER BY f.titre";
$films = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des films</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="conteneur-admin">
        <h2>Gestion des films</h2>

        <p>
            <a href="dashboard.php">Retour</a> |
            <a href="ajout_film.php">Ajouter un film</a>
        </p>

        <table>
            <tr>
                <th>Titre</th>
                <th>Genre</th>
                <th>Publié</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($films as $film): ?>
                <tr>
                    <td><?= e($film['titre']) ?></td>
                    <td><?= e($film['nom_genre']) ?></td>
                    <td><?= $film['publie'] ? 'Oui' : 'Non' ?></td>
                    <td>
                        <a href="modifier_film.php?id=<?= (int)$film['id_film'] ?>">Modifier</a>
                        <a href="supprimer_film.php?id=<?= (int)$film['id_film'] ?>" onclick="return confirm('Supprimer ce film ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
