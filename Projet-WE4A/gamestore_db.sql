-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 08 mai 2026 à 13:20
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12
CREATE DATABASE IF NOT EXISTS `gamestore_db`;
USE `gamestore_db`;


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gamestore_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `id_avis` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `id_jeu` int(11) NOT NULL,
  `com` text NOT NULL,
  `note` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`id_avis`, `id_utilisateur`, `id_jeu`, `com`, `note`) VALUES
(6, 3, 5, 'dwa', 3),
(8, 2, 5, 'bugs', 2),
(9, 2, 8, 'Amazing', 5);

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id_cat` int(11) NOT NULL,
  `libelle` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id_cat`, `libelle`) VALUES
(1, 'RPG'),
(2, 'OpenWorld'),
(3, 'Action'),
(4, 'Aventure'),
(5, 'FPS');

-- --------------------------------------------------------

--
-- Structure de la table `categories_jeux`
--

CREATE TABLE `categories_jeux` (
  `id_categorie` int(11) NOT NULL,
  `id_jeu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories_jeux`
--

INSERT INTO `categories_jeux` (`id_categorie`, `id_jeu`) VALUES
(1, 5),
(2, 5),
(1, 8),
(3, 8),
(2, 9),
(4, 9),
(1, 8),
(3, 8),
(2, 9),
(4, 9),
(1, 6),
(3, 10),
(5, 10);

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id_com` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `date_com` datetime DEFAULT current_timestamp(),
  `id_user` int(11) NOT NULL,
  `id_jeu` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id_com`, `qty`, `date_com`, `id_user`, `id_jeu`) VALUES
(1, 1, '2026-05-07 18:18:19', 2, 9),
(2, 2, '2026-05-07 18:18:19', 2, 8);

-- --------------------------------------------------------

--
-- Structure de la table `dispos_platforme`
--

