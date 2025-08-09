-- Migration pour ajouter les tables de fidélité manquantes
-- Exécutez ce fichier dans votre base de données

-- Table pour l'historique des points de fidélité
CREATE TABLE IF NOT EXISTS `fidelity_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `points_added` int(11) NOT NULL,
  `order_amount` decimal(10,2) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `fk_fidelity_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table pour l'historique des récompenses utilisées
CREATE TABLE IF NOT EXISTS `reward_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `points_used` int(11) NOT NULL,
  `reward_amount` decimal(10,2) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `fk_reward_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ajout de la colonne points_fidelite si elle n'existe pas déjà
ALTER TABLE `clients` ADD COLUMN IF NOT EXISTS `points_fidelite` int(11) DEFAULT '0' AFTER `telephone`;
