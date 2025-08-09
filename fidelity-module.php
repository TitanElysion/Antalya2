<?php
// Fichier : fidelity_module.php

// Connexion à la base de données
require 'config.php';

// Fonction pour attribuer des points de fidélité
function addFidelityPoints($clientId, $orderAmount) {
    global $pdo;
    $pointsToAdd = floor($orderAmount / 10); // 1 point pour chaque tranche de 10€
    
    $stmt = $pdo->prepare("UPDATE clients SET points_fidelite = points_fidelite + ? WHERE id = ?");
    $stmt->execute([$pointsToAdd, $clientId]);
    
    // Ajouter une entrée dans l'historique
    $stmt = $pdo->prepare("INSERT INTO fidelity_history (client_id, points_added, order_amount) VALUES (?, ?, ?)");
    $stmt->execute([$clientId, $pointsToAdd, $orderAmount]);
}

// Fonction pour convertir les points en récompense
function convertPointsToReward($clientId, $pointsToConvert) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT points_fidelite FROM clients WHERE id = ?");
    $stmt->execute([$clientId]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($client['points_fidelite'] >= $pointsToConvert) {
        $rewardAmount = $pointsToConvert / 10; // 1€ de réduction pour 10 points
        
        $stmt = $pdo->prepare("UPDATE clients SET points_fidelite = points_fidelite - ? WHERE id = ?");
        $stmt->execute([$pointsToConvert, $clientId]);
        
        // Ajouter une entrée dans l'historique des récompenses
        $stmt = $pdo->prepare("INSERT INTO reward_history (client_id, points_used, reward_amount) VALUES (?, ?, ?)");
        $stmt->execute([$clientId, $pointsToConvert, $rewardAmount]);
        
        return $rewardAmount;
    }
    
    return false;
}

// Fonction pour obtenir l'historique de fidélité d'un client
function getFidelityHistory($clientId) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM fidelity_history WHERE client_id = ? ORDER BY date DESC");
    $stmt->execute([$clientId]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir l'historique des récompenses d'un client
function getRewardHistory($clientId) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM reward_history WHERE client_id = ? ORDER BY date DESC");
    $stmt->execute([$clientId]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour envoyer une notification au client
function sendNotification($clientId, $message) {
    // Implémentation de l'envoi de notification (par exemple, par e-mail ou SMS)
    // Cette fonction dépendra de votre système de notification existant
}

// Exemple d'utilisation :
// addFidelityPoints(1, 100); // Ajoute 10 points pour une commande de 100€
// $reward = convertPointsToReward(1, 50); // Convertit 50 points en 5€ de réduction
// $fidelityHistory = getFidelityHistory(1);
// $rewardHistory = getRewardHistory(1);
// sendNotification(1, "Vous avez gagné 10 points de fidélité !");
?>
