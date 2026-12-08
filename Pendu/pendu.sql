-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 08 déc. 2026 à 09:33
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
) ENGINE=MyISAM AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `games`
--

INSERT INTO `games` (`id`, `user_id`, `word_id`, `difficulty`, `attempts`, `victory`, `points`, `created_at`) VALUES
(88, 34, 11, 'easy', 6, 1, 15, '2026-12-07 12:14:48'),
(89, 34, 75, 'easy', 1, 1, 8, '2026-12-07 12:21:01'),
(90, 34, 10, 'easy', 1, 1, 45, '2026-12-07 12:26:00'),
(91, 34, 78, 'easy', 1, 1, 8, '2026-12-07 12:26:07'),
(92, 34, 78, 'easy', 1, 1, 8, '2026-12-07 12:26:17'),
(93, 34, 78, 'easy', 1, 1, 13, '2026-12-07 12:26:27'),
(94, 34, 78, 'easy', 1, 1, 8, '2026-12-07 12:27:06'),
(95, 6, 2, 'easy', 1, 1, 8, '2026-12-07 12:41:53'),
(96, 6, 34, 'medium', 1, 1, 10, '2026-12-07 12:42:04'),
(97, 6, 4, 'hard', 1, 1, 5, '2026-12-07 12:42:15'),
(98, 6, 10, 'easy', 1, 1, 45, '2026-12-07 12:42:26'),
(99, 6, 42, 'medium', 1, 1, 10, '2026-12-07 12:42:34'),
(100, 6, 199, 'hard', 1, 1, 5, '2026-12-07 12:42:45'),
(101, 6, 106, 'easy', 1, 1, 8, '2026-12-07 12:42:54'),
(102, 6, 103, 'medium', 2, 1, 10, '2026-12-07 12:45:57'),
(103, 6, 83, 'medium', 1, 1, 10, '2026-12-07 12:46:10'),
(104, 6, 87, 'hard', 1, 1, 15, '2026-12-07 12:46:21'),
(105, 6, 12, 'easy', 1, 1, 5, '2026-12-07 12:56:22'),
(106, 6, 106, 'easy', 1, 1, 8, '2026-12-07 12:56:28'),
(107, 6, 84, 'easy', 1, 1, 8, '2026-12-07 12:56:42'),
(108, 6, 106, 'easy', 1, 1, 8, '2026-12-07 12:57:04'),
(109, 6, 100, 'easy', 1, 1, 8, '2026-12-07 12:57:13'),
(110, 6, 92, 'easy', 2, 1, 8, '2026-12-07 12:57:41'),
(111, 6, 92, 'easy', 2, 1, 8, '2026-12-07 12:57:43'),
(112, 6, 106, 'easy', 1, 1, 8, '2026-12-07 12:57:52'),
(113, 6, 96, 'medium', 9, 1, 10, '2026-12-07 12:58:43'),
(114, 6, 82, 'hard', 1, 1, 15, '2026-12-07 12:59:12'),
(115, 6, 82, 'hard', 1, 1, 15, '2026-12-07 12:59:18'),
(116, 6, 87, 'hard', 1, 1, 15, '2026-12-07 12:59:25'),
(117, 35, 75, 'easy', 1, 1, 8, '2026-12-07 13:29:49'),
(118, 35, 78, 'easy', 1, 1, 8, '2026-12-07 13:29:56'),
(119, 35, 42, 'medium', 5, 1, 10, '2026-12-07 13:30:27'),
(120, 6, 84, 'easy', 1, 1, 8, '2026-12-07 16:39:40'),
(121, 6, 62, 'easy', 1, 1, 8, '2026-12-07 17:20:15'),
(122, 6, 66, 'easy', 4, 1, 8, '2026-12-07 17:20:58');

-- --------------------------------------------------------

--
-- Structure de la table `list_of_game`
--

