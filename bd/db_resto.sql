-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 08 jan. 2024 à 18:38
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `db_resto`
--

-- --------------------------------------------------------

--
-- Structure de la table `billetterie`
--

DROP TABLE IF EXISTS `billetterie`;
CREATE TABLE IF NOT EXISTS `billetterie` (
  `id_billet` int NOT NULL AUTO_INCREMENT,
  `pu_enfant` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `pu_adulte` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`id_billet`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `billetterie`
--

INSERT INTO `billetterie` (`id_billet`, `pu_enfant`, `pu_adulte`) VALUES
(1, '5000', '3000');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id_cat` int NOT NULL AUTO_INCREMENT,
  `nom_cat` text NOT NULL,
  `descriptif_cat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  PRIMARY KEY (`id_cat`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id_cat`, `nom_cat`, `descriptif_cat`) VALUES
(23, 'Liqueurs', ''),
(24, 'Vin mousseux', ''),
(25, 'Vin sec', ''),
(26, 'Bierre locale', ''),
(27, 'Bierre importee', ''),
(28, 'Boisson gazeuse', ''),
(29, 'Tabac', '');

-- --------------------------------------------------------

--
-- Structure de la table `entre_stock`
--

DROP TABLE IF EXISTS `entre_stock`;
CREATE TABLE IF NOT EXISTS `entre_stock` (
  `id_entre` int NOT NULL AUTO_INCREMENT,
  `id_prod` int NOT NULL,
  `id_user` int NOT NULL,
  `quante_entre` text NOT NULL,
  `datejour` text NOT NULL,
  PRIMARY KEY (`id_entre`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `entre_stock`
--

INSERT INTO `entre_stock` (`id_entre`, `id_prod`, `id_user`, `quante_entre`, `datejour`) VALUES
(1, 33, 26, '10', '2023-12-29 18:57:20'),
(2, 34, 26, '10', '2023-12-29 18:58:45'),
(3, 35, 26, '10', '2023-12-29 19:00:24'),
(4, 36, 26, '10', '2023-12-29 19:01:52'),
(5, 37, 19, '10', '2023-12-29 19:04:14'),
(6, 38, 26, '10', '2023-12-29 19:04:30'),
(7, 39, 19, '25000', '2023-12-29 19:05:00'),
(8, 40, 26, '10', '2023-12-29 19:05:23'),
(9, 35, 42, '2', '2024-01-03 20:32:51');

-- --------------------------------------------------------

--
-- Structure de la table `etablissement`
--

DROP TABLE IF EXISTS `etablissement`;
CREATE TABLE IF NOT EXISTS `etablissement` (
  `id_ets` int NOT NULL AUTO_INCREMENT,
  `nom_ets` text NOT NULL,
  `satuts_ets` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `immatriculation_ets` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `numero_contri` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `pj_contri` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `numero_registre` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `pj_registre` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `num_declaration` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `pj_declaration` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `telephone` text NOT NULL,
  `logo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `cycle_commercial` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `couverture` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  PRIMARY KEY (`id_ets`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `etablissement`
--

INSERT INTO `etablissement` (`id_ets`, `nom_ets`, `satuts_ets`, `immatriculation_ets`, `numero_contri`, `pj_contri`, `numero_registre`, `pj_registre`, `num_declaration`, `pj_declaration`, `telephone`, `logo`, `cycle_commercial`, `couverture`) VALUES
(1, 'Caramel Lounge', '', '000000', '', '', '00000', '', '', '', '6', '', '', '');

-- --------------------------------------------------------

--
-- Structure de la table `gerant`
--

DROP TABLE IF EXISTS `gerant`;
CREATE TABLE IF NOT EXISTS `gerant` (
  `id_gerant` int NOT NULL AUTO_INCREMENT,
  `nom` text NOT NULL,
  `prenom` text NOT NULL,
  `cni` text NOT NULL,
  `identifiant` text NOT NULL,
  `date_nais` text NOT NULL,
  `lieu` text NOT NULL,
  `profession` text NOT NULL,
  `telephone` text NOT NULL,
  `adresse` text NOT NULL,
  `photocopie` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `profil` text NOT NULL,
  PRIMARY KEY (`id_gerant`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `mes_commandes`
--

DROP TABLE IF EXISTS `mes_commandes`;
CREATE TABLE IF NOT EXISTS `mes_commandes` (
  `id_cmd` int NOT NULL AUTO_INCREMENT,
  `reference` text NOT NULL,
  `id_user` int NOT NULL,
  `prenom_c` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT ' ',
  `pseudo_c` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT ' ',
  `intitule` varchar(200) DEFAULT ' ',
  `date` varchar(50) DEFAULT ' ',
  `commande` varchar(5000) DEFAULT ' ',
  `prix` varchar(45) DEFAULT ' ',
  `etat` varchar(45) DEFAULT 'impaye non destocke',
  PRIMARY KEY (`id_cmd`)
) ENGINE=InnoDB AUTO_INCREMENT=214 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `mes_commandes`
--

INSERT INTO `mes_commandes` (`id_cmd`, `reference`, `id_user`, `prenom_c`, `pseudo_c`, `intitule`, `date`, `commande`, `prix`, `etat`) VALUES
(205, 'CMD-20231229-1', 37, '', '', 'salonA', '20231229193558797', '--Moet brut-50000;--Baileys-25000;', '75000FCFA', 'paye'),
(206, 'CMD-20231229-2', 37, '', '', 'salon b', '20231229193749757', '--Blue label-250000;--Chivas regal 18 ans-90000;', '340000FCFA', 'paye'),
(207, 'CMD-20240103-3', 37, '', '', 'tabA', '20240103195150139', '--Blue label-250000;--Blue label-250000;', '500000', 'paye'),
(208, 'CMD-20240103-4', 37, '', '', 'table 3', '20240103195850745', '--Monkey shoulder-50000;--Moet brut-50000;--Moet brut-50000;', '150000FCFA', 'impaye et destocke'),
(209, 'CMD-20240103-5', 37, '', '', 'table 4', '20240103200443480', '--Chivas regal 18 ans-90000;--Chivas regal 18 ans-90000;', '180000FCFA', 'paye'),
(210, 'CMD-20240103-6', 37, '', '', 'tab2', '20240103145049527', '--Blue label-250000;', '250000FCFA', 'paye'),
(211, 'CMD-20240103-7', 37, '', '', 'table 12', '20240103153412412', '--Blue label-250000;--Johnnie walker 18 ans-90000;--Chivas regal 18 ans-90000;', '430000FCFA', 'paye'),
(212, 'CMD-20240103-8', 37, '', '', 'table 13', '20240103155227521', '--Blue label-250000;--Johnnie walker 18 ans-90000;', '340000FCFA', 'paye'),
(213, 'CMD-20240103-9', 37, '', '', 'table 14', '20240103155329203', '--Moet brut-50000;--Moet nectar-90000;--Johnnie walker 18 ans-90000;', '230000FCFA', 'impaye non destocke');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `id_prod` int NOT NULL AUTO_INCREMENT,
  `nom_prod` text NOT NULL,
  `pu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `prix_cons` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `description_prod` text,
  `quantite_prod` text NOT NULL,
  `image_prod` text NOT NULL,
  `id_cat` int NOT NULL,
  PRIMARY KEY (`id_prod`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id_prod`, `nom_prod`, `pu`, `prix_cons`, `description_prod`, `quantite_prod`, `image_prod`, `id_cat`) VALUES
(33, 'Blue label', '250000', '', '', '4', '', 23),
(34, 'Johnnie walker 18 ans', '90000', '', '', '8', '', 23),
(35, 'Chivas regal 18 ans', '90000', '', '', '8', '', 23),
(36, 'Monkey shoulder', '50000', '', '', '9', '', 23),
(37, 'Tour de Cantelou', '10000', '', '', '10', '', 25),
(38, 'Moet nectar', '90000', '', '', '10', '', 24),
(39, 'Baileys', '25000', '', '', '24', '', 23),
(40, 'Moet brut', '50000', '', '', '7', '', 24);

-- --------------------------------------------------------

--
-- Structure de la table `proprietaire`
--

DROP TABLE IF EXISTS `proprietaire`;
CREATE TABLE IF NOT EXISTS `proprietaire` (
  `id_prop` int NOT NULL AUTO_INCREMENT,
  `nom` text NOT NULL,
  `prenom` text NOT NULL,
  `cni` text NOT NULL,
  `identifiant` text NOT NULL,
  `date_nais` text NOT NULL,
  `lieu` text NOT NULL,
  `profession` text NOT NULL,
  `telephone` text NOT NULL,
  `adresse` text NOT NULL,
  `photocopie` text NOT NULL,
  `profil` text NOT NULL,
  PRIMARY KEY (`id_prop`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `proprietaire`
--

INSERT INTO `proprietaire` (`id_prop`, `nom`, `prenom`, `cni`, `identifiant`, `date_nais`, `lieu`, `profession`, `telephone`, `adresse`, `photocopie`, `profil`) VALUES
(2, 'propietaire A', 'pro', '1012302', 'num 02320', '20230713', 'yaounde', 'COMPTABLE EXPERET', '694310821', 'ELF village ndopassi 3', '89e39e.jpg', 'f678f2.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id_date` int NOT NULL AUTO_INCREMENT,
  `date_debut` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date_fin` text NOT NULL,
  PRIMARY KEY (`id_date`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `settings`
--

INSERT INTO `settings` (`id_date`, `date_debut`, `date_fin`) VALUES
(1, '20230826', '20240406');

-- --------------------------------------------------------

--
-- Structure de la table `tickets`
--

DROP TABLE IF EXISTS `tickets`;
CREATE TABLE IF NOT EXISTS `tickets` (
  `id_ticket` int NOT NULL AUTO_INCREMENT,
  `reference` text NOT NULL,
  `nbre_enfant` text NOT NULL,
  `pu1` text NOT NULL,
  `pt1` text NOT NULL,
  `nbre_adulte` text NOT NULL,
  `pu2` text NOT NULL,
  `pt2` text NOT NULL,
  `prix_total` text NOT NULL,
  `date` text NOT NULL,
  PRIMARY KEY (`id_ticket`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `tickets`
--

INSERT INTO `tickets` (`id_ticket`, `reference`, `nbre_enfant`, `pu1`, `pt1`, `nbre_adulte`, `pu2`, `pt2`, `prix_total`, `date`) VALUES
(1, 'EAP01', '2', '5000', '10000', '3', '3000', '9000', '19000', '20230831'),
(2, 'EAP02', '100', '5000', '500000', '5', '3000', '15000', '515000', '20230831'),
(3, 'EAP03', '8', '5000', '40000', '6', '3000', '18000', '58000', '20230831'),
(4, 'EAP04', '5', '5000', '25000', '5', '3000', '15000', '40000', '20230831'),
(5, 'EAP05', '2', '5000', '10000', '6', '3000', '18000', '28000', '20230831'),
(6, 'EAP06', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230901'),
(7, 'EAP07', '5', '5000', '25000', '3', '3000', '9000', '34000', '20230901'),
(8, 'EAP08', '8', '5000', '40000', '2', '3000', '6000', '46000', '20230901'),
(9, 'EAP09', '3', '5000', '15000', '3', '3000', '9000', '24000', '20230901'),
(10, 'EAP010', '0', '5000', '0', '0', '3000', '0', '0', '20230901'),
(11, 'EAP011', '0', '5000', '0', '0', '3000', '0', '0', '20230901'),
(12, 'EAP012', '3', '5000', '15000', '2', '3000', '6000', '21000', '20230904'),
(13, 'EAP013', '5', '5000', '25000', '2', '3000', '6000', '31000', '20230904'),
(14, 'EAP014', '1', '5000', '5000', '2', '3000', '6000', '11000', '20230904'),
(15, 'EAP015', '6', '5000', '30000', '6', '3000', '18000', '48000', '20230904'),
(16, 'EAP016', '3', '5000', '15000', '2', '3000', '6000', '21000', '20230904102417471'),
(17, 'EAP017', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230904104318687'),
(18, 'EAP018', '3', '5000', '15000', '3', '3000', '9000', '24000', '20230904105201154'),
(19, 'EAP019', '6', '5000', '30000', '1', '3000', '3000', '33000', '20230904110644874'),
(20, 'EAP020', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230904112319744'),
(21, 'EAP021', '10', '5000', '50000', '2', '3000', '6000', '56000', '20230904121241390'),
(22, 'EAP022', '5', '5000', '25000', '5', '3000', '15000', '40000', '20230904122521052'),
(23, 'EAP023', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230904123740785'),
(24, 'EAP024', '1', '5000', '5000', '2', '3000', '6000', '11000', '20230904125732733'),
(25, 'EAP025', '3', '5000', '15000', '2', '3000', '6000', '21000', '20230904130556640'),
(26, 'EAP026', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230904131453531'),
(27, 'EAP027', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230904133604378'),
(28, 'EAP028', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230904134537963'),
(29, 'EAP029', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230904135206408'),
(30, 'EAP030', '2', '5000', '10000', '3', '3000', '9000', '19000', '20230904135616232'),
(31, 'EAP031', '1', '5000', '5000', '2', '3000', '6000', '11000', '20230904140759860'),
(32, 'EAP032', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230904141209575'),
(33, 'EAP033', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230904141543289'),
(34, 'EAP034', '5', '5000', '25000', '2', '3000', '6000', '31000', '20230904141955505'),
(35, 'EAP035', '3', '5000', '15000', '3', '3000', '9000', '24000', '20230904142244698'),
(36, 'EAP036', '3', '5000', '15000', '2', '3000', '6000', '21000', '20230904142937637'),
(37, 'EAP037', '6', '5000', '30000', '1', '3000', '3000', '33000', '20230904153802736'),
(38, 'EAP038', '8', '5000', '40000', '1', '3000', '3000', '43000', '20230904154304400'),
(39, 'EAP039', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230904154605727'),
(40, 'EAP040', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230904154727016'),
(41, 'EAP041', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230904155151232'),
(42, 'EAP042', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230904155440018'),
(43, 'EAP043', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230905093837408'),
(44, 'EAP044', '2', '5000', '10000', '2', '3000', '6000', '16000', '20230905152635920'),
(45, 'EAP045', '2', '5000', '10000', '3', '3000', '9000', '19000', '20230911101753501'),
(46, 'EAP046', '4', '5000', '20000', '5', '3000', '15000', '35000', '20230911103032890'),
(47, 'EAP047', '2', '5000', '10000', '3', '3000', '9000', '19000', '20230918172450921'),
(48, 'EAP048', '1', '5000', '5000', '1', '3000', '3000', '8000', '20230918172715060'),
(49, 'EAP049', '3', '5000', '15000', '2', '3000', '6000', '21000', '20231010194126747'),
(50, 'EAP050', '2', '5000', '10000', '3', '3000', '9000', '19000', '20231113175217423');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) DEFAULT ' ',
  `prenom` varchar(100) DEFAULT ' ',
  `naissance` varchar(100) DEFAULT ' ',
  `num_tel1` varchar(100) DEFAULT ' ',
  `num_tel2` varchar(100) DEFAULT ' ',
  `email` varchar(100) DEFAULT ' ',
  `num_cni` varchar(100) DEFAULT ' ',
  `img_cni_avant` varchar(200) DEFAULT ' ',
  `img_cni_arriere` varchar(200) DEFAULT ' ',
  `pseudo` varchar(100) DEFAULT ' ',
  `mot_passe` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `etat_profil` varchar(45) DEFAULT 'inactif',
  `type_user` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `profil` varchar(255) NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb3;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id_user`, `nom`, `prenom`, `naissance`, `num_tel1`, `num_tel2`, `email`, `num_cni`, `img_cni_avant`, `img_cni_arriere`, `pseudo`, `mot_passe`, `etat_profil`, `type_user`, `profil`) VALUES
(19, 'admin', 'option', '20230602', '677582636', '677582636', '@', '111111111', '9a7c61.jpg', 'ce20c6.jpg', 'option', '123', 'actif', 'admin', 'd08e52.jpg'),
(26, 'BOSS', 'BOSS', '20010301', '694310821', '677582636', '@', '000000000', '3633a7.jpg', '693902.jpg', 'admin', '123', 'actif', 'Directeur', '96dde7.jpg'),
(37, 'caramel', 'caramel', '20231229', '677582623', '651381813', '@', '120', 'e408ba.jpg', '2c696b.jpg', 'caramel', '123', 'actif', 'serveuse', '6e7636.jpg'),
(40, 'tchatchouang', 'garcia', '19941205', '687552394', '674441551', 'garciatchatchouang@gmail.com', '000625696', '07e4db.jpg', '5f544a.jpg', 'evacaramel', '12345', 'actif', 'serveuse', '4b9930.jpg'),
(41, 'Ntoch', 'V?ronique', '19921006', '676831865', '655664403', 'veronique@gmail.com', '000129900', '2534e0.jpg', '5f6b58.jpg', 'veronique', '25800', 'actif', 'serveuse', '0c4697.jpg'),
(42, 'SEPPOU', 'CHRISTINE', '19840504', '699501729', '699501729', '@', '117082879', '542351.jpg', '', 'caisse', '2001', 'actif', 'Economat', '778648.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `vente`
--

DROP TABLE IF EXISTS `vente`;
CREATE TABLE IF NOT EXISTS `vente` (
  `id_vente` int NOT NULL AUTO_INCREMENT,
  `id_cmd` int NOT NULL,
  `id_prod` int NOT NULL,
  `qte_vendu` text NOT NULL,
  `date_vente` text NOT NULL,
  PRIMARY KEY (`id_vente`)
) ENGINE=InnoDB AUTO_INCREMENT=141 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `vente`
--

INSERT INTO `vente` (`id_vente`, `id_cmd`, `id_prod`, `qte_vendu`, `date_vente`) VALUES
(127, 206, 33, '1', '2023-12-29 19:18:05'),
(128, 206, 35, '1', '2023-12-29 19:18:05'),
(129, 205, 39, '1', '2023-12-29 19:20:59'),
(130, 205, 40, '1', '2023-12-29 19:20:59'),
(131, 207, 33, '2', '2024-01-03 19:30:46'),
(132, 209, 35, '2', '2024-01-03 19:43:13'),
(133, 208, 40, '2', '2024-01-03 19:45:15'),
(134, 208, 36, '1', '2024-01-03 19:45:15'),
(135, 210, 33, '1', '2024-01-03 19:54:20'),
(136, 211, 33, '1', '2024-01-03 20:39:50'),
(137, 211, 35, '1', '2024-01-03 20:39:50'),
(138, 211, 34, '1', '2024-01-03 20:39:50'),
(139, 212, 33, '1', '2024-01-03 20:54:05'),
(140, 212, 34, '1', '2024-01-03 20:54:05');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
