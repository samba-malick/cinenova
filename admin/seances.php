<?php
require_once 'verif_admin.php';
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$sql = "SELECT s.id_seance, s.date_seance, s.heure_seance, s.version_film,
               f.titre, sa.nom_salle
        FROM seance s
        JOIN film f ON s.id_film = f.id_film
        JOIN salle sa ON s.id_salle = sa.id_salle
        ORDER BY s.date_seance, s.heure_seance";
$seances = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des séances</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="conteneur-admin">
    <h2>Gestion des séances</h2>

    <p>
        <a href="dashboard.php">Retour</a> |
        <a href="ajout_seance.php">Ajouter une séance</a>
    </p>

    <table>
        <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Film</th>
            <th>Salle</th>
            <th>Version</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($seances as $seance): ?>
            <tr>
                <td><?= e($seance['date_seance']) ?></td>
                <td><?= substr(e($seance['heure_seance']), 0, 5) ?></td>
                <td><?= e($seance['titre']) ?></td>
                <td><?= e($seance['nom_salle']) ?></td>
                <td><?= e($seance['version_film']) ?></td>
                <td>
                    <a href="modifier_seance.php?id=<?= (int)$seance['id_seance'] ?>">Modifier</a>
                    <a href="supprimer_seance.php?id=<?= (int)$seance['id_seance'] ?>" onclick="return confirm('Supprimer cette séance ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
