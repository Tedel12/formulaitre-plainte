<?php
require_once 'config.php';

// Récupérer l'ID de la plainte depuis l'URL
$complaint_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$complaint_id) {
    die("ID de plainte manquant.");
}

// Récupérer l'acteur depuis la première étape
$stmt = $pdo->prepare("SELECT actor_id FROM complaints WHERE id = ?");
$stmt->execute([$complaint_id]);
$complaint = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$complaint) {
    die("Plainte introuvable.");
}

$actor_id = $complaint['actor_id'];

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type_plainte = isset($_POST['type_plainte']) ? $_POST['type_plainte'] : null;
    $description = isset($_POST['description']) ? $_POST['description'] : null;
    $contre = isset($_POST['contre']) ? $_POST['contre'] : null;
    $pays = isset($_POST['pays']) ? $_POST['pays'] : null;

    // Gestion upload
    $uploads = null;
    if(isset($_FILES['files'])) {
        $uploads = [];
        foreach($_FILES['files']['tmp_name'] as $key => $tmp_name){
            $filename = basename($_FILES['files']['name'][$key]);
            $target = "uploads/" . uniqid() . "_" . $filename;
            if(move_uploaded_file($tmp_name, $target)){
                $uploads[] = $target;
            }
        }
        $uploads = implode(",", $uploads);
    }

    // Validation
    if(empty($type_plainte) || empty($description)){
        die("Veuillez remplir tous les champs obligatoires.");
    }

    // Enregistrer la plainte détaillée
    $stmt = $pdo->prepare("INSERT INTO complaint_details (complaint_id, type_plainte, description, contre, pays, files) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$complaint_id, $type_plainte, $description, $contre, $pays, $uploads]);

    // Redirection vers confirmation
    header("Location: etape3.php?id=$complaint_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire de plainte - Étape 2</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <!-- Logo en haut -->
    <div class="logo" style="text-align:center; margin-bottom:20px;">
        <img src="assets/logo.png" alt="Logo Université" style="height:80px;">
    </div>

    <h2>Étape 2 : Détails de la plainte</h2>

    <form method="POST" enctype="multipart/form-data">
        <?php if($actor_id == 4): ?>
            <!-- Anonyme -->
            <label>Pays :</label>
            <input type="text" name="pays" id="pays" readonly>

        <?php else: ?>
            <input type="hidden" name="pays" value="">
        <?php endif; ?>

        <!-- Type de plainte -->
        <label>Type de plainte :</label>
        <select name="type_plainte" required>
            <option value="">-- Sélectionnez --</option>
            <option value="Académique">Académique</option>
            <option value="Administratif">Administratif</option>
            <option value="Discrimination">Discrimination</option>
            <option value="Autre">Autre</option>
        </select>

        <!-- Contre qui/quoi -->
        <label>Contre qui / avec qui :</label>
        <input type="text" name="contre">

        <!-- Description -->
        <label>Description :</label>
        <textarea name="description" rows="5" required></textarea>

        <!-- Upload fichiers -->
        <label>Joindre des fichiers (facultatif) :</label>
        <input type="file" name="files[]" multiple>

        <div class="btn-container">
            <a href="index.php" class="prev" style="text-decoration:none; text-align:center; padding:10px 20px; border-radius:8px; background:#6c757d; color:white;">← Retour</a>
            <button type="submit" class="submit">Soumettre la plainte</button>
        </div>
    </form>
</div>

<script>
<?php if($actor_id == 4): ?>
function fetchCountry() {
    fetch('https://ipapi.co/json/')
        .then(response => response.json())
        .then(data => {
            const countryInput = document.getElementById('pays');
            countryInput.value = data.country_name || 'Inconnu';
        })
        .catch(err => console.log('Impossible de détecter le pays', err));
}
fetchCountry();
<?php endif; ?>
</script>
</body>
</html>
