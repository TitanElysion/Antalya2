<?php
require '../config.php';
require 'database-functions.php';

header('Content-Type: application/json');

try {
    // Vérification de la méthode HTTP
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Méthode non autorisée');
    }

    // Vérification des paramètres requis
    if (!isset($_POST['numero_facture'])) {
        throw new Exception('Numéro de facture manquant');
    }

    $numeroFacture = $_POST['numero_facture'];

    // Ajout de la fonction de suppression dans database-functions.php
    $success = deleteInvoice($conn, $numeroFacture);

    if ($success) {
        echo json_encode(['success' => true]);
    } else {
        throw new Exception('Erreur lors de la suppression');
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
 