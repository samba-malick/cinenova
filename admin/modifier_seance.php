<?php
require_once 'verif_admin.php';
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('Séance introuvable.');
}

$stmt = $pdo->prepare("SELECT * FROM seance WHERE id_seance = :id");
$stmt->execute(['id' => $id]);
$seance = $stmt->fetch();

if (!$seance) {
    die('Séance introuvable.');
}

$films = $pdo->query("SELECT id_film, titre FROM film ORDER BY titre")->fetchAll();
$salles = $pdo->query("SELECT id_salle, nom_salle FROM salle ORDER BY nom_salle")->fetchAll();

$erreur = '';

if (estPost()) {
    $dateSeance = isset($_POST['date_seance']) ? $_POST['date_seance'] : '';
    $heureSeance = isset($_POST['heure_seance']) ? $_POST['heure_seance'] : '';
    $versionFilm = isset($_POST['version_film']) ? trim($_POST['version_film']) : 'VF';
    $idFilm = isset($_POST['id_film']) ? (int)$_POST['id_film'] : 0;
    $idSalle = isset($_POST['id_salle']) ? (int)$_POST['id_salle'] : 0;

    if ($dateSeance === '' || $heureSeance === '' || $idFilm <= 0 || $idSalle <= 0) {
        $erreur = 'Veuillez remplir correctement les champs obligatoires.';
    } else {
        $sql = "UPDATE seance
                SET date_seance = :date_seance,
                    heure_seance = :heure_seance,
                    version_film = :version_film,
                    id_film = :id_film,
                    id_salle = :id_salle
                WHERE id_seance = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'date_seance' => $dateSeance,
            'heure_seance' => $heureSeance,
            'version_film' => $versionFilm,
            'id_film' => $idFilm,
            'id_salle' => $idSalle,
            'id' => $id
        ]);

        rediriger('seances.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une séance</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="conteneur-admin">
    <h2>Modifier une séance</h2>

    <?php if ($erreur): ?>
        <p class="message-erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="date_seance">Date</label>
        <input type="date" name="date_seance" id="date_seance" value="<?= e($seance['date_seance']) ?>" required>

        <label for="heure_seance">Heure</label>
        <input type="time" name="heure_seance" id="heure_seance" value="<?= e(substr($seance['heure_seance'], 0, 5)) ?>" required>

        <label for="version_film">Version</label>
        <input type="text" name="version_film" id="version_film" value="<?= e($seance['version_film']) ?>">

        <label for="id_film">Film</label>
        <select name="id_film" id="id_film" required>
            <?php foreach ($films as $film): ?>
                <option value="<?= (int)$film['id_film'] ?>" <?= ((int)$film['id_film'] === (int)$seance['id_film']) ? 'selected' : '' ?>>
                    <?= e($film['titre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="id_salle">Salle</label>
        <select name="id_salle" id="id_salle" required>
            <?php foreach ($salles as $salle): ?>
                <option value="<?= (int)$salle['id_salle'] ?>" <?= ((int)$salle['id_salle'] === (int)$seance['id_salle']) ? 'selected' : '' ?>>
                    <?= e($salle['nom_salle']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Mettre à jour</button>
    </form>

    <p><a href="seances.php">Retour</a></p>
</div>
</body>
</html>
