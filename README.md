# Antalya - Gestion de Pressing

## 📋 Description

**Antalya** est une application web complète de gestion de pressing développée en PHP natif. Elle permet de gérer les clients, les vêtements, la facturation et un système de points de fidélité.

## ✨ Fonctionnalités

- 👥 **Gestion des clients** : Ajout, modification, suppression et recherche
- 👕 **Gestion des vêtements** : Suivi du statut (reçu, en traitement, prêt, livré)
- 💰 **Système de facturation** : Création et gestion des factures
- 🎯 **Points de fidélité** : Attribution et conversion des points
- 📊 **Tableau de bord** : Vue d'ensemble des activités
- 🎨 **Interface moderne** : Design responsive et intuitif

## 🛠️ Technologies Utilisées

- **Backend** : PHP 7.4+ (natif)
- **Base de données** : MySQL 5.7+
- **Frontend** : HTML5, CSS3, JavaScript (ES6+)
- **Bibliothèques** : Chart.js, Select2, jsPDF
- **Serveur** : Apache/Nginx

## 📦 Installation

### Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- Extension PHP : `pdo_mysql`, `mbstring`

### Étapes d'installation

1. **Cloner le repository**
   ```bash
   git clone https://github.com/votre-username/Antalya2.git
   cd Antalya2
   ```

2. **Configurer la base de données**
   ```bash
   # Copier le fichier de configuration
   cp config.example.php config.php
   
   # Modifier config.php avec vos paramètres de base de données
   nano config.php
   ```

3. **Importer la base de données**
   ```bash
   # Se connecter à MySQL
   mysql -u root -p
   
   # Créer la base de données
   CREATE DATABASE antalya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   
   # Importer le schéma
   USE antalya;
   SOURCE database/bdantalya.sql;
   
   # Exécuter la migration des tables de fidélité
   SOURCE database/migration_fidelity_tables.sql;
   ```

4. **Configurer les permissions**
   ```bash
   # Donner les bonnes permissions aux dossiers
   chmod 755 style/ database/ includes/ pages/ services/ facture/
   chmod 644 *.php *.css *.js
   ```

5. **Tester l'installation**
   - Ouvrir votre navigateur
   - Aller sur `http://localhost/Antalya2/`
   - Vérifier que la page d'accueil se charge

## 🔧 Configuration

### Variables d'environnement

Modifiez `config.php` selon votre environnement :

```php
$host = 'localhost';        // Hôte de votre base de données
$dbname = 'antalya';        // Nom de votre base de données
$username = 'votre_user';   // Utilisateur MySQL
$password = 'votre_pass';   // Mot de passe MySQL
```

### Extensions PHP requises

Assurez-vous que ces extensions sont activées dans votre `php.ini` :

```ini
extension=pdo_mysql
extension=mbstring
extension=gd
```

## 🚀 Déploiement

### Déploiement local (XAMPP/WAMP)

1. Copier le projet dans `htdocs/` (XAMPP) ou `www/` (WAMP)
2. Configurer la base de données
3. Accéder via `http://localhost/Antalya2/`

### Déploiement sur serveur

1. Uploader les fichiers via FTP/SFTP
2. Configurer la base de données sur le serveur
3. Modifier `config.php` avec les paramètres du serveur
4. Configurer le serveur web (Apache/Nginx)

## 📁 Structure du Projet

```
Antalya2/
├── config.php                 # Configuration de la base de données
├── config.example.php         # Exemple de configuration
├── index.php                  # Page d'accueil
├── fidelity-module.php        # Module de fidélité
├── style/                     # Fichiers CSS
├── database/                  # Fichiers SQL et migrations
├── includes/                  # Fichiers PHP inclus
├── pages/                     # Pages de gestion
├── services/                  # Services (tableau de bord)
├── facture/                   # Module de facturation
└── README.md                  # Documentation
```

## 🔒 Sécurité

- ⚠️ **IMPORTANT** : Ne jamais commiter `config.php` avec des mots de passe réels
- Utilisez des mots de passe forts pour la base de données
- Limitez les permissions de l'utilisateur MySQL
- Activez HTTPS en production

## 🐛 Dépannage

### Erreurs courantes

1. **Erreur de connexion à la base de données**
   - Vérifiez les paramètres dans `config.php`
   - Assurez-vous que MySQL est démarré

2. **Erreur de permissions**
   - Vérifiez les permissions des dossiers
   - Assurez-vous que PHP peut écrire dans les dossiers nécessaires

3. **Erreur d'encodage**
   - Vérifiez que la base de données utilise `utf8mb4`
   - Assurez-vous que les extensions PHP sont activées

## 🤝 Contribution

1. Fork le projet
2. Créer une branche pour votre fonctionnalité
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 📞 Support

Pour toute question ou problème :
- Ouvrir une issue sur GitHub
- Contacter l'équipe de développement

---

**Développé avec ❤️ pour Antalya Pressing**