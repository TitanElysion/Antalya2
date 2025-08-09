<?php

// Logique de routage simple
$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';

// En-tête HTML
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Pressing</title>
    <link rel="stylesheet" href="../style/pressing-app-css.css">
</head>
<body>
    <header>
    <body>
    <div class="nav-bar">
        <button class="nav-button"> <a href="accueil.php">Accueil</button>
        <button class="nav-button" ><a href="clients.php?page=clients">Gestion clients</button>
        <button class="nav-button" ><a href="gestion_vetements.php?page=vetements" >Gestion vêtements</button>
        <button class="nav-button" ><a href="fidelite.php?page=fidelite">Points de fidélité</button>
    </div>
        <?php
        switch ($page) {
            case 'clients':
                include 'pages/clients.php';
                break;
            case 'vetements':
                include 'pages/vetements.php';
                break;
            case 'fidelite':
                include 'pages/fidelite.php';
                break;
          
                
        }
        ?>
 

    <footer>
        <p>&copy; 2024 Antalya. Tous droits réservés.</p>
    </footer>
</body>
</html>
