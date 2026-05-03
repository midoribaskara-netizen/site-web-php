-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 03 mai 2026 à 19:13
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
-- Base de données : `exercice_login`
--

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  `mot_de_passe` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `email`, `mot_de_passe`) VALUES
(13, 'demo2@gmail.com', '$2y$10$2YrF/R0NznyO0Gdug2x/uenPpNE0t4DGYID9H.4ybjg5KeC8BmQFa'),
(15, 'nemo@gmail.com', '$2y$10$Tn.drJuljMufolJmrZEzSe93iqHjXvXup2tHeASHRaK0MfW5riaPC'),
(16, 'test1@gmail.com', '$2y$10$PpTeMgGmO1J7XkuTho4yP.7m7BY7cQ5feRyFFypQE7Of2y9Nth9tC'),
(18, 'azerty@gmail.com', '$2y$10$svQ4UhMfd1rSMVroP9vIqOB4D/3Y3k7g1p2IHMDswc7Zd83NMbhFK'),
(22, 'hannie@gmail.com', '$2y$10$kPzUtJyZ15XY3t.NDCWviuG7MvCOfZr6C9DTPejqrtjO0paa8DWHy'),
(24, 'channie@gmail.com', '$2y$10$ad8roR04bejs6HQmv.8wAO3dOTIZQfDoY62QkjxmirY68utc7.i8e'),
(25, 'mickeymouse@gmail.com', '$2y$10$pKjtsf4lyyZs0rR1EbUJR.RkzfkpNHPXRNl7Dok1jMsVmlugZTGIy');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
