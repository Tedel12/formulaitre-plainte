<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    die('ID de plainte manquant.');
}

$complaint_id = intval($_GET['id']);

// Récupérer les infos personnelles
$stmt = $pdo->prepare("SELECT * FROM personal_info WHERE complaint_id = ?");
$stmt->execute([$complaint_id]);
$personal = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer les détails de la plainte
$stmt = $pdo->prepare("SELECT * FROM complaint_details WHERE complaint_id = ?");
$stmt->execute([$complaint_id]);
$details = $stmt->fetch(PDO::FETCH_ASSOC);

// Si formulaire de confirmation soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ici on peut marquer la plainte comme "validée"
    $stmt = $pdo->prepare("UPDATE complaints SET status = 'validée' WHERE id = ?");
    $stmt->execute([$complaint_id]);

    header("Location: confirmation_finale.php?id=$complaint_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Confirmation de la plainte</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>Étape 3 : Vérifiez vos informations</h2>

    <h3>Informations personnelles</h3>
    <ul>
        <li><strong>Nom complet :</strong> <?= htmlspecialchars($personal['nom_complet']) ?></li>
        <li><strong>Email :</strong> <?= htmlspecialchars($personal['email']) ?></li>
        <li><strong>Téléphone :</strong> <?= htmlspecialchars($personal['telephone']) ?></li>
        <?php if (!empty($personal['matricule'])): ?>
            <li><strong>Matricule :</strong> <?= htmlspecialchars($personal['matricule']) ?></li>
        <?php endif; ?>
        <?php if (!empty($personal['departement'])): ?>
            <li><strong>Département :</strong> <?= htmlspecialchars($personal['departement']) ?></li>
        <?php endif; ?>
        <?php if (!empty($personal['niveau'])): ?>
            <li><strong>Niveau :</strong> <?= htmlspecialchars($personal['niveau']) ?></li>
        <?php endif; ?>
        <?php if (!empty($personal['lien_parent'])): ?>
            <li><strong>Lien parent :</strong> <?= htmlspecialchars($personal['lien_parent']) ?></li>
        <?php endif; ?>
        <?php if (!empty($personal['poste'])): ?>
            <li><strong>Poste / Fonction :</strong> <?= htmlspecialchars($personal['poste']) ?></li>
        <?php endif; ?>
        <?php if (!empty($personal['organisation'])): ?>
            <li><strong>Organisation :</strong> <?= htmlspecialchars($personal['organisation']) ?></li>
        <?php endif; ?>
    </ul>

    <?php if ($details): ?>
    <h3>Détails de la plainte</h3>
    <ul>
        <li><strong>Type de plainte :</strong> <?= htmlspecialchars($details['type_plainte']) ?></li>
        <li><strong>Contre / Avec :</strong> <?= htmlspecialchars($details['contre']) ?></li>
        <li><strong>Description :</strong> <?= nl2br(htmlspecialchars($details['description'])) ?></li>
        <?php 
        if (!empty($details['files'])): 
            $files = json_decode($details['files'], true); 
        ?>
            <li><strong>Fichiers joints :</strong>
                <ul>
                    <?php foreach ($files as $file): ?>
                        <li><a href="<?= htmlspecialchars($file) ?>" target="_blank"><?= basename($file) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endif; ?>
    </ul>
    <?php endif; ?>

    <form method="POST">
        <div class="btn-container">
            <a href="etape2.php?id=<?= $complaint_id ?>" class="prev" style="text-decoration:none;padding:10px 20px;background:#28a745;color:#fff;border-radius:8px;">← Retour</a>
            <button type="submit" class="submit">Confirmer & Valider</button>
        </div>
    </form>
</div>
</body>
</html>
