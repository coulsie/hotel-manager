-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : lun. 07 déc. 2026 à 10:42
-- Version du serveur : 11.4.9-MariaDB
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hotel_manager`
--

-- --------------------------------------------------------

--
-- Structure de la table `activity_bookings`
--

DROP TABLE IF EXISTS `activity_bookings`;
CREATE TABLE IF NOT EXISTS `activity_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_activity_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_bookings_hotel_activity_id_foreign` (`hotel_activity_id`),
  KEY `activity_bookings_room_id_foreign` (`room_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_name` varchar(191) DEFAULT NULL,
  `user_role` varchar(80) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(80) NOT NULL,
  `target_label` varchar(191) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_index` (`user_id`),
  KEY `audit_logs_action_index` (`action`),
  KEY `audit_logs_module_index` (`module`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `target_label`, `details`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin', 'admin', 'RAPPEL_ARRIVEE_CLIENT', 'Communication Client', 'RES-00008', 'Rappel J-1 envoyé à Koné Ibrahim (0700112233).', '127.0.0.1', '2026-12-01 13:21:34', '2026-12-01 13:21:34'),
(2, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261203-0001 • Ch. Chambre 103', 'Encaissement de 90 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-03 09:05:48', '2026-12-03 09:05:48'),
(3, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261203-0005 • Ch. Chambre 101', 'Encaissement de 18 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-03 10:15:14', '2026-12-03 10:15:14'),
(4, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261203-0008 • Ch. Chambre 101', 'Encaissement de 27 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-03 14:40:20', '2026-12-03 14:40:20'),
(5, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261204-0001 • Ch. Chambre 111', 'Encaissement de 5 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-04 08:23:03', '2026-12-04 08:23:03'),
(6, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261204-0008 • Ch. Chambre 110', 'Encaissement de 455 500 F CFA (Mode : wave).', '127.0.0.1', '2026-12-04 15:31:59', '2026-12-04 15:31:59'),
(7, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261204-0009 • Ch. Chambre 110', 'Encaissement de 455 500 F CFA (Mode : cash).', '127.0.0.1', '2026-12-04 15:32:21', '2026-12-04 15:32:21'),
(8, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261205-0001 • Ch. Chambre 116', 'Encaissement de 91 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-05 01:08:02', '2026-12-05 01:08:02'),
(9, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261205-0003 • Ch. Chambre 102', 'Encaissement de 95 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-05 21:35:14', '2026-12-05 21:35:14');

-- --------------------------------------------------------

--
-- Structure de la table `billings`
--

DROP TABLE IF EXISTS `billings`;
CREATE TABLE IF NOT EXISTS `billings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `receipt_number` varchar(191) NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_ticket_id` bigint(20) UNSIGNED DEFAULT NULL,
  `space_booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `service_type` varchar(191) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_method` varchar(191) NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `billings_receipt_number_unique` (`receipt_number`),
  KEY `billings_order_id_foreign` (`order_id`),
  KEY `billings_event_ticket_id_foreign` (`event_ticket_id`),
  KEY `room_id` (`room_id`),
  KEY `billings_space_booking_id_foreign` (`space_booking_id`),
  KEY `billings_invoice_id_index` (`invoice_id`),
  KEY `idx_billings_created_at` (`created_at`),
  KEY `idx_billings_status_created_at` (`status`,`created_at`),
  KEY `idx_billings_service_type` (`service_type`)
) ENGINE=MyISAM AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `billings`
--

INSERT INTO `billings` (`id`, `invoice_id`, `receipt_number`, `room_id`, `order_id`, `event_ticket_id`, `space_booking_id`, `service_type`, `amount_paid`, `payment_method`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'REC-20261123-0001', 1, NULL, NULL, NULL, 'room_booking', 11000.00, 'wave', 'completed', '2026-11-23 16:15:30', '2026-11-23 16:29:38'),
(2, NULL, 'REC-20261123-0002', 4, NULL, NULL, NULL, 'room_booking', 125000.00, 'orange_money', 'completed', '2026-11-23 16:32:02', '2026-11-23 16:32:02'),
(3, NULL, 'REC-20261123-0003', 10, NULL, NULL, NULL, 'room_booking', 200000.00, 'cash', 'completed', '2026-11-23 16:43:42', '2026-11-23 16:43:42'),
(4, NULL, 'REC-20261123-0004', 10, NULL, NULL, NULL, 'car_wash', 2500.00, 'cash', 'completed', '2026-11-23 16:45:49', '2026-11-23 16:45:49'),
(5, NULL, 'REC-20261124-0001', 4, NULL, NULL, NULL, 'car_wash', 5000.00, 'cash', 'completed', '2026-11-24 09:43:13', '2026-11-24 09:43:13'),
(6, NULL, 'REC-20261124-0002', 10, 2, NULL, NULL, 'restaurant', 39500.00, 'cash', 'completed', '2026-11-24 09:45:15', '2026-11-24 09:45:15'),
(7, NULL, 'REC-20261124-0003', 1, NULL, NULL, NULL, 'room_booking', 34000.00, 'cash', 'completed', '2026-11-24 11:20:24', '2026-11-24 11:20:24'),
(8, NULL, 'REC-20261124-0004', 1, NULL, NULL, NULL, 'room_booking', 45000.00, 'cash', 'completed', '2026-11-24 11:27:21', '2026-11-24 11:27:21'),
(9, NULL, 'REC-20261124-0005', 4, 1, NULL, NULL, 'restaurant', 24500.00, 'cash', 'completed', '2026-11-24 11:31:46', '2026-11-24 11:31:46'),
(10, NULL, 'REC-20261124-0006', 2, NULL, NULL, NULL, 'room_booking', 120000.00, 'cash', 'completed', '2026-11-24 13:13:13', '2026-11-24 13:13:13'),
(11, NULL, 'REC-20261124-0007', 1, 3, NULL, NULL, 'restaurant', 73000.00, 'cash', 'completed', '2026-11-24 15:09:48', '2026-11-24 15:09:48'),
(12, NULL, 'REC-20261124-0008', 4, NULL, NULL, NULL, 'pressing', 7000.00, 'cash', 'completed', '2026-11-24 15:11:52', '2026-11-24 15:11:52'),
(13, NULL, 'REC-20261124-0009', 4, NULL, NULL, 1, 'coworking', 75000.00, 'cash', 'completed', '2026-11-24 15:16:39', '2026-11-24 15:16:39'),
(14, NULL, 'REC-20261125-0001', 4, NULL, NULL, NULL, 'room_booking', 111000.00, 'cash', 'completed', '2026-11-25 10:38:30', '2026-11-25 10:38:30'),
(15, NULL, 'REC-20261125-0002', NULL, NULL, NULL, 2, 'coworking', 25000.00, 'wave', 'completed', '2026-11-25 13:17:44', '2026-11-25 13:17:44'),
(16, NULL, 'REC-20261125-0003', NULL, NULL, NULL, 3, 'coworking', 10000.00, 'cash', 'completed', '2026-11-25 13:24:59', '2026-11-25 13:24:59'),
(23, NULL, 'REC-20261130-0007', NULL, NULL, NULL, 4, 'seminaire', 250000.00, 'cash', 'completed', '2026-11-30 15:17:49', '2026-11-30 15:17:49'),
(22, NULL, 'REC-20261130-0006', 4, NULL, NULL, NULL, 'room_booking', 75000.00, 'cash', 'completed', '2026-11-30 15:16:21', '2026-11-30 15:16:21'),
(21, NULL, 'REC-20261130-0005', 10, NULL, NULL, NULL, 'room_booking', 75000.00, 'cash', 'completed', '2026-11-30 14:00:21', '2026-11-30 14:00:21'),
(20, NULL, 'REC-20261130-0004', NULL, NULL, NULL, 5, 'seminaire', 200000.00, 'cash', 'completed', '2026-11-30 13:19:32', '2026-11-30 13:19:32'),
(24, NULL, 'REC-20261130-0008', NULL, NULL, NULL, 2, 'coworking', 62500.00, 'cash', 'completed', '2026-11-30 15:17:53', '2026-11-30 15:17:53'),
(25, NULL, 'REC-20261130-0009', NULL, NULL, NULL, 3, 'coworking', 42500.00, 'cash', 'completed', '2026-11-30 15:17:57', '2026-11-30 15:17:57'),
(26, NULL, 'REC-20261130-0010', NULL, NULL, NULL, 5, 'seminaire', 252500.00, 'cash', 'completed', '2026-11-30 15:18:01', '2026-11-30 15:18:01'),
(27, NULL, 'REC-20261130-0011', 2, NULL, NULL, NULL, 'room_booking', 180000.00, 'cash', 'completed', '2026-11-30 15:19:03', '2026-11-30 15:19:03'),
(28, NULL, 'REC-20261130-0012', 1, NULL, NULL, NULL, 'room_booking', 45000.00, 'cash', 'completed', '2026-11-30 15:23:16', '2026-11-30 15:23:16'),
(29, NULL, 'REC-20261130-0013', 11, NULL, NULL, NULL, 'room_booking', 25000.00, 'cash', 'completed', '2026-11-30 15:23:31', '2026-11-30 15:23:31'),
(30, NULL, 'REC-20261130-0014', 10, NULL, NULL, NULL, 'room_booking', 100000.00, 'cash', 'completed', '2026-11-30 15:24:13', '2026-11-30 15:24:13'),
(31, NULL, 'REC-20261201-0001', 1, NULL, NULL, NULL, 'room_booking', 72000.00, 'mtn_momo', 'completed', '2026-12-01 08:48:57', '2026-12-01 08:48:57'),
(32, NULL, 'REC-20261201-0002', 13, NULL, NULL, NULL, 'reservation_deposit', 50000.00, 'wave', 'completed', '2026-12-01 09:42:19', '2026-12-01 09:42:19'),
(33, NULL, 'REC-20261201-0003', 4, NULL, NULL, NULL, 'reservation_deposit', 75000.00, 'wave', 'completed', '2026-12-01 09:42:19', '2026-12-01 09:42:19'),
(34, NULL, 'REC-20261201-0004', 4, 4, NULL, NULL, 'restaurant', 96000.00, 'cash', 'completed', '2026-12-01 09:56:10', '2026-12-01 09:56:10'),
(35, NULL, 'REC-20261201-0005', 4, NULL, NULL, NULL, 'show_ticket', 100000.00, 'cash', 'completed', '2026-12-01 10:39:07', '2026-12-01 10:39:07'),
(36, NULL, 'REC-20261201-0006', NULL, NULL, NULL, 6, 'coworking', 25000.00, 'cash', 'completed', '2026-12-01 11:13:21', '2026-12-01 11:13:21'),
(37, NULL, 'REC-20261201-0007', NULL, NULL, NULL, 6, 'coworking', 50000.00, 'cash', 'completed', '2026-12-01 11:13:54', '2026-12-01 11:13:54'),
(38, NULL, 'REC-20261201-0008', NULL, NULL, NULL, 7, 'seminaire', 55000.00, 'card', 'completed', '2026-12-01 11:25:12', '2026-12-01 11:25:12'),
(39, NULL, 'REC-20261201-0009', NULL, NULL, NULL, 8, 'coworking', 215000.00, 'cash', 'completed', '2026-12-01 14:36:37', '2026-12-01 14:36:37'),
(40, NULL, 'REC-20261201-0010', 10, NULL, NULL, NULL, 'room_booking', 80000.00, 'cash', 'completed', '2026-12-01 15:34:22', '2026-12-03 16:08:01'),
(41, NULL, 'REC-20261203-0001', 3, NULL, NULL, NULL, 'room_booking', 90000.00, 'cash', 'completed', '2026-12-03 09:05:48', '2026-12-03 09:05:48'),
(42, NULL, 'REC-20261203-0002', NULL, 5, NULL, NULL, 'restaurant', 68500.00, 'cash', 'completed', '2026-12-03 09:09:59', '2026-12-03 09:09:59'),
(43, NULL, 'REC-20261203-0003', NULL, NULL, NULL, 8, 'coworking', 200000.00, 'cash', 'completed', '2026-12-03 09:10:15', '2026-12-03 09:10:15'),
(44, NULL, 'REC-20261203-0004', NULL, NULL, NULL, 7, 'seminaire', 35000.00, 'cash', 'completed', '2026-12-03 09:10:27', '2026-12-03 09:10:27'),
(45, NULL, 'REC-20261203-0005', 1, NULL, NULL, NULL, 'room_booking', 18000.00, 'cash', 'completed', '2026-12-03 10:15:14', '2026-12-03 10:15:14'),
(46, NULL, 'REC-20261203-0006', 1, NULL, NULL, NULL, 'room_booking', 18000.00, 'wave', 'completed', '2026-12-03 11:30:59', '2026-12-03 11:30:59'),
(47, NULL, 'REC-20261203-0007', 11, NULL, NULL, NULL, 'room_booking', 25000.00, 'cash', 'completed', '2026-12-03 12:58:05', '2026-12-03 12:58:05'),
(48, NULL, 'REC-20261203-0008', 1, NULL, NULL, NULL, 'room_booking', 27000.00, 'cash', 'completed', '2026-12-03 14:40:20', '2026-12-03 14:40:20'),
(49, NULL, 'REC-20261204-0001', 11, NULL, NULL, NULL, 'room_booking', 5000.00, 'cash', 'completed', '2026-12-04 08:23:03', '2026-12-04 08:23:03'),
(50, NULL, 'REC-20261204-0002', 16, NULL, NULL, NULL, 'room_booking', 215000.00, 'card', 'completed', '2026-12-04 09:24:22', '2026-12-04 09:24:22'),
(51, NULL, 'REC-20261204-0003', 10, 6, NULL, NULL, 'restaurant', 45000.00, 'cash', 'completed', '2026-12-04 09:25:22', '2026-12-04 09:25:22'),
(52, NULL, 'REC-20261204-0004', NULL, NULL, 11, NULL, 'show_ticket', 500000.00, 'wave', 'completed', '2026-12-04 12:20:52', '2026-12-04 12:20:52'),
(53, NULL, 'REC-20261204-0005', NULL, NULL, 11, NULL, 'show_ticket', 200000.00, 'mtn_momo', 'completed', '2026-12-04 12:31:17', '2026-12-04 12:31:17'),
(54, NULL, 'REC-20261204-0006', NULL, NULL, 12, NULL, 'show_ticket', 1800000.00, 'wave', 'completed', '2026-12-04 12:47:50', '2026-12-04 12:47:50'),
(55, NULL, 'REC-20261204-0007', NULL, NULL, 11, NULL, 'show_ticket', 500000.00, 'orange_money', 'completed', '2026-12-04 13:35:30', '2026-12-04 13:35:30'),
(56, 15, 'REC-20261204-0008', 10, NULL, NULL, NULL, 'room_booking', 455500.00, 'wave', 'completed', '2026-12-04 15:31:59', '2026-12-06 13:24:23'),
(57, 14, 'REC-20261204-0009', 10, NULL, NULL, NULL, 'room_booking', 455500.00, 'cash', 'completed', '2026-12-04 15:32:21', '2026-12-06 13:07:28'),
(58, NULL, 'REC-20261204-0010', NULL, NULL, 12, NULL, 'show_ticket', 270000.00, 'orange_money', 'completed', '2026-12-04 18:59:55', '2026-12-04 18:59:55'),
(59, NULL, 'REC-20261205-0001', 16, NULL, NULL, NULL, 'room_booking', 91000.00, 'cash', 'completed', '2026-12-05 01:08:02', '2026-12-05 01:08:02'),
(60, NULL, 'REC-20261205-0002', 2, NULL, NULL, NULL, 'room_booking', 55000.00, 'cash', 'completed', '2026-12-05 21:34:37', '2026-12-05 21:34:37'),
(61, NULL, 'REC-20261205-0003', 2, NULL, NULL, NULL, 'room_booking', 95000.00, 'cash', 'completed', '2026-12-05 21:35:14', '2026-12-05 21:35:14'),
(62, 13, 'REC-20261206-0001', 2, 10, NULL, NULL, 'restaurant', 114500.00, 'cash', 'completed', '2026-12-06 11:59:57', '2026-12-06 13:03:46'),
(63, NULL, 'REC-20261206-0002', NULL, 11, NULL, NULL, 'restaurant', 87500.00, 'cash', 'completed', '2026-12-06 12:06:33', '2026-12-06 12:06:33'),
(64, 16, 'REC-20261207-0001', NULL, 12, NULL, NULL, 'restaurant', 59000.00, 'cash', 'completed', '2026-12-07 09:57:46', '2026-12-07 09:58:38'),
(65, 17, 'REC-20261207-0002', NULL, NULL, NULL, NULL, 'pressing', 11000.00, 'cash', 'completed', '2026-12-07 10:04:20', '2026-12-07 10:05:59'),
(66, 18, 'REC-20261207-0003', NULL, NULL, NULL, NULL, 'car_wash', 7500.00, 'cash', 'completed', '2026-12-07 10:07:06', '2026-12-07 10:07:49');

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:22:{i:0;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:15:\"voir_audit_logs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:1;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:15:\"modifier_tarifs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:2;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:14:\"supprimer_recu\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:3;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:17:\"configurer_salles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:4;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:17:\"gerer_conferences\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:14:\"voir_dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:6;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:13:\"gerer_checkin\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:7;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:8:\"voir_iot\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:8;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:13:\"voir_chambres\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:9;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:12:\"gerer_menage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:18:\"gerer_restauration\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:11;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:14:\"gerer_services\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:13:\"gerer_encours\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:13;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:16:\"voir_grand_livre\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:14:\"voir_rapport_z\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:15;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:17:\"gerer_billetterie\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:9:\"voir_rack\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:15:\"gerer_activites\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:14:\"gerer_depenses\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:19;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:11:\"gerer_stock\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:9:\"gerer_crm\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:21;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:8:\"gerer_rh\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:4:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:14:\"receptionniste\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:12:\"restauration\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:11:\"gouvernante\";s:1:\"c\";s:3:\"web\";}}}', 1796644615);

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `companies`
--

DROP TABLE IF EXISTS `companies`;
CREATE TABLE IF NOT EXISTS `companies` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `negotiated_discount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `conference_spaces`
--

DROP TABLE IF EXISTS `conference_spaces`;
CREATE TABLE IF NOT EXISTS `conference_spaces` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category` enum('reunion','seminaire','coworking') NOT NULL DEFAULT 'reunion',
  `capacity` int(10) UNSIGNED NOT NULL DEFAULT 10,
  `hourly_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `half_day_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `full_day_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `equipments` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `conference_spaces`
--

INSERT INTO `conference_spaces` (`id`, `name`, `category`, `capacity`, `hourly_rate`, `half_day_rate`, `full_day_rate`, `equipments`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Salle Exécutive Lagune', 'reunion', 16, 15000.00, 50000.00, 90000.00, 'Écran TV 75\", Visioconférence, Wi-Fi Fibre, Tableau blanc', 1, '2026-11-24 13:36:41', '2026-11-24 13:36:41'),
(2, 'Grand Auditorium Ébène', 'seminaire', 80, 40000.00, 150000.00, 250000.00, 'Vidéoprojecteur HD, Sonorisation + 2 micros sans fil, Climatisation, Estrade', 1, '2026-11-24 13:36:41', '2026-11-24 13:36:41'),
(3, 'Espace Coworking Horizon', 'coworking', 25, 2500.00, 8000.00, 15000.00, 'Poste individuel, Fibre optique haut débit, Prises électriques, Accès café', 1, '2026-11-24 13:36:41', '2026-11-24 13:36:41');

-- --------------------------------------------------------

--
-- Structure de la table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `full_name` varchar(191) NOT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) NOT NULL DEFAULT 'Ivoirienne',
  `vip_level` enum('standard','regular','vip') NOT NULL DEFAULT 'standard',
  `preferences` text DEFAULT NULL,
  `id_type` varchar(255) NOT NULL DEFAULT 'CNI',
  `id_card_number` varchar(191) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_company_id_foreign` (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `customers`
--

INSERT INTO `customers` (`id`, `company_id`, `full_name`, `phone`, `email`, `nationality`, `vip_level`, `preferences`, `id_type`, `id_card_number`, `address`, `notes`, `created_at`, `updated_at`) VALUES
(1, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-11-04 10:48:04', '2026-11-04 10:48:04'),
(2, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-04 11:26:29', '2026-11-04 11:26:29'),
(3, NULL, 'KONE NAFATA', '0102034568', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 24513578925', NULL, NULL, '2026-11-04 14:08:50', '2026-11-04 14:08:50'),
(4, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-11-04 14:52:48', '2026-11-04 14:52:48'),
(5, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-04 15:05:01', '2026-11-04 15:05:01'),
(6, NULL, 'KONE NAFATA', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 24513578925', NULL, NULL, '2026-11-11 11:27:57', '2026-11-11 11:27:57'),
(7, NULL, 'Yoro Sylvanus', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI21245', NULL, NULL, '2026-11-11 11:44:29', '2026-11-11 11:44:29'),
(8, NULL, 'Kouadio Seraphin', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-11 12:00:54', '2026-11-11 12:00:54'),
(9, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-11-11 12:50:38', '2026-11-11 12:50:38'),
(10, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-11 13:11:52', '2026-11-11 13:11:52'),
(11, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-11-11 13:31:24', '2026-11-11 13:31:24'),
(12, NULL, 'KONE NAFATA', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-11 13:33:21', '2026-11-11 13:33:21'),
(13, NULL, 'Kouadio Seraphin', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 24513578925', NULL, NULL, '2026-11-11 13:34:33', '2026-11-11 13:34:33'),
(14, NULL, 'COULIBALY YOUSSEF', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-11-11 13:40:01', '2026-11-11 13:40:01'),
(15, NULL, 'KONE YAYA', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-11 13:41:05', '2026-11-11 13:41:05'),
(16, NULL, 'Koffi Samption', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 24513578925', NULL, NULL, '2026-11-11 13:57:48', '2026-11-11 13:57:48'),
(17, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-11-11 14:22:09', '2026-11-11 14:22:09'),
(18, NULL, 'KONE NAFATA', '0102034568', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-11 14:22:59', '2026-11-11 14:22:59'),
(19, NULL, 'Kouadio Seraphin', '0102034568', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI21245', NULL, NULL, '2026-11-11 14:41:10', '2026-11-11 14:41:10'),
(20, NULL, 'Amara Kanté', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-12 14:32:48', '2026-11-12 14:32:48'),
(21, NULL, 'Abade Luc Romuald', '0725435689', NULL, 'Ivoirienne', 'standard', NULL, 'Passeport', 'CI001248', NULL, NULL, '2026-11-13 10:40:18', '2026-11-13 10:40:18'),
(22, NULL, 'Kouamé Jean-Marc', '07 89 45 12 36', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CI-00984521', NULL, NULL, '2026-11-17 08:27:28', '2026-11-17 08:27:28'),
(23, NULL, 'Ablasse Ouédraogo', '0407050602', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CI0012345', NULL, NULL, '2026-11-23 16:15:30', '2026-11-23 16:15:30'),
(24, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-23 16:32:02', '2026-11-23 16:32:02'),
(25, NULL, 'Kouadio Seraphin', '0143677424', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-11-23 16:43:42', '2026-11-23 16:43:42'),
(26, NULL, 'Koné Mariam', '0124536966', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni21022', NULL, NULL, '2026-11-24 13:12:45', '2026-11-24 13:12:45'),
(27, NULL, 'Coulibaly Sie Yacouba', '0407050602', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', NULL, NULL, NULL, '2026-11-27 13:59:16', '2026-11-27 13:59:16'),
(28, NULL, 'Yao Théophile', '0707584639', 'theoyao@gmail.com', 'Ivoirienne', 'standard', NULL, 'CNI', NULL, 'Paris', 'Client inscrit via réservation en ligne (Site Web)', '2026-11-27 14:36:55', '2026-11-27 14:36:55'),
(29, NULL, 'Agodio Toti Lazarre', '0412356894', 'lazearretoti@gmail.com', 'Ivoirienne', 'standard', NULL, 'CNI', NULL, 'Amsterdam', 'Client inscrit via réservation en ligne (Site Web)', '2026-11-30 09:48:02', '2026-11-30 09:48:02'),
(30, NULL, 'Koné Ibrahim', '0700112233', 'ibrahimkone@gmail.com', 'Ivoirienne', 'standard', NULL, 'CNI', NULL, 'Divo', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-01 09:32:30', '2026-12-01 09:32:30'),
(31, NULL, 'Ettien Franck', '2012365498', 'fracke@gmail.com', 'Ivoirienne', 'standard', NULL, 'CNI', NULL, 'Duékou', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-01 09:35:18', '2026-12-01 09:35:18'),
(32, NULL, 'Silué Yaya', '0504062456', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 001245678', NULL, NULL, '2026-12-03 11:30:59', '2026-12-03 11:30:59'),
(33, NULL, 'Amara Kanté', '0102034568', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNI 123333', NULL, NULL, '2026-12-03 12:58:05', '2026-12-03 12:58:05'),
(34, NULL, 'Raoul Yassoungo', '120425637', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'CNi241', NULL, NULL, '2026-12-04 09:24:22', '2026-12-04 09:24:22'),
(35, NULL, 'Kone Guy Richard', '0707967509', 'guyrichardkone@gmail.com', 'Ivoirienne', 'standard', NULL, 'CNI', NULL, 'Songon', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-04 18:54:35', '2026-12-04 18:54:35'),
(36, NULL, 'Jules Yéboua', '0145789623', NULL, 'Ivoirienne', 'standard', NULL, 'CNI', 'cni2358588', NULL, NULL, '2026-12-05 21:34:37', '2026-12-05 21:34:37');

-- --------------------------------------------------------

--
-- Structure de la table `events`
--

DROP TABLE IF EXISTS `events`;
CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `show_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `performance_date` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `events_show_id_foreign` (`show_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `events`
--

INSERT INTO `events` (`id`, `show_id`, `title`, `description`, `performance_date`, `created_at`, `updated_at`) VALUES
(1, 1, 'Grand Concert Concert d\'Ouverture', NULL, '2026-10-31 20:00:00', '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(2, 1, 'Concert gadji celi', 'cfvg', '2026-11-05 20:30:00', '2026-11-02 11:35:44', '2026-11-02 14:06:49'),
(3, 1, 'concert Ismael Isaac', 'cvbbg', '2026-11-28 16:40:00', '2026-11-02 11:40:54', '2026-11-09 15:04:00'),
(4, 1, 'Concerto de Fin d\'année', 'gghgh', '2026-12-31 23:00:00', '2026-12-01 10:14:35', '2026-12-01 10:14:35');

-- --------------------------------------------------------

--
-- Structure de la table `event_inquiries`
--

DROP TABLE IF EXISTS `event_inquiries`;
CREATE TABLE IF NOT EXISTS `event_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `space_type` varchar(100) NOT NULL,
  `event_date` date NOT NULL,
  `guests_count` int(11) NOT NULL DEFAULT 20,
  `full_name` varchar(191) NOT NULL,
  `phone` varchar(191) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `company_name` varchar(191) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `room_rental_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `coffee_count` int(11) NOT NULL DEFAULT 0,
  `coffee_unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `coffee_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `restaurant_count` int(11) NOT NULL DEFAULT 0,
  `restaurant_unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `restaurant_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `package_count` int(11) NOT NULL DEFAULT 0,
  `package_unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `package_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `catering_unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `catering_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `equipment_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `quoted_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `admin_notes` text DEFAULT NULL,
  `quoted_at` timestamp NULL DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `event_inquiries`
--

INSERT INTO `event_inquiries` (`id`, `space_type`, `event_date`, `guests_count`, `full_name`, `phone`, `email`, `company_name`, `details`, `room_rental_fee`, `coffee_count`, `coffee_unit_price`, `coffee_total`, `restaurant_count`, `restaurant_unit_price`, `restaurant_total`, `package_count`, `package_unit_price`, `package_total`, `catering_unit_price`, `catering_fee`, `equipment_fee`, `quoted_total`, `admin_notes`, `quoted_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Espace Coworking & Réunions', '2026-12-03', 20, 'KJules N\'guettia', '0102035859', NULL, NULL, 'Pause Café', 125000.00, 15, 1000.00, 15000.00, 15, 5000.00, 75000.00, 15, 5000.00, 75000.00, 0.00, 90000.00, 125000.00, 415000.00, NULL, '2026-11-30 13:18:51', 'confirmed', '2026-11-30 10:18:27', '2026-12-01 14:36:37'),
(2, 'Salle de Conférence & Séminaire', '2026-12-02', 30, 'Zamble bi balo', '0102010201', NULL, NULL, 'pause cafe', 100000.00, 55, 1000.00, 55000.00, 55, 2500.00, 137500.00, 55, 2000.00, 110000.00, 0.00, 192500.00, 50000.00, 452500.00, NULL, '2026-11-30 12:39:26', 'confirmed', '2026-11-30 11:28:21', '2026-11-30 13:19:32'),
(3, 'Espace Coworking & Réunions', '2026-12-04', 25, 'Aké Siméon', '0101010204', NULL, NULL, NULL, 0.00, 50, 15000.00, 750000.00, 25, 2500.00, 62500.00, 25, 5000.00, 125000.00, 0.00, 812500.00, 0.00, 937500.00, NULL, '2026-12-01 14:33:10', 'contacted', '2026-12-01 14:32:16', '2026-12-01 14:33:10');

-- --------------------------------------------------------

--
-- Structure de la table `event_tickets`
--

DROP TABLE IF EXISTS `event_tickets`;
CREATE TABLE IF NOT EXISTS `event_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_type` varchar(191) NOT NULL,
  `total_capacity` int(11) NOT NULL,
  `available_seats` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_tickets_event_id_foreign` (`event_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `event_tickets`
--

INSERT INTO `event_tickets` (`id`, `event_id`, `ticket_type`, `total_capacity`, `available_seats`, `price`, `created_at`, `updated_at`) VALUES
(10, 3, 'populaire', 3000, 3000, 10000.00, '2026-11-09 15:04:00', '2026-11-09 15:04:00'),
(11, 4, 'honneurs', 25, 12, 100000.00, '2026-12-01 10:14:35', '2026-12-04 13:35:30'),
(9, 3, 'honneurs', 50, 50, 100000.00, '2026-11-09 15:04:00', '2026-11-12 09:40:13'),
(8, 3, 'vip', 150, 150, 50000.00, '2026-11-09 15:04:00', '2026-11-09 15:22:25'),
(12, 4, 'vip', 25, 2, 90000.00, '2026-12-01 10:14:35', '2026-12-04 18:59:55'),
(13, 4, 'gratuit', 2, 2, 20000.00, '2026-12-01 10:14:35', '2026-12-01 10:14:35'),
(14, 4, 'populaire', 7500, 7500, 148.00, '2026-12-01 10:14:35', '2026-12-01 10:14:35');

-- --------------------------------------------------------

--
-- Structure de la table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `voucher_number` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Espèces',
  `beneficiary` varchar(255) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `expense_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expenses_voucher_number_unique` (`voucher_number`) USING HASH,
  KEY `expenses_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `expenses`
--

INSERT INTO `expenses` (`id`, `voucher_number`, `category`, `description`, `amount`, `payment_method`, `beneficiary`, `reference`, `user_id`, `expense_date`, `created_at`, `updated_at`) VALUES
(1, 'DEP-20261201-001', 'autre', 'Avance sur salaire : Coulibaly Youssef (Acompte)', 25000.00, 'Espèces', 'Coulibaly Youssef', 'RH-AVANCE', 1, '2026-12-01', '2026-12-01 11:30:51', '2026-12-01 11:30:51'),
(2, 'DEP-20261204-083012-CXGH', 'Maintenance & Réparations', 'Maintenance Chambre Chambre 104 (Kone moussa (Frigoriste)) : Remplacement de condensateur', 25000.00, 'cash', NULL, NULL, 1, '2026-12-04', '2026-12-04 08:30:12', '2026-12-04 08:30:12'),
(3, 'DEP-20261204-092204-NXIB', 'Maintenance & Réparations', 'Maintenance Chambre Chambre 106 (Équipe Technique) : Remplacement Climatiseur', 150000.00, 'cash', NULL, NULL, 1, '2026-12-04', '2026-12-04 09:22:04', '2026-12-04 09:22:04');

-- --------------------------------------------------------

--
-- Structure de la table `extra_services`
--

DROP TABLE IF EXISTS `extra_services`;
CREATE TABLE IF NOT EXISTS `extra_services` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` enum('pressing','car_wash') NOT NULL,
  `service_name` varchar(191) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(191) DEFAULT NULL,
  `work_status` enum('pending','ready') NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `extra_services_room_id_foreign` (`room_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `extra_services`
--

INSERT INTO `extra_services` (`id`, `category`, `service_name`, `quantity`, `unit_price`, `total_amount`, `room_id`, `customer_name`, `work_status`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, 'car_wash', 'SUV', 1, 2500.00, 2500.00, 10, NULL, 'ready', 'paid', '2026-11-23 16:45:29', '2026-11-30 15:11:24'),
(2, 'car_wash', 'SUV', 2, 2500.00, 5000.00, 4, NULL, 'ready', 'paid', '2026-11-23 16:46:39', '2026-11-30 15:11:26'),
(3, 'pressing', 'Ensemble costume', 3, 2000.00, 6000.00, 4, NULL, 'ready', 'paid', '2026-11-24 10:40:55', '2026-11-30 15:11:27'),
(4, 'pressing', 'Pantalon', 5, 1000.00, 5000.00, 4, NULL, 'ready', 'paid', '2026-11-24 10:41:18', '2026-11-30 15:11:28'),
(5, 'pressing', 'Chemise', 7, 1000.00, 7000.00, 4, NULL, 'ready', 'paid', '2026-11-24 10:41:29', '2026-11-30 15:11:29'),
(6, 'pressing', 'Pantalon', 11, 1000.00, 11000.00, NULL, 'Touré Mamadou', 'pending', 'paid', '2026-12-07 10:04:14', '2026-12-07 10:04:20'),
(7, 'car_wash', 'SUV', 3, 2500.00, 7500.00, NULL, 'Touré Mamadou', 'pending', 'paid', '2026-12-07 10:06:43', '2026-12-07 10:07:06');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_failed_at_index` (`failed_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `gallery_items`
--

DROP TABLE IF EXISTS `gallery_items`;
CREATE TABLE IF NOT EXISTS `gallery_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` varchar(50) NOT NULL,
  `title` varchar(191) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `category`, `title`, `description`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'chambres', 'Suite VIP & Salon Privé', 'Espace salon, bureau exécutif et literie King Size', 'rooms/suite-vip.jpg', 1, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(2, 'chambres', 'Chambre Luxe & Confort', 'Ambiance feutrée, TV Smart et espace détente', 'rooms/luxe.jpg', 2, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(3, 'restaurant', 'Restaurant Gastronomique', 'Cuisine locale et internationale, service continu & room service', 'gallery/restaurant.jpg', 3, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(4, 'piscine', 'Piscine & Espace Détente', 'Bassin extérieur, transats et rafraîchissements au bar', 'gallery/piscine.jpg', 4, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(5, 'salles', 'Salle de Conférence & Séminaire', 'Équipement audiovisuel complet, vidéoprojecteur et Wi-Fi', 'gallery/seminaire.jpg', 5, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(6, 'salles', 'Espace Coworking & Réunions', 'Postes connectés, pauses café et climatisation', 'gallery/coworking.jpg', 6, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(7, 'spectacle', 'Salle de Spectacle & Concerts', 'Scène équipée, soirées culturelles et galas', 'gallery/spectacle.jpg', 7, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(8, 'restaurant', 'Hall d\'Accueil & Réception', 'Accueil personnalisé 24h/24 et conciergerie', 'gallery/reception.jpg', 8, '2026-11-27 14:21:29', '2026-11-27 14:21:29');

-- --------------------------------------------------------

--
-- Structure de la table `hotel_activities`
--

DROP TABLE IF EXISTS `hotel_activities`;
CREATE TABLE IF NOT EXISTS `hotel_activities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(255) NOT NULL DEFAULT 'forfait',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `hotel_activities`
--

INSERT INTO `hotel_activities` (`id`, `category`, `name`, `price`, `unit`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'piscine', 'Pass Piscine Journée + Transat', 10000.00, 'personne', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11'),
(2, 'spa', 'Massage Relaxant (1h)', 25000.00, 'séance', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11'),
(4, 'seminaire', 'Location Salle de Séminaire Équipée', 150000.00, 'journée', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11'),
(5, 'navette', 'Navette Aéroport Félix Houphouët-Boigny', 15000.00, 'trajet', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11');

-- --------------------------------------------------------

--
-- Structure de la table `hotel_settings`
--

DROP TABLE IF EXISTS `hotel_settings`;
CREATE TABLE IF NOT EXISTS `hotel_settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_name` varchar(255) NOT NULL DEFAULT 'Hotel Manager Resort',
  `address` text DEFAULT NULL,
  `phones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`phones`)),
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `ncc` varchar(255) DEFAULT NULL,
  `rccm` varchar(255) DEFAULT NULL,
  `vat_rate` decimal(5,2) NOT NULL DEFAULT 18.00,
  `tourist_tax_per_night` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bank_accounts` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bank_accounts`)),
  `fne_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `fne_mode` enum('mock','sandbox','production') NOT NULL DEFAULT 'mock',
  `fne_api_url` varchar(255) DEFAULT NULL,
  `fne_api_key` text DEFAULT NULL,
  `fne_point_of_sale` varchar(255) NOT NULL DEFAULT 'CAISSE-01',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `hotel_settings`
--

INSERT INTO `hotel_settings` (`id`, `hotel_name`, `address`, `phones`, `email`, `website`, `logo`, `ncc`, `rccm`, `vat_rate`, `tourist_tax_per_night`, `bank_accounts`, `fne_enabled`, `fne_mode`, `fne_api_url`, `fne_api_key`, `fne_point_of_sale`, `created_at`, `updated_at`) VALUES
(1, 'Grand Hôtel Lagune Abidjan', 'Boulevard Lagunaire, Cocody, Abidjan', '[\"\\u2022 +225 0707 58 43 96\",\"+225 05 84 36 58 58\"]', 'reception@grandhotellagune.ci', 'https://grandhotellagune.ci', 'logos/0tDj8iAXDQudFHakI8geiZDRACN4EiNKPqDXc1CT.jpg', '1948520 K', 'CI-ABJ-2026-B-12345', 18.00, 1500.00, '[{\"bank\":\"NSIA Banque CI\",\"iban\":\"CI93 CI04 2012 3400 5678 9012 34\"},{\"bank\":\"SGBCI\",\"iban\":\"CI93 CI00 8011 1100 2233 4455 66\"}]', 1, 'mock', NULL, NULL, 'CAISSE-01', '2026-12-05 00:12:43', '2026-12-07 10:22:23');

-- --------------------------------------------------------

--
-- Structure de la table `housekeepers`
--

DROP TABLE IF EXISTS `housekeepers`;
CREATE TABLE IF NOT EXISTS `housekeepers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `housekeepers`
--

INSERT INTO `housekeepers` (`id`, `full_name`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Koné Mariam', '047581233', 1, '2026-11-13 14:32:25', '2026-11-13 14:32:25'),
(2, 'Assetou Sawadogo', '0124536966', 1, '2026-11-13 14:32:58', '2026-11-13 14:32:58'),
(3, 'Agnero gertrude', '012345678', 1, '2026-11-13 14:33:16', '2026-11-13 14:33:16'),
(4, 'Kouassi Aya Brigitte', '07 08 11 22 33', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(5, 'Traoré Aminata', '05 44 55 66 77', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(6, 'Yao Adjoua Clarisse', '01 02 03 04 05', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(7, 'Diabaté Fatoumata', '07 58 96 32 14', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(8, 'Bamba Souleymane', '05 88 77 66 55', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58');

-- --------------------------------------------------------

--
-- Structure de la table `housekeeping_logs`
--

DROP TABLE IF EXISTS `housekeeping_logs`;
CREATE TABLE IF NOT EXISTS `housekeeping_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `housekeeper_name` varchar(255) DEFAULT NULL,
  `action_type` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `housekeeping_logs_room_id_foreign` (`room_id`),
  KEY `housekeeping_logs_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `housekeeping_logs`
--

INSERT INTO `housekeeping_logs` (`id`, `room_id`, `user_id`, `housekeeper_name`, `action_type`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-11-27 08:09:58', '2026-11-27 08:09:58'),
(2, 4, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-11-27 08:10:00', '2026-11-27 08:10:00'),
(3, 2, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-01 11:54:39', '2026-12-01 11:54:39'),
(4, 10, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-01 11:54:45', '2026-12-01 11:54:45'),
(5, 11, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-01 11:54:48', '2026-12-01 11:54:48'),
(6, 3, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 09:15:21', '2026-12-03 09:15:21'),
(7, 13, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 09:15:24', '2026-12-03 09:15:24'),
(8, 1, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 10:16:40', '2026-12-03 10:16:40'),
(9, 4, 1, NULL, 'maintenance_report', '[Urgent] Incident Technique : Climatiseur', '2026-12-03 16:06:48', '2026-12-03 16:06:48'),
(10, 1, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 16:08:58', '2026-12-03 16:08:58'),
(11, 11, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-04 08:25:20', '2026-12-04 08:25:20'),
(12, 4, 1, 'Kone moussa (Frigoriste)', 'maintenance_resolved', 'Réparation terminée (Kone moussa (Frigoriste)) : Remplacement de condensateur • Coût pièces/intervention : 25 000 F CFA', '2026-12-04 08:26:26', '2026-12-04 08:26:26'),
(13, 4, 1, 'Kone moussa (Frigoriste)', 'maintenance_resolved', 'Réparation terminée (Kone moussa (Frigoriste)) : Remplacement de condensateur • Coût pièces/intervention : 25 000 F CFA', '2026-12-04 08:30:12', '2026-12-04 08:30:12'),
(14, 4, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-04 09:00:28', '2026-12-04 09:00:28'),
(15, 6, 1, 'Équipe Technique', 'maintenance_resolved', 'Réparation terminée (Équipe Technique) : Remplacement Climatiseur • Coût pièces/intervention : 150 000 F CFA', '2026-12-04 09:22:04', '2026-12-04 09:22:04'),
(16, 6, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-04 09:29:14', '2026-12-04 09:29:14');

-- --------------------------------------------------------

--
-- Structure de la table `housekeeping_schedules`
--

DROP TABLE IF EXISTS `housekeeping_schedules`;
CREATE TABLE IF NOT EXISTS `housekeeping_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `work_date` date NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `housekeeper_id` bigint(20) UNSIGNED NOT NULL,
  `task_type` varchar(255) NOT NULL DEFAULT 'daily',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `housekeeping_schedules_work_date_room_id_unique` (`work_date`,`room_id`),
  KEY `housekeeping_schedules_room_id_foreign` (`room_id`),
  KEY `housekeeping_schedules_housekeeper_id_foreign` (`housekeeper_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(255) NOT NULL,
  `reservation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cashier_name` varchar(255) DEFAULT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_ncc` varchar(255) DEFAULT NULL,
  `client_phone` varchar(255) DEFAULT NULL,
  `client_email` varchar(255) DEFAULT NULL,
  `invoice_type` enum('B2C','B2B','B2G','B2F') NOT NULL DEFAULT 'B2C',
  `subtotal_ht` decimal(12,2) NOT NULL,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tourist_tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_ttc` decimal(12,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cash',
  `fne_status` enum('pending','certified','failed','skipped') NOT NULL DEFAULT 'pending',
  `fne_reference` varchar(255) DEFAULT NULL,
  `fne_token` varchar(255) DEFAULT NULL,
  `fne_qr_data` text DEFAULT NULL,
  `fne_qr_image_path` varchar(255) DEFAULT NULL,
  `fne_point_of_sale` varchar(255) DEFAULT NULL,
  `fne_certified_at` timestamp NULL DEFAULT NULL,
  `fne_raw_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`fne_raw_response`)),
  `fne_error_message` text DEFAULT NULL,
  `parent_invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_credit_note` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`) USING HASH,
  UNIQUE KEY `invoices_fne_reference_unique` (`fne_reference`) USING HASH,
  KEY `invoices_parent_invoice_id_foreign` (`parent_invoice_id`),
  KEY `invoices_reservation_id_index` (`reservation_id`),
  KEY `invoices_fne_status_index` (`fne_status`),
  KEY `idx_invoices_created_at` (`created_at`),
  KEY `idx_invoices_fne_certified_at` (`fne_certified_at`),
  KEY `idx_invoices_fne_status` (`fne_status`),
  KEY `idx_invoices_client_ncc` (`client_ncc`(250))
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `reservation_id`, `user_id`, `cashier_name`, `client_name`, `client_ncc`, `client_phone`, `client_email`, `invoice_type`, `subtotal_ht`, `tax_amount`, `tourist_tax`, `total_ttc`, `payment_method`, `fne_status`, `fne_reference`, `fne_token`, `fne_qr_data`, `fne_qr_image_path`, `fne_point_of_sale`, `fne_certified_at`, `fne_raw_response`, `fne_error_message`, `parent_invoice_id`, `is_credit_note`, `created_at`, `updated_at`) VALUES
(1, 'FAC-DEMO-20261205-001243', NULL, NULL, NULL, 'SOCIÉTÉ IVOIRIENNE DE DISTRIBUTION (SID)', '0912345 M', '+225 05 00 00 00 02', 'comptabilite@sid.ci', 'B2B', 150000.00, 27000.00, 3000.00, 180000.00, 'card', 'certified', 'FNE-MOCK-20261205-33VLQCRS', 'bd0a9163-8fb4-4ced-8b12-c13a300093d3', 'https://dgi.gouv.cibd0a9163-8fb4-4ced-8b12-c13a300093d3', NULL, 'CAISSE-01', '2026-12-05 00:12:43', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-33VLQCRS\",\"token\":\"bd0a9163-8fb4-4ced-8b12-c13a300093d3\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cibd0a9163-8fb4-4ced-8b12-c13a300093d3\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T00:12:43+00:00\"}', NULL, NULL, 0, '2026-12-05 00:12:43', '2026-12-05 00:12:43'),
(2, 'AV-20261205-KXSV7', NULL, NULL, NULL, 'SOCIÉTÉ IVOIRIENNE DE DISTRIBUTION (SID)', '0912345 M', '+225 05 00 00 00 02', 'comptabilite@sid.ci', 'B2B', 150000.00, 27000.00, 3000.00, 180000.00, 'card', 'certified', 'FNE-MOCK-20261205-DZX4PAWQ', 'dec0914b-acfb-42ef-b357-6e0bf9152a63', 'https://dgi.gouv.cidec0914b-acfb-42ef-b357-6e0bf9152a63', NULL, 'CAISSE-01', '2026-12-05 01:09:06', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-DZX4PAWQ\",\"token\":\"dec0914b-acfb-42ef-b357-6e0bf9152a63\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cidec0914b-acfb-42ef-b357-6e0bf9152a63\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T01:09:06+00:00\"}', NULL, 1, 1, '2026-12-05 01:09:06', '2026-12-05 01:09:06'),
(3, 'FAC-20261205-5269', 13, 1, 'Admin', 'Client Chambre Chambre 116', NULL, '120425637', NULL, 'B2C', 245762.71, 44237.29, 0.00, 290000.00, 'cash', 'certified', 'FNE-MOCK-20261205-O9FHMF2P', '3128c9ee-3485-4cb2-a4b8-adc4122e528c', 'https://dgi.gouv.ci3128c9ee-3485-4cb2-a4b8-adc4122e528c', NULL, 'CAISSE-01', '2026-12-05 10:23:33', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-O9FHMF2P\",\"token\":\"3128c9ee-3485-4cb2-a4b8-adc4122e528c\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci3128c9ee-3485-4cb2-a4b8-adc4122e528c\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T10:23:33+00:00\"}', NULL, NULL, 0, '2026-12-05 10:23:33', '2026-12-05 10:23:33'),
(4, 'FAC-20261205-6391', NULL, 1, 'Admin', 'Table n° Table 7', NULL, NULL, NULL, 'B2C', 58050.85, 10449.15, 0.00, 68500.00, 'cash', 'certified', 'FNE-MOCK-20261205-LP2FVHJD', 'c828374b-57a7-45b2-b48d-425984065bb2', 'https://dgi.gouv.cic828374b-57a7-45b2-b48d-425984065bb2', NULL, 'CAISSE-01', '2026-12-05 21:00:59', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-LP2FVHJD\",\"token\":\"c828374b-57a7-45b2-b48d-425984065bb2\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cic828374b-57a7-45b2-b48d-425984065bb2\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:00:59+00:00\"}', NULL, NULL, 0, '2026-12-05 21:00:59', '2026-12-05 21:00:59'),
(5, 'FAC-20261205-8991', NULL, 1, 'Admin', 'Sieben S\'apple', NULL, '0407859624', 'coulsie@gmail.com', 'B2C', 228813.56, 41186.44, 0.00, 270000.00, 'orange_money', 'certified', 'FNE-MOCK-20261205-P8NGT9RS', 'bbc68630-c9cb-401f-a66b-ed5f3eaa89cc', 'https://dgi.gouv.cibbc68630-c9cb-401f-a66b-ed5f3eaa89cc', NULL, 'CAISSE-01', '2026-12-05 21:30:03', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-P8NGT9RS\",\"token\":\"bbc68630-c9cb-401f-a66b-ed5f3eaa89cc\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cibbc68630-c9cb-401f-a66b-ed5f3eaa89cc\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:30:03+00:00\"}', NULL, NULL, 0, '2026-12-05 21:30:03', '2026-12-05 21:30:03'),
(6, 'FAC-20261205-3575', NULL, 1, 'Admin', 'Client Chambre Chambre 102', NULL, NULL, NULL, 'B2C', 80508.47, 14491.53, 0.00, 95000.00, 'cash', 'certified', 'FNE-MOCK-20261205-8GEYNZQC', '6f66d019-9d33-4114-adfb-0bed9ddd15a2', 'https://dgi.gouv.ci6f66d019-9d33-4114-adfb-0bed9ddd15a2', NULL, 'CAISSE-01', '2026-12-05 21:40:05', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-8GEYNZQC\",\"token\":\"6f66d019-9d33-4114-adfb-0bed9ddd15a2\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci6f66d019-9d33-4114-adfb-0bed9ddd15a2\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:40:05+00:00\"}', NULL, NULL, 0, '2026-12-05 21:40:05', '2026-12-05 21:40:05'),
(7, 'FAC-20261205-0191', NULL, 1, 'Admin', 'Client Chambre Chambre 102', NULL, NULL, NULL, 'B2C', 46610.17, 8389.83, 0.00, 55000.00, 'cash', 'certified', 'FNE-MOCK-20261205-RABE8BHK', '21256be4-9f6b-4289-a959-520acb6db433', 'https://dgi.gouv.ci21256be4-9f6b-4289-a959-520acb6db433', NULL, 'CAISSE-01', '2026-12-05 21:40:23', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-RABE8BHK\",\"token\":\"21256be4-9f6b-4289-a959-520acb6db433\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci21256be4-9f6b-4289-a959-520acb6db433\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:40:23+00:00\"}', NULL, NULL, 0, '2026-12-05 21:40:23', '2026-12-05 21:40:23'),
(8, 'FAC-20261206-3235', NULL, 1, 'Admin', 'Sieben S\'apple', NULL, '0407859624', 'coulsie@gmail.com', 'B2C', 97033.90, 17466.10, 0.00, 114500.00, 'cash', 'certified', 'FNE-MOCK-20261206-DES3ELSZ', 'cf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301', 'https://dgi.gouv.cicf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301', NULL, 'CAISSE-01', '2026-12-06 12:04:13', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-DES3ELSZ\",\"token\":\"cf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cicf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:04:13+00:00\"}', NULL, NULL, 0, '2026-12-06 12:04:13', '2026-12-06 12:04:13'),
(9, 'FAC-20261206-8457', NULL, 1, 'Admin', 'Table n° Table 4', NULL, NULL, NULL, 'B2C', 74152.54, 13347.46, 0.00, 87500.00, 'cash', 'certified', 'FNE-MOCK-20261206-5AOYSRJR', '5aa5874b-072e-4b1a-8e71-18143fe42cee', 'https://dgi.gouv.ci5aa5874b-072e-4b1a-8e71-18143fe42cee', NULL, 'CAISSE-01', '2026-12-06 12:07:05', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-5AOYSRJR\",\"token\":\"5aa5874b-072e-4b1a-8e71-18143fe42cee\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci5aa5874b-072e-4b1a-8e71-18143fe42cee\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:07:05+00:00\"}', NULL, NULL, 0, '2026-12-06 12:07:05', '2026-12-06 12:07:05'),
(10, 'FAC-20261206-8698', NULL, 1, 'Admin', 'Yoro Sylvanus', NULL, NULL, NULL, 'B2C', 386016.95, 69483.05, 0.00, 455500.00, 'cash', 'certified', 'FNE-MOCK-20261206-ZAODVZTJ', '10d53a37-aa81-4c3f-9c24-29472431ab69', 'https://dgi.gouv.ci10d53a37-aa81-4c3f-9c24-29472431ab69', NULL, 'CAISSE-01', '2026-12-06 12:49:06', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-ZAODVZTJ\",\"token\":\"10d53a37-aa81-4c3f-9c24-29472431ab69\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci10d53a37-aa81-4c3f-9c24-29472431ab69\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:49:06+00:00\"}', NULL, NULL, 0, '2026-12-06 12:49:06', '2026-12-06 12:49:06'),
(11, 'FAC-20261206-5425', NULL, 1, 'Admin', 'Jules Yéboua', NULL, NULL, NULL, 'B2C', 97033.90, 17466.10, 0.00, 114500.00, 'cash', 'certified', 'FNE-MOCK-20261206-4H6MRVMV', 'e921384e-ad11-492c-8196-51980d774c48', 'https://dgi.gouv.cie921384e-ad11-492c-8196-51980d774c48', NULL, 'CAISSE-01', '2026-12-06 12:51:15', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-4H6MRVMV\",\"token\":\"e921384e-ad11-492c-8196-51980d774c48\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cie921384e-ad11-492c-8196-51980d774c48\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:51:15+00:00\"}', NULL, NULL, 0, '2026-12-06 12:51:15', '2026-12-06 12:51:15'),
(12, 'FAC-20261206-7575', NULL, 1, 'Admin', 'Table n° Table 4', NULL, NULL, NULL, 'B2C', 74152.54, 13347.46, 0.00, 87500.00, 'cash', 'certified', 'FNE-MOCK-20261206-WPVOCVFT', 'abb62f05-c3f3-41de-a91b-79c604856dd2', 'https://dgi.gouv.ciabb62f05-c3f3-41de-a91b-79c604856dd2', NULL, 'CAISSE-01', '2026-12-06 12:51:34', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-WPVOCVFT\",\"token\":\"abb62f05-c3f3-41de-a91b-79c604856dd2\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ciabb62f05-c3f3-41de-a91b-79c604856dd2\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:51:34+00:00\"}', NULL, NULL, 0, '2026-12-06 12:51:34', '2026-12-06 12:51:34'),
(13, 'FAC-20261206-5465', NULL, 1, 'Admin', 'Jules Yéboua', NULL, NULL, NULL, 'B2C', 97033.90, 17466.10, 0.00, 114500.00, 'cash', 'certified', 'FNE-MOCK-20261206-VXQPC8WV', 'a5067934-b8ea-4c23-bee9-7f1e78c04be9', 'https://dgi.gouv.cia5067934-b8ea-4c23-bee9-7f1e78c04be9', NULL, 'CAISSE-01', '2026-12-06 13:03:46', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-VXQPC8WV\",\"token\":\"a5067934-b8ea-4c23-bee9-7f1e78c04be9\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cia5067934-b8ea-4c23-bee9-7f1e78c04be9\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T13:03:46+00:00\"}', NULL, NULL, 0, '2026-12-06 13:03:46', '2026-12-06 13:03:46'),
(14, 'FAC-20261206-2746', NULL, 1, 'Admin', 'Yoro Sylvanus', NULL, NULL, NULL, 'B2C', 386016.95, 69483.05, 0.00, 455500.00, 'cash', 'certified', 'FNE-MOCK-20261206-4LY8EWXW', '44a7f41c-463e-40fd-aab0-1fde7be6d05c', 'https://dgi.gouv.ci44a7f41c-463e-40fd-aab0-1fde7be6d05c', NULL, 'CAISSE-01', '2026-12-06 13:07:28', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-4LY8EWXW\",\"token\":\"44a7f41c-463e-40fd-aab0-1fde7be6d05c\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci44a7f41c-463e-40fd-aab0-1fde7be6d05c\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T13:07:28+00:00\"}', NULL, NULL, 0, '2026-12-06 13:07:28', '2026-12-06 13:07:28'),
(15, 'FAC-20261206-9444', NULL, 1, 'Admin', 'Client Chambre Chambre 110', NULL, NULL, NULL, 'B2C', 386016.95, 69483.05, 0.00, 455500.00, 'wave', 'certified', 'FNE-MOCK-20261206-7F4EJOHX', '4189286a-4750-4e32-abb3-32df3da3fbc9', 'https://dgi.gouv.ci4189286a-4750-4e32-abb3-32df3da3fbc9', NULL, 'CAISSE-01', '2026-12-06 13:24:23', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-7F4EJOHX\",\"token\":\"4189286a-4750-4e32-abb3-32df3da3fbc9\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci4189286a-4750-4e32-abb3-32df3da3fbc9\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T13:24:23+00:00\"}', NULL, NULL, 0, '2026-12-06 13:24:23', '2026-12-06 13:24:23'),
(16, 'FAC-20261207-1073', NULL, 1, 'Admin', 'Table n° Salon VIP', NULL, NULL, NULL, 'B2C', 50000.00, 9000.00, 0.00, 59000.00, 'cash', 'certified', 'FNE-MOCK-20261207-IYOZYIL3', 'bfc1f303-9ccf-4680-9880-feaf03cd6920', 'https://dgi.gouv.cibfc1f303-9ccf-4680-9880-feaf03cd6920', NULL, 'CAISSE-01', '2026-12-07 09:58:38', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-IYOZYIL3\",\"token\":\"bfc1f303-9ccf-4680-9880-feaf03cd6920\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cibfc1f303-9ccf-4680-9880-feaf03cd6920\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T09:58:38+00:00\"}', NULL, NULL, 0, '2026-12-07 09:58:38', '2026-12-07 09:58:38'),
(17, 'FAC-20261207-8362', NULL, 1, 'Admin', 'Client Pressing Externe', NULL, NULL, NULL, 'B2C', 9322.03, 1677.97, 0.00, 11000.00, 'cash', 'certified', 'FNE-MOCK-20261207-T90HQK4H', 'dbaceded-79ca-4907-9600-94060fa6302d', 'https://dgi.gouv.cidbaceded-79ca-4907-9600-94060fa6302d', NULL, 'CAISSE-01', '2026-12-07 10:05:59', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-T90HQK4H\",\"token\":\"dbaceded-79ca-4907-9600-94060fa6302d\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cidbaceded-79ca-4907-9600-94060fa6302d\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T10:05:59+00:00\"}', NULL, NULL, 0, '2026-12-07 10:05:59', '2026-12-07 10:05:59'),
(18, 'FAC-20261207-6944', NULL, 1, 'Admin', 'Client Lavage Auto Externe', NULL, NULL, NULL, 'B2C', 6355.93, 1144.07, 0.00, 7500.00, 'cash', 'certified', 'FNE-MOCK-20261207-OPLKHXCJ', '859c2b80-1f46-41e6-91b1-454552ef7c51', 'https://dgi.gouv.ci859c2b80-1f46-41e6-91b1-454552ef7c51', NULL, 'CAISSE-01', '2026-12-07 10:07:49', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-OPLKHXCJ\",\"token\":\"859c2b80-1f46-41e6-91b1-454552ef7c51\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci859c2b80-1f46-41e6-91b1-454552ef7c51\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T10:07:49+00:00\"}', NULL, NULL, 0, '2026-12-07 10:07:49', '2026-12-07 10:07:49');

-- --------------------------------------------------------

--
-- Structure de la table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE IF NOT EXISTS `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` decimal(8,2) NOT NULL DEFAULT 1.00,
  `unit_price_ht` decimal(12,2) NOT NULL,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_codes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tax_codes`)),
  `total_ht` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_invoice_id_foreign` (`invoice_id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `code`, `description`, `quantity`, `unit_price_ht`, `discount`, `tax_codes`, `total_ht`, `created_at`, `updated_at`) VALUES
(1, 1, 'CH-EXEC', 'Séjour Chambre Exécutive (2 nuits x 65 000 FCFA)', 2.00, 65000.00, 0.00, '[\"TVA\"]', 130000.00, '2026-12-05 00:12:43', '2026-12-05 00:12:43'),
(2, 1, 'PDJ-BUFFET', 'Petit-déjeuner Buffet Continental (2 jours)', 2.00, 10000.00, 0.00, '[\"TVA\"]', 20000.00, '2026-12-05 00:12:43', '2026-12-05 00:12:43'),
(3, 2, 'CH-EXEC', '[AVOIR : Annulation client] Séjour Chambre Exécutive (2 nuits x 65 000 FCFA)', 2.00, 65000.00, 0.00, '[\"TVA\"]', 130000.00, '2026-12-05 01:09:06', '2026-12-05 01:09:06'),
(4, 2, 'PDJ-BUFFET', '[AVOIR : Annulation client] Petit-déjeuner Buffet Continental (2 jours)', 2.00, 10000.00, 0.00, '[\"TVA\"]', 20000.00, '2026-12-05 01:09:06', '2026-12-05 01:09:06'),
(5, 3, 'CH-Chambre 116', 'Hébergement Chambre Chambre 116 - STANDARD (5 nuit(s))', 5.00, 49152.54, 0.00, '[\"TVA\"]', 245762.71, '2026-12-05 10:23:33', '2026-12-05 10:23:33'),
(6, 4, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261203-0002)', 1.00, 58050.85, 0.00, '[\"TVA\"]', 58050.85, '2026-12-05 21:00:59', '2026-12-05 21:00:59'),
(7, 5, 'SHOW_TICKET', 'Billetterie Spectacle / Événement (Reçu REC-20261204-0010)', 1.00, 228813.56, 0.00, '[\"TVA\"]', 228813.56, '2026-12-05 21:30:03', '2026-12-05 21:30:03'),
(8, 6, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 102 (Reçu REC-20261205-0003)', 1.00, 80508.47, 0.00, '[\"TVA\"]', 80508.47, '2026-12-05 21:40:05', '2026-12-05 21:40:05'),
(9, 7, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 102 (Reçu REC-20261205-0002)', 1.00, 46610.17, 0.00, '[\"TVA\"]', 46610.17, '2026-12-05 21:40:23', '2026-12-05 21:40:23'),
(10, 8, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261206-0001)', 1.00, 97033.90, 0.00, '[\"TVA\"]', 97033.90, '2026-12-06 12:04:13', '2026-12-06 12:04:13'),
(11, 9, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261206-0002)', 1.00, 74152.54, 0.00, '[\"TVA\"]', 74152.54, '2026-12-06 12:07:05', '2026-12-06 12:07:05'),
(12, 10, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 110 (Reçu REC-20261204-0009)', 1.00, 386016.95, 0.00, '[\"TVA\"]', 386016.95, '2026-12-06 12:49:06', '2026-12-06 12:49:06'),
(13, 11, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261206-0001)', 1.00, 97033.90, 0.00, '[\"TVA\"]', 97033.90, '2026-12-06 12:51:15', '2026-12-06 12:51:15'),
(14, 12, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261206-0002)', 1.00, 74152.54, 0.00, '[\"TVA\"]', 74152.54, '2026-12-06 12:51:34', '2026-12-06 12:51:34'),
(15, 13, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261206-0001)', 1.00, 97033.90, 0.00, '[\"TVA\"]', 97033.90, '2026-12-06 13:03:46', '2026-12-06 13:03:46'),
(16, 14, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 110 (Reçu REC-20261204-0009)', 1.00, 386016.95, 0.00, '[\"TVA\"]', 386016.95, '2026-12-06 13:07:28', '2026-12-06 13:07:28'),
(17, 15, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 110 (Reçu REC-20261204-0008)', 1.00, 386016.95, 0.00, '[\"TVA\"]', 386016.95, '2026-12-06 13:24:23', '2026-12-06 13:24:23'),
(18, 16, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261207-0001)', 1.00, 50000.00, 0.00, '[\"TVA\"]', 50000.00, '2026-12-07 09:58:38', '2026-12-07 09:58:38'),
(19, 17, 'PRESSING', 'Prestation Pressing & Blanchisserie (Reçu REC-20261207-0002)', 1.00, 9322.03, 0.00, '[\"TVA\"]', 9322.03, '2026-12-07 10:05:59', '2026-12-07 10:05:59'),
(20, 18, 'CAR_WASH', 'Prestation Lavage Auto (Reçu REC-20261207-0003)', 1.00, 6355.93, 0.00, '[\"TVA\"]', 6355.93, '2026-12-07 10:07:49', '2026-12-07 10:07:49');

-- --------------------------------------------------------

--
-- Structure de la table `issued_tickets`
--

DROP TABLE IF EXISTS `issued_tickets`;
CREATE TABLE IF NOT EXISTS `issued_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `billing_id` bigint(20) UNSIGNED NOT NULL,
  `event_ticket_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_code` varchar(255) NOT NULL,
  `holder_name` varchar(255) NOT NULL,
  `holder_phone` varchar(255) NOT NULL,
  `holder_email` varchar(255) DEFAULT NULL,
  `scanned_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `issued_tickets`
--

INSERT INTO `issued_tickets` (`id`, `billing_id`, `event_ticket_id`, `ticket_code`, `holder_name`, `holder_phone`, `holder_email`, `scanned_at`, `created_at`, `updated_at`) VALUES
(1, 55, 11, 'REC-20261204-0007-P01', 'Ouattara maimouna', '01023458766', NULL, NULL, '2026-12-04 13:35:30', '2026-12-04 13:35:30'),
(2, 55, 11, 'REC-20261204-0007-P02', 'Ouattara maimouna', '01023458766', NULL, NULL, '2026-12-04 13:35:30', '2026-12-04 13:35:30'),
(3, 55, 11, 'REC-20261204-0007-P03', 'Ouattara maimouna', '01023458766', NULL, NULL, '2026-12-04 13:35:30', '2026-12-04 13:35:30'),
(4, 55, 11, 'REC-20261204-0007-P04', 'Ouattara maimouna', '01023458766', NULL, NULL, '2026-12-04 13:35:30', '2026-12-04 13:35:30'),
(5, 55, 11, 'REC-20261204-0007-P05', 'Ouattara maimouna', '01023458766', NULL, NULL, '2026-12-04 13:35:30', '2026-12-04 13:35:30'),
(6, 58, 12, 'REC-20261204-0010-P01', 'Kobé Guy Richard', '0707967509', NULL, NULL, '2026-12-04 18:59:55', '2026-12-04 18:59:55'),
(7, 58, 12, 'REC-20261204-0010-P02', 'Kobé Guy Richard', '0707967509', NULL, NULL, '2026-12-04 18:59:55', '2026-12-04 18:59:55'),
(8, 58, 12, 'REC-20261204-0010-P03', 'Kobé Guy Richard', '0707967509', NULL, NULL, '2026-12-04 18:59:55', '2026-12-04 18:59:55');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `magnetic_cards`
--

DROP TABLE IF EXISTS `magnetic_cards`;
CREATE TABLE IF NOT EXISTS `magnetic_cards` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `card_uid` varchar(50) NOT NULL,
  `security_token` varchar(100) NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stay_type` varchar(20) NOT NULL DEFAULT 'nightly',
  `duration_days` int(11) NOT NULL DEFAULT 1,
  `duration_hours` int(10) UNSIGNED DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `magnetic_cards_card_uid_unique` (`card_uid`),
  KEY `magnetic_cards_room_id_foreign` (`room_id`),
  KEY `room_id` (`room_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `magnetic_cards`
--

INSERT INTO `magnetic_cards` (`id`, `card_uid`, `security_token`, `room_id`, `stay_type`, `duration_days`, `duration_hours`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'RFID_P9GPBY', 'XTUVEVeTGrSeJCb73iKdr2Vm85elmLBu', 10, 'nightly', 3, NULL, '2026-11-26 12:00:00', 0, '2026-11-23 16:32:02', '2026-12-03 16:08:01'),
(2, 'RFID_WCV75S', 'SwF3cipDk3tvTxhCiECeonr1vSTr7gP0', 10, 'nightly', 5, NULL, '2026-12-10 12:00:00', 1, '2026-11-23 16:43:42', '2026-12-04 08:42:28'),
(3, 'RFID_BW8IMQ', 'g5qHnK3Swc8SotqBvfYV86ORSuRsnF1Z', 1, 'hourly', 0, 3, '2026-12-03 14:30:59', 0, '2026-12-03 11:30:59', '2026-12-03 14:53:39'),
(4, 'RFID_TWSJAH', '7NPHXYoLdYGqJIiCL78ceHP4L0sRJlIj', 11, 'hourly', 0, 6, '2026-12-03 18:58:05', 0, '2026-12-03 12:58:05', '2026-12-04 08:06:15'),
(5, 'RFID_ENV5RI', 'y0rY8hpLbPe6zm1bmrHbwwhHI0apPzwh', 16, 'nightly', 5, NULL, '2026-12-09 12:00:00', 0, '2026-12-04 09:24:22', '2026-12-05 10:23:33'),
(6, 'RFID_XMVFBH', 'IYTEC0lMtF7jE47v6JMhfukc78uyWWOS', 2, 'nightly', 2, NULL, '2026-12-07 12:00:00', 1, '2026-12-05 21:34:37', '2026-12-05 21:34:37');

-- --------------------------------------------------------

--
-- Structure de la table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `location_type` varchar(191) NOT NULL DEFAULT 'restaurant',
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `description`, `price`, `location_type`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 'Garba de Luxe au Thon', 'Attiéké local avec darne de thon frit, piments et oignons frais.', 3500.00, 'restaurant', 1, '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(2, 'Cocktail l\'Abidjanaise', 'Mélange rafraîchissant à base de fruits exotiques et de liqueur locale.', 6000.00, 'bar_piscine', 1, '2026-10-31 09:07:47', '2026-11-13 09:17:01'),
(3, 'Poulet Braisé', 'Attiéké ou du Riz', 7500.00, 'restaurant', 1, '2026-11-13 09:00:47', '2026-11-13 09:00:47'),
(4, 'Vin Valpierre', NULL, 5000.00, 'restaurant', 1, '2026-11-13 09:01:19', '2026-11-13 09:01:19'),
(5, 'Poisson Braisé', 'Attiéké', 5000.00, 'restaurant', 1, '2026-11-13 09:21:13', '2026-11-13 09:21:13'),
(6, 'Coca Cola 33cl', NULL, 1500.00, 'restaurant', 1, '2026-11-13 09:23:17', '2026-11-13 09:23:17');

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_29_094312_create_rooms_table', 1),
(5, '2026_10_29_094313_create_magnetic_cards_table', 1),
(6, '2026_10_29_094314_create_room_access_logs_table', 1),
(7, '2026_10_29_101725_create_personal_access_tokens_table', 1),
(8, '2026_10_29_102632_create_menu_items_table', 1),
(9, '2026_10_29_102633_create_restaurant_tables_table', 1),
(10, '2026_10_29_102634_create_orders_table', 1),
(11, '2026_10_29_102635_create_order_items_table', 1),
(12, '2026_10_29_103025_create_shows_table', 1),
(13, '2026_10_29_103026_create_show_bookings_table', 1),
(14, '2026_10_30_113332_create_events_table', 1),
(15, '2026_10_30_114045_alter_shows_table_to_venues', 1),
(16, '2026_10_30_124424_add_ticket_details_to_show_bookings_table', 1),
(17, '2026_11_02_103309_alter_events_and_create_event_tickets_table', 2),
(18, '2026_11_03_120322_create_billings_table', 3),
(19, '2026_11_04_103210_create_customers_table', 4),
(20, '2026_11_04_142545_add_duration_days_to_magnetic_cards_table', 5),
(21, '2026_11_09_094800_create_permission_tables', 6),
(22, '2026_11_09_142840_add_event_id_to_show_bookings_table', 7),
(23, '2026_11_09_143246_make_user_id_nullable_in_show_bookings_table', 8),
(24, '2026_11_12_115657_create_service_catalogs_table', 9),
(25, '2026_11_12_115658_create_extra_services_table', 9),
(26, '2026_11_13_102611_add_police_fields_to_customers_table', 10),
(27, '2026_11_13_102612_create_reservations_table', 10),
(28, '2026_11_13_141936_create_housekeeping_logs_table', 11),
(29, '2026_11_13_142436_create_housekeeping_planning_tables', 12),
(30, '2026_11_16_095138_create_hotel_activities_tables', 13),
(31, '2026_11_16_101739_create_expenses_table', 14),
(32, '2026_11_17_120614_create_stock_management_tables', 15),
(33, '2026_11_17_122336_create_room_requests_table', 16),
(34, '2026_11_17_124315_add_crm_and_companies_tables', 17),
(35, '2026_11_17_125718_create_hr_management_tables', 18),
(37, '2026_11_24_133004_create_conference_spaces_tables', 19),
(38, '2026_11_25_134717_add_space_booking_id_to_billings_table', 20),
(39, '2026_11_27_124412_add_image_to_rooms_table', 21),
(40, '2026_11_27_142034_create_gallery_items_table', 22),
(41, '2026_11_30_095104_create_event_inquiries_table', 23),
(42, '2026_11_30_113856_add_quote_fields_to_event_inquiries_table', 24),
(43, '2026_11_30_114809_add_catering_unit_price_to_event_inquiries_table', 25),
(44, '2026_11_30_115846_add_detailed_lines_to_event_inquiries_table', 26),
(45, '2026_12_03_120000_add_hourly_day_use_support', 27),
(46, '2026_12_04_125855_create_issued_tickets_table', 28),
(47, '2026_12_04_224950_create_hotel_settings_table', 29),
(48, '2026_12_04_230633_create_invoices_table', 30),
(49, '2026_12_04_234923_create_invoice_items_table', 30),
(50, '2026_12_05_095139_add_tax_settings_and_cashier_to_hotel_tables', 31),
(51, '2026_12_05_202117_add_invoice_id_to_billings_table', 32),
(52, '2026_12_06_145156_add_archive_indexes_to_invoices_and_billings', 33);

-- --------------------------------------------------------

--
-- Structure de la table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `restaurant_table_id` bigint(20) UNSIGNED DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(191) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_restaurant_table_id_foreign` (`restaurant_table_id`),
  KEY `orders_room_id_foreign` (`room_id`),
  KEY `room_id` (`room_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`id`, `restaurant_table_id`, `room_id`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 24500.00, 'paid', '2026-11-23 16:44:40', '2026-11-24 11:31:46'),
(2, 2, 10, 39500.00, 'paid', '2026-11-24 09:41:53', '2026-11-24 09:45:15'),
(3, 12, 1, 73000.00, 'paid', '2026-11-24 11:30:48', '2026-11-24 15:09:48'),
(4, 2, 4, 96000.00, 'paid', '2026-12-01 09:54:27', '2026-12-01 09:56:10'),
(5, 4, NULL, 68500.00, 'paid', '2026-12-01 11:08:37', '2026-12-03 09:09:59'),
(6, NULL, 10, 45000.00, 'paid', '2026-12-03 10:17:41', '2026-12-04 09:25:22'),
(7, NULL, 10, 10500.00, 'paid', '2026-12-04 15:29:22', '2026-12-04 15:31:59'),
(8, 7, 10, 29500.00, 'charged_to_room', '2026-12-04 15:38:36', '2026-12-04 15:38:36'),
(9, 10, 16, 16000.00, 'paid', '2026-12-04 18:57:23', '2026-12-05 01:08:02'),
(10, 13, 2, 114500.00, 'paid', '2026-12-06 11:59:12', '2026-12-06 11:59:57'),
(11, 12, NULL, 87500.00, 'paid', '2026-12-06 12:06:01', '2026-12-06 12:06:33'),
(12, 13, NULL, 59000.00, 'paid', '2026-12-07 09:57:06', '2026-12-07 09:57:46');

-- --------------------------------------------------------

--
-- Structure de la table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `menu_item_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_order` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_menu_item_id_foreign` (`menu_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`, `price_at_order`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 3500.00, '2026-11-23 16:44:40', '2026-11-23 16:44:40'),
(2, 1, 2, 1, 6000.00, '2026-11-23 16:44:40', '2026-11-23 16:44:40'),
(3, 1, 4, 2, 5000.00, '2026-11-23 16:44:40', '2026-11-23 16:44:40'),
(4, 1, 5, 1, 5000.00, '2026-11-23 16:44:40', '2026-11-23 16:44:40'),
(5, 2, 1, 1, 3500.00, '2026-11-24 09:41:53', '2026-11-24 09:41:53'),
(6, 2, 2, 1, 6000.00, '2026-11-24 09:41:53', '2026-11-24 09:41:53'),
(7, 2, 3, 1, 7500.00, '2026-11-24 09:41:53', '2026-11-24 09:41:53'),
(8, 2, 4, 1, 5000.00, '2026-11-24 09:41:53', '2026-11-24 09:41:53'),
(9, 2, 5, 2, 5000.00, '2026-11-24 09:41:53', '2026-11-24 09:41:53'),
(10, 2, 6, 5, 1500.00, '2026-11-24 09:41:53', '2026-11-24 09:41:53'),
(11, 3, 1, 3, 3500.00, '2026-11-24 11:30:48', '2026-11-24 11:30:48'),
(12, 3, 2, 2, 6000.00, '2026-11-24 11:30:48', '2026-11-24 11:30:48'),
(13, 3, 3, 5, 7500.00, '2026-11-24 11:30:48', '2026-11-24 11:30:48'),
(14, 3, 5, 2, 5000.00, '2026-11-24 11:30:48', '2026-11-24 11:30:48'),
(15, 3, 6, 2, 1500.00, '2026-11-24 11:30:48', '2026-11-24 11:30:48'),
(16, 4, 1, 2, 3500.00, '2026-12-01 09:54:27', '2026-12-01 09:54:27'),
(17, 4, 2, 3, 6000.00, '2026-12-01 09:54:27', '2026-12-01 09:54:27'),
(18, 4, 3, 5, 7500.00, '2026-12-01 09:54:27', '2026-12-01 09:54:27'),
(19, 4, 4, 2, 5000.00, '2026-12-01 09:54:27', '2026-12-01 09:54:27'),
(20, 4, 5, 2, 5000.00, '2026-12-01 09:54:27', '2026-12-01 09:54:27'),
(21, 4, 6, 9, 1500.00, '2026-12-01 09:54:27', '2026-12-01 09:54:27'),
(22, 5, 1, 1, 3500.00, '2026-12-01 11:08:37', '2026-12-01 11:08:37'),
(23, 5, 2, 1, 6000.00, '2026-12-01 11:08:37', '2026-12-01 11:08:37'),
(24, 5, 3, 5, 7500.00, '2026-12-01 11:08:37', '2026-12-01 11:08:37'),
(25, 5, 4, 4, 5000.00, '2026-12-01 11:08:37', '2026-12-01 11:08:37'),
(26, 5, 6, 1, 1500.00, '2026-12-01 11:08:37', '2026-12-01 11:08:37'),
(27, 6, 6, 2, 1500.00, '2026-12-03 10:17:41', '2026-12-03 10:17:41'),
(28, 6, 2, 2, 6000.00, '2026-12-03 10:17:41', '2026-12-03 10:17:41'),
(29, 6, 5, 3, 5000.00, '2026-12-03 10:17:41', '2026-12-03 10:17:41'),
(30, 6, 3, 2, 7500.00, '2026-12-03 10:17:41', '2026-12-03 10:17:41'),
(31, 7, 6, 3, 1500.00, '2026-12-04 15:29:22', '2026-12-04 15:29:22'),
(32, 7, 2, 1, 6000.00, '2026-12-04 15:29:22', '2026-12-04 15:29:22'),
(33, 8, 1, 2, 3500.00, '2026-12-04 15:38:36', '2026-12-04 15:38:36'),
(34, 8, 3, 1, 7500.00, '2026-12-04 15:38:36', '2026-12-04 15:38:36'),
(35, 8, 5, 3, 5000.00, '2026-12-04 15:38:36', '2026-12-04 15:38:36'),
(36, 9, 1, 1, 3500.00, '2026-12-04 18:57:23', '2026-12-04 18:57:23'),
(37, 9, 3, 1, 7500.00, '2026-12-04 18:57:23', '2026-12-04 18:57:23'),
(38, 9, 5, 1, 5000.00, '2026-12-04 18:57:23', '2026-12-04 18:57:23'),
(39, 10, 1, 4, 3500.00, '2026-12-06 11:59:12', '2026-12-06 11:59:12'),
(40, 10, 2, 5, 6000.00, '2026-12-06 11:59:12', '2026-12-06 11:59:12'),
(41, 10, 3, 3, 7500.00, '2026-12-06 11:59:12', '2026-12-06 11:59:12'),
(42, 10, 4, 6, 5000.00, '2026-12-06 11:59:12', '2026-12-06 11:59:12'),
(43, 10, 5, 3, 5000.00, '2026-12-06 11:59:12', '2026-12-06 11:59:12'),
(44, 10, 6, 2, 1500.00, '2026-12-06 11:59:12', '2026-12-06 11:59:12'),
(45, 11, 1, 4, 3500.00, '2026-12-06 12:06:01', '2026-12-06 12:06:01'),
(46, 11, 2, 4, 6000.00, '2026-12-06 12:06:01', '2026-12-06 12:06:01'),
(47, 11, 4, 3, 5000.00, '2026-12-06 12:06:01', '2026-12-06 12:06:01'),
(48, 11, 5, 6, 5000.00, '2026-12-06 12:06:01', '2026-12-06 12:06:01'),
(49, 11, 6, 3, 1500.00, '2026-12-06 12:06:01', '2026-12-06 12:06:01'),
(50, 12, 1, 3, 3500.00, '2026-12-07 09:57:06', '2026-12-07 09:57:06'),
(51, 12, 2, 2, 6000.00, '2026-12-07 09:57:06', '2026-12-07 09:57:06'),
(52, 12, 3, 1, 7500.00, '2026-12-07 09:57:06', '2026-12-07 09:57:06'),
(53, 12, 4, 4, 5000.00, '2026-12-07 09:57:06', '2026-12-07 09:57:06'),
(54, 12, 6, 6, 1500.00, '2026-12-07 09:57:06', '2026-12-07 09:57:06');

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`) USING HASH
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(27, 'voir_audit_logs', 'web', '2026-12-01 13:00:11', '2026-12-01 13:00:11'),
(26, 'modifier_tarifs', 'web', '2026-12-01 13:00:11', '2026-12-01 13:00:11'),
(25, 'supprimer_recu', 'web', '2026-12-01 13:00:11', '2026-12-01 13:00:11'),
(5, 'configurer_salles', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37'),
(24, 'gerer_conferences', 'web', '2026-11-25 09:14:46', '2026-11-25 09:14:46'),
(7, 'voir_dashboard', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(8, 'gerer_checkin', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(9, 'voir_iot', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(10, 'voir_chambres', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(11, 'gerer_menage', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(12, 'gerer_restauration', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(13, 'gerer_services', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(14, 'gerer_encours', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(15, 'voir_grand_livre', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(16, 'voir_rapport_z', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(17, 'gerer_billetterie', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06'),
(18, 'voir_rack', 'web', '2026-11-17 09:03:46', '2026-11-17 09:03:46'),
(19, 'gerer_activites', 'web', '2026-11-17 09:03:46', '2026-11-17 09:03:46'),
(20, 'gerer_depenses', 'web', '2026-11-17 09:03:46', '2026-11-17 09:03:46'),
(21, 'gerer_stock', 'web', '2026-11-17 12:07:40', '2026-11-17 12:07:40'),
(22, 'gerer_crm', 'web', '2026-11-17 12:45:48', '2026-11-17 12:45:48'),
(23, 'gerer_rh', 'web', '2026-11-17 12:58:19', '2026-11-17 12:58:19');

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `nights` int(11) NOT NULL DEFAULT 1,
  `total_amount` decimal(10,2) NOT NULL,
  `deposit_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('confirmed','checked_in','checked_out','completed','cancelled') NOT NULL DEFAULT 'confirmed',
  `reminder_sent_at` timestamp NULL DEFAULT NULL,
  `provenance` varchar(255) DEFAULT NULL,
  `destination` varchar(255) DEFAULT NULL,
  `special_requests` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reservations_customer_id_foreign` (`customer_id`),
  KEY `reservations_room_id_foreign` (`room_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `customer_id`, `room_id`, `check_in_date`, `check_out_date`, `nights`, `total_amount`, `deposit_paid`, `status`, `reminder_sent_at`, `provenance`, `destination`, `special_requests`, `created_at`, `updated_at`) VALUES
(1, 23, 1, '2026-11-24', '2026-11-26', 2, 90000.00, 11000.00, 'completed', NULL, NULL, 'Abidjan', NULL, '2026-11-23 16:15:30', '2026-11-27 08:09:31'),
(2, 26, 2, '2026-11-26', '2026-11-30', 4, 300000.00, 120000.00, 'completed', NULL, NULL, 'Abidjan', NULL, '2026-11-24 13:12:45', '2026-11-30 15:23:07'),
(3, 23, 1, '2026-11-28', '2026-11-29', 1, 45000.00, 0.00, 'completed', NULL, 'Abidjan', 'Abidjan', '15h30', '2026-11-27 13:37:34', '2026-11-30 15:23:48'),
(4, 27, 11, '2026-11-28', '2026-11-29', 1, 25000.00, 0.00, 'completed', NULL, 'Abidjan', 'Abidjan', '17h30', '2026-11-27 13:52:17', '2026-11-30 15:23:44'),
(7, 21, 1, '2026-12-01', '2026-12-03', 2, 90000.00, 72000.00, 'completed', NULL, 'Aboisso', 'Abidjan', NULL, '2026-12-01 08:48:57', '2026-12-03 10:15:51'),
(6, 29, 3, '2026-12-01', '2026-12-03', 2, 90000.00, 0.00, 'completed', NULL, 'Amsterdam', 'Abidjan', '22H30', '2026-11-30 09:48:02', '2026-12-03 09:06:30'),
(8, 30, 13, '2026-12-02', '2026-12-03', 1, 50000.00, 50000.00, 'completed', NULL, 'Divo', 'Abidjan', 'Acompte Mobile Money (Wave) : 50 000 F CFA • Réf Tx : 50000 | Note client : 13h45', '2026-12-01 09:32:30', '2026-12-03 09:14:20'),
(9, 31, 4, '2026-12-01', '2026-12-03', 2, 150000.00, 75000.00, 'completed', NULL, 'Duékou', 'Abidjan', 'Acompte Mobile Money (Wave) : 75 000 F CFA • Réf Tx : 75000 | Note client : 13h00', '2026-12-01 09:35:18', '2026-12-03 09:02:26'),
(10, 7, 10, '2026-12-03', '2026-12-10', 7, 525000.00, 80000.00, 'checked_in', NULL, 'Accra', 'Abidjan', 'Délogement Ch.Chambre 104 -> Ch.Chambre 106 (Panne de climatisation) | Délogement Ch.Chambre 106 -> Ch.Chambre 110 (eau)', '2026-12-01 15:34:22', '2026-12-03 16:08:01'),
(11, 32, 1, '2026-12-03', '2026-12-04', 0, 27000.00, 18000.00, 'completed', NULL, NULL, NULL, 'Passage Day-Use (3h)', '2026-12-03 11:58:37', '2026-12-03 15:11:08'),
(12, 33, 11, '2026-12-03', '2026-12-04', 0, 30000.00, 25000.00, 'completed', NULL, NULL, NULL, 'Passage Day-Use (6h)', '2026-12-03 12:58:05', '2026-12-04 08:23:18'),
(13, 34, 16, '2026-12-04', '2026-12-09', 5, 290000.00, 215000.00, 'completed', NULL, NULL, NULL, 'Check-in direct comptoir', '2026-12-04 09:24:22', '2026-12-05 10:23:33'),
(14, 35, 15, '2026-12-06', '2026-12-09', 3, 300000.00, 0.00, 'confirmed', NULL, 'Songon', 'Abidjan', 'Règlement prévu à l\'arrivée (Site Web) | Note client : 14h30', '2026-12-04 18:54:35', '2026-12-04 18:54:35'),
(15, 36, 2, '2026-12-05', '2026-12-07', 2, 150000.00, 55000.00, 'checked_in', NULL, NULL, NULL, 'Check-in direct comptoir', '2026-12-05 21:34:37', '2026-12-05 21:34:37');

-- --------------------------------------------------------

--
-- Structure de la table `restaurant_tables`
--

DROP TABLE IF EXISTS `restaurant_tables`;
CREATE TABLE IF NOT EXISTS `restaurant_tables` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `number` varchar(20) NOT NULL,
  `location_type` varchar(191) NOT NULL DEFAULT 'restaurant',
  `status` varchar(191) NOT NULL DEFAULT 'free',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `restaurant_tables`
--

INSERT INTO `restaurant_tables` (`id`, `number`, `location_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Table 5', 'restaurant', 'free', '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(2, 'Transat B2', 'bar_piscine', 'occupied', '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(3, 'Table 6', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(4, 'Table 7', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(5, 'Table 8', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(6, 'Table 9', 'terrasse', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(7, 'Table 10', 'terrasse', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(8, 'Table VIP', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(9, 'Table 1', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(10, 'Table 2', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(11, 'Table 3', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(12, 'Table 4', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(13, 'Salon VIP', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(14, 'Transat B1', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18'),
(15, 'Transat B3', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18'),
(16, 'Transat B4', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18'),
(17, 'Transat B5', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18');

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`) USING HASH
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37'),
(2, 'receptionniste', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37'),
(3, 'restauration', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37'),
(4, 'gouvernante', 'web', '2026-11-17 09:00:24', '2026-11-17 09:00:24');

-- --------------------------------------------------------

--
-- Structure de la table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(5, 1),
(7, 1),
(7, 2),
(7, 3),
(7, 4),
(8, 1),
(8, 2),
(8, 4),
(9, 1),
(9, 2),
(9, 4),
(10, 1),
(10, 2),
(10, 4),
(11, 1),
(11, 2),
(12, 1),
(12, 2),
(12, 3),
(13, 1),
(13, 2),
(14, 1),
(14, 2),
(14, 3),
(15, 1),
(16, 1),
(16, 2),
(16, 3),
(17, 1),
(17, 2),
(18, 1),
(18, 2),
(19, 1),
(19, 2),
(20, 1),
(20, 2),
(20, 3),
(21, 1),
(22, 1),
(22, 2),
(23, 1),
(24, 1),
(24, 2),
(25, 1),
(26, 1),
(27, 1);

-- --------------------------------------------------------

--
-- Structure de la table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `number` varchar(50) NOT NULL,
  `type` varchar(191) NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'available',
  `price_per_night` decimal(10,2) NOT NULL,
  `hourly_rate` decimal(10,2) NOT NULL DEFAULT 5000.00,
  `allow_hourly` tinyint(1) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rooms_number_unique` (`number`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `rooms`
--

INSERT INTO `rooms` (`id`, `number`, `type`, `status`, `price_per_night`, `hourly_rate`, `allow_hourly`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Chambre 101', 'Standard', 'available', 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-12-03 16:08:58'),
(2, 'Chambre 102', 'Luxe', 'occupied', 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-05 21:34:37'),
(3, 'Chambre 103', 'Standard', 'available', 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-12-03 09:15:21'),
(4, 'Chambre 104', 'Luxe', 'available', 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-04 09:00:28'),
(5, 'Chambre 105', 'Standard', 'available', 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-11-27 13:15:24'),
(6, 'Chambre 106', 'Luxe', 'available', 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-04 09:29:14'),
(7, 'Chambre 107', 'Standard', 'available', 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-11-27 13:15:24'),
(8, 'Chambre 108', 'Luxe', 'available', 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-11-27 13:15:24'),
(9, 'Chambre 109', 'Standard', 'available', 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-11-27 13:15:24'),
(10, 'Chambre 110', 'Luxe', 'occupied', 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-03 16:08:01'),
(11, 'Chambre 111', 'Suite Junior', 'available', 25000.00, 5000.00, 1, 'rooms/suite-junior.jpg', '2026-11-13 08:56:51', '2026-12-04 08:25:20'),
(12, 'Chambre 112', 'Standard', 'available', 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-11-13 08:57:16', '2026-11-27 13:15:24'),
(13, 'Chambre 113', 'Standard', 'available', 50000.00, 10000.00, 1, 'rooms/standard.jpg', '2026-11-13 09:16:41', '2026-12-03 09:15:24'),
(14, 'Chambre 114', 'Double', 'available', 55000.00, 11000.00, 1, 'rooms/double.jpg', '2026-11-13 09:19:18', '2026-11-27 13:15:24'),
(15, 'Chambre 115', 'Suite VIP', 'available', 100000.00, 20000.00, 1, 'rooms/suite-vip.jpg', '2026-11-13 09:19:53', '2026-11-27 13:15:24'),
(16, 'Chambre 116', 'Standard', 'cleaning', 58000.00, 5000.00, 1, 'rooms/kIkYadgY5yonGJWdDKKKvPGD2Wfk5kCCQAYF3kXn.jpg', '2026-12-03 12:34:24', '2026-12-05 10:23:33');

-- --------------------------------------------------------

--
-- Structure de la table `room_access_logs`
--

DROP TABLE IF EXISTS `room_access_logs`;
CREATE TABLE IF NOT EXISTS `room_access_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `magnetic_card_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(191) NOT NULL,
  `scanned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `room_access_logs_room_id_foreign` (`room_id`),
  KEY `room_access_logs_magnetic_card_id_foreign` (`magnetic_card_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `room_requests`
--

DROP TABLE IF EXISTS `room_requests`;
CREATE TABLE IF NOT EXISTS `room_requests` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_requests_room_id_foreign` (`room_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `room_requests`
--

INSERT INTO `room_requests` (`id`, `room_id`, `type`, `details`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'serviettes', NULL, 'completed', '2026-12-03 10:31:23', '2026-12-03 10:57:40'),
(2, 4, 'reveil', NULL, 'completed', '2026-12-03 10:58:39', '2026-12-03 10:59:32'),
(3, 4, 'reveil', 'Reveillez moi à 10h et un taxi pour le plateau à 10h45', 'completed', '2026-12-03 11:00:14', '2026-12-03 15:11:55'),
(4, 4, 'serviettes', NULL, 'completed', '2026-12-03 11:10:11', '2026-12-03 11:11:00'),
(5, 4, 'Prolongation (+1 nuit)', 'Supplément estimé : 75 000 F CFA — Demandé depuis le portail chambre', 'completed', '2026-12-03 14:26:44', '2026-12-03 14:27:31'),
(6, 4, 'Prolongation (+1 nuit)', 'Supplément estimé : 75 000 F CFA — Demandé depuis le portail chambre', 'completed', '2026-12-03 14:32:31', '2026-12-03 14:32:43'),
(7, 11, 'serviettes', NULL, 'completed', '2026-12-03 14:33:30', '2026-12-03 14:33:40'),
(8, 11, 'Prolongation (+1h)', 'Supplément estimé : 5 000 F CFA — Demandé depuis le portail chambre', 'completed', '2026-12-03 14:39:12', '2026-12-03 14:39:21'),
(9, 10, 'serviettes', NULL, 'completed', '2026-12-04 15:22:05', '2026-12-04 18:46:34'),
(10, 10, 'maintenance', NULL, 'completed', '2026-12-04 18:48:19', '2026-12-04 18:49:03');

-- --------------------------------------------------------

--
-- Structure de la table `service_catalogs`
--

DROP TABLE IF EXISTS `service_catalogs`;
CREATE TABLE IF NOT EXISTS `service_catalogs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` enum('pressing','car_wash') NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `service_catalogs`
--

INSERT INTO `service_catalogs` (`id`, `category`, `name`, `price`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'pressing', 'Pantalon', 1000.00, 1, '2026-11-12 12:37:25', '2026-11-12 12:37:25'),
(2, 'pressing', 'Chemise', 1000.00, 1, '2026-11-12 12:37:41', '2026-11-12 12:37:41'),
(3, 'pressing', 'Ensemble costume', 2000.00, 1, '2026-11-12 12:38:09', '2026-11-12 12:38:09'),
(4, 'pressing', 'Boubou long', 2000.00, 1, '2026-11-12 12:38:27', '2026-11-12 12:38:27'),
(5, 'pressing', 'jean', 1500.00, 1, '2026-11-12 12:38:39', '2026-11-12 12:38:39'),
(6, 'pressing', 'Serviette', 1000.00, 1, '2026-11-12 12:39:05', '2026-11-12 12:39:05'),
(7, 'pressing', 'Chaussure', 1000.00, 1, '2026-11-12 12:39:21', '2026-11-12 12:39:21'),
(8, 'pressing', 'kepi', 500.00, 1, '2026-11-12 12:39:33', '2026-11-12 12:39:33'),
(9, 'car_wash', 'SUV', 2500.00, 1, '2026-11-12 12:39:57', '2026-11-12 12:39:57'),
(10, 'car_wash', 'Camion', 5000.00, 1, '2026-11-12 12:40:13', '2026-11-12 12:40:13'),
(11, 'car_wash', 'voiture ordinaire', 2000.00, 1, '2026-11-12 12:40:37', '2026-11-12 12:40:37'),
(12, 'pressing', 'Tapis petit', 2000.00, 1, '2026-11-12 12:44:55', '2026-11-12 12:44:55'),
(13, 'pressing', 'Tapis Grand', 5000.00, 1, '2026-11-12 12:45:35', '2026-11-12 12:45:35');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8WEppByPUqGJWWL2XgMvAIr42TkIaBMLwEJMyyhz', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJUQ2pZTTYzT0FGbThOZXRwN3FnMXVERG1zcmh1a0IyZHNSTTlmMzVwIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiI2YWNmNTkyY2I2NTg5NTA2ZGU3YThjOGJjMDQxOGQwMzUyYTFlOTU4ODY2MDdkNWE5Nzg5NjAyN2U0OWU0N2VlIn0=', 1796640063);

-- --------------------------------------------------------

--
-- Structure de la table `shows`
--

DROP TABLE IF EXISTS `shows`;
CREATE TABLE IF NOT EXISTS `shows` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `total_capacity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `shows`
--

INSERT INTO `shows` (`id`, `title`, `description`, `total_capacity`, `created_at`, `updated_at`) VALUES
(1, 'Lougah François', 'Spectacle musical en direct dans la grande salle de l\'hôtel.', 200, '2026-10-31 09:07:47', '2026-11-11 10:01:10'),
(2, 'Salle Ernesto Djédjé', 'En hommage au grand Artiste Ivoirien des années 80, père du Ziglibity', 5000, '2026-11-02 13:44:43', '2026-11-02 13:44:43'),
(3, 'Paul Wassaba', 'Grande salle de spectacle', 7500, '2026-11-11 10:05:11', '2026-11-11 10:05:11');

-- --------------------------------------------------------

--
-- Structure de la table `show_bookings`
--

DROP TABLE IF EXISTS `show_bookings`;
CREATE TABLE IF NOT EXISTS `show_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `show_id` bigint(20) UNSIGNED NOT NULL,
  `event_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(191) DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `seat_number` varchar(10) DEFAULT NULL,
  `ticket_type` varchar(191) NOT NULL DEFAULT 'populaire',
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(191) NOT NULL DEFAULT 'confirmed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `show_bookings_show_id_foreign` (`show_id`),
  KEY `show_bookings_user_id_foreign` (`user_id`),
  KEY `show_bookings_room_id_foreign` (`room_id`),
  KEY `show_bookings_event_id_foreign` (`event_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `show_bookings`
--

INSERT INTO `show_bookings` (`id`, `show_id`, `event_id`, `user_id`, `customer_name`, `room_id`, `seat_number`, `ticket_type`, `amount_paid`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, NULL, 'Aminata Kanté', 4, 'S-1', 'honneurs', 100000.00, 'confirmed', '2026-12-01 10:16:46', '2026-12-01 10:39:07');

-- --------------------------------------------------------

--
-- Structure de la table `space_bookings`
--

DROP TABLE IF EXISTS `space_bookings`;
CREATE TABLE IF NOT EXISTS `space_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `space_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_phone` varchar(255) DEFAULT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `pricing_type` enum('hourly','half_day','full_day') NOT NULL DEFAULT 'full_day',
  `attendees` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid',
  `status` enum('confirmed','in_progress','completed','cancelled') NOT NULL DEFAULT 'confirmed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `space_bookings`
--

INSERT INTO `space_bookings` (`id`, `space_id`, `company_id`, `room_id`, `client_name`, `client_phone`, `booking_date`, `start_time`, `end_time`, `pricing_type`, `attendees`, `total_amount`, `amount_paid`, `payment_status`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, NULL, 4, 'Client Chambre Chambre 104', NULL, '2026-11-24', '15:30:00', '20:45:00', 'hourly', 5, 75000.00, 75000.00, 'paid', 'confirmed', NULL, '2026-11-24 14:31:20', '2026-11-24 15:16:39'),
(2, 3, NULL, NULL, 'Groupe ESA', '0751246355', '2026-11-25', '10:30:00', '17:00:00', 'hourly', 5, 87500.00, 87500.00, 'paid', 'confirmed', 'Pause Café', '2026-11-25 13:17:44', '2026-11-30 15:17:53'),
(3, 3, NULL, NULL, 'Groupe ESA', '0751246355', '2026-11-25', '20:30:00', '23:00:00', 'hourly', 7, 52500.00, 52500.00, 'paid', 'confirmed', 'Pause Café', '2026-11-25 13:24:59', '2026-11-30 15:17:57'),
(4, 2, NULL, NULL, 'Groupe ESA', '0751246355', '2026-11-25', '08:30:00', '17:00:00', 'full_day', 20, 250000.00, 250000.00, 'paid', 'confirmed', NULL, '2026-11-25 13:28:45', '2026-11-30 15:17:49'),
(5, 2, NULL, NULL, 'Zamble bi balo', '0102010201', '2026-12-02', '08:30:00', '15:00:00', 'full_day', 30, 452500.00, 452500.00, 'paid', 'confirmed', 'Devis DEV-0002 | Salle: 100 000F | Forfait: 110 000F | Pause-café: 55 000F | Resto: 137 500F | Matériel: 50 000F', '2026-11-30 13:19:32', '2026-11-30 15:18:01'),
(6, 3, NULL, NULL, 'Groupe ESA', '0751246355', '2026-12-01', '08:30:00', '17:00:00', 'full_day', 5, 75000.00, 75000.00, 'paid', 'confirmed', NULL, '2026-12-01 11:13:21', '2026-12-01 11:13:54'),
(7, 1, NULL, NULL, 'Groupe DSESF', '0104070809', '2026-12-01', '08:30:00', '14:30:00', 'full_day', 10, 90000.00, 90000.00, 'paid', 'confirmed', 'Pause Café', '2026-12-01 11:25:12', '2026-12-03 09:10:27'),
(8, 3, NULL, NULL, 'KJules N\'guettia', '0102035859', '2026-12-03', '09:00:00', '17:00:00', 'full_day', 20, 415000.00, 415000.00, 'paid', 'confirmed', 'Devis DEV-0001 | Salle: 125 000F | Forfait: 75 000F | Pause-café: 15 000F | Resto: 75 000F | Matériel: 125 000F', '2026-12-01 14:36:37', '2026-12-03 09:10:15');

-- --------------------------------------------------------

--
-- Structure de la table `staff_advances`
--

DROP TABLE IF EXISTS `staff_advances`;
CREATE TABLE IF NOT EXISTS `staff_advances` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `advance_date` date NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Espèces',
  `reason` varchar(255) DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_advances_user_id_foreign` (`user_id`),
  KEY `staff_advances_approved_by_foreign` (`approved_by`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `staff_advances`
--

INSERT INTO `staff_advances` (`id`, `user_id`, `amount`, `advance_date`, `payment_method`, `reason`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 3, 25000.00, '2026-12-01', 'Espèces', 'Acompte', 1, '2026-12-01 11:30:51', '2026-12-01 11:30:51');

-- --------------------------------------------------------

--
-- Structure de la table `staff_attendances`
--

DROP TABLE IF EXISTS `staff_attendances`;
CREATE TABLE IF NOT EXISTS `staff_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `clock_in` time DEFAULT NULL,
  `clock_out` time DEFAULT NULL,
  `status` enum('present','late','absent','off') NOT NULL DEFAULT 'present',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_attendances_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `staff_shifts`
--

DROP TABLE IF EXISTS `staff_shifts`;
CREATE TABLE IF NOT EXISTS `staff_shifts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `department` varchar(255) NOT NULL,
  `shift_date` date NOT NULL,
  `shift_type` enum('matin','soir','nuit','journee') NOT NULL DEFAULT 'journee',
  `hours_label` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_shifts_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `stock_items`
--

DROP TABLE IF EXISTS `stock_items`;
CREATE TABLE IF NOT EXISTS `stock_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL DEFAULT 'unité',
  `current_stock` decimal(10,2) NOT NULL DEFAULT 0.00,
  `alert_threshold` decimal(10,2) NOT NULL DEFAULT 5.00,
  `unit_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `stock_items`
--

INSERT INTO `stock_items` (`id`, `category`, `name`, `unit`, `current_stock`, `alert_threshold`, `unit_cost`, `created_at`, `updated_at`) VALUES
(1, 'bar', 'Pack Eau Minérale Céleste (6x1.5L)', 'pack', 25.00, 5.00, 2500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(2, 'bar', 'Casier Coca-Cola / Sucrerie (24)', 'casier', 12.00, 4.00, 8500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(3, 'cuisine', 'Bouteille de Gaz B12 (12.5 kg)', 'bouteille', 4.00, 2.00, 5500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(4, 'entretien', 'Bidon Eau de Javel 5L', 'bidon', 8.00, 3.00, 3000.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(5, 'entretien', 'Papier Toilette (Paquet de 12)', 'paquet', 15.00, 5.00, 3500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(6, 'linge', 'Serviette de Bain Blanche', 'pièce', 42.00, 10.00, 4500.00, '2026-11-17 12:21:05', '2026-11-19 11:18:40');

-- --------------------------------------------------------

--
-- Structure de la table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE IF NOT EXISTS `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `stock_item_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('in','out','loss') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_stock_item_id_foreign` (`stock_item_id`),
  KEY `stock_movements_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@hotel.com', NULL, '$2y$12$YcLsejkb2dqmwyqT6WSiz.lNXIr2bJ7g.T1jQKjOhnJhBvSHgvADO', 'X7pYK3oOMYpKzCE1WT1SjStLSyh7TYXzzuevsoaHrGfZjefYE8ZKiYLi7BA1', '2026-10-31 09:07:47', '2026-11-11 09:03:14'),
(2, 'Koné Nafata', 'nafie@gmail.com', NULL, '$2y$12$XM05cWyuEEjPsHuUVGrS9ucrDRHDAP3GuoH2MkreRMsAgcZoe2z/W', NULL, '2026-11-09 11:18:06', '2026-11-17 10:32:02'),
(3, 'Coulibaly Youssef', 'youssef@yahoo.fr', NULL, '$2y$12$O5ng2kcBQvkdgGkdaYdKAeIQtUxduugJva2GLNnv7SL1Msd9ofAbW', NULL, '2026-11-17 09:23:23', '2026-11-17 09:23:23');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
