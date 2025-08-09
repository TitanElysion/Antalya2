<?php
require '../config.php';

// Vérifier si un ID de client a été fourni
if (!isset($_GET['id'])) {
    die("ID de client non spécifié.");
}

$id = $_GET['id'];

// Vérifier si le client existe
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    die("Client non trouvé.");
}

// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
    $result = $stmt->execute([$id]);

    if ($result) {
        echo "<p>Client supprimé avec succès !</p>";
        echo "<a href='clients.php'>Retour à la liste des clients</a>";
        exit();
    } else {
        echo "<p>Erreur lors de la suppression du client : " . $stmt->errorInfo()[2] . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un client</title>
    <link rel="stylesheet" href="../style/pressing-app-css.css">
</head>
<body>
    <h2>Supprimer un client</h2>
    <p>Êtes-vous sûr de vouloir supprimer le client suivant ?</p>
    <p>Nom : <?php echo htmlspecialchars($client['nom']); ?></p>
    <p>Prénom : <?php echo htmlspecialchars($client['prenom']); ?></p>
    <form method="post">
        <button type="submit">Confirmer la suppression</button>
    </form>
    <a href="clients.php">Annuler et retourner à la liste des clients</a>
</body>
</html>