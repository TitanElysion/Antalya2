<?php
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
mb_http_input('P');
mb_language('uni');
mb_regex_encoding('UTF-8');
ini_set('default_charset', 'UTF-8');


require 'invoice-tool.php';
require '../config.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>facturation - Antalya</title>
    <link rel="stylesheet" href="../style/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
    <header>
    <h1>Facturation - Antalya</h1>
    </header>
    <main>
        <section id="client-info">
            <h2>Informations client</h2>
            <input type="text" id="client-name" placeholder="Nom du client" required>
            <div class="error-message" id="client-name-error">Veuillez saisir le nom du client</div>
            
            <input type="text" id="client-address" placeholder="Adresse du client" required>
            <div class="error-message" id="client-address-error">Veuillez saisir l'adresse du client</div>
            
            <input type="text" id="client-email" placeholder="Numéro du client" required>
            <div class="error-message" id="client-email-error">Veuillez saisir le numéro du client</div>
        </section>

        <section id="invoice-items">
            <h2>Articles</h2>
            <table id="items-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="items-body"></tbody>
            </table>
            <button id="add-item">Ajouter un article</button>
            <div class="error-message" id="items-error">Veuillez ajouter au moins un article</div>
        </section>

        <section id="invoice-totals">
            <h2>Totaux</h2>
            <div id="subtotal">Sous-total : <span>0.00 XAF</span></div>
            <div id="tax">TVA (20%) : <span>0.00 XAF</span></div>
            <div id="total">Total TTC : <span>0.00 XAF</span></div>
        </section>

        <section id="invoice-actions">
            <button id="save-invoice" class="btn btn-confirm">Enregistrer la facture</button>
            <button id="generate-pdf" class="btn">Générer PDF</button>
            <button id="send-email" class="btn">Envoyer par WhatsApp</button>
        </section>
    </main>

    <!-- Modale de confirmation -->
    <div id="save-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Confirmation d'enregistrement</h2>
            <p>Voulez-vous enregistrer cette facture ?</p>
            <div id="modal-summary">
                <p><strong>Client :</strong> <span id="summary-client"></span></p>
                <p><strong>Nombre d'articles :</strong> <span id="summary-items"></span></p>
                <p><strong>Total TTC :</strong> <span id="summary-total"></span></p>
            </div>
            <div class="modal-buttons">
                <button class="btn btn-cancel" id="cancel-save">Annuler</button>
                <button class="btn btn-confirm" id="confirm-save">Confirmer</button>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2024 Antalya Pressing - Tous droits réservés</p>
    </footer>

    <script src="script-tools.js"></script>
    <script>
        // Fonctions pour la gestion de la modale
        function openModal() {
            document.getElementById('save-modal').style.display = 'block';
            updateModalSummary();
        }

        function closeModal() {
            document.getElementById('save-modal').style.display = 'none';
        }

        function updateModalSummary() {
            document.getElementById('summary-client').textContent = document.getElementById('client-name').value;
            document.getElementById('summary-items').textContent = document.getElementById('items-body').children.length;
            document.getElementById('summary-total').textContent = document.querySelector('#total span').textContent;
        }

        function validateForm() {
            let isValid = true;
            
            // Validation du client
            const clientName = document.getElementById('client-name');
            const clientAddress = document.getElementById('client-address');
            const clientEmail = document.getElementById('client-email');
            
            // Réinitialiser les messages d'erreur
            document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
            
            if (!clientName.value.trim()) {
                document.getElementById('client-name-error').style.display = 'block';
                isValid = false;
            }
            
            if (!clientAddress.value.trim()) {
                document.getElementById('client-address-error').style.display = 'block';
                isValid = false;
            }
            
            if (!clientEmail.value.trim()) {
                document.getElementById('client-email-error').style.display = 'block';
                isValid = false;
            }
            
            // Validation des articles
            if (document.getElementById('items-body').children.length === 0) {
                document.getElementById('items-error').style.display = 'block';
                isValid = false;
            }
            
            return isValid;
        }

        async function saveInvoice() {
    try {
        // Construire l'objet de données
        const invoiceData = {
            clientData: {
                nom: document.getElementById('client-name').value.trim(),
                adresse: document.getElementById('client-address').value.trim(),
                numero: document.getElementById('client-email').value.trim()
            },
            items: Array.from(document.getElementById('items-body').children).map(row => ({
                description: row.children[0].textContent.trim(),
                prix_unitaire: parseFloat(row.children[1].textContent.replace(/[^\d.-]/g, '')),
                quantite: parseInt(row.children[2].textContent.replace(/[^\d]/g, '')),
                total: parseFloat(row.children[3].textContent.replace(/[^\d.-]/g, ''))
            }))
        };

        // Vérifier que les données sont valides avant l'envoi
        console.log('Données à envoyer:', invoiceData);

        const response = await fetch('save-invoice.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(invoiceData)
        });

        if (!response.ok) {
            throw new Error(`Erreur HTTP: ${response.status}`);
        }

        const result = await response.json();
        
        if (result.success) {
            alert('Facture enregistrée avec succès !');
            window.location.href = 'invoice-history.php';
        } else {
            throw new Error(result.error || 'Erreur lors de l\'enregistrement');
        }
    } catch (error) {
        console.error('Erreur complète:', error);
        alert(`Erreur: ${error.message}`);
    }
}

// Modifier l'event listener pour le bouton de confirmation
document.getElementById('confirm-save').addEventListener('click', async () => {
    closeModal();
    await saveInvoice();
});

        // Event Listeners
        document.getElementById('save-invoice').addEventListener('click', () => {
            if (validateForm()) {
                openModal();
            }
        });

        document.getElementById('confirm-save').addEventListener('click', async () => {
            closeModal();
            await saveInvoice();
        });

        document.getElementById('cancel-save').addEventListener('click', closeModal);
        document.querySelector('.close-modal').addEventListener('click', closeModal);

        // Fermeture de la modale en cliquant en dehors
        window.onclick = function(event) {
            if (event.target == document.getElementById('save-modal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>