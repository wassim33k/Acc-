-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : 9 janvier 2026
-- Version du serveur : 5.7.40
-- Version de PHP : 8.0.26
-- 
-- ENGLISH VERSION - Tables renommées en anglais

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ap_armee`
--

-- --------------------------------------------------------

--
-- Structure de la table `match` (anciennement rencontre)
--

DROP TABLE IF EXISTS `match`;
CREATE TABLE IF NOT EXISTS `match` (
  `idMatch` int(11) NOT NULL AUTO_INCREMENT,
  `idTeam1` int(11) DEFAULT NULL,
  `idTeam2` int(11) DEFAULT NULL,
  `pointsTeam1` int(11) DEFAULT NULL,
  `pointsTeam2` int(11) DEFAULT NULL,
  `idRound` int(11) DEFAULT NULL,
  PRIMARY KEY (`idMatch`),
  KEY `idTeam1` (`idTeam1`),
  KEY `idTeam2` (`idTeam2`),
  KEY `idRound` (`idRound`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `match`
--

INSERT INTO `match` (`idMatch`, `idTeam1`, `idTeam2`, `pointsTeam1`, `pointsTeam2`, `idRound`) VALUES
(1, 1, 2, 3, 2, 1),
(2, 3, 4, 1, 1, 1),
(3, 1, 3, 2, 2, 2),
(4, 2, 4, 3, 1, 2),
(5, 5, 6, 2, 1, 5),
(6, 7, 8, 2, 2, 6),
(7, 9, 10, 3, 2, 7);

-- --------------------------------------------------------

--
-- Structure de la table `round`
--

DROP TABLE IF EXISTS `round`;
CREATE TABLE IF NOT EXISTS `round` (
  `idRound` int(11) NOT NULL AUTO_INCREMENT,
  `nameRound` varchar(50) DEFAULT NULL,
  `idTournament` int(3) DEFAULT NULL,
  PRIMARY KEY (`idRound`),
  KEY `idTournament` (`idTournament`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `round`
--

INSERT INTO `round` (`idRound`, `nameRound`, `idTournament`) VALUES
(1, 'Round 1', 1),
(2, 'Quarter Finals', 1),
(3, 'Semi Finals', 1),
(4, 'Final', 1),
(5, 'Round 1', 3),
(6, 'Round 2', 3),
(7, 'Round 1', 4);

-- --------------------------------------------------------

--
-- Structure de la table `team`
--

DROP TABLE IF EXISTS `team`;
CREATE TABLE IF NOT EXISTS `team` (
  `idTeam` int(11) NOT NULL AUTO_INCREMENT,
  `nameTeam` varchar(50) DEFAULT NULL,
  `points` int(11) DEFAULT NULL,
  `image` blob,
  `idTournament` int(11) DEFAULT NULL,
  PRIMARY KEY (`idTeam`),
  KEY `idTournament` (`idTournament`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `team`
--

INSERT INTO `team` (`idTeam`, `nameTeam`, `points`, `image`, `idTournament`) VALUES
(1, 'Team Zaid le boss', 10, NULL, 1),
(2, 'Team B', 12, NULL, 1),
(3, 'Team C', 8, NULL, 1),
(4, 'Team D', 9, NULL, 1),
(5, 'LoL Masters', 15, NULL, 2),
(6, 'LoL Legends', 14, NULL, 2),
(7, 'Fortnite Warriors', 18, NULL, 3),
(8, 'Fortnite Champions', 17, NULL, 3),
(9, 'Team E', 10, NULL, 4),
(10, 'Team F', 11, NULL, 4);

-- --------------------------------------------------------

--
-- Structure de la table `tournament` (anciennement tournoi)
--

DROP TABLE IF EXISTS `tournament`;
CREATE TABLE IF NOT EXISTS `tournament` (
  `idTournament` int(11) NOT NULL AUTO_INCREMENT,
  `tournamentName` varchar(50) DEFAULT NULL,
  `game` varchar(25) DEFAULT NULL,
  `status` enum('In Progress','Cancelled','Completed','Pending') NOT NULL DEFAULT 'In Progress',
  `idUser` int(11) DEFAULT NULL,
  PRIMARY KEY (`idTournament`),
  KEY `idUser` (`idUser`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `tournament`
--

INSERT INTO `tournament` (`idTournament`, `tournamentName`, `game`, `status`, `idUser`) VALUES
(1, 'Rocket League Championship', 'Rocket League', 'In Progress', 1),
(2, 'League of Legends Masters', 'League Of Legends', 'Cancelled', 2),
(3, 'Fortnite Battle Royale Tournament', 'Fortnite', 'Completed', 3),
(4, 'Epic Rocket League Cup', 'Rocket League', 'Pending', 4);

-- --------------------------------------------------------

--
-- Structure de la table `user` (anciennement utilisateur)
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `idUser` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(50) DEFAULT NULL,
  `username` varchar(25) DEFAULT NULL,
  `password` varchar(60) NOT NULL,
  PRIMARY KEY (`idUser`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`idUser`, `email`, `username`, `password`) VALUES
(1, 'Zaid@gmail.com', 'Zaid', 'zaidZAID_3'),
(2, 'Yann@gmail.com', 'Yann', 'yannYANN_3'),
(3, 'Esteban@gmail.com', 'Esteban', 'estebanESTEBAN_3'),
(4, 'Zakaria@example.com', 'Zakaria', 'zakariaZAKARIA');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `match`
--
ALTER TABLE `match`
  ADD CONSTRAINT `match_ibfk_1` FOREIGN KEY (`idTeam1`) REFERENCES `team` (`idTeam`),
  ADD CONSTRAINT `match_ibfk_2` FOREIGN KEY (`idTeam2`) REFERENCES `team` (`idTeam`),
  ADD CONSTRAINT `match_ibfk_3` FOREIGN KEY (`idRound`) REFERENCES `round` (`idRound`);

--
-- Contraintes pour la table `round`
--
ALTER TABLE `round`
  ADD CONSTRAINT `round_ibfk_1` FOREIGN KEY (`idTournament`) REFERENCES `tournament` (`idTournament`);

--
-- Contraintes pour la table `team`
--
ALTER TABLE `team`
  ADD CONSTRAINT `team_ibfk_1` FOREIGN KEY (`idTournament`) REFERENCES `tournament` (`idTournament`);

--
-- Contraintes pour la table `tournament`
--
ALTER TABLE `tournament`
  ADD CONSTRAINT `tournament_ibfk_1` FOREIGN KEY (`idUser`) REFERENCES `user` (`idUser`);
COMMIT;

ALTER TABLE tournament ADD image BLOB;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
