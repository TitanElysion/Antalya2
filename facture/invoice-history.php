<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des factures - Antalya</title>
    <style>
        /* Styles existants */
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --background-color: #ecf0f1;
            --text-color: #34495e;
            --modal-overlay: rgba(0, 0, 0, 0.5);
        }

        /* Styles hérités */
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: var(--background-color);
            margin: 0;
            padding: 0;
        }

        header {
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            padding: 1rem;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Styles spécifiques à l'historique */
        .invoices-table {
            width: 100%;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }

        .invoices-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .invoices-table th, 
        .invoices-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        .actions-cell {
            display: flex;
            gap: 0.5rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: opacity 0.2s;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn-view {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-edit {
            background-color: #f39c12;
            color: white;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--modal-overlay);
            z-index: 1000;
        }

        .modal-content {
            position: relative;
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .close-modal {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .close-modal:hover {
            color: #333;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .invoices-table {
                display: block;
                overflow-x: auto;
            }

            .actions-cell {
                flex-direction: column;
            }

            .actions-cell .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Historique des factures - Antalya</h1>
    </header>

    <main>
        <table class="invoices-table">
            <thead>
                <tr>
                    <th>N° Facture</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Montant</th>
                    <th>État</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="invoices-list">
                <!-- Le contenu sera généré dynamiquement -->
            </tbody>
        </table>
    </main>

    <!-- Modales inchangées -->
    <div id="viewModal" class="modal">
        <!-- ... -->
    </div>

    <div id="editModal" class="modal">
        <!-- ... -->
    </div>

    <div id="deleteModal" class="modal">
        <!-- ... -->
    </div>

    <script>
        // Déclaration des variables globales
        let invoices = [];
        let selectedInvoiceId = null;

        // Chargement des factures depuis l'API
        async function loadInvoices() {
            try {
                const response = await fetch('get-invoices.php');
                if (!response.ok) {
                    throw new Error('Erreur réseau');
                }
                invoices = await response.json();
                if (invoices.error) {
                    console.error('Erreur serveur:', invoices.error);
                    return;
                }
                renderInvoices();
            } catch (error) {
                console.error('Erreur lors du chargement des factures:', error);
            }
        }

        // Fonction unique de rendu des factures
        function renderInvoices() {
            const tbody = document.getElementById('invoices-list');
            tbody.innerHTML = invoices.map(invoice => `
                <tr>
                    <td>${invoice.numero_facture}</td>
                    <td>${formatDate(invoice.date_creation)}</td>
                    <td>${invoice.client}</td>
                    <td>${formatAmount(invoice.montant_ttc)} XAF</td>
                    <td>${invoice.statut || 'En attente'}</td>
                    <td class="actions-cell">
                        <button class="btn btn-view" onclick="viewInvoice('${invoice.numero_facture}')">
                            Voir
                        </button>
                        <button class="btn btn-edit" onclick="editInvoice('${invoice.numero_facture}')">
                            Modifier
                        </button>
                        <button class="btn btn-delete" onclick="deleteInvoice('${invoice.numero_facture}')">
                            Supprimer
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Fonctions utilitaires améliorées
        function formatDate(dateStr) {
            if (!dateStr) return '';
            try {
                return new Date(dateStr).toLocaleDateString('fr-FR');
            } catch (e) {
                return dateStr;
            }
        }

        function formatAmount(amount) {
            if (!amount) return '0';
            return parseFloat(amount).toLocaleString('fr-FR');
        }

        // Gestion des modales
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Actions sur les factures
        function viewInvoice(numeroFacture) {
            selectedInvoiceId = numeroFacture;
            const invoice = invoices.find(inv => inv.numero_facture === numeroFacture);
            
            if (!invoice) return;
            
            document.getElementById('invoice-details').innerHTML = `
                <div style="margin: 1rem 0;">
                    <p><strong>N° Facture:</strong> ${invoice.numero_facture}</p>
                    <p><strong>Date:</strong> ${formatDate(invoice.date_creation)}</p>
                    <p><strong>Client:</strong> ${invoice.client}</p>
                    <p><strong>Montant:</strong> ${formatAmount(invoice.montant_ttc)} XAF</p>
                    <p><strong>État:</strong> ${invoice.statut || 'En attente'}</p>
                </div>
            `;
            
            openModal('viewModal');
        }

        function editInvoice(numeroFacture) {
            selectedInvoiceId = numeroFacture;
            const invoice = invoices.find(inv => inv.numero_facture === numeroFacture);
            
            if (!invoice) return;
            
            document.getElementById('edit-form').innerHTML = `
                <form onsubmit="handleEdit(event)">
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem;">État</label>
                        <select name="statut" style="width: 100%; padding: 0.5rem;">
                            <option value="Payée" ${invoice.statut === 'Payée' ? 'selected' : ''}>Payée</option>
                            <option value="En attente" ${invoice.statut === 'En attente' ? 'selected' : ''}>En attente</option>
                        </select>
                    </div>
                    <div style="text-align: right;">
                        <button type="submit" class="btn btn-edit">Enregistrer</button>
                    </div>
                </form>
            `;
            
            openModal('editModal');
        }

        async function handleEdit(event) {
            event.preventDefault();
            const form = event.target;
            const statut = form.statut.value;

            try {
                const response = await fetch('update-invoice.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `numero_facture=${selectedInvoiceId}&statut=${statut}`
                });

                if (!response.ok) throw new Error('Erreur réseau');
                
                const result = await response.json();
                if (result.success) {
                    await loadInvoices(); // Recharger les factures
                    closeModal('editModal');
                } else {
                    alert('Erreur lors de la mise à jour de la facture');
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la mise à jour de la facture');
            }
        }

        function deleteInvoice(numeroFacture) {
            selectedInvoiceId = numeroFacture;
            openModal('deleteModal');
        }

        async function confirmDelete() {
            if (!selectedInvoiceId) return;
            
            try {
                const response = await fetch('delete-invoice.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `numero_facture=${selectedInvoiceId}`
                });

                if (!response.ok) throw new Error('Erreur réseau');
                
                const result = await response.json();
                if (result.success) {
                    await loadInvoices(); // Recharger les factures
                    closeModal('deleteModal');
                } else {
                    alert('Erreur lors de la suppression de la facture');
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la suppression de la facture');
            }
        }

        // Gestion du clic en dehors des modales
        window.onclick = function(event) {
            const modals = document.getElementsByClassName('modal');
            for (let modal of modals) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            }
        }

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', loadInvoices);
    </script>
</body>
</html>