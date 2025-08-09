<?php
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
mb_http_input('P');
mb_language('uni');
mb_regex_encoding('UTF-8');
ini_set('default_charset', 'UTF-8');

require '../config.php';
require '../traitement_vetements.php';

$pdo->exec("SET NAMES utf8mb4");
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$pdo->setAttribute(PDO::ATTR_STRINGIFY_FETCHES, false);

// Fonction de recherche
function rechercherClientVetements($pdo, $recherche) {
    $sql = "SELECT c.id, c.nom, c.prenom, v.type, v.description, v.statut, v.date_reception
            FROM clients c
            LEFT JOIN vetements v ON c.id = v.id_client
            WHERE c.nom LIKE :recherche_nom OR c.prenom LIKE :recherche_prenom
            ORDER BY c.nom, c.prenom, v.date_reception DESC";
    
    $stmt = $pdo->prepare($sql);
    $rechercheParam = "%$recherche%";
    $stmt->bindParam(':recherche_nom', $rechercheParam, PDO::PARAM_STR);
    $stmt->bindParam(':recherche_prenom', $rechercheParam, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Utilisation de la fonction
$resultatsRecherche = [];
if (isset($_POST['recherche']) && !empty($_POST['recherche'])) {
    $recherche = trim($_POST['recherche']);
    $resultatsRecherche = rechercherClientVetements($pdo, $recherche);
}

// ... (le reste du code HTML reste inchangé)

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/vetements.css">
    <link rel="stylesheet" href="../style/pressing-app-css.css">

    <title>Gestion des vêtements</title>
</head>
<body>
     <div class="nav-bar">
    
    <button class="nav-button"> <a href="../index.php">Accueil</button>
    <button class="nav-button" ><a href="clients.php?page=vetements" >Gestion clients</button>
    <button class="nav-button" ><a href="fidelity-frontend.php?page=fidelite">Points de fidélité</button></a>
    <button class="nav-button" ><a href="../facture/facturation.php">Facturation</button></a>
</div>
        </header>

        <main class="main-content">
            <section class="search-section card">
                <h2>Rechercher un client</h2>
                <form method="post" class="search-form" accept-charset="UTF-8">
                    <div class="input-group">
                        <input type="text" name="recherche" placeholder="Nom ou prénom du client" required>
                        <button type="submit" class="btn btn-primary">Rechercher</button>
                    </div>
                </form>
            </section>

            <?php if (!empty($resultatsRecherche)): ?>
            <section class="results-section card">
                <h2>Résultats de la recherche</h2>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Vêtements</th>
                                <th>Description</th>
                                <th>Statut</th>
                                <th>Réception</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultatsRecherche as $resultat): ?>
                            <tr>
                                <td><?= htmlspecialchars($resultat['nom'] . ' ' . $resultat['prenom']) ?></td>
                                <td><?= htmlspecialchars($resultat['type']) ?></td>
                                <td><?= htmlspecialchars($resultat['description']) ?></td>
                                <td><span class="status-badge <?= strtolower($resultat['statut']) ?>"><?= htmlspecialchars($resultat['statut']) ?></span></td>
                                <td><?= htmlspecialchars($resultat['date_reception']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>

            <section class="add-clothes-section card">
                <h2>Ajouter un vêtement</h2>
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
                    <div class="form-group">
                        <label for="type">Nombre de vêtements</label>
                        <input type="text" id="type" name="type" placeholder="Nombre de vêtements reçus" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <input type="text" id="description" name="description" placeholder="Description des vêtements" required>
                    </div>
                    <button type="submit" name="ajouter" class="btn btn-primary">Ajouter</button>
                </form>
            </section>

            <section class="clothes-list-section card">
                <h2>Liste des vêtements</h2>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Statut</th>
                                <th>Réception</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vetements as $vetement): ?>
                            <tr>
                                <td><?= $vetement['nom'] . ' ' . $vetement['prenom'] ?></td>
                                <td><?= $vetement['type'] ?></td>
                                <td><?= $vetement['description'] ?></td>
                                <td><span class="status-badge <?= strtolower($vetement['statut']) ?>"><?= $vetement['statut'] ?></span></td>
                                <td><?= $vetement['date_reception'] ?></td>
                                <td>
                                    <form method="post" class="status-form">
                                        <input type="hidden" name="id" value="<?= $vetement['id'] ?>">
                                        <select name="statut" class="status-select">
                                            <option value="recu" <?= $vetement['statut'] == 'recu' ? 'selected' : '' ?>>Reçu</option>
                                            <option value="en_traitement" <?= $vetement['statut'] == 'en_traitement' ? 'selected' : '' ?>>En traitement</option>
                                            <option value="pret" <?= $vetement['statut'] == 'pret' ? 'selected' : '' ?>>Prêt</option>
                                            <option value="livre" <?= $vetement['statut'] == 'livre' ? 'selected' : '' ?>>Livré</option>
                                        </select>
                                        <button type="submit" name="update_statut" class="btn btn-secondary">Mettre à jour</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>