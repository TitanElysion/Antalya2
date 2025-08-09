# =======================
# .gitignore
# =======================

# Configuration sensible
config/config.php
.env
.env.local

# Logs et cache
*.log
/storage/logs/*
/storage/cache/*
/storage/tmp/*
!storage/logs/.gitkeep
!storage/cache/.gitkeep
!storage/tmp/.gitkeep

# Uploads
/public/uploads/*
!public/uploads/.gitkeep

# OS générés
.DS_Store
.DS_Store?
._*
.Spotlight-V100
.Trashes
ehthumbs.db
Thumbs.db

# IDEs
.vscode/
.idea/
*.swp
*.swo
*~

# Dependencies
/vendor/
node_modules/

# Build
/dist/
/build/

# =======================
# .htaccess (racine)
# =======================

RewriteEngine On

# Redirection vers public/
RewriteCond %{REQUEST_URI} !^/public/
RewriteRule ^(.*)$ /public/$1 [L,QSA]

# Sécurité - Masquer les fichiers sensibles
<Files ~ "^\.">
    Order allow,deny
    Deny from all
</Files>

<FilesMatch "\.(sql|log|env)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# =======================
# public/.htaccess
# =======================

RewriteEngine On

# API Routes
RewriteCond %{REQUEST_URI} ^/api/
RewriteRule ^api/(.*)$ ../api/index.php [L,QSA]

# Frontend Routes
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ ../index.php [L,QSA]

# Sécurité headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options SAMEORIGIN
Header always set X-XSS-Protection "1; mode=block"

# =======================
# .env.example
# =======================

# Application
APP_NAME="Antalya Pressing"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost/antalya

# Database
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=antalya
DB_USERNAME=root
DB_PASSWORD=

# Security
APP_KEY=base64:GENERATE_YOUR_KEY_HERE
SESSION_LIFETIME=120

# Email (optionnel)
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=tls

# =======================
# composer.json
# =======================

{
    "name": "antalya/pressing-app",
    "description": "Application de gestion de pressing moderne",
    "type": "project",
    "keywords": ["pressing", "gestion", "php", "mysql"],
    "license": "MIT",
    "authors": [
        {
            "name": "Votre Nom",
            "email": "votre.email@example.com"
        }
    ],
    "require": {
        "php": ">=7.4",
        "ext-pdo": "*",
        "ext-pdo_mysql": "*",
        "ext-json": "*",
        "ext-mbstring": "*"
    },
    "require-dev": {
        "phpunit/phpunit": "^9.0"
    },
    "autoload": {
        "psr-4": {
            "Antalya\\": "src/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "Antalya\\Tests\\": "tests/"
        }
    },
    "scripts": {
        "test": "phpunit",
        "deploy": "php scripts/deploy.php"
    },
    "config": {
        "optimize-autoloader": true,
        "preferred-install": "dist",
        "sort-packages": true
    }
}

# =======================
# config/constants.php
# =======================

<?php
// Constantes de l'application

// Versions
define('APP_VERSION', '1.0.0');
define('API_VERSION', 'v1');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('SRC_PATH', ROOT_PATH . '/src');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// Database
define('DB_CHARSET', 'utf8');
define('DB_COLLATION', 'utf8_general_ci');

// Pagination
define('ITEMS_PER_PAGE', 20);

// Fidélité
define('POINTS_PER_EURO', 0.1); // 1 point pour 10€
define('EURO_PER_POINT', 0.1);  // 1€ pour 10 points

// Status
define('VETEMENT_STATUS', [
    'recu' => 'Reçu',
    'en_traitement' => 'En traitement',
    'pret' => 'Prêt',
    'livre' => 'Livré'
]);

define('INVOICE_STATUS', [
    'en_attente' => 'En attente',
    'payee' => 'Payée',
    'annulee' => 'Annulée'
]);

# =======================
# storage/logs/.htaccess
# =======================

Order deny,allow
Deny from all

# =======================
# scripts/deploy.sh
# =======================

#!/bin/bash

# Script de déploiement ANTALYA
echo "🚀 Déploiement d'ANTALYA en cours..."

# Variables
PROJECT_DIR="/var/www/antalya"
BACKUP_DIR="/var/backups/antalya"
DATE=$(date +%Y%m%d_%H%M%S)

# Sauvegarde
echo "📦 Création de la sauvegarde..."
mkdir -p $BACKUP_DIR
mysqldump -u root -p antalya > $BACKUP_DIR/db_backup_$DATE.sql
tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz $PROJECT_DIR

# Pull des dernières modifications
echo "⬇️ Récupération du code..."
cd $PROJECT_DIR
git pull origin main

# Installation des dépendances
echo "📚 Installation des dépendances..."
composer install --no-dev --optimize-autoloader

# Permissions
echo "🔐 Configuration des permissions..."
chmod 755 -R $PROJECT_DIR
chmod 777 -R $PROJECT_DIR/storage
chmod 777 -R $PROJECT_DIR/public/uploads

# Cache et optimisations
echo "⚡ Optimisations..."
php scripts/clear-cache.php

echo "✅ Déploiement terminé avec succès!"

# =======================
# scripts/backup.sh
# =======================

#!/bin/bash

# Script de sauvegarde ANTALYA
BACKUP_DIR="/var/backups/antalya"
DATE=$(date +%Y%m%d_%H%M%S)

mkdir -p $BACKUP_DIR

# Sauvegarde BDD
mysqldump -u root -p antalya > $BACKUP_DIR/antalya_db_$DATE.sql

# Sauvegarde fichiers
tar -czf $BACKUP_DIR/antalya_files_$DATE.tar.gz \
    /var/www/antalya \
    --exclude=/var/www/antalya/storage/cache/* \
    --exclude=/var/www/antalya/storage/logs/*

echo "✅ Sauvegarde créée: $BACKUP_DIR/antalya_*_$DATE.*"

# =======================
# Instructions GitHub
# =======================

## 1. Préparation du projet

# Réorganiser selon la nouvelle structure
mkdir -p {config,src/{Controllers,Models,Views,Services,Utils},api/{v1,middleware},public/{assets/{css,js,img},uploads},database,storage/{logs,cache,tmp},tests,docs,scripts}

# Déplacer les fichiers existants vers la nouvelle structure

## 2. Initialisation Git

git init
git add .
git commit -m "feat: Initial commit - Architecture ANTALYA améliorée"

## 3. Configuration GitHub

# Créer le repository sur GitHub
# Puis exécuter:

git branch -M main
git remote add origin https://github.com/VOTRE-USERNAME/antalya-pressing.git
git push -u origin main

## 4. Branches recommandées

git checkout -b develop
git checkout -b feature/api-improvement
git checkout -b hotfix/security-update

## 5. Protection des branches

# Sur GitHub, protéger la branche 'main':
# - Require pull request reviews
# - Require status checks
# - Restrict pushes to this branch

## 6. GitHub Actions (CI/CD)

# Créer .github/workflows/ci.yml pour l'intégration continue

## 7. Issues et Projects

# Utiliser GitHub Issues pour le su