CREATE TABLE `dispos_platforme` (
  `id_plateforme` int(11) NOT NULL,
  `id_jeux` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `dispos_platforme`
--

INSERT INTO `dispos_platforme` (`id_plateforme`, `id_jeux`) VALUES
(1, 5),
(3, 8),
(5, 9),
(3, 5),
(1, 6),
(4, 10);

-- --------------------------------------------------------

--
-- Structure de la table `jeux`
--

CREATE TABLE `jeux` (
  `id_jeu` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `note` float NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `ancien_prix` decimal(10,2) DEFAULT NULL,
  `nouveau` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `jeux`
--

INSERT INTO `jeux` (`id_jeu`, `titre`, `description`, `prix`, `stock`, `note`, `image_url`, `ancien_prix`, `nouveau`) VALUES
(5, 'Cyberpunk 2077', 'Cyberpunk 2077 est un jeu vidéo en monde ouvert de genre action-RPG en vue à la première personne, développé par CD Projekt RED et édité par CD Projekt, inspiré du jeu de rôle sur table Cyberpunk 2020 conçu par Mike Pondsmith. Le jeu présente un monde futuriste dystopique de type cyberpunk.', 49.00, 3, 2.5, 'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/a757b56d2078be8b09a04e2ad531f1fefafaa129/capsule_616x353.jpg?t=1769690377', NULL, 0),
(6, 'Elden Ring', 'Elden Ring est un jeu vidéo d\'action-RPG développé par FromSoftware et édité par Bandai Namco Entertainment, issu de la collaboration entre le créateur de jeux vidéo Hidetaka Miyazaki et l\'écrivain George R. R. Martin.', 39.99, 11, 0, 'https://image.api.playstation.com/vulcan/img/rnd/202111/0506/hcFeWRVGHYK72uOw6Mn6f4Ms.jpg', 59.99, 0),
(8, 'Final Fantasy XVI', 'Final Fantasy XVI est un action-RPG développé par Square Enix, exclusivité PlayStation 5.', 44.99, 8, 5, 'images/final_fantasy_xvi.webp', NULL, 0),
(9, 'Zelda: Tears of the Kingdom', 'La suite de Breath of the Wild, exclusivité Nintendo Switch développée par Nintendo.', 54.99, 9, 0, 'images/zelda_totk.webp', NULL, 1),
(10, 'Halo Infinite', 'Halo Infinite est un FPS développé par 343 Industries, exclusivité Xbox Series X|S.', 25.99, 10, 0, 'images/halo_infinite.webp', 34.99, 0);

-- --------------------------------------------------------

--
-- Structure de la table `plateforme`
--

CREATE TABLE `plateforme` (
  `id_plateforme` int(11) NOT NULL,
  `nom_plateforme` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `plateforme`
--

INSERT INTO `plateforme` (`id_plateforme`, `nom_plateforme`) VALUES
(1, 'PC'),
(2, 'PS4'),
(3, 'PS5'),
(4, 'Xbox Series X'),
(5, 'Nintendo Switch');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id_user` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('client','admin') DEFAULT 'client'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_user`, `nom`, `email`, `password`, `role`) VALUES
(1, 'Admin', 'admin@gamestore.fr', '$2y$10$Kta.M0fLBLdwCyZ/vP0GturZUr6Wwmex1xR7J66Wb.gI4pZNwVD3.', 'admin'),
(2, 'Jean', 'Jean@gmail.com', '$2y$10$D4DawQoyT/BelWIc/LhNeeD2BKhx/UlsU4hLxngRrRh38ZCqTfq9q', 'client'),
(3, 'henri dupont', 'henri@utbm.fr', '$2y$10$QJHM3epHJO8FiH4a2PHPNuuw2qeWe1FDULQZwMRtQtFUKgimxCLz.', 'client'),
(4, 'Antoine Jardin', 'ant@gmail.com', '$2y$10$Da8ZfFJqwF8lYSgUdxY9L.XPlBmZwwcUtvCxUo8rauu/vTc97KRvy', 'client');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id_avis`),
  ADD KEY `id_jeu` (`id_jeu`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_cat`);

--
-- Index pour la table `categories_jeux`
--
ALTER TABLE `categories_jeux`
  ADD KEY `id_categorie` (`id_categorie`),
  ADD KEY `id_jeu` (`id_jeu`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id_com`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_jeu` (`id_jeu`);

--
-- Index pour la table `dispos_platforme`
--
ALTER TABLE `dispos_platforme`
  ADD KEY `id_jeux` (`id_jeux`),
  ADD KEY `id_plateforme` (`id_plateforme`);

--
-- Index pour la table `jeux`
--
ALTER TABLE `jeux`
  ADD PRIMARY KEY (`id_jeu`);
ALTER TABLE `jeux` ADD FULLTEXT KEY `titre` (`titre`);

--
-- Index pour la table `plateforme`
--
ALTER TABLE `plateforme`
  ADD PRIMARY KEY (`id_plateforme`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `email_2` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `id_avis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id_cat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id_com` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `jeux`
--
ALTER TABLE `jeux`
  MODIFY `id_jeu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `plateforme`
--
ALTER TABLE `plateforme`
  MODIFY `id_plateforme` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `avis`
--
ALTER TABLE `avis`
  ADD CONSTRAINT `avis_ibfk_1` FOREIGN KEY (`id_jeu`) REFERENCES `jeux` (`id_jeu`),
  ADD CONSTRAINT `avis_ibfk_2` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_user`);

--
-- Contraintes pour la table `categories_jeux`
--
ALTER TABLE `categories_jeux`
  ADD CONSTRAINT `categories_jeux_ibfk_1` FOREIGN KEY (`id_categorie`) REFERENCES `categories` (`id_cat`),
  ADD CONSTRAINT `categories_jeux_ibfk_2` FOREIGN KEY (`id_jeu`) REFERENCES `jeux` (`id_jeu`);

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `utilisateurs` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `commandes_ibfk_2` FOREIGN KEY (`id_jeu`) REFERENCES `jeux` (`id_jeu`);

--
-- Contraintes pour la table `dispos_platforme`
--
ALTER TABLE `dispos_platforme`
  ADD CONSTRAINT `dispos_platforme_ibfk_1` FOREIGN KEY (`id_jeux`) REFERENCES `jeux` (`id_jeu`),
  ADD CONSTRAINT `dispos_platforme_ibfk_2` FOREIGN KEY (`id_plateforme`) REFERENCES `plateforme` (`id_plateforme`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
