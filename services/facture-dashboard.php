<?php
require '../config.php';


// Fonction pour générer une facture PDF (nécessite l'installation de TCPDF)
function genererFacturePDF($idFacture) {
    // TODO: Installer TCPDF via Composer
    // $pdf = new TCPDF();
    // $pdf->SetTitle('Facture');
    // return $pdf->Output('facture.pdf', 'S');
    return "facture_placeholder.pdf"; // Placeholder en attendant TCPDF
}

// Fonction pour envoyer une facture par email (nécessite l'installation de PHPMailer)
function envoyerFactureEmail($emailClient, $pdfFacture, $numeroFacture) {
    // TODO: Installer PHPMailer via Composer
    // $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    // Configuration et envoi...
    return true; // Placeholder en attendant PHPMailer
}



// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['creer_facture'])) {
        // Logique de création de facture
        $idClient = $_POST['id_client'];
        $montantTotal = $_POST['montant_total'];
        $montantPaye = $_POST['montant_paye'];
        
        $stmt = $pdo->prepare("INSERT INTO factures (id_client, montant_total, montant_paye, date_creation) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$idClient, $montantTotal, $montantPaye]);
        
        $idFacture = $pdo->lastInsertId();
        $pdfFacture = genererFacturePDF($idFacture);
        
        // Récupérer l'email du client et envoyer la facture
        $stmtClient = $pdo->prepare("SELECT email FROM clients WHERE id = ?");
        $stmtClient->execute([$idClient]);
        $emailClient = $stmtClient->fetchColumn();
        
        if ($emailClient) {
            envoyerFactureEmail($emailClient, $pdfFacture, $idFacture);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des vêtements - Tableau de bord</title>
    <link rel="stylesheet" href="../style/vetements.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
</head>
<body>
    <div class="app-container">
        <header class="main-header">
            <h1>Tableau de bord du pressing</h1>
            <nav class="nav-bar">
                <a href="../index.php" class="nav-link">Accueil</a>
                <a href="../pages/clients.php" class="nav-link">Clients</a>
                <a href="../pages/gestion_vetements.php" class="nav-link">Vêtements</a>
                <a href="#" class="nav-link active">Tableau de bord</a>
            </nav>
        </header>

        <main class="main-content">
            <!-- Module de facturation -->
            <section class="card facturation-section">
                <h2>Création de facture</h2>
                <form method="post" class="add-form" accept-charset="UTF-8">
                    <div class="form-group">
                    <label for="id_client">Client</label>
                        <select name="id_client" id="id_client" required>
                            <option value="">Sélectionnez un client</option>
                            <?php foreach ($clients as $client): ?>
                            <option value="<?= $client['id'] ?>"><?= $client['nom'] . ' ' . $client['prenom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                       
                    </div>
                    <div id="vetements-client" class="vetements-list">
                        <!-- Les vêtements seront chargés dynamiquement ici -->
                    </div>
                    <div class="form-group">
                        <label for="montant_total">Montant total</label>
                        <input type="number" step="0.01" id="montant_total" name="montant_total" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="montant_paye">Montant payé</label>
                        <input type="number" step="0.01" id="montant_paye" name="montant_paye" required>
                    </div>
                    <button type="submit" name="creer_facture" class="btn btn-primary">Créer et envoyer la facture</button>
                </form>
            </section>


</body>
</html>
