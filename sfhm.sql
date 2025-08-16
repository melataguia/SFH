-- phpMyAdmin SQL Dump
-- version 4.8.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  mer. 01 juin 2022 à 18:43
-- Version du serveur :  10.1.32-MariaDB
-- Version de PHP :  7.2.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `sfhm`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

CREATE TABLE `administrateur` (
  `iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `chatbot`
--

CREATE TABLE `chatbot` (
  `id` int(11) NOT NULL,
  `queries` varchar(3000) NOT NULL,
  `replies` varchar(3000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `chatbot`
--

INSERT INTO `chatbot` (`id`, `queries`, `replies`) VALUES
(1, 'hi|hello|hey|hy', 'Hello there!'),
(2, 'what is your name|what is your name?', 'My name is Charbot what\'s is your problem?'),
(3, 'where are you?', 'I\'m from Melbi.'),
(4, 'bye|by|good bye', 'Ok bye. See you soon!'),
(5, 'Suis épuise|j\'ai faim', 'Allez manger, prenez un reconfortant et revenez!!'),
(6, 'comment vas-tu ?', 'bien et vous comment puis-je vous aider?'),
(7, 'Bonjour', 'Bonjour ! comment puis-je vous aider?'),
(8, 'comment vas-tu ?', 'bien et vous'),
(9, 'modes de paiement?', 'Oui! Vous pouvez payer grace a Orange-Money, Mtn-Mobile money ou paypal'),
(10, 'Oui j\'ai un autre soucis', 'Lequel?'),
(11, 'je pourrais avoir des informations sur les modes de paiement?', 'Oui! Vous pouvez payer grace a Orange-Money, Mtn-Mobile money ou paypal'),
(12, 'Merci ', 'Merci! Avez-vous un autre soucis?'),
(13, 'je suis malade', 'depuis quand?'),
(14, 'Merci a vous', 'Bonne consultation'),
(15, 'comment me soigner', 'Veuillez remplir votre dossier mÃ©dicale'),
(16, 'mes consultations seront disponibles quand?', 'une fois votre dossier medical soumis. Merci'),
(17, 'morning', 'morning'),
(18, 'comment puis-je me consulter?', 'Vous pouvez remplir un dossier medical,me poser votre probleme ou acceder a la discussion avec un medecin '),
(19, 'nous sommes dans quel pays?', 'Cameroun'),
(20, 'non', 'Bonne journée et Health Centre vous remercie'),
(21, 'comment fonctionne Heath Centre', 'Pour connaitre comment fonctionne Health centre vous devez d\'abord vous inscrire\r\n '),
(22, 'non', 'Bonne journée et Health Centre vous remercie'),
(23, 'comment fonctionne cette plateforme', 'Pour connaitre comment fonctionne Health centre vous devez d\'abord vous inscrire\r\n '),
(24, 'liste de vos medecin', 'veuillez vous connecter en tant que patient et acceder a la liste de nos medecin'),
(25, 'liste de vos medecin', 'veuillez vous connecter en tant que patient et acceder a la liste de nos medecin');

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `idcontact` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `objet` varchar(1000) NOT NULL,
  `message` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `dossiermedical`
--

CREATE TABLE `dossiermedical` (
  `iduser` int(11) NOT NULL,
  `iddossierMedical` int(11) NOT NULL,
  `sexe` varchar(254) DEFAULT NULL,
  `dateNaissance` datetime DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `groupeSanguin` varchar(254) DEFAULT NULL,
  `facteurRhesus` varchar(254) DEFAULT NULL,
  `taille` float DEFAULT NULL,
  `poids` int(11) DEFAULT NULL,
  `preTraitements` varchar(254) DEFAULT NULL,
  `allergies` varchar(254) DEFAULT NULL,
  `maladies` varchar(254) DEFAULT NULL,
  `plainte` varchar(254) DEFAULT NULL,
  `diagnostic` varchar(254) DEFAULT NULL,
  `dateJ` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `dossiermedical`
--

INSERT INTO `dossiermedical` (`iduser`, `iddossierMedical`, `sexe`, `dateNaissance`, `age`, `groupeSanguin`, `facteurRhesus`, `taille`, `poids`, `preTraitements`, `allergies`, `maladies`, `plainte`, `diagnostic`, `dateJ`) VALUES
(23, 1, 'Masculin', '2021-06-30 00:00:00', 23, 'AB', 'RH+', 204, 60, 'cnacers', 'paracetamol', 'maux de tetes', '4', 'dasdasdasdasdasd', '2021-07-23 16:22:21'),
(30, 1, 'Masculin', '2021-10-06 00:00:00', 22, 'B', 'RH+', 110, 89, 'aucun', 'aucune', 'paludisme', 'aucunes', 'dasdasdasdasdasd', '2021-10-06 09:00:23'),
(30, 2, 'Autres', '2021-10-21 00:00:00', 32, 'inconnue', 'inconnue', 180, 80, 'aucun', 'aucune', 'paludisme', 'beaucoup souffert', NULL, '2021-10-19 05:48:41'),
(30, 3, 'Masculin', '2021-10-05 00:00:00', 22, 'inconnue', 'inconnue', 110, 56, 'aucun', 'aucune', 'paludisme', 'depuis quelques jours jai des douleurs abdominales', NULL, '2021-10-19 10:31:56');

-- --------------------------------------------------------

--
-- Structure de la table `hopital`
--

CREATE TABLE `hopital` (
  `idhopital` int(11) NOT NULL,
  `iduser` int(11) NOT NULL DEFAULT '1',
  `pays` varchar(254) DEFAULT NULL,
  `nomh` varchar(254) DEFAULT NULL,
  `adresse` varchar(254) DEFAULT NULL,
  `boitePostale` varchar(254) DEFAULT NULL,
  `region` varchar(254) DEFAULT NULL,
  `ville` varchar(254) DEFAULT NULL,
  `dateEnreg` datetime DEFAULT NULL,
  `etat` int(11) DEFAULT '1'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `hopital`
--

INSERT INTO `hopital` (`idhopital`, `iduser`, `pays`, `nomh`, `adresse`, `boitePostale`, `region`, `ville`, `dateEnreg`, `etat`) VALUES
(1, 1, 'Cameroun', 'HÃ´pital gÃ©nÃ©ral', 'yaoundÃ©', 'BP YAOUNdÃ©', 'Centre', 'YaoundÃ©', '2021-10-02 09:07:48', 1),
(2, 1, 'Tchad', 'HÃ´pital Central', 'Djamena rue prince', 'BP djamen', 'sud', 'Djamena', '2021-10-04 09:34:14', 1),
(3, 1, 'France', 'France Heath', 'rue 22', 'BP 23', 'EST', 'Paris', '2021-10-10 15:55:32', 1),
(4, 1, 'cameroun', 'Dadem de bitotol', 'RHJ2+5HH, YaoundÃ©', 'BP 13719', 'centre', 'YaoundÃ©', '2021-10-19 03:47:18', 1);

-- --------------------------------------------------------

--
-- Structure de la table `medecin`
--

CREATE TABLE `medecin` (
  `iduser` int(11) NOT NULL,
  `Adm_iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `medecindossiermedical`
--

CREATE TABLE `medecindossiermedical` (
  `iddossierMedical` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `Med_iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `medecinhopital`
--

CREATE TABLE `medecinhopital` (
  `idhopital` int(11) NOT NULL,
  `iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `medecinhopital`
--

INSERT INTO `medecinhopital` (`idhopital`, `iduser`) VALUES
(3, 34),
(4, 38);

-- --------------------------------------------------------

--
-- Structure de la table `message`
--

CREATE TABLE `message` (
  `idmessage` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `Med_iduser` int(11) NOT NULL,
  `libelleMessage` varchar(254) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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
(1, 997955334, 351561740, '566565'),
(2, 997955334, 351561740, 'ghvghvghvgy'),
(3, 997955334, 351561740, 'y8fughj'),
(4, 351561740, 351561740, 'bonjour'),
(5, 997955334, 351561740, 'cva'),
(6, 351561740, 997955334, 'bonjour'),
(7, 351561740, 351561740, 'comment vas tu'),
(8, 997955334, 351561740, 'bonjour docteur'),
(9, 351561740, 997955334, 'bien dormis'),
(10, 883386387, 766845820, 'morning'),
(11, 766845820, 1581183743, 'bonjour'),
(12, 1581183743, 1504154210, 'bonjour'),
(13, 1006834732, 740977425, 'Bonjou'),
(14, 1006834732, 740977425, 'yo');

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

CREATE TABLE `paiement` (
  `idpaiement` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `type` varchar(254) DEFAULT NULL,
  `montant` float DEFAULT NULL,
  `dateP` datetime DEFAULT NULL,
  `etat` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `patient`
--

CREATE TABLE `patient` (
  `iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `patienthopital`
--

CREATE TABLE `patienthopital` (
  `idhopital` int(11) NOT NULL,
  `iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `patientmedecin`
--

CREATE TABLE `patientmedecin` (
  `iduser` int(11) NOT NULL,
  `Med_iduser` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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
-- Structure de la table `prescription`
--

CREATE TABLE `prescription` (
  `idprescription` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `Med_iduser` int(11) DEFAULT NULL,
  `genre` varchar(254) DEFAULT NULL,
  `libellePrescription` varchar(254) DEFAULT NULL,
  `datePresc` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `rendezvous`
--

CREATE TABLE `rendezvous` (
  `idRdv` int(11) NOT NULL,
  `iduser` int(11) DEFAULT NULL,
  `Med_iduser` int(11) DEFAULT NULL,
  `motif` varchar(1000) DEFAULT NULL,
  `etatr` varchar(255) NOT NULL,
  `dateRdv` datetime DEFAULT NULL,
  `datejour` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `rendezvous`
--

INSERT INTO `rendezvous` (`idRdv`, `iduser`, `Med_iduser`, `motif`, `etatr`, `dateRdv`, `datejour`) VALUES
(1, 30, NULL, NULL, '1', '2021-10-06 10:13:00', '2021-10-06'),
(2, 30, NULL, 'consultation', '', '2021-10-07 08:00:00', '2021-10-19');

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
(7, 1006834732, 'Tuam', 'patricia', 'patricia@gmail.com', '4428c6c474502e61151877825bb41961', '1634619594bigbang2logo.png', 'Active now'),
(8, 1284181069, 'Melataguia', 'bidias', 'melataguiabidias2@gmail.com', '4428c6c474502e61151877825bb41961', '1634619775image cv.jpg', 'Offline now'),
(9, 740977425, 'rodier', 'tumamo', 'tums@gmail.com', '4428c6c474502e61151877825bb41961', '1634619932online-consultation-5901524_960_720.jpg', 'Active now'),
(10, 1384494213, 'Ndongo', 'charles', 'charles@gmail.com', '4428c6c474502e61151877825bb41961', '1634620237consultationprofessionnelle.jpg', 'Active now');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `iduser` int(11) NOT NULL,
  `nom` varchar(254) DEFAULT NULL,
  `prenom` varchar(254) DEFAULT NULL,
  `email` varchar(254) DEFAULT NULL,
  `sexe` varchar(254) DEFAULT NULL,
  `telephone` int(11) DEFAULT NULL,
  `dateNaissance` date DEFAULT NULL,
  `login` varchar(254) DEFAULT NULL,
  `password` varchar(254) DEFAULT NULL,
  `pays` varchar(254) DEFAULT NULL,
  `fonction` varchar(254) DEFAULT NULL,
  `role` varchar(254) DEFAULT NULL,
  `etat` int(11) DEFAULT '1',
  `dateEnreg` datetime DEFAULT NULL,
  `anneexperience` varchar(255) NOT NULL,
  `etude` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`iduser`, `nom`, `prenom`, `email`, `sexe`, `telephone`, `dateNaissance`, `login`, `password`, `pays`, `fonction`, `role`, `etat`, `dateEnreg`, `anneexperience`, `etude`) VALUES
(38, 'Tuam', 'patricia', 'patricia@gmail.com', 'Feminin', 695346251, '2018-03-24', 'tuam', '68f6c1d28ef34f255aa5c5d3158657f074f68175', 'cameroun', 'generaliste', 'medecin', 1, '2021-10-19 03:50:13', '3 ans', 'MIT'),
(34, 'Melataguia', 'Bidias', 'melataguiabidias2@gmail.com', 'Masculin', 695346251, '1997-10-10', 'bidias', '68f6c1d28ef34f255aa5c5d3158657f074f68175', 'cameroun', 'generaliste', 'medecin', 1, '2021-10-10 16:12:31', '7 ans', 'UniversitÃ© de Sorbonne'),
(29, 'admin', 'admin', 'admin@gmail.com', 'Feminin', 655655656, '2021-09-16', 'admin', '68f6c1d28ef34f255aa5c5d3158657f074f68175', 'cameroun', 'administrateur', 'administrateur', 1, NULL, '', ''),
(30, 'rodier', 'tums', 'tums@gmail.com', 'Masculin', 656737565, '2021-10-13', 'rodier', '68f6c1d28ef34f255aa5c5d3158657f074f68175', 'cameroun', 'Patient', 'patient', 1, NULL, '', '');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD PRIMARY KEY (`iduser`);

--
-- Index pour la table `chatbot`
--
ALTER TABLE `chatbot`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`idcontact`);

--
-- Index pour la table `dossiermedical`
--
ALTER TABLE `dossiermedical`
  ADD PRIMARY KEY (`iduser`,`iddossierMedical`);

--
-- Index pour la table `hopital`
--
ALTER TABLE `hopital`
  ADD PRIMARY KEY (`idhopital`),
  ADD KEY `FK_regit` (`iduser`);

--
-- Index pour la table `medecin`
--
ALTER TABLE `medecin`
  ADD PRIMARY KEY (`iduser`),
  ADD KEY `FK_gere` (`Adm_iduser`);

--
-- Index pour la table `medecindossiermedical`
--
ALTER TABLE `medecindossiermedical`
  ADD PRIMARY KEY (`iduser`,`Med_iduser`,`iddossierMedical`),
  ADD KEY `FK_edite` (`Med_iduser`,`iddossierMedical`);

--
-- Index pour la table `medecinhopital`
--
ALTER TABLE `medecinhopital`
  ADD PRIMARY KEY (`idhopital`,`iduser`),
  ADD KEY `FK_association15` (`iduser`);

--
-- Index pour la table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`idmessage`),
  ADD KEY `FK_association13` (`iduser`),
  ADD KEY `FK_association18` (`Med_iduser`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`);

--
-- Index pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD PRIMARY KEY (`idpaiement`),
  ADD KEY `FK_effectue` (`iduser`);

--
-- Index pour la table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`iduser`);

--
-- Index pour la table `patienthopital`
--
ALTER TABLE `patienthopital`
  ADD PRIMARY KEY (`idhopital`,`iduser`),
  ADD KEY `FK_association14` (`iduser`);

--
-- Index pour la table `patientmedecin`
--
ALTER TABLE `patientmedecin`
  ADD PRIMARY KEY (`iduser`,`Med_iduser`),
  ADD KEY `FK_association17` (`Med_iduser`);

--
-- Index pour la table `pharmacie`
--
ALTER TABLE `pharmacie`
  ADD PRIMARY KEY (`id_pharmacie`);

--
-- Index pour la table `prescription`
--
ALTER TABLE `prescription`
  ADD PRIMARY KEY (`idprescription`),
  ADD KEY `FK_recoit` (`iduser`),
  ADD KEY `FK_redige` (`Med_iduser`);

--
-- Index pour la table `rendezvous`
--
ALTER TABLE `rendezvous`
  ADD PRIMARY KEY (`idRdv`),
  ADD KEY `FK_ajoute` (`Med_iduser`),
  ADD KEY `FK_demande` (`iduser`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`iduser`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `chatbot`
--
ALTER TABLE `chatbot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `contact`
--
ALTER TABLE `contact`
  MODIFY `idcontact` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `dossiermedical`
--
ALTER TABLE `dossiermedical`
  MODIFY `iddossierMedical` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `hopital`
--
ALTER TABLE `hopital`
  MODIFY `idhopital` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `pharmacie`
--
ALTER TABLE `pharmacie`
  MODIFY `id_pharmacie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `prescription`
--
ALTER TABLE `prescription`
  MODIFY `idprescription` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `rendezvous`
--
ALTER TABLE `rendezvous`
  MODIFY `idRdv` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `iduser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
