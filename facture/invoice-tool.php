<?php
// invoice-tool.php

require('fpdf/fpdf.php');
require('../config.php');

class InvoiceItem {
    public $description;
    public $price;
    public $quantity;

    public function __construct($description, $price, $quantity) {
        $this->description = $description;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function getTotal() {
        return $this->price * $this->quantity;
    }
}

class Invoice {
    private $items = [];
    public $id;
    public $clientName;
    public $clientAddress;
    public $clientEmail;
    public $invoiceNumber;
    public $invoiceDate;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->invoiceNumber = $this->generateInvoiceNumber();
        $this->invoiceDate = date('Y-m-d');
    }

    public function addItem(InvoiceItem $item) {
        $this->items[] = $item;
    }

    public function getSubtotal() {
        return array_reduce($this->items, function($carry, $item) {
            return $carry + $item->getTotal();
        }, 0);
    }

    public function getTax() {
        return $this->getSubtotal() * 0.0;
    }

    public function getTotal() {
        return $this->getSubtotal() + $this->getTax();
    }

    private function generateInvoiceNumber() {
        return 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
    }

    public function saveToDatabase() {
        // Implémentation de la sauvegarde dans la base de données
        // À compléter selon votre structure de base de données
    }

    public function generatePdf() {
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Image('img/couverture.png', 1, 1, 205, 292, 'PNG'); // Ajustez le chemin et les dimensions selon vos besoins
 
        // Déplacer le curseur sous le logo
        $pdf->Ln(30);

        $pdf->SetFont('Arial', 'B', 16);
        // En-tête
        $pdf->Cell(0, 10, 'Facture', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, utf8_decode('Numéro de facture: ' . $this->invoiceNumber), 0, 1);
        $pdf->Cell(0, 10, 'Date: ' . $this->invoiceDate, 0, 1);
        
        // Informations client
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'Informations client:', 0, 1);
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, utf8_decode($this->clientName), 0, 1);
        $pdf->Cell(0, 10, utf8_decode($this->clientAddress), 0, 1);
        $pdf->Cell(0, 10, $this->clientEmail, 0, 1);
        
        // Tableau des articles
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(90, 10, 'Description', 1);
        $pdf->Cell(30, 10, 'Prix', 1);
        $pdf->Cell(30, 10, utf8_decode('Quantité'), 1);
        $pdf->Cell(40, 10, 'Total', 1);
        $pdf->Ln();
        $pdf->SetFont('Arial', '', 12);
        
        foreach ($this->items as $item) {
            $pdf->Cell(90, 10, utf8_decode($item->description), 1);
            $pdf->Cell(30, 10, number_format($item->price, 2, ',', ' ') . ' XAF', 1);
            $pdf->Cell(30, 10, $item->quantity, 1);
            $pdf->Cell(40, 10, number_format($item->getTotal(), 2, ',', ' ') . ' XAF', 1);
            $pdf->Ln();
        }
        
        // Totaux
        $pdf->Ln(10);
        $pdf->Cell(150, 10, 'Sous-total:', 0, 0, 'R');
        $pdf->Cell(40, 10, number_format($this->getSubtotal(), 2, ',', ' ') . ' XAF', 0, 1, 'R');
        $pdf->Cell(150, 10, 'TVA (0.0%):', 0, 0, 'R');
        $pdf->Cell(40, 10, number_format($this->getTax(), 2, ',', ' ') . ' XAF', 0, 1, 'R');
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(150, 10, 'Total:', 0, 0, 'R');
        $pdf->Cell(40, 10, number_format($this->getTotal(), 2, ',', ' ') . ' XAF', 0, 1, 'R');
        
        $pdfContent = $pdf->Output('S');
        return $pdfContent;
    }


    public function sendEmail() {
        // Implémentation de l'envoi par email
        // À compléter avec une bibliothèque comme PHPMailer
        return ['success' => true, 'message' => utf8_encode('E-mail envoyé avec succès')];
    }
}

// Gestion des requêtes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $invoice = new Invoice($db);
    $invoice->clientName = $data['clientName'];
    $invoice->clientAddress = $data['clientAddress'];
    $invoice->clientEmail = $data['clientEmail'];

    foreach ($data['items'] as $item) {
        $invoice->addItem(new InvoiceItem($item['description'], $item['price'], $item['quantity']));
    }

    if ($data['action'] === 'generatePdf') {
        $invoice->saveToDatabase();
        $pdfContent = $invoice->generatePdf();
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="facture.pdf"');
        echo $pdfContent;
        exit;
    } elseif ($data['action'] === 'sendEmail') {
        $invoice->saveToDatabase();
        $result = $invoice->sendEmail();
        echo json_encode($result);
    } else {
        echo json_encode(['success' => false, 'message' => utf8_encode('Action non reconnue')]);
    }
}
?>