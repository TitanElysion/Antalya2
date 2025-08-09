<!DOCTYPE html>
<html lang="fr">
<head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Pressing - Clients</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="../style/custom-styles.css">
    <link rel="stylesheet" href="../style/pressing-app-css.css">
</head>
<body>
<div class="nav-bar">
    
        <button class="nav-button"> <a href="../index.php">Accueil</button>
        <button class="nav-button" ><a href="gestion_vetements.php?page=vetements" >Gestion vêtements</button>
        <button class="nav-button" ><a href="fidelity-frontend.php?page=fidelite">Points de fidélité</button></a>
    </div>
    
<?php
require '../config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];

    function ajouterClient($nom, $prenom, $adresse, $telephone) {
        global $pdo;
        $sql = "INSERT INTO clients (nom, prenom, adresse, telephone) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$nom, $prenom, $adresse, $telephone]);
        
        if ($result) {
            echo "<p>Client ajouté avec succès !</p>";
        } else {
            echo "<p>Erreur lors de l'ajout du client : " . $stmt->errorInfo()[2] . "</p>";
        }
    }

    ajouterClient($nom, $prenom, $adresse, $telephone);
}

// Affichage du formulaire et de la liste des clients
?>
<div class="container">
        <div class="card">
            <h2 class="card-title">Ajouter un nouveau client</h2>
            <form method="post">
                <div class="form-group">
                    <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="prenom" placeholder="Prénom" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="adresse" placeholder="Adresse" required>
                </div>
                <div class="form-group">
                    <input type="tel" class="form-control" name="telephone" placeholder="Téléphone" required>
                </div>
                <button type="submit" class="btn btn-primary">Ajouter un client</button>
            </form>
        </div>


<?php

// Assurez-vous que ce fichier est inclus au début de votre script
require_once '../config.php';


function afficherListeClients() {
    global $pdo; // Utilise la connexion PDO définie dans config.php

    try {
        $stmt = $pdo->query("SELECT * FROM clients ORDER BY nom, prenom");
        
        echo "<h2>Liste des clients Antalya</h2>";
        echo "<table border='1'>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                    
                </tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($row['prenom']) . "</td>";
            echo "<td>" . htmlspecialchars($row['adresse']) . "</td>";
            echo "<td>" . htmlspecialchars($row['telephone']) . "</td>";
             echo "<td class='btn btn-sm btn-primary'>
                    <a href='modifier_client.php?id=" . $row['id'] . "'>Modifier</a>  
                    <td class='btn btn-sm btn-danger'>
                    <a href='supprimer_client.php?id=" . $row['id'] . "' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer ce client ?\");'>Supprimer</a>
                  </td>";
            echo "</tr>";
        }
        echo "</table>";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

// Appel de la fonction pour afficher la liste des clients
afficherListeClients();
?>