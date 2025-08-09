// script-tools.js
document.addEventListener('DOMContentLoaded', () => {
    const itemsBody = document.getElementById('items-body');
    const addItemButton = document.getElementById('add-item');
    const generatePdfButton = document.getElementById('generate-pdf');
    const sendEmailButton = document.getElementById('send-email');

    let items = [];

    function addItem() {
        const newItem = {
            description: '',
            price: 0,
            quantity: 1
        };
        items.push(newItem);
        renderItems();
    }

    function removeItem(index) {
        items.splice(index, 1);
        renderItems();
    }

    function updateItem(index, field, value) {
        items[index][field] = value;
        renderItems();
    }

    function renderItems() {
        itemsBody.innerHTML = '';
        items.forEach((item, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><input type="text" value="${item.description}" onchange="updateItem(${index}, 'description', this.value)"></td>
                <td><input type="number" value="${item.price}" onchange="updateItem(${index}, 'price', parseFloat(this.value))"></td>
                <td><input type="number" value="${item.quantity}" onchange="updateItem(${index}, 'quantity', parseInt(this.value))"></td>
                <td>${(item.price * item.quantity).toFixed(2)} XAF</td>
                <td><button onclick="removeItem(${index})">Supprimer</button></td>
            `;
            itemsBody.appendChild(row);
        });
        updateTotals();
    }

    function updateTotals() {
        const subtotal = items.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const tax = subtotal * 0.0;
        const total = subtotal + tax;

        document.querySelector('#subtotal span').textContent = subtotal.toFixed(2) + ' XAF';
        document.querySelector('#tax span').textContent = tax.toFixed(2) + ' XAF';
        document.querySelector('#total span').textContent = total.toFixed(2) + ' XAF';
    }

    function getInvoiceData() {
        return {
            clientName: document.getElementById('client-name').value,
            clientAddress: document.getElementById('client-address').value,
            clientEmail: document.getElementById('client-email').value,
            items: items,
            subtotal: parseFloat(document.querySelector('#subtotal span').textContent),
            tax: parseFloat(document.querySelector('#tax span').textContent),
            total: parseFloat(document.querySelector('#total span').textContent)
        };
    }

async function saveInvoice() {
    // Récupération des données du client
    const clientData = {
        nom: document.getElementById('client-name').value,
        adresse: document.getElementById('client-address').value,
        numero: document.getElementById('client-email').value
    };

    // Récupération des articles
    const items = [];
    const rows = document.getElementById('items-body').getElementsByTagName('tr');
    for (let row of rows) {
        items.push({
            description: row.querySelector('[name="description"]').value,
            prix_unitaire: parseFloat(row.querySelector('[name="price"]').value),
            quantite: parseInt(row.querySelector('[name="quantity"]').value)
        });
    }

    try {
        const response = await fetch('save-invoice.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                clientData,
                items
            })
        });

        const result = await response.json();
        if (result.success) {
            alert('Facture enregistrée avec succès !');
            // Redirection vers l'historique
            window.location.href = 'invoice-history.php';
        } else {
            alert('Erreur lors de l\'enregistrement de la facture');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de l\'enregistrement de la facture');
    }
}

// Modifier le gestionnaire du bouton "Générer PDF"
document.getElementById('generate-pdf').addEventListener('click', async () => {
    await saveInvoice();
    // Code existant pour générer le PDF...
});

    function generatePdf() {
        const invoiceData = getInvoiceData();
        fetch('invoice-tool.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'generatePdf',
                ...invoiceData
            }),
        })
        .then(response => response.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = 'facture.pdf';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
        })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

    function sendEmail() {
        const invoiceData = getInvoiceData();
        fetch('invoice-tool.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'sendEmail',
                ...invoiceData
            }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('E-mail envoyé avec succès');
            } else {
                alert('Erreur lors de l\'envoi de l\'e-mail');
            }
        })
        .catch((error) => {
            console.error('Error:', error);
        });
    }

    addItemButton.addEventListener('click', addItem);
    generatePdfButton.addEventListener('click', generatePdf);
    sendEmailButton.addEventListener('click', sendEmail);

    // Expose functions to global scope for use in HTML
    window.updateItem = updateItem;
    window.removeItem = removeItem;
});