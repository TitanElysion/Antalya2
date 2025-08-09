<?php
require '../config.php';
require 'database-functions.php';

header('Content-Type: application/json');

try {
    $invoices = getInvoiceHistory($conn);
    echo json_encode($invoices);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}