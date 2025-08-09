-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Client :  127.0.0.1
-- Généré le :  Sam 02 Août 2025 à 10:15
-- Version du serveur :  5.6.17
-- Version de PHP :  5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données :  `bdantalya`
--

-- --------------------------------------------------------

--
-- Structure de la table `articles_facture`
--

CREATE TABLE IF NOT EXISTS `articles_facture` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `facture_id` int(11) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `prix_unitaire` decimal(10,2) DEFAULT NULL,
  `quantite` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `facture_id` (`facture_id`)
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE IF NOT EXISTS `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `adresse` text NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `points_fidelite` int(11) DEFAULT '0',
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_client_nom_prenom` (`nom`,`prenom`),
  KEY `idx_client_email` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=armscii8 AUTO_INCREMENT=31 ;

--
-- Contenu de la table `clients`
--

INSERT INTO `clients` (`id`, `nom`, `prenom`, `adresse`, `telephone`, `points_fidelite`, `date_creation`, `email`) VALUES
(9, 'SYLVANIE', 'SYLVANIE', 'Awae immeuble du colonel', '697230352', 0, '2025-08-28 10:03:07', NULL),
(16, 'Mme Messi', 'Nadia', 'awae immeuble du colonel', '694325589', 0, '2025-08-29 12:02:30', NULL),
(18, 'Mme Marie', 'Marie', 'Nsam apres escale', '655513190', 0, '2025-08-29 12:06:27', NULL),
(20, 'Mme Mengue', 'Farida Lathifa', 'Sonelle TKC', '690663014', 0, '2025-08-29 12:09:02', NULL),
(21, 'Mme Priscille', 'TCHANGOUE', 'Bastos', '655188528', 0, '2025-08-29 12:10:22', NULL),
(22, 'Mme AMOUGOU', 'Nathalie', 'Ayener Coron', '699379424', 0, '2025-08-29 12:11:30', NULL),
(25, 'Abbe ESSOGO', 'Edouard ', 'Cathedrale-poste centrale', '690969100', 0, '2025-08-29 12:20:28', NULL),
(26, 'BB ', 'BLACK', 'awae immeuble du colonel', '676789493', 0, '2025-09-05 21:26:21', NULL),
(27, 'Loa', 'NJOCK', 'Nkolmesseng', '694956332', 0, '2025-09-06 13:43:34', NULL),
(28, 'Etienne boutiquier', 'Etienne ', 'awae', '555', 0, '2025-09-26 11:26:58', NULL),
(30, 'M AMUGU', 'Peter', 'Ayene _ Coron', '699953521', 0, '2025-08-01 16:13:00', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `factures`
--

CREATE TABLE IF NOT EXISTS `factures` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero_facture` varchar(20) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `montant_ht` decimal(10,2) DEFAULT NULL,
  `tva` decimal(10,2) DEFAULT NULL,
  `montant_ttc` decimal(10,2) DEFAULT NULL,
  `statut` enum('En attente','Pay?e','Annul?e') DEFAULT 'En attente',
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_facture` (`numero_facture`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Structure de la table `invoices`
--

CREATE TABLE IF NOT EXISTS `invoices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(20) NOT NULL,
  `client_id` int(11) NOT NULL,
  `invoice_date` date NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_number` (`invoice_number`),
  KEY `client_id` (`client_id`),
  KEY `idx_invoice_number` (`invoice_number`),
  KEY `idx_invoice_date` (`invoice_date`)
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Structure de la table `invoice_items`
--

CREATE TABLE IF NOT EXISTS `invoice_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_id` (`invoice_id`)
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `description` text,
  `prix` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=armscii8 AUTO_INCREMENT=6 ;

--
-- Contenu de la table `services`
--

INSERT INTO `services` (`id`, `nom`, `description`, `prix`) VALUES
(1, 'Nettoyage standard', 'Nettoyage de base pour la plupart des v?tements', '10.00'),
(2, 'Nettoyage ? sec', 'Nettoyage sp?cial pour les v?tements d?licats', '15.00'),
(3, 'Repassage', 'Service de repassage uniquement', '5.00'),
(4, 'D?tachage', 'Traitement des taches difficiles', '8.00'),
(5, 'Retouche simple', 'Petites retouches (boutons, ourlets, etc.)', '7.00');

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_client` int(11) NOT NULL,
  `montant_total` decimal(10,2) NOT NULL,
  `points_utilises` int(11) DEFAULT '0',
  `points_gagnes` int(11) DEFAULT '0',
  `date_transaction` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_transaction_client` (`id_client`)
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Structure de la table `vetements`
--

CREATE TABLE IF NOT EXISTS `vetements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_client` int(11) NOT NULL,
  `type` varchar(100) NOT NULL,
  `description` text,
  `statut` enum('recu','en_traitement','pret','livre') DEFAULT 'recu',
  `date_reception` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_livraison_prevue` date DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `idx_vetement_statut` (`statut`),
  KEY `idx_vetement_client` (`id_client`)
) ENGINE=InnoDB  DEFAULT CHARSET=armscii8 AUTO_INCREMENT=25 ;

--
-- Contenu de la table `vetements`
--

INSERT INTO `vetements` (`id`, `id_client`, `type`, `description`, `statut`, `date_reception`, `date_livraison_prevue`, `prix`) VALUES
(1, 9, 'chemise blanche', 'delicat', 'livre', '2025-08-29 07:30:41', NULL, '0.00'),
(2, 18, '36 vetements', 'vetements maisons', 'livre', '2025-08-29 12:37:43', NULL, '0.00'),
(3, 21, '05 habits et 1 drap et 2 th? d''oreille', 'pas trop d?licat ', 'livre', '2025-08-29 12:39:25', NULL, '0.00'),
(4, 9, '1 couettes et 11 vetements', 'vetements de maison', 'livre', '2025-09-03 08:31:44', NULL, '0.00'),
(7, 26, '04 vetements', '02 soutanes blanches et 02 aubes blanches', 'pret', '2025-09-05 21:27:15', NULL, '0.00'),
(8, 27, 'vetements maison', '29 v?tements ', 'livre', '2025-09-06 13:44:19', NULL, '0.00'),
(10, 22, '08 v?tements ', '04 robes: rouge, jaune , blanche , raill? blanc rose ; 01 kaba Rdpc ; 01 jupe jeans ; 01 polo blanc ;01 T-SHIRT gris ', 'livre', '2025-09-14 10:42:14', NULL, '0.00'),
(11, 9, '16 v?tements ', '04 draps et 04 t?s  : vert ; fonc? et claire avec 02 t?s ,violet avec 02 t?s et blanc fleurie , 02 robes violet et rose , 01 chemise blanche dame ,01 ensemble dame orange, 01  pantalon dame vert , 01 T-shirt marron , 01 polo gris , 01 pantalon jaune zara', 'livre', '2025-09-14 10:57:14', NULL, '0.00'),
(12, 16, '25 v?tements ', '7culottes 4t-shirt 1-ensemble pagne  1-chemise pagne 1-pantal?n 2-best?ns 3-ensembles (06) 1-chemise 1-serviette blanche', 'livre', '2025-09-17 12:03:38', NULL, '0.00'),
(13, 18, '50 v?tements ', '25 habits dames , 25 habits enfants ', 'livre', '2025-09-17 12:05:02', NULL, '0.00'),
(14, 9, '14 + 1 paire de draps', '2 ensemble bleu et gris, 1 pantalon , 2 jupes rouge et noire , 1 pantalon noire , 3 polos rouge et blanc ( long manche), 4 T-shirt ( 2 gris ; 1 rouge noire; un blanc Adidas), 1 chemise hawa?enne ', 'livre', '2025-09-18 08:27:22', NULL, '0.00'),
(17, 18, '05 vetements', 'vetements maisons', 'livre', '2025-09-20 09:57:02', NULL, '0.00'),
(18, 28, '5 vetements', '2 t-shirt , 2 pantalon jogging, 1 pull arsenal', 'livre', '2025-09-26 11:30:40', NULL, '0.00'),
(19, 16, '48 ( v?tements ) + 3 ( vestons )', '20 culottes , 3 polos , 5 pantalons, 3 kabas , 3 chemises , 10 T- shirts , 2 ensembles, 3 vestons', 'livre', '2025-10-04 11:00:17', NULL, '0.00'),
(22, 22, '10 vetements', '01 pantalon , 02 jupes ( jeans , robe) , 02 T-shirt , t? d''oreiller, 04 robes .', 'livre', '2025-10-22 08:37:03', NULL, '0.00'),
(24, 30, '13', '3 draps , 3 th? d''oreiller , 1 serviette blanche, 3 pantalons (2) blancs (1) Bordeau, 1 pyjama , 1 d?membr? ', 'en_traitement', '2025-08-01 16:17:06', NULL, '0.00');

-- --------------------------------------------------------

--
-- Structure de la table `vetements_services`
--

CREATE TABLE IF NOT EXISTS `vetements_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_vetement` int(11) NOT NULL,
  `id_service` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_vetement` (`id_vetement`),
  KEY `id_service` (`id_service`)
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 AUTO_INCREMENT=1 ;

--
-- Contraintes pour les tables exportées
--

--
-- Contraintes pour la table `articles_facture`
--
ALTER TABLE `articles_facture`
  ADD CONSTRAINT `articles_facture_ibfk_1` FOREIGN KEY (`facture_id`) REFERENCES `factures` (`id`);

--
-- Contraintes pour la table `factures`
--
ALTER TABLE `factures`
  ADD CONSTRAINT `factures_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`);

--
-- Contraintes pour la table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`);

--
-- Contraintes pour la table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`);

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `vetements`
--
ALTER TABLE `vetements`
  ADD CONSTRAINT `vetements_ibfk_1` FOREIGN KEY (`id_client`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `vetements_services`
--
ALTER TABLE `vetements_services`
  ADD CONSTRAINT `vetements_services_ibfk_1` FOREIGN KEY (`id_vetement`) REFERENCES `vetements` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vetements_services_ibfk_2` FOREIGN KEY (`id_service`) REFERENCES `services` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
