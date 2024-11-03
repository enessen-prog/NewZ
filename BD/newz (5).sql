-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 01 nov. 2024 à 22:18
-- Version du serveur : 8.3.0
-- Version de PHP : 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `newz`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

DROP TABLE IF EXISTS `article`;
CREATE TABLE IF NOT EXISTS `article` (
  `article_id` int NOT NULL AUTO_INCREMENT COMMENT 'Identifiant unique de l''article.',
  `titre` varchar(255) NOT NULL COMMENT 'Titre de l''article.',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT '	Contenu de l''article.',
  `pseudo` varchar(50) NOT NULL COMMENT 'Le pseudo de l''auteur de l''article.',
  `commentaire_nb` int NOT NULL DEFAULT '0' COMMENT 'Nombre de commentaires',
  `user_id` int NOT NULL COMMENT 'Référence à l''utilisateur qui a créé l''article.',
  `contenue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`article_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`article_id`, `titre`, `description`, `pseudo`, `commentaire_nb`, `user_id`, `contenue`) VALUES
(1, 'Comment Raditz est mort ?', 'fubzehbfezbfuoezbouzebofebfezibfezibefibzihfb', '', 0, 12, 'fnuzehfuifhuzehfuhuiehfuihefuihuifhuzehiefzhfuh'),
(2, 'comment gohan c\'est transformer en ssj2', 'durant son combat contre cell', '', 0, 12, 'durant son combat contre celle gohan a eu du mal a contre cell puis c16 avec son gros crane tah gmk est apparu c fait pietiner apres gohan il a sortie son cote malefique et c transformer en ssj2'),
(3, 'comment hamadi a essayer de devenir maitre popo', 'zefuiuiazehfuhfiuezhfiaeziuzefhuff', '', 0, 12, 'fazefyefuizefgigefiegzfyigzefeafa'),
(4, 'Comment Raditz est mort ?', 'hbhkhbjhb', '', 0, 16, 'bjbbjjbb'),
(5, 'aaaaaaa', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', '', 0, 16, 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'),
(6, 'aaaaaaa', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa', '', 0, 16, 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'),
(7, 'aaaaaaa', 'dzzzzzzzzeezzdedzdedzd', '', 0, 16, 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa'),
(8, 'aaaaaaaeeeeeeeeeeeee', 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbee', '', 0, 16, 'tttttttttttttttttttttttttttttttttttttttttttttttttttttt'),
(10, 'c la  bonne', 'lets go', '', 0, 16, 'buuu'),
(11, 'c la bonne 2', 'nfejznfjeznjkzn', '', 0, 16, 'fjzkjfjfkzjnfjeznf'),
(12, 'test', 'test', '', 0, 17, 'test'),
(13, 'Comment Raditz est mort ?', 'edzdedzedzed', '', 0, 19, 'zzez');

-- --------------------------------------------------------

--
-- Structure de la table `article_categorie`
--

DROP TABLE IF EXISTS `article_categorie`;
CREATE TABLE IF NOT EXISTS `article_categorie` (
  `article_id` int NOT NULL,
  `categorie_id` int NOT NULL,
  KEY `categorie_id` (`categorie_id`),
  KEY `article_id` (`article_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `article_categorie`
--

INSERT INTO `article_categorie` (`article_id`, `categorie_id`) VALUES
(4, 6),
(6, 6),
(7, 6),
(8, 6),
(10, 7),
(11, 2),
(12, 4),
(13, 3);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `categorie_id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`categorie_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`categorie_id`, `nom`) VALUES
(1, 'Saga des Saiyans'),
(2, 'Saga de freezer'),
(3, 'Saga cell'),
(4, 'Saga de Buu'),
(6, 'Saga cité'),
(7, 'Namek');

-- --------------------------------------------------------

--
-- Structure de la table `commentaire`
--

DROP TABLE IF EXISTS `commentaire`;
CREATE TABLE IF NOT EXISTS `commentaire` (
  `commentaire_id` int NOT NULL AUTO_INCREMENT,
  `description` text NOT NULL,
  `article_id` int NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  PRIMARY KEY (`commentaire_id`),
  KEY `article_id` (`article_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `commentaire`
--

INSERT INTO `commentaire` (`commentaire_id`, `description`, `article_id`, `pseudo`) VALUES
(1, 'fzefzefzefz', 12, 'aaccccccc'),
(2, 'zefezefef', 1, 'aaccccccc'),
(3, 'teste', 4, 'aaccccccc'),
(6, 'c moi hamadi', 12, 'hamadi'),
(9, 'oui c moi l\'admin', 12, 'admin'),
(10, 'lets go', 12, 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `mdp` varchar(100) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `admin` tinyint(1) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`user_id`, `email`, `mdp`, `pseudo`, `admin`) VALUES
(6, 'aaaaa@a', '$2y$10$v.f.PEUS91GM/iqjYRCkMevlfgmVgR5oH187Hz7Bb5YvrvJs7/0We', 'GuerrierZ', 0),
(7, 'aaa@aaaaaaa', '$2y$10$O7YESfQDJ/hCKKFJCRq6t.D2raDdrBaXw35BSHm5/AhBKOKU8AQ8K', 'GuerrierZ', 0),
(8, 'abbbb@a', '$2y$10$b.f0Nj1Oh7Ts4BFXAN2Xc.bNTDOyPGHf/6AbmvkIb19j482I73m02', 'GuerrierZ', 0),
(9, 'aaa@a', '$2y$10$xK9p.CRFtPPQsZH..iWT7.GQlxlqFDYRgAQqbRo.R3YK1vx3T7Aj2', 'GuerrierZ', 0),
(10, 'aaaa@a', '$2y$10$j4Kh31yuhDXehsmbjpUmmO0Gu0gm7MAkTa2szePjxVpVzAj3CaGxO', 'GuerrierZ', 0),
(11, 'aaaa@aaaaaa', '$2y$10$3tst8leD8emvvAJArHMMx.Mf4ylnMJvZNIhZ5IL4fVTWkkaslgola', 'GuerrierZ', 0),
(12, 'aaaaaaa@aaa', '$2y$10$pSD3WgUqht2KAaeuJ5c.4uH.7Bof1VsZ6AklvyIDKiUFVg9TakdW6', 'GuerrierZ', 0),
(13, 'hamadizebi@aa', '$2y$10$zKHdod9pluIOksg.FIsTzuQakc.QuDfS3NOeciGxdXFzmJpELOyU2', 'hamadizebi', 0),
(14, 'ttydtydtdd@aa', '$2y$10$0Emgk52QWtCETBzGHyXFBONCSfw7m939MEKH9dAHBcPOa/IX6Tmlm', 'ttydtydtdd', 0),
(15, 'admin@localhost.fr', '$2y$10$gAddVUMfR1mid1oEH/aaAOgu0WwpGHAijoGwF.kGEE1Ut8YTtE/ae', 'admin', 1),
(16, 'aaaaaaaaaa@aaa', '$2y$10$OSuIul2nI4mnz3ng1dlsh.dKHxMlLOv4o3nXDfY0uRaJwo9/zX7n6', 'aaaaaaaaaa', 0),
(17, 'bbbbbbbbbb@A', '$2y$10$XJn5Bp2/X6hbDn313E34u.EKQVILBBdsSueEwZxQDNVzM7dRFhLHO', 'bbbbbbbbbb', 0),
(18, 'aaccccccc@zzz', '$2y$10$1utx5T4DWxj1qSLUC2hh/OELcvChH/8p/gNC9ecdDuKHABdSzXs1i', 'aaccccccc', 0),
(19, 'lestogo@z', '$2y$10$PXZhVUEfVLB8eqVbqJMUYuN4of4mGAhbXhLclht7zUXrwDhICM5AS', 'lestogo', 0),
(20, 'hamadi@a', '$2y$10$Hjd6EDiK9oN1GMeHYy9/pOEDdkOgBkDVINXrPoYsZbMEQBybcHexu', 'hamadi', 0);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `article`
--
ALTER TABLE `article`
  ADD CONSTRAINT `article_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Contraintes pour la table `article_categorie`
--
ALTER TABLE `article_categorie`
  ADD CONSTRAINT `article_categorie_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categorie` (`categorie_id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `article_categorie_ibfk_2` FOREIGN KEY (`article_id`) REFERENCES `article` (`article_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `commentaire`
--
ALTER TABLE `commentaire`
  ADD CONSTRAINT `commentaire_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `article` (`article_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