DROP TABLE IF EXISTS `list_of_game`;
CREATE TABLE IF NOT EXISTS `list_of_game` (
  `id_games` int NOT NULL AUTO_INCREMENT,
  `name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_link` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_link` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_games`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `list_of_game`
--

INSERT INTO `list_of_game` (`id_games`, `name`, `description`, `page_link`, `image_link`) VALUES
(1, 'Pendu', 'Le jeu du pendu est un super jeu, qui mêle reflexion, recherche, anticipation, et connaissance.', 'choix_theme_pendu.php', 'pendu.jpg'),
(2, 'The legend of star wars', 'The legend of star wars vous plonge dans l\'univers connu de star wars avec un point and click qui écris une histoire totallement orignal !', 'the_legend_of_star_wars.php', 'star_wars.png');

-- --------------------------------------------------------

--
-- Structure de la table `scoreboard`
--

DROP TABLE IF EXISTS `scoreboard`;
CREATE TABLE IF NOT EXISTS `scoreboard` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pseudo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `pseudo`, `email`, `password`, `created_at`, `admin`) VALUES
(6, 'tanoxy', 'link@gmail.com', '$2y$10$iuRLYdUqJ6DLHyJBSGne6eOVPy4s854ILY3IsCwsWRqG5NCH4Hulm', '2026-11-13 11:45:40', 0),
(34, 'la_tomatte', 'la_tomatte@gmail.com', '$2y$10$7KFZRy.8KIRZIByv28XW7OuAEgh9IPTGfyNFVIhCI8UlehO32/hJ2', '0000-00-00 00:00:00', 0),
(35, 'nour', 'nour@icloud.com', '$2y$10$fTzBxlRy0/cY12RraF1Et.DnKXVILh.HTttzcVRnQ5nOF/l8pCcA2', '0000-00-00 00:00:00', 0),
(36, 'tyche', 'tyche_inc@icloud.com', '$2y$10$xsauOYaZD20DHZpFowggvuRALBuTuPvZIxMXW59r5kUUrSRfvJNvq', '0000-00-00 00:00:00', 1);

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
) ENGINE=MyISAM AUTO_INCREMENT=209 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `words`
--

INSERT INTO `words` (`id`, `word`, `difficulty`, `theme`, `word_point`) VALUES
(1, 'goron', 'medium', 'zelda', 5),
(2, 'link', 'easy', 'zelda', 3),
(3, 'link', 'medium', 'zelda', 5),
(4, 'ganondorf', 'hard', 'zelda', 8),
(5, 'impa', 'medium', 'zelda', 5),
(6, 'tingle', 'medium', 'zelda', 5),
(7, 'epona', 'medium', 'zelda', 5),
(8, 'triforce', 'easy', 'zelda', 3),
(9, 'Bedrock', 'easy', 'minecraft', 3),
(10, 'Steve', 'hard', 'minecraft', 8),
(11, 'Arcane', 'easy', 'endfield', 3),
(12, 'rossi', 'easy', 'endfield', 3),
(13, 'Alesh', 'medium', 'endfield', 5),
(14, 'estella', 'medium', 'endfield', 5),
(16, 'zelda', 'easy', 'zelda', 3),
(17, 'ganondorf', 'medium', 'zelda', 5),
(18, 'impa', 'easy', 'zelda', 3),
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
(62, 'end', 'hard', 'minecraft', 8),
(63, 'stronghold', 'hard', 'minecraft', 8),
(64, 'mansion', 'medium', 'minecraft', 5),
(65, 'monument', 'medium', 'minecraft', 5),
(66, 'biome', 'easy', 'minecraft', 3),
(67, 'bastion', 'medium', 'minecraft', 5),
(68, 'village', 'medium', 'minecraft', 5),
(69, 'furnace', 'medium', 'minecraft', 5),
(70, 'enchantment', 'hard', 'minecraft', 8),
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
(82, 'endministrator', 'hard', 'endfield', 8),
(83, 'gilberta', 'medium', 'endfield', 5),
(84, 'si', 'hard', 'endfield', 8),
(85, 'typhoeus', 'medium', 'endfield', 5),
(87, 'pogranichnik', 'hard', 'endfield', 8),
(88, 'ardelia', 'medium', 'endfield', 5),
(89, 'yvonne', 'medium', 'endfield', 5),
(90, 'laevatain', 'medium', 'endfield', 5),
(91, 'lifeng', 'medium', 'endfield', 5),
(92, 'ember', 'easy', 'endfield', 3),
(93, 'alesh', 'easy', 'endfield', 3),
(94, 'wulfgard', 'medium', 'endfield', 5),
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
(200, 'Herobrine', 'hard', 'minecraft', 8),
(202, 'hard', 'hard', 'minecraft', 8),
(203, 'elytra', 'hard', 'minecraft', 8),
(205, 'originium', 'easy', 'endfield', 3),
(206, 'endfield', 'easy', 'endfield', 3),
(208, 'xiranite', 'medium', 'endfield', 5);

-- --------------------------------------------------------

--
-- Structure de la table `words_in_waiting`
--

DROP TABLE IF EXISTS `words_in_waiting`;
CREATE TABLE IF NOT EXISTS `words_in_waiting` (
  `id` int NOT NULL AUTO_INCREMENT,
  `word_waiting` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `theme_waiting` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `difficulty_waiting` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `points_waiting` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
