-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : dim. 16 nov. 2025 à 23:59
-- Version du serveur : 5.7.24
-- Version de PHP : 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `librairie`
--

-- --------------------------------------------------------

--
-- Structure de la table `lecteurs`
--

CREATE TABLE `lecteurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` int(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `lecteurs`
--

INSERT INTO `lecteurs` (`id`, `nom`, `prenom`, `email`, `telephone`) VALUES
(1, 'Fatima', 'Ali', 'fatimali@yahoo.fr', 969711013),
(2, 'Omar', 'Mohamed', 'omarhamed@gmail.com', 2050403),
(3, 'Jack', 'Alfred', 'jalfred@gmail.com', 33104220),
(4, 'Tom', 'Ford', 'fordtom@gmail.com', 22705510);

-- --------------------------------------------------------

--
-- Structure de la table `liste_lecteur`
--

CREATE TABLE `liste_lecteur` (
  `id_livre` int(11) NOT NULL,
  `id_lecteur` int(11) NOT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `liste_lecteur`
--

INSERT INTO `liste_lecteur` (`id_livre`, `id_lecteur`, `date_emprunt`, `date_retour`) VALUES
(1, 1, '2025-11-05', '2025-12-05'),
(15, 4, '2025-11-02', '2025-12-02');

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

CREATE TABLE `livres` (
  `id` int(11) NOT NULL,
  `titre` varchar(50) NOT NULL,
  `auteur` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `maison_edition` varchar(100) NOT NULL,
  `nombre_exemplaire` int(11) NOT NULL,
  `image` varchar(90) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `maison_edition`, `nombre_exemplaire`, `image`) VALUES
(1, 'l\'enfant noir', 'Camara Laye', 'Roman autobiographique où l\'auteur raconte son enfance en Guinée, de ses 7 à 14 ans, entre les traditions de son village et l\'école française.', 'Hatier', 15, 'asset/l_enfant_noir.jpeg'),
(3, 'Sous l\'orage', 'Seydou Badian', 'Roman explorant les tensions entre tradition et modernité.', 'Presence Africaine', 9, 'asset/sous_l_orage.jpg'),
(4, 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un pilote rencontre un petit prince venu d\'une autre planète.', 'Gallimard', 5, 'asset/le_petit_prince.jpg'),
(5, 'L\'Étranger', 'Albert Camus', 'Un homme indifférent face aux normes sociales commet un meurtre.', 'Gallimard', 2, 'asset/l_etranger.jpg'),
(6, 'Le Jardin des pleurs', 'Khaled Hosseini', 'L\'histoire émouvante de deux amis en Afghanistan.', 'Actes Sud', 6, 'asset/jardin_des_pleurs.jpg'),
(7, 'Le Magicien d\'Oz', 'L. Frank Baum', 'Une jeune fille est transportée dans un monde magique.', 'Harcourt, Brace & Company', 3, 'asset/le_magicien_d_oz.jpg'),
(8, 'Les Misérables', 'Victor Hugo', 'Un roman épique sur la justice, la rédemption et l\'amour en France.', 'A. Lacroix, Verboeckhoven & Cie', 4, 'asset/les_miserables.jpg'),
(9, 'Vingt Mille Lieues sous les mers', 'Jules Verne', 'Les aventures sous-marines du capitaine Nemo.', 'Pierre-Jules Hetzel', 5, 'asset/vingt_lieues_sous_la_mere.jpg'),
(13, 'Harry Potter à l\'école des sorciers', 'J.K. Rowling', 'Un jeune garçon découvre qu\'il est un sorcier et fréquente une école de magie.', 'Bloomsbury', 4, 'asset/harry_potter.jpg'),
(14, '1984', 'George Orwell', 'Un roman dystopique sur un régime', 'Secker & Warburg', 3, 'asset/1984.jpg'),
(15, 'maimouna', 'Abdoulay', 'Roman racontant la vie d&#039;une petite africaine', 'presence africaine', 15, 'uploads/6918e1f164e80_Livre.png'),
(16, 'le marchand du sable', 'Lars kepler', 'conte pour enfant racontant des histoires merveilleuses', 'inconnue', 2, 'uploads/691a181c48364_bibliothequeImage.jpg'),
(17, 'L&#039;arc-enciel du sahel', 'Moubarak Abdoul razak', 'recueil de poésie pzignant le beau la douleur et la résiliance', 'Edilivre', 20, 'uploads/691a295bd61f9_l_arc_en_ciel_du_sahel.jpg');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifiant unique lecteur` (`id`);

--
-- Index pour la table `liste_lecteur`
--
ALTER TABLE `liste_lecteur`
  ADD KEY `id_lecteur` (`id_lecteur`),
  ADD KEY `id_livre` (`id_livre`);

--
-- Index pour la table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `liste_lecteur`
--
ALTER TABLE `liste_lecteur`
  ADD CONSTRAINT `liste_lecteur_ibfk_1` FOREIGN KEY (`id_lecteur`) REFERENCES `lecteurs` (`id`),
  ADD CONSTRAINT `liste_lecteur_ibfk_2` FOREIGN KEY (`id_lecteur`) REFERENCES `livres` (`id`),
  ADD CONSTRAINT `liste_lecteur_ibfk_3` FOREIGN KEY (`id_livre`) REFERENCES `livres` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
