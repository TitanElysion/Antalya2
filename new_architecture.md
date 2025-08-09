📁 antalya-pressing/
├── 📄 README.md
├── 📄 .gitignore
├── 📄 .htaccess
├── 📄 composer.json
├── 📄 index.php (Point d'entrée principal)
│
├── 🔧 config/
│   ├── 📄 config.php (Configuration principale)
│   ├── 📄 database.php (Configuration BDD)
│   ├── 📄 constants.php (Constantes de l'app)
│   └── 📄 .env.example
│
├── 📁 src/
│   ├── 📁 Controllers/
│   │   ├── 📄 BaseController.php
│   │   ├── 📄 ClientController.php
│   │   ├── 📄 VetementController.php
│   │   ├── 📄 InvoiceController.php
│   │   └── 📄 DashboardController.php
│   │
│   ├── 📁 Models/
│   │   ├── 📄 BaseModel.php
│   │   ├── 📄 Client.php
│   │   ├── 📄 Vetement.php
│   │   ├── 📄 Invoice.php
│   │   ├── 📄 Service.php
│   │   └── 📄 Transaction.php
│   │
│   ├── 📁 Views/
│   │   ├── 📁 layouts/
│   │   │   ├── 📄 header.php
│   │   │   ├── 📄 footer.php
│   │   │   ├── 📄 nav.php
│   │   │   └── 📄 main.php
│   │   ├── 📁 clients/
│   │   │   ├── 📄 index.php
│   │   │   ├── 📄 create.php
│   │   │   └── 📄 edit.php
│   │   ├── 📁 vetements/
│   │   │   ├── 📄 index.php
│   │   │   ├── 📄 create.php
│   │   │   └── 📄 status.php
│   │   ├── 📁 invoices/
│   │   │   ├── 📄 index.php
│   │   │   ├── 📄 create.php
│   │   │   ├── 📄 history.php
│   │   │   └── 📄 pdf.php
│   │   └── 📁 dashboard/
│   │       └── 📄 index.php
│   │
│   ├── 📁 Services/
│   │   ├── 📄 DatabaseService.php
│   │   ├── 📄 FidelityService.php
│   │   ├── 📄 InvoiceService.php
│   │   ├── 📄 PDFService.php
│   │   └── 📄 ValidationService.php
│   │
│   └── 📁 Utils/
│       ├── 📄 Router.php
│       ├── 📄 Session.php
│       ├── 📄 Helper.php
│       └── 📄 Response.php
│
├── 📁 api/
│   ├── 📄 index.php (Point d'entrée API)
│   ├── 📁 v1/
│   │   ├── 📄 clients.php
│   │   ├── 📄 vetements.php
│   │   ├── 📄 invoices.php
│   │   └── 📄 services.php
│   └── 📁 middleware/
│       ├── 📄 AuthMiddleware.php
│       └── 📄 CorsMiddleware.php
│
├── 📁 public/
│   ├── 📁 assets/
│   │   ├── 📁 css/
│   │   │   ├── 📄 app.css
│   │   │   ├── 📄 bootstrap.min.css
│   │   │   └── 📄 custom.css
│   │   ├── 📁 js/
│   │   │   ├── 📄 app.js
│   │   │   ├── 📄 jquery.min.js
│   │   │   └── 📄 utils.js
│   │   └── 📁 img/
│   │       ├── 📄 logo.png
│   │       └── 📄 favicon.ico
│   ├── 📁 uploads/
│   │   └── 📄 .htaccess
│   └── 📄 .htaccess
│
├── 📁 database/
│   ├── 📄 schema.sql
│   ├── 📄 seeds.sql
│   └── 📁 migrations/
│       └── 📄 001_create_tables.sql
│
├── 📁 storage/
│   ├── 📁 logs/
│   │   ├── 📄 app.log
│   │   └── 📄 .htaccess
│   ├── 📁 cache/
│   │   └── 📄 .htaccess
│   └── 📁 tmp/
│       └── 📄 .htaccess
│
├── 📁 tests/
│   ├── 📄 bootstrap.php
│   ├── 📁 Unit/
│   │   ├── 📄 ClientTest.php
│   │   └── 📄 InvoiceTest.php
│   └── 📁 Integration/
│       └── 📄 ApiTest.php
│
├── 📁 docs/
│   ├── 📄 API.md
│   ├── 📄 CONTRIBUTING.md
│   ├── 📄 DEPLOYMENT.md
│   └── 📁 images/
│       └── 📄 architecture-diagram.png
│
└── 📁 scripts/
    ├── 📄 deploy.sh
    ├── 📄 backup.sh
    └── 📄 migrate.php

FLUX DE DONNÉES (Client-Serveur):
================================

1. 🌐 FRONTEND (Client)
   ┌─────────────────────────────┐
   │     Interface Utilisateur    │
   │  (HTML/CSS/JS + AJAX)       │
   └─────────────┬───────────────┘
                 │ HTTP Requests
                 ▼
2. 🔀 ROUTER
   ┌─────────────────────────────┐
   │   Routeur Principal         │
   │  (Router.php)               │
   └─────────────┬───────────────┘
                 │ Route vers Controller
                 ▼
3. 🎯 CONTROLLERS
   ┌─────────────────────────────┐
   │   Contrôleurs Métier        │
   │  (ClientController, etc.)   │
   └─────────────┬───────────────┘
                 │ Appelle Services
                 ▼
4. ⚙️ SERVICES
   ┌─────────────────────────────┐
   │   Services Spécialisés      │
   │  (InvoiceService, etc.)     │
   └─────────────┬───────────────┘
                 │ Utilise Models
                 ▼
5. 📊 MODELS
   ┌─────────────────────────────┐
   │   Modèles de Données        │
   │  (Client, Invoice, etc.)    │
   └─────────────┬───────────────┘
                 │ Requêtes SQL
                 ▼
6. 🗄️ DATABASE
   ┌─────────────────────────────┐
   │   Base de Données MySQL     │
   │  (Tables relationnelles)    │
   └─────────────────────────────┘

API ENDPOINTS:
==============
GET    /api/v1/clients          - Liste des clients
POST   /api/v1/clients          - Créer un client
GET    /api/v1/clients/{id}     - Détails d'un client
PUT    /api/v1/clients/{id}     - Modifier un client
DELETE /api/v1/clients/{id}     - Supprimer un client

GET    /api/v1/vetements        - Liste des vêtements
POST   /api/v1/vetements        - Ajouter un vêtement
PUT    /api/v1/vetements/{id}   - Modifier statut

GET    /api/v1/invoices         - Liste des factures
POST   /api/v1/invoices         - Créer une facture
GET    /api/v1/invoices/{id}    - Détails d'une facture
PUT    /api/v1/invoices/{id}    - Modifier une facture
DELETE /api/v1/invoices/{id}    - Supprimer une facture

SÉCURITÉ:
=========
✅ Validation des données (côté client ET serveur)
✅ Requêtes préparées (PDO)
✅ Échappement HTML
✅ Protection CSRF
✅ Logs sécurisés
✅ Gestion d'erreurs centralisée
✅ Middleware d'authentification