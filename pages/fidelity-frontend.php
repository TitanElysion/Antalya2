<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Points de fidélité</title>
    <link rel="stylesheet" href="../style/pressing-app-css.css">
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
<div class="nav-bar">
    
    <button class="nav-button"> <a href="../index.php">Accueil</button>
    <button class="nav-button" ><a href="gestion_vetements.php?page=vetements" >Gestion vêtements</button>
    <button class="nav-button" ><a href="fidelity-frontend.php?page=fidelite">Points de fidélité</button></a>
</div>
    <div class="container">
        <h1>Points de fidélité</h1>
        <p>Vous avez actuellement <span id="currentPoints">0</span> points.</p>
        
        <h2>Historique des points</h2>
        <table id="fidelityHistory">
            <tr>
                <th>Date</th>
                <th>Points ajoutés</th>
                <th>Montant de la commande</th>
            </tr>
        </table>
        
        <h2>Historique des récompenses</h2>
        <table id="rewardHistory">
            <tr>
                <th>Date</th>
                <th>Points utilisés</th>
                <th>Montant de la récompense</th>
            </tr>
        </table>
    </div>

    <script>
        // Cette fonction devrait être appelée après avoir chargé les données du serveur
        function updateFidelityInfo(clientData) {
            document.getElementById('currentPoints').textContent = clientData.currentPoints;
            
            const fidelityTable = document.getElementById('fidelityHistory');
            clientData.fidelityHistory.forEach(entry => {
                const row = fidelityTable.insertRow();
                row.insertCell(0).textContent = new Date(entry.date).toLocaleDateString();
                row.insertCell(1).textContent = entry.points_added;
                row.insertCell(2).textContent = entry.order_amount + ' €';
            });
            
            const rewardTable = document.getElementById('rewardHistory');
            clientData.rewardHistory.forEach(entry => {
                const row = rewardTable.insertRow();
                row.insertCell(0).textContent = new Date(entry.date).toLocaleDateString();
                row.insertCell(1).textContent = entry.points_used;
                row.insertCell(2).textContent = entry.reward_amount + ' €';
            });
        }
        
        // Exemple d'appel à l'API pour obtenir les données du client
        // fetch('/api/client/fidelity')
        //     .then(response => response.json())
        //     .then(data => updateFidelityInfo(data));
    </script>
</body>
</html>
