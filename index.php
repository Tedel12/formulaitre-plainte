<?php
require_once 'config.php';

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupérer les valeurs de base
    $actor_id = isset($_POST['actor_id']) ? $_POST['actor_id'] : null;
    $nom_complet = isset($_POST['nom_complet']) ? $_POST['nom_complet'] : null;
    $matricule = isset($_POST['matricule']) ? $_POST['matricule'] : null;
    $departement = isset($_POST['departement']) ? $_POST['departement'] : null;
    $niveau = isset($_POST['niveau']) ? $_POST['niveau'] : null;
    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $telephone = isset($_POST['telephone']) ? $_POST['telephone'] : null;
    $lien_parent = isset($_POST['lien_parent']) ? $_POST['lien_parent'] : null;
    $poste = isset($_POST['poste']) ? $_POST['poste'] : null;
    $organisation = isset($_POST['organisation']) ? $_POST['organisation'] : null;
    $pays = isset($_POST['pays']) ? $_POST['pays'] : null;
    $type_plainte = isset($_POST['type_plainte']) ? $_POST['type_plainte'] : null;
    $description = isset($_POST['description']) ? $_POST['description'] : null;

    if (empty($actor_id)) {
        die('Sélectionnez le type d\'acteur.');
    }

    // Créer une nouvelle plainte
    $stmt = $pdo->prepare("INSERT INTO complaints (actor_id) VALUES (?)");
    $stmt->execute([$actor_id]);
    $complaint_id = $pdo->lastInsertId();

    // Enregistrer les infos personnelles selon l’acteur
    if ($actor_id == 4) {
        // Anonyme : ne stocke que les champs neutres + pays
        $stmt = $pdo->prepare("INSERT INTO personal_info 
            (complaint_id, pays, type_plainte, description)
            VALUES (?, ?, ?, ?)");
        $stmt->execute([$complaint_id, $pays, $type_plainte, $description]);
    } else {
        // Autres acteurs
        $stmt = $pdo->prepare("INSERT INTO personal_info 
            (complaint_id, nom_complet, matricule, departement, niveau, email, telephone, lien_parent, poste, organisation)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $complaint_id, $nom_complet, $matricule, $departement, $niveau,
            $email, $telephone, $lien_parent, $poste, $organisation
        ]);
    }

    header("Location: etape2.php?id=$complaint_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire de plainte - Étape 1</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    body { font-family: Arial; margin: 40px; }
    .form-step { max-width: 600px; margin: auto; }
    .hidden { display: none; }
    label { display: block; margin-top: 10px; }
    input, select, textarea { width: 100%; padding: 8px; }
    button { margin-top: 20px; padding: 10px 20px; }
    .logo { text-align: center; margin-bottom: 20px; }
    .logo img { max-width: 200px; height: auto; }
  </style>
</head>
<body>
  <div class="container">
    <!-- Logo école -->
    <div class="logo">
      <img src="assets/logo.png" alt="Logo École">
    </div>

    <div class="form-step">
      <h2>Étape 1 : Informations personnelles</h2>
      <form method="POST">
        <!-- Choix de l’acteur -->
        <label for="actor_id">Je suis :</label>
        <select name="actor_id" id="actor_id" required onchange="showFields()">
          <option value="">-- Sélectionnez --</option>
          <option value="1">Étudiant</option>
          <option value="2">Parent d’étudiant</option>
          <option value="3">Personnel administratif</option>
          <option value="4">Anonyme</option>
          <option value="5">Contact</option>
        </select>

        <!-- Champs dynamiques -->
        <div id="common-fields" class="hidden">
          <label>Nom complet :</label>
          <input type="text" name="nom_complet">
          <label>Email :</label>
          <input type="email" name="email">
          <label>Téléphone :</label>
          <input type="text" name="telephone">
        </div>

        <!-- Étudiant -->
        <div id="etudiant" class="hidden">
          <label>Matricule :</label>
          <input type="text" name="matricule">
          <label>Département :</label>
          <input type="text" name="departement">
          <label>Niveau :</label>
          <input type="text" name="niveau">
        </div>

        <!-- Parent -->
        <div id="parent" class="hidden">
          <label>Nom de l’étudiant :</label>
          <input type="text" name="nom_etudiant">
          <label>Matricule de l’étudiant :</label>
          <input type="text" name="matricule">
          <label>Lien de parenté :</label>
          <input type="text" name="lien_parent">
        </div>

        <!-- Personnel -->
        <div id="personnel" class="hidden">
          <label>Poste / Fonction :</label>
          <input type="text" name="poste">
          <label>Département / Service :</label>
          <input type="text" name="departement">
        </div>

        <!-- Anonyme -->
        <div id="anonyme" class="hidden">
          <label>Pays :</label>
          <input type="text" name="pays" id="pays" readonly>
          <label>Type de plainte :</label>
          <input type="text" name="type_plainte">
          <label>Description :</label>
          <textarea name="description" rows="4"></textarea>
        </div>

        <!-- Contact externe -->
        <div id="contact" class="hidden">
          <div class="contact-info">
            <h3>Contact Université</h3>
            <p>Adresse : 123 Rue de l'Université, Ville</p>
            <p>Email : contact@universite.edu</p>
            <p>Téléphone : +229 00 00 00 00</p>
            <p>Site web : www.universite.edu</p>
          </div>
        </div>

        <button type="submit">Suivant →</button>
      </form>
    </div>
  </div>

  <script>
    function showFields() {
      const value = document.getElementById('actor_id').value;

      document.querySelectorAll('#etudiant, #parent, #personnel, #contact, #common-fields, #anonyme')
        .forEach(div => div.classList.add('hidden'));

      if (value && value !== '4' && value !== '5') document.getElementById('common-fields').classList.remove('hidden');
      if (value === '1') document.getElementById('etudiant').classList.remove('hidden');
      if (value === '2') document.getElementById('parent').classList.remove('hidden');
      if (value === '3') document.getElementById('personnel').classList.remove('hidden');
      if (value === '4') {
        document.getElementById('anonyme').classList.remove('hidden');
        fetchCountry();
      }
      if (value === '5') document.getElementById('contact').classList.remove('hidden');
    }

    function fetchCountry() {
      fetch('https://ipapi.co/json/')
        .then(response => response.json())
        .then(data => {
          const countryInput = document.getElementById('pays');
          countryInput.value = data.country_name || 'Inconnu';
        })
        .catch(err => console.log('Impossible de détecter le pays', err));
    }
  </script>
</body>
</html>
