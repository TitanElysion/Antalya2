<?php
// Fichier d'exemple de configuration
// Copiez ce fichier vers config.php et modifiez les valeurs selon votre environnement

// Paramètres de connexion à la base de données
$host = 'localhost';        // Hôte de la base de données
$dbname = 'antalya';        // Nom de la base de données
$username = 'votre_username'; // Nom d'utilisateur de la base de données
$password = 'votre_password'; // Mot de passe de la base de données

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
