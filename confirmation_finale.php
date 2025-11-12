<?php
// confirmation_finale.php
require_once 'config.php';

if (!isset($_GET['id'])) {
    die('ID de plainte manquant.');
}

$complaint_id = intval($_GET['id']);

// Récupérer infos de la plainte (optionnel)
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE id = ?");
$stmt->execute([$complaint_id]);
$complaint = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Plainte reçue</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container" style="text-align:center;">
    <div class="logo" style="margin-bottom:20px;">
        <img src="assets/logo.png" alt="Logo Université" style="max-height:80px;">
    </div>

    <h2>Votre plainte a été bien reçue</h2>
    <p>Merci pour votre soumission. Votre numéro de plainte est : <strong><?= htmlspecialchars($complaint_id) ?></strong></p>
    <p>Nous traiterons votre demande dans les meilleurs délais.</p>

    <a href="index.php" style="display:inline-block;margin-top:20px;padding:10px 20px;background:#007bff;color:#fff;border-radius:8px;text-decoration:none;">Soumettre une nouvelle plainte</a>
</div>
</body>
</html>
