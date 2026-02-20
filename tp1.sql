-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : ven. 20 fév. 2026 à 18:18
-- Version du serveur : 8.4.3
-- Version de PHP : 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `tp1`
--
CREATE DATABASE IF NOT EXISTS `tp1` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `tp1`;

-- --------------------------------------------------------

--
-- Structure de la table `casernes`
--

CREATE TABLE `casernes` (
  `IdCaserne` int NOT NULL,
  `Nom` varchar(100) NOT NULL,
  `Adresse` varchar(100) NOT NULL,
  `Ville` varchar(100) NOT NULL,
  `Province` varchar(100) NOT NULL,
  `CodePostal` varchar(100) NOT NULL,
  `Telephone` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `casernes`
--

INSERT INTO `casernes` (`IdCaserne`, `Nom`, `Adresse`, `Ville`, `Province`, `CodePostal`, `Telephone`) VALUES
(6, 'Mathis Dubé-Tremblay', '481', 'Saint Antonin', 'Alberta', 'G0L 2J0', '5814661464');

-- --------------------------------------------------------

--
-- Structure de la table `interventions`
--

CREATE TABLE `interventions` (
  `IdIntervention` int NOT NULL,
  `Adresse` varchar(100) NOT NULL,
  `DateTime` datetime NOT NULL,
  `IdTypeIntervention` int NOT NULL,
  `IdCaserne` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `typeintervention`
--

CREATE TABLE `typeintervention` (
  `IdTypeIntervention` int NOT NULL,
  `Description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `typeintervention`
--

INSERT INTO `typeintervention` (`IdTypeIntervention`, `Description`) VALUES
(1, 'Incendie de forêt'),
(2, 'Feu de forêt'),
(3, 'Accident de circulation'),
(4, 'Inondation');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `casernes`
--
ALTER TABLE `casernes`
  ADD PRIMARY KEY (`IdCaserne`);

--
-- Index pour la table `interventions`
--
ALTER TABLE `interventions`
  ADD PRIMARY KEY (`IdIntervention`),
  ADD KEY `FK_Intervention_TypeIntervention` (`IdTypeIntervention`),
  ADD KEY `FK_Interventions_Caserne` (`IdCaserne`);

--
-- Index pour la table `typeintervention`
--
ALTER TABLE `typeintervention`
  ADD PRIMARY KEY (`IdTypeIntervention`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `casernes`
--
ALTER TABLE `casernes`
  MODIFY `IdCaserne` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `interventions`
--
ALTER TABLE `interventions`
  MODIFY `IdIntervention` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `typeintervention`
--
ALTER TABLE `typeintervention`
  MODIFY `IdTypeIntervention` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `interventions`
--
ALTER TABLE `interventions`
  ADD CONSTRAINT `FK_Intervention_TypeIntervention` FOREIGN KEY (`IdTypeIntervention`) REFERENCES `typeintervention` (`IdTypeIntervention`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `FK_Interventions_Caserne` FOREIGN KEY (`IdCaserne`) REFERENCES `casernes` (`IdCaserne`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
