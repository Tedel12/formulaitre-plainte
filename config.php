<?php


$host = 'localhost';   
$dbname = 'uni_complaints'; 
$username = 'root';         
$password = '';             



try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Activer le mode d’erreur (bonne pratique)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
