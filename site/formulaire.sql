-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 03 mai 2026 à 19:08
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
-- Base de données : `formulaire`
--

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  `mot_de_passe` varchar(225) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `pseudo`, `email`, `mot_de_passe`) VALUES
(1, 'mimmi', 'miaou@gmail.come', '$2y$10$9teDmMk.LU6nFUdRrhvB..ibV8z0Ia9ndT3RxHteFYQXBFmw82uei'),
(3, 'doraxy', 'dora@gmail.com', '$2y$10$bCLVK1U445xnlVNJt3mhNOGIJWDDW9ixJG12y/ekh7Osx/1PDU9vm'),
(4, 'claire', 'claire@yahoo.com', '$2y$10$eyGkctiGDI.yjm2b4y0djePQb4TQx.7BH9vFpuhVvC7Q2Tb5zbQT2'),
(5, 'kiki', 'kiwii@gmail.com', '$2y$10$g8qgnU5rz3Z5G3Vx7OanH.01Bi3UodHuju2c/h7GMJFcCaao/XukC'),
(6, 'pioupiou', 'piou@yahoo.com', '$2y$10$KIuc2.VBC0z.DguAvzdujeKhLcfp2aLmBD.bBkUWtLqEYlUPxGXLS'),
(7, 'sweety', 'sweet@yahoo.com', '$2y$10$S0.7.d.fMg4305tsAzyAxO/aqUFVxz.dc3MXN5itrkiRqtw4Cg3/G'),
(8, 'charlotte', 'charlotte@gmail.com', '$2y$10$529SgMaEdM2M9w2tyKkrCOWbCQrZZdJfSPqNZbFp1Z6OWwhgonIhW'),
(9, 'ZeylorX', 'zeylor84@gmail.com', '$2y$10$kHPTSm.SjJ9arlXFD1qiXeoOOFyN37o4J3o2UYBvBfiA34W6FuB.e'),
(11, 'LiorenDev', 'lioren.dev@mail.com', '$2y$10$5QP8KNuyEY23VhsLudJ1BuOqQSiKWa9kYp5Dt17PrIGI94NIqrLdi');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
