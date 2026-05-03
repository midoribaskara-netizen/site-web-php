-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 03 mai 2026 à 19:07
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cartes`
--

-- --------------------------------------------------------

--
-- Structure de la table `cartes`
--

DROP TABLE IF EXISTS `cartes`;
CREATE TABLE IF NOT EXISTS `cartes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `rarete` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'commune',
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cartes`
--

INSERT INTO `cartes` (`id`, `titre`, `image`, `description`, `rarete`, `date_creation`) VALUES
(1, 'Anya Forger', 'img/anya0.jpg', 'Telepath girl de Spy Family', 'rare', '2026-05-02 17:50:51'),
(2, 'Proud Anya', 'img/anya2.jpg', 'Anya dans une version fière', 'commune', '2026-05-02 18:13:10'),
(3, 'Becky Blackbell', 'img/becky.jpg', 'Fille de la famille Blackbell', 'commune', '2026-05-02 18:13:40'),
(4, 'Damian Desmond', 'img/damien2.jpg', 'Second fils de la famille Desmond', 'commune', '2026-05-02 18:13:58'),
(5, 'Spy Family', 'img/family.jpg', 'Famille pleine de secrets', 'super rare', '2026-05-02 18:14:18'),
(6, 'Collector Anya & Damian', 'img/collector.jpg', 'Carte collector spéciale', 'collector', '2026-05-02 18:14:50');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
