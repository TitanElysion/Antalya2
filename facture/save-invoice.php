<?php
require '../config.php';
require 'database-functions.php';

// Activer le rapport d'erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Définir le type de contenu comme JSON
header('Content-Type: application/json');

try {
    // Récupérer le contenu brut de la requête
    $rawData = file_get_contents('php://input');
    
    // Vérifier si les données sont vides
    if (empty($rawData)) {
        throw new Exception('Aucune donnée reçue');
    }
    
    // Logger les données reçues pour le débogage
    error_log("Données reçues: " . $rawData);
    
    // Décoder les données JSON
    $data = json_decode($rawData, true);
    
    // Vérifier si le décodage JSON a réussi
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Erreur de décodage JSON: ' . json_last_error_msg());
    }
    
    // Vérifier la structure des données
    if (!isset($data['clientData']) || !isset($data['items'])) {
        throw new Exception('Structure de données invalide');
    }
    
    // Créer la facture
    $result = createInvoice($conn, $data['clientData'], $data['items']);
    
    // Envoyer la réponse
    echo json_encode([
        'success' => true,
        'message' => 'Facture créée avec succès',
        'data' => $result
    ]);
    
} catch (Exception $e) {
    // Envoyer l'erreur
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}