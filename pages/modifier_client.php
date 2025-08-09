<?php
require '../config.php';

// Vérifier si un ID de client a été fourni
if (!isset($_GET['id'])) {
    die("ID de client non spécifié.");
}

$id = $_GET['id'];

// Récupérer les informations du client
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$client) {
    die("Client non trouvé.");
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];

    $stmt = $pdo->prepare("UPDATE clients SET nom = ?, prenom = ?, adresse = ?, telephone = ? WHERE id = ?");
    $result = $stmt->execute([$nom, $prenom, $adresse, $telephone, $id]);

    if ($result) {
        echo "<p>Client modifié avec succès !</p>";
        // Mettre à jour les informations du client après la modification
        $client = [
            'nom' => $nom,
            'prenom' => $prenom,
            'adresse' => $adresse,
            'telephone' => $telephone
        ];
    } else {
        echo "<p>Erreur lors de la modification du client : " . $stmt->errorInfo()[2] . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un client</title>
    <link rel="stylesheet" href="../style/pressing-app-css.css">
</head>
<body>
    <h2>Modifier un client</h2>
    <form method="post">
        <input type="text" name="nom" value="<?php echo htmlspecialchars($client['nom']); ?>" required>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($client['prenom']); ?>" required>
        <input type="text" name="adresse" value="<?php echo htmlspecialchars($client['adresse']); ?>" required>
        <input type="tel" name="telephone" value="<?php echo htmlspecialchars($client['telephone']); ?>" required>
        <button type="submit">Modifier le client</button>
    </form>
    <a href="clients.php">Retour à la liste des clients</a>
</body>
</html>