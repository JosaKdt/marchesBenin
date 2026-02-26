-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 26 fév. 2026 à 09:18
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `marchesbenin`
--

-- --------------------------------------------------------

--
-- Structure de la table `emplacement`
--

DROP TABLE IF EXISTS `emplacement`;
CREATE TABLE IF NOT EXISTS `emplacement` (
  `id_Emplacement` int NOT NULL AUTO_INCREMENT,
  `numero` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `id_Type` int NOT NULL,
  `id_Marche` int NOT NULL,
  PRIMARY KEY (`id_Emplacement`),
  KEY `fk_emplacement_typeemplacement` (`id_Type`),
  KEY `fk_emplacement_marche` (`id_Marche`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `marche`
--

DROP TABLE IF EXISTS `marche`;
CREATE TABLE IF NOT EXISTS `marche` (
  `id_Marche` int NOT NULL AUTO_INCREMENT,
  `nomMarche` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `capacite` int NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `id_Ville` int NOT NULL,
  PRIMARY KEY (`id_Marche`),
  KEY `fk_marche_ville` (`id_Ville`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `marche`
--

INSERT INTO `marche` (`id_Marche`, `nomMarche`, `description`, `capacite`, `adresse`, `telephone`, `image`, `id_Ville`) VALUES
(1, 'Gbégamey', 'Marché urbain de Gbégamey', 1000, 'Gbégamey, Cotonou', '0122334455', '', 1),
(2, 'Mènontin', 'Marché urbain de Mènontin', 2000, 'Mènontin, Cotonou', '0122334466', '', 1),
(3, 'Wologuèdè', 'Marché urbain de Wologuèdè', 800, 'Wologuèdè, Cotonou', '0122334477', '', 1);

-- --------------------------------------------------------

--
-- Structure de la table `typeemplacement`
--

DROP TABLE IF EXISTS `typeemplacement`;
CREATE TABLE IF NOT EXISTS `typeemplacement` (
  `id_Type` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_Type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `ville`
--

DROP TABLE IF EXISTS `ville`;
CREATE TABLE IF NOT EXISTS `ville` (
  `id_Ville` int NOT NULL AUTO_INCREMENT,
  `nomVille` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_Ville`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ville`
--

INSERT INTO `ville` (`id_Ville`, `nomVille`) VALUES
(1, 'Cotonou'),
(2, 'Porto-Novo');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `emplacement`
--
ALTER TABLE `emplacement`
  ADD CONSTRAINT `fk_emplacement_marche` FOREIGN KEY (`id_Marche`) REFERENCES `marche` (`id_Marche`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_emplacement_typeemplacement` FOREIGN KEY (`id_Type`) REFERENCES `typeemplacement` (`id_Type`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `marche`
--
ALTER TABLE `marche`
  ADD CONSTRAINT `fk_marche_ville` FOREIGN KEY (`id_Ville`) REFERENCES `ville` (`id_Ville`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
