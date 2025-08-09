<?php
// Fonction pour ajouter un vêtement
function ajouterVetement($id_client, $type, $description) {
    global $pdo;
    $sql = "INSERT INTO vetements (id_client, type, description, statut) VALUES (?, ?, ?, 'recu')";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id_client, $type, $description]);
}

// Fonction pour obtenir la liste des vêtements
function getVetements() {
    global $pdo;
    $sql = "SELECT v.*, c.nom, c.prenom FROM vetements v JOIN clients c ON v.id_client = c.id ORDER BY v.date_reception DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour mettre à jour le statut d'un vêtement
function updateStatutVetement($id, $statut) {
    global $pdo;
    $sql = "UPDATE vetements SET statut = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$statut, $id]);
}

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $id_client = $_POST['id_client'];
    $type = $_POST['type'];
    $description = $_POST['description'];
    if (ajouterVetement($id_client, $type, $description)) {
        echo "<p>Vêtement ajouté avec succès.</p>";
    } else {
        echo "<p>Erreur lors de l'ajout du vêtement.</p>";
    }
}

// Traitement de la mise à jour du statut
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_statut'])) {
    $id = $_POST['id'];
    $statut = $_POST['statut'];
    if (updateStatutVetement($id, $statut)) {
        echo "<p>Statut mis à jour avec succès.</p>";
    } else {
        echo "<p>Erreur lors de la mise à jour du statut.</p>";
    }
}

// Obtenir la liste des clients pour le formulaire d'ajout
$clients = $pdo->query("SELECT id, nom, prenom FROM clients ORDER BY nom, prenom")->fetchAll(PDO::FETCH_ASSOC);

// Obtenir la liste des vêtements
$vetements = getVetements();