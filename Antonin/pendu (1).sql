-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 30 nov. 2026 à 12:34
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
-- Base de données : `pendu`
--

-- --------------------------------------------------------

--
-- Structure de la table `games`
--

DROP TABLE IF EXISTS `games`;
CREATE TABLE IF NOT EXISTS `games` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `word_id` int NOT NULL,
  `difficulty` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` int NOT NULL,
  `victory` int NOT NULL,
  `points` int NOT NULL,
  `created_at` timestamp NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `list_of_game`
--

DROP TABLE IF EXISTS `list_of_game`;
CREATE TABLE IF NOT EXISTS `list_of_game` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_link` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `list_of_game`
--

INSERT INTO `list_of_game` (`id`, `name`, `description`, `page_link`) VALUES
(1, 'Pendu', 'Le jeu du pendu est un super jeu, qui mêle reflexion, recherche, anticipation, et connaissance.', 'choix_theme_pendu.php'),
(2, 'The legend of star wars', 'The legend of star wars vous plonge dans l\'univers connu de star wars avec un point and click qui écris une histoire totallement orignal !', 'the_legend_of_star_wars.php');

-- --------------------------------------------------------

--
-- Structure de la table `scoreboard`
--

DROP TABLE IF EXISTS `scoreboard`;
CREATE TABLE IF NOT EXISTS `scoreboard` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `points` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `scoreboard`
--

