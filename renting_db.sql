-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : sam. 07 fév. 2026 à 18:26
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `renting_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `landlords`
--

CREATE TABLE `landlords` (
  `id` int(11) NOT NULL,
  `nameLandlord` varchar(50) NOT NULL,
  `firstnameLandlord` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL,
  `update_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `landlords`
--

INSERT INTO `landlords` (`id`, `nameLandlord`, `firstnameLandlord`, `telephone`, `password`, `created_at`, `update_at`) VALUES
(2, 'ZINSOU', 'Antoine', '', '*3FBEFEC33FD8E842761B011670846D73057E67BE', '2026-02-07 03:09:33', '2026-02-07 03:09:33'),
(3, 'dev', 'Dev', '000', '$2y$10$MsgkH.BIdJ/Z7Axpc3aTPOM2MyserkjoI0Tz7.T2l7dqhxLzO6EdK', '2026-02-07 11:49:13', '2026-02-07 11:49:13');

-- --------------------------------------------------------

--
-- Structure de la table `rents`
--

CREATE TABLE `rents` (
  `id` int(11) NOT NULL,
  `label` varchar(200) NOT NULL,
  `isPayed` tinyint(1) NOT NULL,
  `payDate` date NOT NULL,
  `room_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rents`
--

INSERT INTO `rents` (`id`, `label`, `isPayed`, `payDate`, `room_id`, `created_at`, `updated_at`) VALUES
(1, 'Loyer du February 2026', 1, '2026-02-07', 1, '2026-02-07 13:07:23', '2026-02-07 13:07:23'),
(2, 'Loyer du Janvier 2026', 1, '2026-02-07', 1, '2026-02-07 13:24:30', '2026-02-07 13:24:30'),
(3, 'Loyer du February 2026', 0, '2026-02-07', 1, '2026-02-07 13:34:03', '2026-02-07 13:34:03'),
(4, 'Loyer du February 2026', 1, '2026-02-07', 2, '2026-02-07 14:08:03', '2026-02-07 14:08:03');

-- --------------------------------------------------------

--
-- Structure de la table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `roomType` enum('Ordinary','Sanitary','Semi-sanitary') NOT NULL,
  `rentAmount` float NOT NULL,
  `piecesNumber` int(11) NOT NULL,
  `tenant_id` int(11) DEFAULT NULL,
  `isRented` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rooms`
--

INSERT INTO `rooms` (`id`, `roomType`, `rentAmount`, `piecesNumber`, `tenant_id`, `isRented`, `created_at`, `updated_at`) VALUES
(1, 'Semi-sanitary', 30000, 2, NULL, 0, '2026-02-07 11:40:27', '2026-02-07 11:40:27'),
(2, 'Sanitary', 60000, 3, 1, 1, '2026-02-07 13:32:27', '2026-02-07 13:32:27');

-- --------------------------------------------------------

--
-- Structure de la table `tenants`
--

CREATE TABLE `tenants` (
  `id` int(11) NOT NULL,
  `nameTenant` varchar(50) NOT NULL,
  `firstnameTenant` varchar(100) NOT NULL,
  `sexTenant` enum('Masculin','Féminin') NOT NULL DEFAULT 'Masculin',
  `isMarried` tinyint(1) NOT NULL,
  `hasChildren` tinyint(1) NOT NULL,
  `numberOfChildren` int(11) NOT NULL,
  `occupationTenant` varchar(255) NOT NULL,
  `numberTenant` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tenants`
--

INSERT INTO `tenants` (`id`, `nameTenant`, `firstnameTenant`, `sexTenant`, `isMarried`, `hasChildren`, `numberOfChildren`, `occupationTenant`, `numberTenant`, `created_at`, `updated_at`) VALUES
(1, 'Doe', 'John', 'Masculin', 1, 1, 3, 'Dev', '1234567890', '2026-02-07 12:40:55', '2026-02-07 12:40:55'),
(3, 'TestNom', 'TestPrenom', 'Masculin', 1, 1, 2, 'TestDev', '01234567', '2026-02-07 12:43:03', '2026-02-07 12:43:03'),
(4, 'TestStandard', 'John', 'Masculin', 1, 0, 0, 'Tester', '99999999', '2026-02-07 12:49:14', '2026-02-07 12:49:14');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `landlords`
--
ALTER TABLE `landlords`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rents`
--
ALTER TABLE `rents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `landlords`
--
ALTER TABLE `landlords`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `rents`
--
ALTER TABLE `rents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
