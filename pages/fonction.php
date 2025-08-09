<?php
function ajouterClient($nom, $prenom, $adresse, $telephone) {
    global $pdo;
    $sql = "INSERT INTO clients (nom, prenom, adresse, telephone) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $adresse, $telephone]);
}

function ajouterVetement($id_client, $type, $statut) {
    global $pdo;
    $sql = "INSERT INTO vetements (id_client, type, statut) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_client, $type, $statut]);
}

function attribuerPoints($id_client, $points) {
    global $pdo;
    $sql = "UPDATE clients SET points_fidelite = points_fidelite + ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$points, $id_client]);
}