INSERT INTO `scoreboard` (`id`, `pseudo`, `difficulty`, `points`) VALUES
(1, 'Batman', 'facile', 500),
(6, 'Moderna', 'Moyen', 740);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `admin` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `pseudo`, `email`, `password`, `created_at`, `admin`) VALUES
(1, 'Jacque', 'Jacque@gmail', '$2y$10$Q6uLHM4PcZycMaJlkDJC8ucOB5YbJ/kf8Za7RvlWbEjkzGcNvkRzm', '0000-00-00 00:00:00', 0),
(2, 'Antonin', 'Antonin@gmail', '$2y$10$3I5ONdxo./LovyzogaZE8u4VEFfOFFTXmqPQ6p1LohFFAagl/Vyza', '0000-00-00 00:00:00', 0),
(3, 'halo', 'halo@gmail', '$2y$10$gEbqWDLSNd5yJBXgbSb8u.Mmyc6tqhSgkMw7WMnLnYmHPw2XjrEcW', '0000-00-00 00:00:00', 0),
(5, 'admin', 'admin@gmail', '$2y$10$iuRLYdUqJ6DLHyJBSGne6eOVPy4s854ILY3IsCwsWRqG5NCH4Hulm', '0000-00-00 00:00:00', 0),
(6, 'dieu', 'dieu@gmail', '$2y$10$iuRLYdUqJ6DLHyJBSGne6eOVPy4s854ILY3IsCwsWRqG5NCH4Hulm', '2026-11-13 11:45:40', 1),
(7, 'titou', 'titou@gmail', '$2y$10$iRBc5TN3kyLW1CFhNhr0S.eOhz1V4h2BbdGn4QyoyisUPjE.0YnRy', '0000-00-00 00:00:00', 0),
(8, 'tatou', 'tatou@gmail', '$2y$10$Csm3PDYEYw7/X.5S3jeWq.cipmcZ./4T69sbDuU9aK7yEc5Cixgwm', '0000-00-00 00:00:00', 0),
(9, 'gra', 'gra@gmail', '$2y$10$pHu1i97wfHZ1MDZBQ/w.HeoGovuCaMeVlsVzHL.tVArCO4Ldhywma', '0000-00-00 00:00:00', 0),
(10, 'tati', 'tati@gmail', '$2y$10$xQntrrtbcO1SHmfq1VCPcON9DuzQbzshDKdP0ZuGOhXzOrPhJLhny', '0000-00-00 00:00:00', 0),
(11, 'fra', 'fra@gmail', '$2y$10$w/o3CSHC4L39jD5QiTSghOr.61yppLJlVWAVfJl9./5L0l7m3vgl.', '0000-00-00 00:00:00', 0),
(12, 'tank', 'tank@gmail', '$2y$10$mX93LXYwAKDwLQx2f5m/seKSGNb0RTboKyqzFfs7o.vH50iQPjhzq', '0000-00-00 00:00:00', 0),
(13, 'tH', 'TH@gmail', '$2y$10$IOYeVu5L5l8W08t1Na6DFuzIcuQgnpe6epSUMLPKYVR26nTVRfg3.', '0000-00-00 00:00:00', 0),
(14, 'tati', 'tati@gmail', '$2y$10$nuC53dmwn1NDoxejV38ptel/YfAavxo2DisxeT44WY4HsBHGNEuPm', '0000-00-00 00:00:00', 0),
(15, 'tou', 'tout@sdd', '$2y$10$UkA1PwWOXcE/sY.9IYZVsemjByB/ccqq/geNslx5mj3AhhwOfx85.', '0000-00-00 00:00:00', 0),
(16, 'jean', 'jean@dz', '$2y$10$VL2cmX7GxonxERrHNouXMu8ZadZ2DatlhVesat.HNKn1paqlCY0sC', '0000-00-00 00:00:00', 0),
(17, 'erg', 'erg@erg', '$2y$10$.7kWzTNG1yzk4zAqkqpPjuqvG23Y9iWn3noEp/Nh/KT7W1M6tzRxq', '0000-00-00 00:00:00', 0),
(18, 'matis', 'matis@gmail', '$2y$10$SlJnYkf9kENSCGnHZeeqMOcLug0CwEeGir4PdmU73xw1TJBvG7bdi', '0000-00-00 00:00:00', 0),
(19, 'ad', 'ad@gmail', '$2y$10$S/hF3vASYSz/VKazDugWgO3baEt7i/PzvmY4P4UD8ykJWFEmopDi6', '0000-00-00 00:00:00', 0),
(20, 'titou', 'titou@gmaim', '$2y$10$bCsqvJTXwI5jUn7pgi1VFueCNSIFirX2IaBqfbMeBjMMvRFKIkaQ2', '0000-00-00 00:00:00', 0),
(21, 'jui', 'jui@gmail', '$2y$10$nni9y2g9IPH9/VuJCJL/gOQOterMg8fryMABTbjmistAXwhC0TVf.', '0000-00-00 00:00:00', 0),
(22, 'jok', 'jok@kol', '$2y$10$ZNT1.J70H7DKJ3X8zve3QOkFUyCr.bxA.n2CP/NjM7JQ4Q3BgO6vS', '0000-00-00 00:00:00', 0),
(23, 'nini', 'nini@gmail', '$2y$10$vDe2.s8ehWNU/e24lGyBteuWttoWTtFEckDYjTJWpkGura1SJ07CS', '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Structure de la table `words`
--

DROP TABLE IF EXISTS `words`;
CREATE TABLE IF NOT EXISTS `words` (
  `id` int NOT NULL AUTO_INCREMENT,
  `word` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `theme` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `word_point` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=199 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `words`
--

INSERT INTO `words` (`id`, `word`, `difficulty`, `theme`, `word_point`) VALUES
(1, 'goron', 'medium', 'zelda', 10),
(2, 'link', 'easy', 'zelda', 3),
(3, 'link', 'medium', 'zelda', 5),
(4, 'ganondorf', 'hard', 'zelda', 0),
(5, 'impa', 'medium', 'zelda', 0),
(6, 'tingle', 'medium', 'zelda', 0),
(7, 'epona', 'medium', 'zelda', 0),
(8, 'triforce', 'easy', 'zelda', 0),
(9, 'Bedrock', 'easy', 'minecraft', 50),
(10, 'Steve', 'hard', 'minecraft', 40),
(11, 'Arcane', 'easy', 'endfield', 10),
(12, 'rossi', 'easy', 'endfield', 0),
(13, 'Alesh', 'medium', 'endfield', 40),
(14, 'estella', 'medium', 'endfield', 0),
(15, 'link', 'easy', 'zelda', 3),
(16, 'zelda', 'easy', 'zelda', 3),
(17, 'ganondorf', 'medium', 'zelda', 5),
(18, 'impa', 'easy', 'zelda', 3),
(19, 'tingle', 'medium', 'zelda', 5),
(20, 'epona', 'easy', 'zelda', 3),
(21, 'navi', 'easy', 'zelda', 3),
(22, 'midna', 'easy', 'zelda', 3),
(23, 'ghiirahim', 'medium', 'zelda', 5),
(24, 'beedle', 'medium', 'zelda', 5),
(25, 'triforce', 'medium', 'zelda', 5),
(26, 'hookshot', 'medium', 'zelda', 5),
(27, 'ocarina', 'medium', 'zelda', 5),
(28, 'boomerang', 'medium', 'zelda', 5),
(29, 'bombs', 'easy', 'zelda', 3),
(30, 'hyrule', 'medium', 'zelda', 5),
(31, 'termina', 'medium', 'zelda', 5),
(32, 'skyloft', 'medium', 'zelda', 5),
(33, 'bokoblin', 'medium', 'zelda', 5),
(34, 'moblin', 'medium', 'zelda', 5),
(35, 'stalfos', 'medium', 'zelda', 5),
(36, 'goron', 'easy', 'zelda', 3),
(37, 'zora', 'easy', 'zelda', 3),
(38, 'rito', 'easy', 'zelda', 3),
(39, 'sheikah', 'medium', 'zelda', 5),
(40, 'fairy', 'easy', 'zelda', 3),
(41, 'darknut', 'medium', 'zelda', 5),
(42, 'creeper', 'medium', 'minecraft', 5),
(43, 'enderman', 'medium', 'minecraft', 5),
(44, 'wither', 'medium', 'minecraft', 5),
(45, 'zombie', 'medium', 'minecraft', 5),
(46, 'skeleton', 'medium', 'minecraft', 5),
(47, 'piglin', 'medium', 'minecraft', 5),
(48, 'ghast', 'easy', 'minecraft', 3),
(49, 'phantom', 'medium', 'minecraft', 5),
(50, 'villager', 'medium', 'minecraft', 5),
(51, 'axolotl', 'medium', 'minecraft', 5),
(52, 'warden', 'medium', 'minecraft', 5),
(53, 'diamond', 'medium', 'minecraft', 5),
(54, 'netherite', 'medium', 'minecraft', 5),
(55, 'emerald', 'medium', 'minecraft', 5),
(56, 'redstone', 'medium', 'minecraft', 5),
(57, 'obsidian', 'medium', 'minecraft', 5),
(58, 'pickaxe', 'medium', 'minecraft', 5),
(59, 'elytra', 'medium', 'minecraft', 5),
(60, 'overworld', 'medium', 'minecraft', 5),
(61, 'nether', 'medium', 'minecraft', 5),
(62, 'end', 'easy', 'minecraft', 3),
(63, 'stronghold', 'hard', 'minecraft', 10),
(64, 'mansion', 'medium', 'minecraft', 5),
(65, 'monument', 'medium', 'minecraft', 5),
(66, 'biome', 'easy', 'minecraft', 3),
(67, 'bastion', 'medium', 'minecraft', 5),
(68, 'village', 'medium', 'minecraft', 5),
(69, 'furnace', 'medium', 'minecraft', 5),
(70, 'enchantment', 'hard', 'minecraft', 10),
(71, 'potion', 'medium', 'minecraft', 5),
(72, 'respawn', 'medium', 'minecraft', 5),
(73, 'inventory', 'medium', 'minecraft', 5),
(74, 'bedrock', 'medium', 'minecraft', 5),
(75, 'java', 'easy', 'minecraft', 3),
(76, 'herobrine', 'medium', 'minecraft', 5),
(77, 'steve', 'easy', 'minecraft', 3),
(78, 'alex', 'easy', 'minecraft', 3),
(79, 'perlica', 'medium', 'endfield', 5),
(80, 'arcane', 'medium', 'endfield', 5),
(81, 'tangtang', 'medium', 'endfield', 5),
(82, 'endministrator', 'hard', 'endfield', 10),
(83, 'gilberta', 'medium', 'endfield', 5),
(84, 'si', 'easy', 'endfield', 3),
(85, 'typhoeus', 'medium', 'endfield', 5),
(86, 'rossi', 'easy', 'endfield', 3),
(87, 'pogranichnik', 'hard', 'endfield', 10),
(88, 'ardelia', 'medium', 'endfield', 5),
(89, 'yvonne', 'medium', 'endfield', 5),
(90, 'laevatain', 'medium', 'endfield', 5),
(91, 'lifeng', 'medium', 'endfield', 5),
(92, 'ember', 'easy', 'endfield', 3),
(93, 'alesh', 'easy', 'endfield', 3),
(94, 'wulfgard', 'medium', 'endfield', 5),
(95, 'estella', 'medium', 'endfield', 5),
(96, 'purrchrna', 'medium', 'endfield', 5),
(97, 'arclight', 'medium', 'endfield', 5),
(98, 'snowshine', 'medium', 'endfield', 5),
(99, 'avywenna', 'medium', 'endfield', 5),
(100, 'xaihi', 'easy', 'endfield', 3),
(101, 'akekuri', 'medium', 'endfield', 5),
(102, 'antal', 'easy', 'endfield', 3),
(103, 'fluorite', 'medium', 'endfield', 5),
(104, 'catcher', 'medium', 'endfield', 5),
(105, 'camille', 'medium', 'endfield', 5),
(106, 'liino', 'easy', 'endfield', 3),
(107, 'link', 'easy', 'zelda', 3),
(108, 'zelda', 'easy', 'zelda', 3),
(109, 'ganondorf', 'medium', 'zelda', 5),
(110, 'impa', 'easy', 'zelda', 3),
(111, 'tingle', 'medium', 'zelda', 5),
(112, 'epona', 'easy', 'zelda', 3),
(113, 'navi', 'easy', 'zelda', 3),
(114, 'midna', 'easy', 'zelda', 3),
(115, 'ghiirahim', 'medium', 'zelda', 5),
(116, 'beedle', 'medium', 'zelda', 5),
(117, 'triforce', 'medium', 'zelda', 5),
(118, 'hookshot', 'medium', 'zelda', 5),
(119, 'ocarina', 'medium', 'zelda', 5),
(120, 'boomerang', 'medium', 'zelda', 5),
(121, 'bombs', 'easy', 'zelda', 3),
(122, 'hyrule', 'medium', 'zelda', 5),
(123, 'termina', 'medium', 'zelda', 5),
(124, 'skyloft', 'medium', 'zelda', 5),
(125, 'bokoblin', 'medium', 'zelda', 5),
(126, 'moblin', 'medium', 'zelda', 5),
(127, 'stalfos', 'medium', 'zelda', 5),
(128, 'goron', 'easy', 'zelda', 3),
(129, 'zora', 'easy', 'zelda', 3),
(130, 'rito', 'easy', 'zelda', 3),
(131, 'sheikah', 'medium', 'zelda', 5),
(132, 'fairy', 'easy', 'zelda', 3),
(133, 'darknut', 'medium', 'zelda', 5),
(134, 'creeper', 'medium', 'minecraft', 5),
(135, 'enderman', 'medium', 'minecraft', 5),
(136, 'wither', 'medium', 'minecraft', 5),
(137, 'zombie', 'medium', 'minecraft', 5),
(138, 'skeleton', 'medium', 'minecraft', 5),
(139, 'piglin', 'medium', 'minecraft', 5),
(140, 'ghast', 'easy', 'minecraft', 3),
(141, 'phantom', 'medium', 'minecraft', 5),
(142, 'villager', 'medium', 'minecraft', 5),
(143, 'axolotl', 'medium', 'minecraft', 5),
(144, 'warden', 'medium', 'minecraft', 5),
(145, 'diamond', 'medium', 'minecraft', 5),
(146, 'netherite', 'medium', 'minecraft', 5),
(147, 'emerald', 'medium', 'minecraft', 5),
(148, 'redstone', 'medium', 'minecraft', 5),
(149, 'obsidian', 'medium', 'minecraft', 5),
(150, 'pickaxe', 'medium', 'minecraft', 5),
(151, 'elytra', 'medium', 'minecraft', 5),
(152, 'overworld', 'medium', 'minecraft', 5),
(153, 'nether', 'medium', 'minecraft', 5),
(154, 'end', 'easy', 'minecraft', 3),
(155, 'stronghold', 'hard', 'minecraft', 10),
(156, 'mansion', 'medium', 'minecraft', 5),
(157, 'monument', 'medium', 'minecraft', 5),
(158, 'biome', 'easy', 'minecraft', 3),
(159, 'bastion', 'medium', 'minecraft', 5),
(160, 'village', 'medium', 'minecraft', 5),
(161, 'furnace', 'medium', 'minecraft', 5),
(162, 'enchantment', 'hard', 'minecraft', 10),
(163, 'potion', 'medium', 'minecraft', 5),
(164, 'respawn', 'medium', 'minecraft', 5),
(165, 'inventory', 'medium', 'minecraft', 5),
(166, 'bedrock', 'medium', 'minecraft', 5),
(167, 'java', 'easy', 'minecraft', 3),
(168, 'herobrine', 'medium', 'minecraft', 5),
(169, 'steve', 'easy', 'minecraft', 3),
(170, 'alex', 'easy', 'minecraft', 3),
(171, 'perlica', 'medium', 'endfield', 5),
(172, 'arcane', 'medium', 'endfield', 5),
(173, 'tangtang', 'medium', 'endfield', 5),
(174, 'endministrator', 'hard', 'endfield', 10),
(175, 'gilberta', 'medium', 'endfield', 5),
(176, 'si', 'easy', 'endfield', 3),
(177, 'typhoeus', 'medium', 'endfield', 5),
(178, 'rossi', 'easy', 'endfield', 3),
(179, 'pogranichnik', 'hard', 'endfield', 10),
(180, 'ardelia', 'medium', 'endfield', 5),
(181, 'yvonne', 'medium', 'endfield', 5),
(182, 'laevatain', 'medium', 'endfield', 5),
(183, 'lifeng', 'medium', 'endfield', 5),
(184, 'ember', 'easy', 'endfield', 3),
(185, 'alesh', 'easy', 'endfield', 3),
(186, 'wulfgard', 'medium', 'endfield', 5),
(187, 'estella', 'medium', 'endfield', 5),
(188, 'purrchrna', 'medium', 'endfield', 5),
(189, 'arclight', 'medium', 'endfield', 5),
(190, 'snowshine', 'medium', 'endfield', 5),
(191, 'avywenna', 'medium', 'endfield', 5),
(192, 'xaihi', 'easy', 'endfield', 3),
(193, 'akekuri', 'medium', 'endfield', 5),
(194, 'antal', 'easy', 'endfield', 3),
(195, 'fluorite', 'medium', 'endfield', 5),
(196, 'catcher', 'medium', 'endfield', 5),
(197, 'camille', 'medium', 'endfield', 5),
(198, 'liino', 'easy', 'endfield', 3);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
