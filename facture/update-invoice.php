<?php
// update-invoice.php
require '../config.php';
require 'database-functions.php';

header('Content-Type: application/json');

try {
    // Vérification de la méthode HTTP
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Méthode non autorisée');
    }

    // Vérification des paramètres requis
    if (!isset($_POST['numero_facture']) || !isset($_POST['statut'])) {
        throw new Exception('Paramètres manquants');
    }

    $numeroFacture = $_POST['numero_facture'];
    $statut = $_POST['statut'];

    // Validation du statut
    $statutsValides = ['En attente', 'Payée'];
    if (!in_array($statut, $statutsValides)) {
        throw new Exception('Statut invalide');
    }

    // Mise à jour du statut
    $success = updateInvoiceStatus($conn, $numeroFacture, $statut);

    if ($success) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception('Erreur lors de la mise à jour');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}