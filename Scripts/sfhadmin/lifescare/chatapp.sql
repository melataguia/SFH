-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  Dim 17 oct. 2021 à 15:34
-- Version du serveur :  10.1.36-MariaDB
-- Version de PHP :  7.2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `chatapp`
--

-- --------------------------------------------------------

--
-- Structure de la table `chatbot_hints`
--

CREATE TABLE `chatbot_hints` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `reply` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `chatbot_hints`
--

INSERT INTO `chatbot_hints` (`id`, `question`, `reply`) VALUES
(1, 'Bonjour|Bonsoir|Salut', 'Salut, que puis-je faire pour vous');

-- --------------------------------------------------------

--
-- Structure de la table `correspondancemedicament`
--

CREATE TABLE `correspondancemedicament` (
  `id_correspondance` int(11) NOT NULL,
  `paracetamol` varchar(255) NOT NULL,
  `doliprane` varchar(255) NOT NULL,
  `malacur` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `correspondancemedicament`
--

INSERT INTO `correspondancemedicament` (`id_correspondance`, `paracetamol`, `doliprane`, `malacur`) VALUES
(1, 'Pharmacie la fleche', 'Pharmacie la perseverance', 'Votre secouriste'),
(2, 'Votre secouriste', 'Pharmacie la fleche', 'Pharmacie la perseverance'),
(3, 'Pharmacie la perseverance', 'Votre secouriste', 'Pharmacie la fleche');

-- --------------------------------------------------------

--
-- Structure de la table `medecin`
--

CREATE TABLE `medecin` (
  `id_medecin` int(11) NOT NULL,
  `nom_medecin` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `specialite` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `ville` varchar(255) NOT NULL,
  `quartier` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `message`
--

CREATE TABLE `message` (
  `Id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `added_on` date NOT NULL,
  `type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL,
  `incoming_msg_id` int(255) NOT NULL,
  `outgoing_msg_id` int(255) NOT NULL,
  `msg` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`msg_id`, `incoming_msg_id`, `outgoing_msg_id`, `msg`) VALUES
(1, 1231918213, 339040834, 'Bomjour'),
(2, 1504829709, 591277480, 'Bonjour'),
(3, 1504829709, 591277480, 'Bonjour Monsieur'),
(4, 591277480, 1504829709, 'Bonjour'),
(5, 591277480, 1504829709, 'Que puis-je faire pour vous ?'),
(6, 1504829709, 591277480, 'J\'ai tres froid et mal a la tete'),
(7, 591277480, 1504829709, 'J\'aurais besoin de vous voir en presentiel pour vous consulter'),
(8, 1504829709, 591277480, 'Comment puis-je vous rencontrer ?');

-- --------------------------------------------------------

--
-- Structure de la table `pharmacie`
--

CREATE TABLE `pharmacie` (
  `id_pharmacie` int(11) NOT NULL,
  `nompharmacie` varchar(255) NOT NULL,
  `adressepharmacie` varchar(255) NOT NULL,
  `telpharmacie` varchar(255) NOT NULL,
  `nomquartierp` varchar(255) NOT NULL,
  `horaire` varchar(255) NOT NULL,
  `latitude` double NOT NULL,
  `longitude` double NOT NULL,
  `carte` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `pharmacie`
--

INSERT INTO `pharmacie` (`id_pharmacie`, `nompharmacie`, `adressepharmacie`, `telpharmacie`, `nomquartierp`, `horaire`, `latitude`, `longitude`, `carte`) VALUES
(1, 'HJFDTF', 'HJGCFGCH', '764532', 'awae', '75', 12423453456, 34546565, 'jbvsdfhvbdjvks'),
(2, 'Pharmacie la perseverance', 'lapeerseverance@gmail.com', '678564321', 'awae', '8h-20h', 3.829858, 11.552458, '<iframe src=\"https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d7961.87559890129!2d11.552674424147208!3d3.8234980888743997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d3.8173027999999998!2d11.5589111!4m5!1s0x108bc53485e339fb%3A0x705cd4327448c9e7!2spharmacie%20la%20perseverance%20awae-escalier!3m2!1d3.8295746!2d11.552594899999999!5e0!3m2!1sfr!2scm!4v1633390828297!5m2!1sfr!2scm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\"></iframe>'),
(3, 'Votre secouriste', 'secouriste@gmail.com', '678906543', 'awae', '8h-18h', 3.824947, 11.556961, '<iframe src=\"https://www.google.com/maps/d/embed?mid=15meRhGzOGp7Gt2BtOpSUff17zawiX05q\" width=\"100%\" height=\"100%\"></iframe>'),
(4, 'Pharmacie la fleche', 'lafleche@gmail.com', '6895432', 'awae', '8h-19h', 3.823058, 11.558807, '<iframe src=\"https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d31846.802660126214!2d11.5364138175032!3d3.842288371118291!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d3.8173027999999998!2d11.5589111!4m5!1s0x108bc5a00a197581%3A0x553dedfc2d5dda7a!2spharmacie%20la%20fleche%20awae-escalier!3m2!1d3.8672742999999996!2d11.549215499999999!5e0!3m2!1sfr!2scm!4v1633390918608!5m2!1sfr!2scm\" width=\"100%\" height=\"100%\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\"></iframe>');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `unique_id` int(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`user_id`, `unique_id`, `fname`, `lname`, `email`, `password`, `img`, `status`) VALUES
(14, 558456308, 'dipita', 'dipita', 'dipita@gmail.com', '25f9e794323b453885f5181f1b624d0b', '1633441132500_F_37615215_4weScp8FtIzNixezpINOWurGpaWb7Mn2.jpg', 'Offline now'),
(15, 532760186, 'daniel', 'daniel', 'daniel@gmail.com', '25f9e794323b453885f5181f1b624d0b', '163344122417817709021579252566-512.png', 'Active now'),
(16, 1504829709, 'Steve', 'Lesage', 'lesage@gmail.com', '25f9e794323b453885f5181f1b624d0b', '1634178654+237 97164432 20210603_072123.jpg', 'Active now'),
(17, 591277480, 'Didier', 'Karl', 'didier@gmail.com', '25f9e794323b453885f5181f1b624d0b', '1634178815+237 97164432 20201028_132705.jpg', 'Active now');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `pseudonyme` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `pseudonyme`, `email`, `password`, `statut`) VALUES
(11, 'daniel', 'daniel@gmail.com', '$2y$10$TfAq9.jPZfGL/m6Z2H67bO/eak39vBE/s9a.cpBtEU0rYyI0EqMf2', ''),
(12, 'dipita', 'dipita@gmail.com', '$2y$10$AICJkbJOpH1zo.skMAjeD.9xVwDBJW0Ii6wBXN/6wVLzoKTbL7ECq', 'medecin');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `chatbot_hints`
--
ALTER TABLE `chatbot_hints`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `correspondancemedicament`
--
ALTER TABLE `correspondancemedicament`
  ADD PRIMARY KEY (`id_correspondance`);

--
-- Index pour la table `medecin`
--
ALTER TABLE `medecin`
  ADD PRIMARY KEY (`id_medecin`);

--
-- Index pour la table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`Id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`);

--
-- Index pour la table `pharmacie`
--
ALTER TABLE `pharmacie`
  ADD PRIMARY KEY (`id_pharmacie`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `chatbot_hints`
--
ALTER TABLE `chatbot_hints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `correspondancemedicament`
--
ALTER TABLE `correspondancemedicament`
  MODIFY `id_correspondance` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `medecin`
--
ALTER TABLE `medecin`
  MODIFY `id_medecin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `message`
--
ALTER TABLE `message`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `pharmacie`
--
ALTER TABLE `pharmacie`
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
