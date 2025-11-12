-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Client :  127.0.0.1
-- Généré le :  Mar 11 Novembre 2025 à 19:51
-- Version du serveur :  5.6.17
-- Version de PHP :  5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données :  `uni_complaints`
--

-- --------------------------------------------------------

--
-- Structure de la table `actors`
--

CREATE TABLE IF NOT EXISTS `actors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

--
-- Contenu de la table `actors`
--

INSERT INTO `actors` (`id`, `name`) VALUES
(1, 'Étudiant'),
(2, 'Parent'),
(3, 'Personnel administratif'),
(4, 'Anonyme'),
(5, 'Contact');

-- --------------------------------------------------------

--
-- Structure de la table `complaints`
--

CREATE TABLE IF NOT EXISTS `complaints` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `actor_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` enum('en_attente','traitée','rejetée') DEFAULT 'en_attente',
  PRIMARY KEY (`id`),
  KEY `actor_id` (`actor_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=10 ;

--
-- Contenu de la table `complaints`
--

INSERT INTO `complaints` (`id`, `actor_id`, `created_at`, `updated_at`, `status`) VALUES
(1, 5, '2025-11-11 12:00:32', '2025-11-11 12:00:32', 'en_attente'),
(2, 4, '2025-11-11 12:09:41', '2025-11-11 12:09:41', 'en_attente'),
(3, 4, '2025-11-11 12:15:00', '2025-11-11 12:15:00', 'en_attente'),
(4, 3, '2025-11-11 16:04:43', '2025-11-11 16:04:43', 'en_attente'),
(5, 2, '2025-11-11 18:49:00', '2025-11-11 18:49:00', 'en_attente'),
(6, 5, '2025-11-11 18:54:30', '2025-11-11 18:54:30', 'en_attente'),
(7, 2, '2025-11-11 19:06:14', '2025-11-11 19:06:14', 'en_attente'),
(8, 1, '2025-11-11 19:08:08', '2025-11-11 19:09:15', ''),
(9, 1, '2025-11-11 19:47:43', '2025-11-11 19:49:04', '');

-- --------------------------------------------------------

--
-- Structure de la table `complaint_details`
--

CREATE TABLE IF NOT EXISTS `complaint_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `complaint_id` int(11) NOT NULL,
  `type_plainte` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `contre` varchar(255) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `files` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `complaint_id` (`complaint_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

--
-- Contenu de la table `complaint_details`
--

INSERT INTO `complaint_details` (`id`, `complaint_id`, `type_plainte`, `description`, `contre`, `pays`, `files`, `created_at`) VALUES
(3, 9, 'Administratif', 'On m''a chassé des cours alors que j''étais à jours', 'Le Sécrétaire', '', 'uploads/691384f8cb4ac_Capture d''écran 2025-11-03 212057.png', '2025-11-11 18:48:24');

-- --------------------------------------------------------

--
-- Structure de la table `complaint_history`
--

CREATE TABLE IF NOT EXISTS `complaint_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `complaint_id` int(11) NOT NULL,
  `action` varchar(255) DEFAULT NULL,
  `action_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `complaint_id` (`complaint_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Structure de la table `personal_info`
--

CREATE TABLE IF NOT EXISTS `personal_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `complaint_id` int(11) NOT NULL,
  `nom_complet` varchar(100) DEFAULT NULL,
  `matricule` varchar(30) DEFAULT NULL,
  `departement` varchar(100) DEFAULT NULL,
  `niveau` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `lien_parent` varchar(50) DEFAULT NULL,
  `poste` varchar(100) DEFAULT NULL,
  `organisation` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_id` (`complaint_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=10 ;

--
-- Contenu de la table `personal_info`
--

INSERT INTO `personal_info` (`id`, `complaint_id`, `nom_complet`, `matricule`, `departement`, `niveau`, `email`, `telephone`, `lien_parent`, `poste`, `organisation`) VALUES
(9, 9, 'Ben Agbannon', '', '', '3eme', 'benagbannon@gmail.com', '24674578', '', '', NULL);

--
-- Contraintes pour les tables exportées
--

--
-- Contraintes pour la table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`id`);

--
-- Contraintes pour la table `complaint_details`
--
ALTER TABLE `complaint_details`
  ADD CONSTRAINT `complaint_details_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `complaint_history`
--
ALTER TABLE `complaint_history`
  ADD CONSTRAINT `complaint_history_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`);

--
-- Contraintes pour la table `personal_info`
--
ALTER TABLE `personal_info`
  ADD CONSTRAINT `personal_info_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
