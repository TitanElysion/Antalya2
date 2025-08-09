<?php
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];

    $sql = "INSERT INTO clients (nom, prenom, adresse, telephone) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$nom, $prenom, $adresse, $telephone]);
    
    if ($result) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->errorInfo()[2]]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
