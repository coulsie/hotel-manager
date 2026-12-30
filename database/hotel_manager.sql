-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3307
-- Généré le : mer. 30 déc. 2026 à 13:18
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
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  KEY `activity_bookings_room_id_foreign` (`room_id`),
  KEY `activity_bookings_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `activity_bookings`
--

INSERT INTO `activity_bookings` (`id`, `hotel_id`, `hotel_activity_id`, `room_id`, `client_name`, `quantity`, `unit_price`, `total_amount`, `payment_status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 4, NULL, 'Groupe ESA', 1, 150000.00, 150000.00, 'paid', NULL, '2026-12-07 12:38:25', '2026-12-07 12:38:25'),
(2, 1, 1, NULL, 'Client Externe', 10, 10000.00, 100000.00, 'paid', NULL, '2026-12-07 13:12:03', '2026-12-07 13:12:03'),
(3, 1, 2, NULL, 'Client Externe', 5, 25000.00, 125000.00, 'paid', NULL, '2026-12-07 13:29:52', '2026-12-07 13:29:52'),
(4, 1, 5, 10, NULL, 1, 15000.00, 15000.00, 'paid', NULL, '2026-12-07 13:37:54', '2026-12-17 10:23:18'),
(5, 1, 1, NULL, 'Client Externe', 10, 10000.00, 100000.00, 'paid', NULL, '2026-12-07 13:49:32', '2026-12-17 10:23:13');

-- --------------------------------------------------------

--
-- Structure de la table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  KEY `audit_logs_module_index` (`module`),
  KEY `audit_logs_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `hotel_id`, `user_id`, `user_name`, `user_role`, `action`, `module`, `target_label`, `details`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Admin', 'admin', 'RAPPEL_ARRIVEE_CLIENT', 'Communication Client', 'RES-00008', 'Rappel J-1 envoyé à Koné Ibrahim (0700112233).', '127.0.0.1', '2026-12-01 13:21:34', '2026-12-01 13:21:34'),
(2, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261203-0001 • Ch. Chambre 103', 'Encaissement de 90 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-03 09:05:48', '2026-12-03 09:05:48'),
(3, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261203-0005 • Ch. Chambre 101', 'Encaissement de 18 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-03 10:15:14', '2026-12-03 10:15:14'),
(4, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261203-0008 • Ch. Chambre 101', 'Encaissement de 27 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-03 14:40:20', '2026-12-03 14:40:20'),
(5, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261204-0001 • Ch. Chambre 111', 'Encaissement de 5 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-04 08:23:03', '2026-12-04 08:23:03'),
(6, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261204-0008 • Ch. Chambre 110', 'Encaissement de 455 500 F CFA (Mode : wave).', '127.0.0.1', '2026-12-04 15:31:59', '2026-12-04 15:31:59'),
(7, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261204-0009 • Ch. Chambre 110', 'Encaissement de 455 500 F CFA (Mode : cash).', '127.0.0.1', '2026-12-04 15:32:21', '2026-12-04 15:32:21'),
(8, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261205-0001 • Ch. Chambre 116', 'Encaissement de 91 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-05 01:08:02', '2026-12-05 01:08:02'),
(9, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261205-0003 • Ch. Chambre 102', 'Encaissement de 95 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-05 21:35:14', '2026-12-05 21:35:14'),
(10, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261207-0005 • Ch. Chambre 106', 'Encaissement de 75 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-07 11:54:25', '2026-12-07 11:54:25'),
(11, 1, 1, 'Admin', 'admin', 'RAPPEL_ARRIVEE_CLIENT', 'Communication Client', 'RES-00018', 'Rappel J-1 envoyé à Josué Abraham (0707070784).', '127.0.0.1', '2026-12-08 21:49:07', '2026-12-08 21:49:07'),
(12, 1, 1, 'Admin', 'admin', 'ENVOI_EMAIL_DOCUMENT', 'Finance & FNE', 'FNE-MOCK-20261207-HBPRGL6M', 'Envoi par email à coulsie@gmail.com (115 000 F CFA TTC).', '127.0.0.1', '2026-12-09 09:17:24', '2026-12-09 09:17:24'),
(13, 1, 1, 'Admin', 'admin', 'ENVOI_EMAIL_DOCUMENT', 'Finance & FNE', 'FNE-MOCK-20261207-HBPRGL6M', 'Envoi par email à coulsie@gmail.com (115 000 F CFA TTC).', '127.0.0.1', '2026-12-09 10:06:01', '2026-12-09 10:06:01'),
(14, 1, 1, 'Admin', 'admin', 'REGLEMENT_CORPORATE', 'Facturation Entreprises B2B', 'REC-20261209-0001', 'Encaissement relevé Wileni & Co : 135 000 F CFA (1 séjours).', '127.0.0.1', '2026-12-09 11:33:11', '2026-12-09 11:33:11'),
(15, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261209-0002 • Ch. Chambre 101', 'Encaissement de 60 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-09 13:48:08', '2026-12-09 13:48:08'),
(16, 1, 1, 'Admin', 'admin', 'ENVOI_EMAIL_DOCUMENT', 'Finance & FNE', 'FNE-MOCK-20261209-5RT5BF1S', 'Envoi par email à voulsie@gmail.com (90 000 F CFA TTC).', '127.0.0.1', '2026-12-10 08:40:25', '2026-12-10 08:40:25'),
(17, 1, 1, 'Admin', 'admin', 'ENVOI_EMAIL_DOCUMENT', 'Finance & FNE', 'FNE-MOCK-20261209-5RT5BF1S', 'Envoi par email à coulsie@gmail.com (90 000 F CFA TTC).', '127.0.0.1', '2026-12-10 08:41:05', '2026-12-10 08:41:05'),
(18, 1, 1, 'Admin', 'admin', 'CREATION_COLLABORATEUR', 'Sécurité & RBAC', 'Doumbia Awa (coulsie@live.fr)', 'Création d\'un nouveau compte collaborateur avec le rôle [controleur].', '127.0.0.1', '2026-12-10 13:50:23', '2026-12-10 13:50:23'),
(19, 1, 1, 'Admin', 'admin', 'MODIFICATION_PERMISSIONS_ROLE', 'Sécurité & RBAC', 'Rôle : controleur', '1 permission(s) actives : scanner_billets', '127.0.0.1', '2026-12-10 14:14:29', '2026-12-10 14:14:29'),
(20, 1, 1, 'Admin', 'admin', 'MODIFICATION_PERMISSIONS_ROLE', 'Sécurité & RBAC', 'Rôle : restauration', '5 permission(s) actives : gerer_depenses, gerer_encours, gerer_restauration, voir_dashboard, voir_rapport_z', '127.0.0.1', '2026-12-10 14:14:39', '2026-12-10 14:14:39'),
(21, 1, 1, 'Admin', 'admin', 'MODIFICATION_PERMISSIONS_ROLE', 'Sécurité & RBAC', 'Rôle : receptionniste', '15 permission(s) actives : gerer_activites, gerer_billetterie, gerer_checkin, gerer_conferences, gerer_crm, gerer_depenses, gerer_encours, gerer_menage, gerer_restauration, gerer_services, voir_chambres, voir_dashboard, voir_iot, voir_rack, voir_rapport_z', '127.0.0.1', '2026-12-10 14:14:43', '2026-12-10 14:14:43'),
(22, 1, 1, 'Admin', 'admin', 'MODIFICATION_PERMISSIONS_ROLE', 'Sécurité & RBAC', 'Rôle : receptionniste', '15 permission(s) actives : gerer_activites, gerer_billetterie, gerer_checkin, gerer_conferences, gerer_crm, gerer_depenses, gerer_encours, gerer_menage, gerer_restauration, gerer_services, voir_chambres, voir_dashboard, voir_iot, voir_rack, voir_rapport_z', '127.0.0.1', '2026-12-10 14:14:54', '2026-12-10 14:14:54'),
(23, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261212-0001 • Ch. Chambre 102', 'Encaissement de 150 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-12 22:41:13', '2026-12-12 22:41:13'),
(24, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261212-0002 • Ch. Chambre 103', 'Encaissement de 90 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-12 22:41:50', '2026-12-12 22:41:50'),
(25, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261215-0001 • Ch. Chambre 105', 'Encaissement de 45 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-15 10:29:23', '2026-12-15 10:29:23'),
(26, 1, 1, 'Admin', 'admin', 'ENCAISSEMENT_CHAMBRE', 'Facturation', 'Reçu REC-20261215-0002 • Ch. Chambre 109', 'Encaissement de 45 000 F CFA (Mode : cash).', '127.0.0.1', '2026-12-15 10:30:45', '2026-12-15 10:30:45');

-- --------------------------------------------------------

--
-- Structure de la table `billings`
--

DROP TABLE IF EXISTS `billings`;
CREATE TABLE IF NOT EXISTS `billings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `receipt_number` varchar(191) NOT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_ticket_id` bigint(20) UNSIGNED DEFAULT NULL,
  `space_booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `service_type` varchar(191) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_method` varchar(191) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'XOF',
  `exchange_rate` decimal(12,4) NOT NULL DEFAULT 1.0000,
  `foreign_amount` decimal(15,2) DEFAULT NULL,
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
  KEY `idx_billings_service_type` (`service_type`),
  KEY `billings_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=124 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `billings`
--

INSERT INTO `billings` (`id`, `hotel_id`, `invoice_id`, `receipt_number`, `room_id`, `order_id`, `event_ticket_id`, `space_booking_id`, `service_type`, `amount_paid`, `payment_method`, `currency_code`, `exchange_rate`, `foreign_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'REC-20261123-0001', 1, NULL, NULL, NULL, 'room_booking', 11000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-11-23 16:15:30', '2026-11-23 16:29:38'),
(2, 1, NULL, 'REC-20261123-0002', 4, NULL, NULL, NULL, 'room_booking', 125000.00, 'orange_money', 'XOF', 1.0000, NULL, 'completed', '2026-11-23 16:32:02', '2026-11-23 16:32:02'),
(3, 1, NULL, 'REC-20261123-0003', 10, NULL, NULL, NULL, 'room_booking', 200000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-23 16:43:42', '2026-11-23 16:43:42'),
(4, 1, NULL, 'REC-20261123-0004', 10, NULL, NULL, NULL, 'car_wash', 2500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-23 16:45:49', '2026-11-23 16:45:49'),
(5, 1, NULL, 'REC-20261124-0001', 4, NULL, NULL, NULL, 'car_wash', 5000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 09:43:13', '2026-11-24 09:43:13'),
(6, 1, NULL, 'REC-20261124-0002', 10, 2, NULL, NULL, 'restaurant', 39500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 09:45:15', '2026-11-24 09:45:15'),
(7, 1, NULL, 'REC-20261124-0003', 1, NULL, NULL, NULL, 'room_booking', 34000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 11:20:24', '2026-11-24 11:20:24'),
(8, 1, NULL, 'REC-20261124-0004', 1, NULL, NULL, NULL, 'room_booking', 45000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 11:27:21', '2026-11-24 11:27:21'),
(9, 1, NULL, 'REC-20261124-0005', 4, 1, NULL, NULL, 'restaurant', 24500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 11:31:46', '2026-11-24 11:31:46'),
(10, 1, NULL, 'REC-20261124-0006', 2, NULL, NULL, NULL, 'room_booking', 120000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 13:13:13', '2026-11-24 13:13:13'),
(11, 1, NULL, 'REC-20261124-0007', 1, 3, NULL, NULL, 'restaurant', 73000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 15:09:48', '2026-11-24 15:09:48'),
(12, 1, NULL, 'REC-20261124-0008', 4, NULL, NULL, NULL, 'pressing', 7000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 15:11:52', '2026-11-24 15:11:52'),
(13, 1, NULL, 'REC-20261124-0009', 4, NULL, NULL, 1, 'coworking', 75000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-24 15:16:39', '2026-11-24 15:16:39'),
(14, 1, NULL, 'REC-20261125-0001', 4, NULL, NULL, NULL, 'room_booking', 111000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-25 10:38:30', '2026-11-25 10:38:30'),
(15, 1, NULL, 'REC-20261125-0002', NULL, NULL, NULL, 2, 'coworking', 25000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-11-25 13:17:44', '2026-11-25 13:17:44'),
(16, 1, NULL, 'REC-20261125-0003', NULL, NULL, NULL, 3, 'coworking', 10000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-25 13:24:59', '2026-11-25 13:24:59'),
(23, 1, NULL, 'REC-20261130-0007', NULL, NULL, NULL, 4, 'seminaire', 250000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:17:49', '2026-11-30 15:17:49'),
(22, 1, NULL, 'REC-20261130-0006', 4, NULL, NULL, NULL, 'room_booking', 75000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:16:21', '2026-11-30 15:16:21'),
(21, 1, NULL, 'REC-20261130-0005', 10, NULL, NULL, NULL, 'room_booking', 75000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 14:00:21', '2026-11-30 14:00:21'),
(20, 1, NULL, 'REC-20261130-0004', NULL, NULL, NULL, 5, 'seminaire', 200000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 13:19:32', '2026-11-30 13:19:32'),
(24, 1, NULL, 'REC-20261130-0008', NULL, NULL, NULL, 2, 'coworking', 62500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:17:53', '2026-11-30 15:17:53'),
(25, 1, NULL, 'REC-20261130-0009', NULL, NULL, NULL, 3, 'coworking', 42500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:17:57', '2026-11-30 15:17:57'),
(26, 1, NULL, 'REC-20261130-0010', NULL, NULL, NULL, 5, 'seminaire', 252500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:18:01', '2026-11-30 15:18:01'),
(27, 1, NULL, 'REC-20261130-0011', 2, NULL, NULL, NULL, 'room_booking', 180000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:19:03', '2026-11-30 15:19:03'),
(28, 1, NULL, 'REC-20261130-0012', 1, NULL, NULL, NULL, 'room_booking', 45000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:23:16', '2026-11-30 15:23:16'),
(29, 1, NULL, 'REC-20261130-0013', 11, NULL, NULL, NULL, 'room_booking', 25000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:23:31', '2026-11-30 15:23:31'),
(30, 1, NULL, 'REC-20261130-0014', 10, NULL, NULL, NULL, 'room_booking', 100000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-11-30 15:24:13', '2026-11-30 15:24:13'),
(31, 1, NULL, 'REC-20261201-0001', 1, NULL, NULL, NULL, 'room_booking', 72000.00, 'mtn_momo', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 08:48:57', '2026-12-01 08:48:57'),
(32, 1, 22, 'REC-20261201-0002', 13, NULL, NULL, NULL, 'reservation_deposit', 50000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 09:42:19', '2026-12-07 11:07:00'),
(33, 1, NULL, 'REC-20261201-0003', 4, NULL, NULL, NULL, 'reservation_deposit', 75000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 09:42:19', '2026-12-01 09:42:19'),
(34, 1, NULL, 'REC-20261201-0004', 4, 4, NULL, NULL, 'restaurant', 96000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 09:56:10', '2026-12-01 09:56:10'),
(35, 1, 21, 'REC-20261201-0005', 4, NULL, NULL, NULL, 'show_ticket', 100000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 10:39:07', '2026-12-07 11:06:57'),
(36, 1, NULL, 'REC-20261201-0006', NULL, NULL, NULL, 6, 'coworking', 25000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 11:13:21', '2026-12-01 11:13:21'),
(37, 1, NULL, 'REC-20261201-0007', NULL, NULL, NULL, 6, 'coworking', 50000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 11:13:54', '2026-12-01 11:13:54'),
(38, 1, NULL, 'REC-20261201-0008', NULL, NULL, NULL, 7, 'seminaire', 55000.00, 'card', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 11:25:12', '2026-12-01 11:25:12'),
(39, 1, NULL, 'REC-20261201-0009', NULL, NULL, NULL, 8, 'coworking', 215000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 14:36:37', '2026-12-01 14:36:37'),
(40, 1, NULL, 'REC-20261201-0010', 10, NULL, NULL, NULL, 'room_booking', 80000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-01 15:34:22', '2026-12-03 16:08:01'),
(41, 1, 24, 'REC-20261203-0001', 3, NULL, NULL, NULL, 'room_booking', 90000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 09:05:48', '2026-12-07 11:07:08'),
(42, 1, NULL, 'REC-20261203-0002', NULL, 5, NULL, NULL, 'restaurant', 68500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 09:09:59', '2026-12-03 09:09:59'),
(43, 1, NULL, 'REC-20261203-0003', NULL, NULL, NULL, 8, 'coworking', 200000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 09:10:15', '2026-12-03 09:10:15'),
(44, 1, NULL, 'REC-20261203-0004', NULL, NULL, NULL, 7, 'seminaire', 35000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 09:10:27', '2026-12-03 09:10:27'),
(45, 1, 23, 'REC-20261203-0005', 1, NULL, NULL, NULL, 'room_booking', 18000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 10:15:14', '2026-12-07 11:07:04'),
(46, 1, NULL, 'REC-20261203-0006', 1, NULL, NULL, NULL, 'room_booking', 18000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 11:30:59', '2026-12-03 11:30:59'),
(47, 1, NULL, 'REC-20261203-0007', 11, NULL, NULL, NULL, 'room_booking', 25000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 12:58:05', '2026-12-03 12:58:05'),
(48, 1, 20, 'REC-20261203-0008', 1, NULL, NULL, NULL, 'room_booking', 27000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-03 14:40:20', '2026-12-07 11:06:52'),
(49, 1, 19, 'REC-20261204-0001', 11, NULL, NULL, NULL, 'room_booking', 5000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 08:23:03', '2026-12-07 11:06:47'),
(50, 1, NULL, 'REC-20261204-0002', 16, NULL, NULL, NULL, 'room_booking', 215000.00, 'card', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 09:24:22', '2026-12-04 09:24:22'),
(51, 1, NULL, 'REC-20261204-0003', 10, 6, NULL, NULL, 'restaurant', 45000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 09:25:22', '2026-12-04 09:25:22'),
(52, 1, NULL, 'REC-20261204-0004', NULL, NULL, 11, NULL, 'show_ticket', 500000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 12:20:52', '2026-12-04 12:20:52'),
(53, 1, NULL, 'REC-20261204-0005', NULL, NULL, 11, NULL, 'show_ticket', 200000.00, 'mtn_momo', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 12:31:17', '2026-12-04 12:31:17'),
(54, 1, NULL, 'REC-20261204-0006', NULL, NULL, 12, NULL, 'show_ticket', 1800000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 12:47:50', '2026-12-04 12:47:50'),
(55, 1, NULL, 'REC-20261204-0007', NULL, NULL, 11, NULL, 'show_ticket', 500000.00, 'orange_money', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 13:35:30', '2026-12-04 13:35:30'),
(56, 1, 15, 'REC-20261204-0008', 10, NULL, NULL, NULL, 'room_booking', 455500.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 15:31:59', '2026-12-06 13:24:23'),
(57, 1, 14, 'REC-20261204-0009', 10, NULL, NULL, NULL, 'room_booking', 455500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 15:32:21', '2026-12-06 13:07:28'),
(58, 1, NULL, 'REC-20261204-0010', NULL, NULL, 12, NULL, 'show_ticket', 270000.00, 'orange_money', 'XOF', 1.0000, NULL, 'completed', '2026-12-04 18:59:55', '2026-12-04 18:59:55'),
(59, 1, NULL, 'REC-20261205-0001', 16, NULL, NULL, NULL, 'room_booking', 91000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-05 01:08:02', '2026-12-05 01:08:02'),
(60, 1, NULL, 'REC-20261205-0002', 2, NULL, NULL, NULL, 'room_booking', 55000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-05 21:34:37', '2026-12-05 21:34:37'),
(61, 1, NULL, 'REC-20261205-0003', 2, NULL, NULL, NULL, 'room_booking', 95000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-05 21:35:14', '2026-12-05 21:35:14'),
(62, 1, 13, 'REC-20261206-0001', 2, 10, NULL, NULL, 'restaurant', 114500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-06 11:59:57', '2026-12-06 13:03:46'),
(63, 1, NULL, 'REC-20261206-0002', NULL, 11, NULL, NULL, 'restaurant', 87500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-06 12:06:33', '2026-12-06 12:06:33'),
(64, 1, 16, 'REC-20261207-0001', NULL, 12, NULL, NULL, 'restaurant', 59000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 09:57:46', '2026-12-07 09:58:38'),
(65, 1, 17, 'REC-20261207-0002', NULL, NULL, NULL, NULL, 'pressing', 11000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 10:04:20', '2026-12-07 10:05:59'),
(66, 1, 18, 'REC-20261207-0003', NULL, NULL, NULL, NULL, 'car_wash', 7500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 10:07:06', '2026-12-07 10:07:49'),
(67, 1, NULL, 'REC-20261207-0004', 6, NULL, NULL, NULL, 'room_booking', 150000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 11:53:54', '2026-12-07 11:53:54'),
(68, 1, 25, 'REC-20261207-0005', 6, NULL, NULL, NULL, 'room_booking', 75000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 11:54:25', '2026-12-07 11:54:49'),
(69, 1, 26, 'TXN-20261207120529-GWMS8', 15, NULL, NULL, NULL, 'room_booking', 300000.00, 'all', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 12:05:29', '2026-12-07 12:07:57'),
(70, 1, NULL, 'REC-20261207-0006', 9, NULL, NULL, NULL, 'room_booking', 110000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 12:09:04', '2026-12-07 12:09:04'),
(71, 1, 27, 'TXN-20261207120938-BMHB3', 9, NULL, NULL, NULL, 'room_booking', 115000.00, 'mobile_money', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 12:09:38', '2026-12-07 12:11:05'),
(72, 1, 28, 'REC-20261207-0007', NULL, 13, NULL, NULL, 'restaurant', 215500.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 12:12:24', '2026-12-07 12:12:47'),
(73, 1, NULL, 'REC-20261207-0008', NULL, NULL, NULL, NULL, 'seminaire', 150000.00, 'Wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 12:38:25', '2026-12-07 12:38:25'),
(74, 1, NULL, 'REC-20261207-0009', NULL, NULL, NULL, 9, 'seminaire', 100000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 12:39:44', '2026-12-07 12:39:44'),
(75, 1, NULL, 'REC-20261207-0010', NULL, NULL, NULL, NULL, 'piscine', 100000.00, 'Espèces', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 13:12:03', '2026-12-07 13:12:03'),
(76, 1, 29, 'REC-20261207-0011', NULL, NULL, NULL, NULL, 'spa', 125000.00, 'Espèces', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 13:29:52', '2026-12-07 13:50:34'),
(77, 1, NULL, 'REC-20261207-0012', NULL, NULL, 11, NULL, 'show_ticket', 100000.00, 'mtn_momo', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 14:04:29', '2026-12-07 14:04:29'),
(78, 1, NULL, 'REC-20261207-0013', NULL, NULL, 12, NULL, 'show_ticket', 90000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 14:30:04', '2026-12-07 14:30:04'),
(79, 1, NULL, 'REC-20261207-0014', NULL, NULL, 12, NULL, 'show_ticket', 90000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 14:44:22', '2026-12-07 14:44:22'),
(80, 1, NULL, 'REC-20261207-0015', NULL, NULL, 11, NULL, 'show_ticket', 527400.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(81, 1, NULL, 'REC-20261207-0016', NULL, NULL, 11, NULL, 'show_ticket', 104440.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(82, 1, NULL, 'REC-20261207-0017', NULL, NULL, 11, NULL, 'show_ticket', 222200.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(83, 1, NULL, 'REC-20261207-0018', NULL, NULL, 11, NULL, 'show_ticket', 222200.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(84, 1, NULL, 'REC-20261207-0019', NULL, NULL, 14, NULL, 'show_ticket', 29600.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 16:05:38', '2026-12-07 16:05:38'),
(85, 1, NULL, 'REC-20261207-0020', NULL, NULL, 14, NULL, 'show_ticket', 29600.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(86, 1, NULL, 'REC-20261207-0021', NULL, NULL, 13, NULL, 'show_ticket', 23700.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(87, 1, NULL, 'REC-20261207-0022', NULL, NULL, 15, NULL, 'show_ticket', 1275000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(88, 1, NULL, 'REC-20261208-0001', 1, NULL, NULL, NULL, 'room_booking', 30000.00, 'card', 'XOF', 1.0000, NULL, 'completed', '2026-12-08 21:46:00', '2026-12-08 21:46:00'),
(89, 1, NULL, 'REC-20261209-0001', 4, NULL, NULL, NULL, 'room_booking', 135000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-09 11:33:11', '2026-12-09 11:33:11'),
(90, 1, NULL, 'REC-20261209-0002', 1, NULL, NULL, NULL, 'room_booking', 60000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-09 13:48:08', '2026-12-09 13:48:08'),
(91, 1, NULL, 'TXN-20261210090740-DGTA6', NULL, 14, NULL, NULL, 'restaurant', 94000.00, 'all', 'XOF', 1.0000, NULL, 'pending', '2026-12-10 09:07:40', '2026-12-10 09:07:40'),
(92, 1, NULL, 'TXN-20261210090752-DPR71', NULL, NULL, NULL, NULL, 'navette', 15000.00, 'mobile_money', 'XOF', 1.0000, NULL, 'pending', '2026-12-10 09:07:52', '2026-12-10 09:07:52'),
(93, 1, NULL, 'REC-20261211-0001', 15, NULL, NULL, NULL, 'room_booking', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-11 16:22:12', '2026-12-11 16:22:12'),
(94, 1, NULL, 'REC-20261211-0002', 5, NULL, NULL, NULL, 'room_booking', 150000.00, 'card', 'XOF', 1.0000, NULL, 'completed', '2026-12-11 16:29:31', '2026-12-11 16:29:31'),
(95, 1, NULL, 'REC-20261212-0001', 2, NULL, NULL, NULL, 'room_booking', 150000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-12 22:41:13', '2026-12-12 22:41:13'),
(96, 1, NULL, 'REC-20261212-0002', 3, NULL, NULL, NULL, 'room_booking', 90000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-12 22:41:50', '2026-12-12 22:41:50'),
(97, 1, NULL, 'REC-20261215-0001', 5, NULL, NULL, NULL, 'room_booking', 45000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 10:29:23', '2026-12-15 10:29:23'),
(98, 1, NULL, 'REC-20261215-0002', 9, NULL, NULL, NULL, 'room_booking', 45000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 10:30:45', '2026-12-15 10:30:45'),
(99, NULL, 41, 'SUB-20261215-0003', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 13:37:50', '2026-12-15 13:37:50'),
(100, NULL, 42, 'SUB-20261215-0004', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 13:37:54', '2026-12-15 13:37:54'),
(101, NULL, 43, 'SUB-20261215-0005', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 13:37:59', '2026-12-15 13:37:59'),
(102, NULL, 44, 'SUB-20261215-0006', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 13:40:09', '2026-12-15 13:40:09'),
(103, NULL, 45, 'SUB-20261215-0007', NULL, NULL, NULL, NULL, 'saas_subscription', 78000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 13:40:17', '2026-12-15 13:40:17'),
(104, NULL, 46, 'SUB-20261215-0008', NULL, NULL, NULL, NULL, 'saas_subscription', 78000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 15:38:55', '2026-12-15 15:38:55'),
(105, NULL, 47, 'SUB-20261215-0009', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 15:41:35', '2026-12-15 15:41:35'),
(106, NULL, 48, 'SUB-20261215-0010', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 15:43:37', '2026-12-15 15:43:37'),
(107, NULL, 49, 'SUB-20261215-0011', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 15:45:25', '2026-12-15 15:45:25'),
(108, NULL, 50, 'SUB-20261215-0012', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 15:47:58', '2026-12-15 15:47:58'),
(109, NULL, 51, 'SUB-20261215-0013', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 15:49:17', '2026-12-15 15:49:17'),
(110, NULL, 52, 'SUB-20261215-0014', NULL, NULL, NULL, NULL, 'saas_subscription', 100000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-15 16:23:30', '2026-12-15 16:23:30'),
(111, NULL, 53, 'SUB-20261217-0015', NULL, NULL, NULL, NULL, 'saas_subscription', 100001.00, 'wave', 'EUR', 655.9570, 152.45, 'completed', '2026-12-17 09:28:02', '2026-12-17 09:28:02'),
(112, 1, NULL, 'REC-20261217-0001', NULL, NULL, NULL, 9, 'seminaire', 150000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-17 10:15:45', '2026-12-17 10:15:45'),
(113, 1, NULL, 'REC-20261217-0002', 8, NULL, NULL, NULL, 'room_booking', 75000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-17 10:17:18', '2026-12-17 10:17:18'),
(114, 1, NULL, 'REC-20261217-0003', NULL, 14, NULL, NULL, 'restaurant', 94000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-17 10:17:42', '2026-12-17 10:17:42'),
(115, 1, NULL, 'REC-20261217-0004', NULL, NULL, NULL, NULL, 'piscine', 100000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-17 10:23:13', '2026-12-17 10:23:13'),
(116, 1, NULL, 'REC-20261217-0005', 10, NULL, NULL, NULL, 'navette', 15000.00, 'cash', 'XOF', 1.0000, NULL, 'completed', '2026-12-17 10:23:18', '2026-12-17 10:23:18'),
(117, 1, NULL, 'REC-20261217-0006', 10, 8, NULL, NULL, 'restaurant', 29498.00, 'cash', 'EUR', 655.9570, 44.97, 'completed', '2026-12-17 10:29:29', '2026-12-17 10:29:29'),
(118, NULL, 54, 'SUB-20261217-0016', NULL, NULL, NULL, NULL, 'saas_subscription', 100001.00, 'wave', 'EUR', 655.9570, 152.45, 'completed', '2026-12-17 12:51:14', '2026-12-17 12:51:14'),
(119, NULL, 55, 'SUB-20261217-0017', NULL, NULL, NULL, NULL, 'saas_subscription', 77999.00, 'virement', 'USD', 612.8150, 127.28, 'completed', '2026-12-17 15:44:43', '2026-12-17 15:44:43'),
(120, NULL, 56, 'SUB-20261230-0018', NULL, NULL, NULL, NULL, 'saas_subscription', 1275000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-30 09:26:31', '2026-12-30 09:26:31'),
(121, NULL, 57, 'SUB-20261230-0019', NULL, NULL, NULL, NULL, 'saas_subscription', 1020000.00, 'card', 'XOF', 1.0000, NULL, 'completed', '2026-12-30 12:54:05', '2026-12-30 12:54:05'),
(122, NULL, 58, 'SUB-20261230-0020', NULL, NULL, NULL, NULL, 'saas_subscription', 1275000.00, 'wave', 'XOF', 1.0000, NULL, 'completed', '2026-12-30 12:58:50', '2026-12-30 12:58:50'),
(123, NULL, 59, 'SUB-20261230-0021', NULL, NULL, NULL, NULL, 'saas_subscription', 300000.00, 'orange_money', 'XOF', 1.0000, NULL, 'completed', '2026-12-30 13:13:50', '2026-12-30 13:13:50');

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
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `tax_id` varchar(255) DEFAULT NULL,
  `contact_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `negotiated_discount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `credit_limit` decimal(14,2) NOT NULL DEFAULT 1500000.00,
  `payment_terms_days` int(11) NOT NULL DEFAULT 30,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `companies_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `companies`
--

INSERT INTO `companies` (`id`, `hotel_id`, `name`, `tax_id`, `contact_name`, `phone`, `email`, `address`, `negotiated_discount`, `credit_limit`, `payment_terms_days`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Wileni & Co', '2302351J', 'Coulibaly Souleymane', '001*0584365858', 'coulsie@gmail.com', 'Riviera Abatta', 10.00, 1500000.00, 30, 1, '2026-12-09 11:26:25', '2026-12-09 11:26:25');

-- --------------------------------------------------------

--
-- Structure de la table `conference_spaces`
--

DROP TABLE IF EXISTS `conference_spaces`;
CREATE TABLE IF NOT EXISTS `conference_spaces` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  PRIMARY KEY (`id`),
  KEY `conference_spaces_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `conference_spaces`
--

INSERT INTO `conference_spaces` (`id`, `hotel_id`, `name`, `category`, `capacity`, `hourly_rate`, `half_day_rate`, `full_day_rate`, `equipments`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Salle Exécutive Lagune', 'reunion', 16, 15000.00, 50000.00, 90000.00, 'Écran TV 75\", Visioconférence, Wi-Fi Fibre, Tableau blanc', 1, '2026-11-24 13:36:41', '2026-11-24 13:36:41'),
(2, 1, 'Grand Auditorium Ébène', 'seminaire', 80, 40000.00, 150000.00, 250000.00, 'Vidéoprojecteur HD, Sonorisation + 2 micros sans fil, Climatisation, Estrade', 1, '2026-11-24 13:36:41', '2026-11-24 13:36:41'),
(3, 1, 'Espace Coworking Horizon', 'coworking', 25, 2500.00, 8000.00, 15000.00, 'Poste individuel, Fibre optique haut débit, Prises électriques, Accès café', 1, '2026-11-24 13:36:41', '2026-11-24 13:36:41');

-- --------------------------------------------------------

--
-- Structure de la table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `full_name` varchar(191) NOT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) NOT NULL DEFAULT 'Ivoirienne',
  `vip_level` varchar(30) NOT NULL DEFAULT 'standard',
  `loyalty_points` int(11) NOT NULL DEFAULT 0,
  `loyalty_discount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `preferences` text DEFAULT NULL,
  `id_type` varchar(255) NOT NULL DEFAULT 'CNI',
  `id_card_number` varchar(191) DEFAULT NULL,
  `id_front_path` varchar(255) DEFAULT NULL,
  `id_back_path` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_company_id_foreign` (`company_id`),
  KEY `customers_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `customers`
--

INSERT INTO `customers` (`id`, `hotel_id`, `company_id`, `full_name`, `phone`, `email`, `nationality`, `vip_level`, `loyalty_points`, `loyalty_discount`, `preferences`, `id_type`, `id_card_number`, `id_front_path`, `id_back_path`, `address`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-11-04 10:48:04', '2026-11-04 10:48:04'),
(2, 1, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-04 11:26:29', '2026-11-04 11:26:29'),
(3, 1, NULL, 'KONE NAFATA', '0102034568', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 24513578925', NULL, NULL, NULL, NULL, '2026-11-04 14:08:50', '2026-11-04 14:08:50'),
(4, 1, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-11-04 14:52:48', '2026-11-04 14:52:48'),
(5, 1, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-04 15:05:01', '2026-11-04 15:05:01'),
(6, 1, NULL, 'KONE NAFATA', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 24513578925', NULL, NULL, NULL, NULL, '2026-11-11 11:27:57', '2026-11-11 11:27:57'),
(7, 1, NULL, 'Yoro Sylvanus', '0405021326', NULL, 'Ivoirienne', 'silver', 525, 5.00, NULL, 'CNI', 'CNI21245', NULL, NULL, NULL, NULL, '2026-11-11 11:44:29', '2026-11-11 11:44:29'),
(8, 1, NULL, 'Kouadio Seraphin', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-11 12:00:54', '2026-11-11 12:00:54'),
(9, 1, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-11-11 12:50:38', '2026-11-11 12:50:38'),
(10, 1, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-11 13:11:52', '2026-11-11 13:11:52'),
(11, 1, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-11-11 13:31:24', '2026-11-11 13:31:24'),
(12, 1, NULL, 'KONE NAFATA', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-11 13:33:21', '2026-11-11 13:33:21'),
(13, 1, NULL, 'Kouadio Seraphin', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 24513578925', NULL, NULL, NULL, NULL, '2026-11-11 13:34:33', '2026-11-11 13:34:33'),
(14, 1, NULL, 'COULIBALY YOUSSEF', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-11-11 13:40:01', '2026-11-11 13:40:01'),
(15, 1, NULL, 'KONE YAYA', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-11 13:41:05', '2026-11-11 13:41:05'),
(16, 1, NULL, 'Koffi Samption', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 24513578925', NULL, NULL, NULL, NULL, '2026-11-11 13:57:48', '2026-11-11 13:57:48'),
(17, 1, NULL, 'COULIBALY YOUSSEF', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-11-11 14:22:09', '2026-11-11 14:22:09'),
(18, 1, NULL, 'KONE NAFATA', '0102034568', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-11 14:22:59', '2026-11-11 14:22:59'),
(19, 1, NULL, 'Kouadio Seraphin', '0102034568', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI21245', NULL, NULL, NULL, NULL, '2026-11-11 14:41:10', '2026-11-11 14:41:10'),
(20, 1, NULL, 'Amara Kanté', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-12 14:32:48', '2026-11-12 14:32:48'),
(21, 1, NULL, 'Abade Luc Romuald', '0725435689', NULL, 'Ivoirienne', 'standard', 90, 0.00, NULL, 'Passeport', 'CI001248', NULL, NULL, NULL, NULL, '2026-11-13 10:40:18', '2026-11-13 10:40:18'),
(22, 1, NULL, 'Kouamé Jean-Marc', '07 89 45 12 36', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CI-00984521', NULL, NULL, NULL, NULL, '2026-11-17 08:27:28', '2026-11-17 08:27:28'),
(23, 1, NULL, 'Ablasse Ouédraogo', '0407050602', NULL, 'Ivoirienne', 'standard', 135, 0.00, NULL, 'CNI', 'CI0012345', NULL, NULL, NULL, NULL, '2026-11-23 16:15:30', '2026-11-23 16:15:30'),
(24, 1, NULL, 'KONE YAYA', '0405021326', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-23 16:32:02', '2026-11-23 16:32:02'),
(25, 1, NULL, 'Kouadio Seraphin', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-11-23 16:43:42', '2026-11-23 16:43:42'),
(26, 1, NULL, 'Koné Mariam', '0124536966', NULL, 'Ivoirienne', 'silver', 300, 5.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-11-24 13:12:45', '2026-11-24 13:12:45'),
(27, 1, NULL, 'Coulibaly Sie Yacouba', '0407050602', NULL, 'Ivoirienne', 'standard', 25, 0.00, NULL, 'CNI', NULL, NULL, NULL, NULL, NULL, '2026-11-27 13:59:16', '2026-11-27 13:59:16'),
(28, 1, NULL, 'Yao Théophile', '0707584639', 'theoyao@gmail.com', 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', NULL, NULL, NULL, 'Paris', 'Client inscrit via réservation en ligne (Site Web)', '2026-11-27 14:36:55', '2026-11-27 14:36:55'),
(29, 1, NULL, 'Agodio Toti Lazarre', '0412356894', 'lazearretoti@gmail.com', 'Ivoirienne', 'standard', 90, 0.00, NULL, 'CNI', NULL, NULL, NULL, 'Amsterdam', 'Client inscrit via réservation en ligne (Site Web)', '2026-11-30 09:48:02', '2026-11-30 09:48:02'),
(30, 1, NULL, 'Koné Ibrahim', '0700112233', 'ibrahimkone@gmail.com', 'Ivoirienne', 'standard', 50, 0.00, NULL, 'CNI', NULL, NULL, NULL, 'Divo', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-01 09:32:30', '2026-12-01 09:32:30'),
(31, 1, NULL, 'Ettien Franck', '2012365498', 'fracke@gmail.com', 'Ivoirienne', 'standard', 150, 0.00, NULL, 'CNI', NULL, NULL, NULL, 'Duékou', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-01 09:35:18', '2026-12-01 09:35:18'),
(32, 1, NULL, 'Silué Yaya', '0504062456', NULL, 'Ivoirienne', 'standard', 27, 0.00, NULL, 'CNI', 'CNI 001245678', NULL, NULL, NULL, NULL, '2026-12-03 11:30:59', '2026-12-03 11:30:59'),
(33, 1, NULL, 'Amara Kanté', '0102034568', NULL, 'Ivoirienne', 'standard', 30, 0.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-12-03 12:58:05', '2026-12-03 12:58:05'),
(34, 1, NULL, 'Raoul Yassoungo', '120425637', NULL, 'Ivoirienne', 'silver', 290, 5.00, NULL, 'CNI', 'CNi241', NULL, NULL, NULL, NULL, '2026-12-04 09:24:22', '2026-12-04 09:24:22'),
(35, 1, NULL, 'Kone Guy Richard', '0707967509', 'guyrichardkone@gmail.com', 'Ivoirienne', 'silver', 300, 5.00, NULL, 'CNI', NULL, NULL, NULL, 'Songon', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-04 18:54:35', '2026-12-04 18:54:35'),
(36, 1, NULL, 'Jules Yéboua', '0145789623', NULL, 'Ivoirienne', 'standard', 150, 0.00, NULL, 'CNI', 'cni2358588', NULL, NULL, NULL, NULL, '2026-12-05 21:34:37', '2026-12-05 21:34:37'),
(37, 1, NULL, 'Silué Vali', '2135999', NULL, 'Ivoirienne', 'standard', 225, 0.00, NULL, 'CNI', 'vc12263', NULL, NULL, NULL, NULL, '2026-12-07 11:53:54', '2026-12-07 11:53:54'),
(38, 1, NULL, 'Kouadio Seraphin', '2135999', NULL, 'Ivoirienne', 'silver', 225, 5.00, NULL, 'CNI', 'CI001248', NULL, NULL, NULL, NULL, '2026-12-07 12:09:04', '2026-12-07 12:09:04'),
(39, 1, NULL, 'Josué Abraham', '0707070784', NULL, 'Ivoirienne', 'standard', 90, 0.00, NULL, 'CNI', 'CI014257', NULL, NULL, NULL, NULL, '2026-12-08 21:46:00', '2026-12-08 21:46:00'),
(40, 1, NULL, 'Yeo Doulourou', '0104020607', 'doulourou@gmail.com', 'Ivoirienne', 'standard', 225, 0.00, NULL, 'CNI', NULL, NULL, NULL, 'amsterdaA', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-08 22:48:38', '2026-12-08 22:48:38'),
(41, 1, NULL, 'Kouassi Jean-Marc', '07 08 09 10 11', NULL, 'Ivoirienne', 'standard', 90, 0.00, NULL, 'CNI', 'CI203154867', NULL, NULL, NULL, NULL, '2026-12-09 07:33:03', '2026-12-09 07:33:03'),
(42, 1, NULL, 'Adama Kamara', '0105696969', NULL, 'Ivoirienne', 'standard', 135, 0.00, NULL, 'CNI', 'C0124578', NULL, NULL, NULL, NULL, '2026-12-09 11:30:29', '2026-12-09 11:30:29'),
(43, 1, NULL, 'Ouattara Abdoul Karim', '0584365858', NULL, 'Ivoirienne', 'silver', 415, 5.00, NULL, 'CNI', 'CNI 123333', NULL, NULL, NULL, NULL, '2026-12-11 16:22:12', '2026-12-11 16:22:12'),
(44, 1, NULL, 'Georges Weah', '0102040707', NULL, 'Liberienne', 'silver', 231, 5.00, NULL, 'Passeport', 'VFH12035545', NULL, NULL, NULL, NULL, '2026-12-11 16:29:31', '2026-12-11 16:29:31'),
(45, 1, NULL, 'KOFFI YAO', '0708091011', NULL, 'Ivoirienne', 'standard', 45, 0.00, NULL, 'CNI', 'C0124578', 'id-scans/zQFmake2AefykXLBGsp8kAWXGdDzqZlpiwkDgZRB.pdf', 'id-scans/PzCm3xLURFh0LD4UVsWvAu3CODq1YOIU9pg4f32n.pdf', NULL, NULL, '2026-12-12 09:54:25', '2026-12-12 12:04:35'),
(46, 1, NULL, 'KAMAGATé MOUSSA', '0584365858', 'coulsie@live.fr', 'Ivoirienne', 'standard', 45, 0.00, NULL, 'Permis', 'VDC124578', 'id-scans/sLWf07vQvweeZDszhzji9cm2Dwtus92DIeslUXTP.pdf', 'id-scans/XOdiHAfOh6bFDoU65e8x1Dgi7qneIi7ltytUk3a3.pdf', 'Sassandra', 'Client inscrit via réservation en ligne (Site Web)', '2026-12-12 13:07:46', '2026-12-12 13:08:48'),
(47, 1, NULL, 'Ouattara Ousmani', '0143677424', NULL, 'Ivoirienne', 'standard', 0, 0.00, NULL, 'CNI', 'cni21022', NULL, NULL, NULL, NULL, '2026-12-17 10:17:18', '2026-12-17 10:17:18');

-- --------------------------------------------------------

--
-- Structure de la table `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `matricule` varchar(50) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL DEFAULT 'Agent Polyvalent',
  `department` varchar(255) NOT NULL DEFAULT 'Hébergement',
  `phone` varchar(50) DEFAULT NULL,
  `cnps_number` varchar(50) DEFAULT NULL,
  `fiscal_parts` decimal(3,1) NOT NULL DEFAULT 1.0,
  `base_salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `hire_date` date DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `housekeeper_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_matricule_unique` (`matricule`),
  KEY `employees_user_id_index` (`user_id`),
  KEY `employees_housekeeper_id_index` (`housekeeper_id`),
  KEY `employees_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `employees`
--

INSERT INTO `employees` (`id`, `hotel_id`, `matricule`, `full_name`, `position`, `department`, `phone`, `cnps_number`, `fiscal_parts`, `base_salary`, `hire_date`, `user_id`, `housekeeper_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'EMP-U001', 'Admin', 'Agent Hôtelier', 'Réception & Administration', NULL, NULL, 1.0, 150000.00, NULL, 1, NULL, 1, '2026-12-11 09:39:40', '2026-12-11 09:39:40'),
(2, 1, 'EMP-U002', 'Koné Nafata', 'Agent Hôtelier', 'Réception & Administration', NULL, NULL, 1.0, 150000.00, NULL, 2, NULL, 1, '2026-12-11 09:39:40', '2026-12-11 09:39:40'),
(3, 1, 'EMP-U003', 'Coulibaly Youssef', 'Agent Hôtelier', 'Réception & Administration', NULL, NULL, 1.0, 150000.00, NULL, 3, NULL, 1, '2026-12-11 09:39:40', '2026-12-11 09:39:40'),
(4, 1, 'EMP-U004', 'Doumbia Awa', 'Agent Hôtelier', 'Réception & Administration', NULL, NULL, 1.0, 150000.00, NULL, 4, NULL, 1, '2026-12-11 09:39:40', '2026-12-11 09:39:40'),
(5, 1, '287688C', 'COULIBALY SIE YACOUBA', 'Agent Hôtelier', 'Réception & Administration', NULL, NULL, 1.0, 150000.00, NULL, 5, NULL, 1, '2026-12-11 09:39:40', '2026-12-11 09:39:40'),
(6, 1, 'EMP-HK001', 'Koné Mariam', 'Femme de Chambre', 'Gouvernance & Étages', '047581233', NULL, 1.0, 90000.00, NULL, NULL, 1, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(7, 1, 'EMP-HK002', 'Assetou Sawadogo', 'Femme de Chambre', 'Gouvernance & Étages', '0124536966', NULL, 1.0, 90000.00, NULL, NULL, 2, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(8, 1, 'EMP-HK003', 'Agnero gertrude', 'Femme de Chambre', 'Gouvernance & Étages', '012345678', NULL, 1.0, 90000.00, NULL, NULL, 3, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(9, 1, 'EMP-HK004', 'Kouassi Aya Brigitte', 'Femme de Chambre', 'Gouvernance & Étages', '07 08 11 22 33', NULL, 1.0, 90000.00, NULL, NULL, 4, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(10, 1, 'EMP-HK005', 'Traoré Aminata', 'Femme de Chambre', 'Gouvernance & Étages', '05 44 55 66 77', NULL, 1.0, 90000.00, NULL, NULL, 5, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(11, 1, 'EMP-HK006', 'Yao Adjoua Clarisse', 'Femme de Chambre', 'Gouvernance & Étages', '01 02 03 04 05', NULL, 1.0, 90000.00, NULL, NULL, 6, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(12, 1, 'EMP-HK007', 'Diabaté Fatoumata', 'Femme de Chambre', 'Gouvernance & Étages', '07 58 96 32 14', NULL, 1.0, 90000.00, NULL, NULL, 7, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(13, 1, 'EMP-HK008', 'Bamba Souleymane', 'Femme de Chambre', 'Gouvernance & Étages', '05 88 77 66 55', NULL, 1.0, 90000.00, NULL, NULL, 8, 1, '2026-12-11 09:41:24', '2026-12-11 09:41:24'),
(14, 1, 'ASS01', 'adminAssinie', 'Personnel Logiciel', 'Administration & Réception', NULL, NULL, 1.0, 0.00, NULL, 6, NULL, 1, '2026-12-14 11:22:05', '2026-12-14 11:22:05');

-- --------------------------------------------------------

--
-- Structure de la table `events`
--

DROP TABLE IF EXISTS `events`;
CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `show_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `performance_date` datetime NOT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `events_show_id_foreign` (`show_id`),
  KEY `events_is_archived_index` (`is_archived`),
  KEY `events_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `events`
--

INSERT INTO `events` (`id`, `hotel_id`, `show_id`, `title`, `description`, `performance_date`, `is_archived`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Grand Concert Concert d\'Ouverture', NULL, '2026-10-31 20:00:00', 0, '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(2, 1, 1, 'Concert gadji celi', 'cfvg', '2026-11-05 20:30:00', 0, '2026-11-02 11:35:44', '2026-11-02 14:06:49'),
(3, 1, 1, 'concert Ismael Isaac', 'cvbbg', '2026-11-28 16:40:00', 0, '2026-11-02 11:40:54', '2026-11-09 15:04:00'),
(4, 1, 1, 'Concerto de Fin d\'année', 'gghgh', '2026-12-31 23:00:00', 0, '2026-12-01 10:14:35', '2026-12-01 10:14:35'),
(5, 1, 2, 'Concert de Aicha Koné', NULL, '2026-12-20 20:30:00', 0, '2026-12-07 16:28:05', '2026-12-07 16:28:05');

-- --------------------------------------------------------

--
-- Structure de la table `event_inquiries`
--

DROP TABLE IF EXISTS `event_inquiries`;
CREATE TABLE IF NOT EXISTS `event_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  PRIMARY KEY (`id`),
  KEY `event_inquiries_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `event_inquiries`
--

INSERT INTO `event_inquiries` (`id`, `hotel_id`, `space_type`, `event_date`, `guests_count`, `full_name`, `phone`, `email`, `company_name`, `details`, `room_rental_fee`, `coffee_count`, `coffee_unit_price`, `coffee_total`, `restaurant_count`, `restaurant_unit_price`, `restaurant_total`, `package_count`, `package_unit_price`, `package_total`, `catering_unit_price`, `catering_fee`, `equipment_fee`, `quoted_total`, `admin_notes`, `quoted_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Espace Coworking & Réunions', '2026-12-03', 20, 'KJules N\'guettia', '0102035859', NULL, NULL, 'Pause Café', 125000.00, 15, 1000.00, 15000.00, 15, 5000.00, 75000.00, 15, 5000.00, 75000.00, 0.00, 90000.00, 125000.00, 415000.00, NULL, '2026-11-30 13:18:51', 'confirmed', '2026-11-30 10:18:27', '2026-12-01 14:36:37'),
(2, 1, 'Salle de Conférence & Séminaire', '2026-12-02', 30, 'Zamble bi balo', '0102010201', NULL, NULL, 'pause cafe', 100000.00, 55, 1000.00, 55000.00, 55, 2500.00, 137500.00, 55, 2000.00, 110000.00, 0.00, 192500.00, 50000.00, 452500.00, NULL, '2026-11-30 12:39:26', 'confirmed', '2026-11-30 11:28:21', '2026-11-30 13:19:32'),
(3, 1, 'Espace Coworking & Réunions', '2026-12-04', 25, 'Aké Siméon', '0101010204', NULL, NULL, NULL, 0.00, 50, 15000.00, 750000.00, 25, 2500.00, 62500.00, 25, 5000.00, 125000.00, 0.00, 812500.00, 0.00, 937500.00, NULL, '2026-12-01 14:33:10', 'contacted', '2026-12-01 14:32:16', '2026-12-01 14:33:10');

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
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `event_tickets`
--

INSERT INTO `event_tickets` (`id`, `event_id`, `ticket_type`, `total_capacity`, `available_seats`, `price`, `created_at`, `updated_at`) VALUES
(10, 3, 'populaire', 3000, 3000, 10000.00, '2026-11-09 15:04:00', '2026-11-09 15:04:00'),
(11, 4, 'honneurs', 25, 0, 100000.00, '2026-12-01 10:14:35', '2026-12-07 15:25:51'),
(9, 3, 'honneurs', 50, 50, 100000.00, '2026-11-09 15:04:00', '2026-11-12 09:40:13'),
(8, 3, 'vip', 150, 150, 50000.00, '2026-11-09 15:04:00', '2026-11-09 15:22:25'),
(12, 4, 'vip', 25, 0, 90000.00, '2026-12-01 10:14:35', '2026-12-07 14:44:22'),
(13, 4, 'gratuit', 2, 0, 20000.00, '2026-12-01 10:14:35', '2026-12-07 16:14:05'),
(14, 4, 'populaire', 7500, 6894, 148.00, '2026-12-01 10:14:35', '2026-12-07 16:14:05'),
(15, 5, 'populaire', 3500, 3495, 10000.00, '2026-12-07 16:28:05', '2026-12-07 16:28:48'),
(16, 5, 'vip', 500, 490, 50000.00, '2026-12-07 16:28:05', '2026-12-07 16:28:48'),
(17, 5, 'honneurs', 500, 495, 100000.00, '2026-12-07 16:28:05', '2026-12-07 16:28:48'),
(18, 5, 'gratuit', 500, 497, 75000.00, '2026-12-07 16:28:05', '2026-12-07 16:28:48');

-- --------------------------------------------------------

--
-- Structure de la table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `voucher_number` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `amount_ht` decimal(12,2) NOT NULL DEFAULT 0.00,
  `vat_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `vat_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Espèces',
  `beneficiary` varchar(255) DEFAULT NULL,
  `supplier_ncc` varchar(50) DEFAULT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `expense_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expenses_voucher_number_unique` (`voucher_number`) USING HASH,
  KEY `expenses_user_id_foreign` (`user_id`),
  KEY `expenses_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `expenses`
--

INSERT INTO `expenses` (`id`, `hotel_id`, `voucher_number`, `category`, `description`, `amount`, `amount_ht`, `vat_rate`, `vat_amount`, `payment_method`, `beneficiary`, `supplier_ncc`, `reference`, `user_id`, `expense_date`, `created_at`, `updated_at`) VALUES
(1, 1, 'DEP-20261201-001', 'autre', 'Avance sur salaire : Coulibaly Youssef (Acompte)', 25000.00, 0.00, 0.00, 0.00, 'Espèces', 'Coulibaly Youssef', NULL, 'RH-AVANCE', 1, '2026-12-01', '2026-12-01 11:30:51', '2026-12-01 11:30:51'),
(2, 1, 'DEP-20261204-083012-CXGH', 'Maintenance & Réparations', 'Maintenance Chambre Chambre 104 (Kone moussa (Frigoriste)) : Remplacement de condensateur', 25000.00, 0.00, 0.00, 0.00, 'cash', NULL, NULL, NULL, 1, '2026-12-04', '2026-12-04 08:30:12', '2026-12-04 08:30:12'),
(3, 1, 'DEP-20261204-092204-NXIB', 'Maintenance & Réparations', 'Maintenance Chambre Chambre 106 (Équipe Technique) : Remplacement Climatiseur', 150000.00, 0.00, 0.00, 0.00, 'cash', NULL, NULL, NULL, 1, '2026-12-04', '2026-12-04 09:22:04', '2026-12-04 09:22:04'),
(4, 1, 'DEP-20261211-001', 'autre', 'Solde Salaire (December 2026) : Coulibaly Youssef (EMP-U003)', 119000.00, 119000.00, 0.00, 0.00, 'Virement', 'Coulibaly Youssef', NULL, 'RH-PAIE-2026-12', 5, '2026-12-11', '2026-12-11 09:46:57', '2026-12-11 09:46:57'),
(5, 1, 'DEP-20261211-002', 'autre', 'Solde Salaire (December 2026) : COULIBALY SIE YACOUBA (287688C)', 140550.00, 140550.00, 0.00, 0.00, 'Espèces', 'COULIBALY SIE YACOUBA', NULL, 'RH-PAIE-2026-12', 5, '2026-12-11', '2026-12-11 10:13:52', '2026-12-11 10:13:52'),
(6, 1, 'DEP-20261211-003', 'autre', 'Solde Salaire (December 2026) : Admin (EMP-U001)', 140550.00, 140550.00, 0.00, 0.00, 'Espèces', 'Admin', NULL, 'RH-PAIE-2026-12', 5, '2026-12-11', '2026-12-11 10:15:02', '2026-12-11 10:15:02'),
(7, 1, 'DEP-20261211-004', 'autre', 'Solde Salaire (December 2026) : Bamba Souleymane (EMP-HK008)', 81930.00, 81930.00, 0.00, 0.00, 'Espèces', 'Bamba Souleymane', NULL, 'RH-PAIE-2026-12', 5, '2026-12-11', '2026-12-11 10:30:46', '2026-12-11 10:30:46'),
(8, 1, 'DEP-20261211-005', 'autre', 'Solde Salaire (December 2026) : Doumbia Awa (EMP-U004)', 128550.00, 128550.00, 0.00, 0.00, 'Espèces', 'Doumbia Awa', NULL, 'RH-PAIE-2026-12', 5, '2026-12-11', '2026-12-11 12:12:40', '2026-12-11 12:12:40');

-- --------------------------------------------------------

--
-- Structure de la table `extra_services`
--

DROP TABLE IF EXISTS `extra_services`;
CREATE TABLE IF NOT EXISTS `extra_services` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  KEY `extra_services_room_id_foreign` (`room_id`),
  KEY `extra_services_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `extra_services`
--

INSERT INTO `extra_services` (`id`, `hotel_id`, `category`, `service_name`, `quantity`, `unit_price`, `total_amount`, `room_id`, `customer_name`, `work_status`, `payment_status`, `created_at`, `updated_at`) VALUES
(1, 1, 'car_wash', 'SUV', 1, 2500.00, 2500.00, 10, NULL, 'ready', 'paid', '2026-11-23 16:45:29', '2026-11-30 15:11:24'),
(2, 1, 'car_wash', 'SUV', 2, 2500.00, 5000.00, 4, NULL, 'ready', 'paid', '2026-11-23 16:46:39', '2026-11-30 15:11:26'),
(3, 1, 'pressing', 'Ensemble costume', 3, 2000.00, 6000.00, 4, NULL, 'ready', 'paid', '2026-11-24 10:40:55', '2026-11-30 15:11:27'),
(4, 1, 'pressing', 'Pantalon', 5, 1000.00, 5000.00, 4, NULL, 'ready', 'paid', '2026-11-24 10:41:18', '2026-11-30 15:11:28'),
(5, 1, 'pressing', 'Chemise', 7, 1000.00, 7000.00, 4, NULL, 'ready', 'paid', '2026-11-24 10:41:29', '2026-11-30 15:11:29'),
(6, 1, 'pressing', 'Pantalon', 11, 1000.00, 11000.00, NULL, 'Touré Mamadou', 'pending', 'paid', '2026-12-07 10:04:14', '2026-12-07 10:04:20'),
(7, 1, 'car_wash', 'SUV', 3, 2500.00, 7500.00, NULL, 'Touré Mamadou', 'pending', 'paid', '2026-12-07 10:06:43', '2026-12-07 10:07:06');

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
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `category` varchar(50) NOT NULL,
  `title` varchar(191) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gallery_items_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `hotel_id`, `category`, `title`, `description`, `image`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'chambres', 'Suite VIP & Salon Privé', 'Espace salon, bureau exécutif et literie King Size', 'rooms/suite-vip.jpg', 1, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(2, 1, 'chambres', 'Chambre Luxe & Confort', 'Ambiance feutrée, TV Smart et espace détente', 'rooms/luxe.jpg', 2, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(3, 1, 'restaurant', 'Restaurant Gastronomique', 'Cuisine locale et internationale, service continu & room service', 'gallery/restaurant.jpg', 3, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(4, 1, 'piscine', 'Piscine & Espace Détente', 'Bassin extérieur, transats et rafraîchissements au bar', 'gallery/piscine.jpg', 4, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(5, 1, 'salles', 'Salle de Conférence & Séminaire', 'Équipement audiovisuel complet, vidéoprojecteur et Wi-Fi', 'gallery/seminaire.jpg', 5, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(6, 1, 'salles', 'Espace Coworking & Réunions', 'Postes connectés, pauses café et climatisation', 'gallery/coworking.jpg', 6, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(7, 1, 'spectacle', 'Salle de Spectacle & Concerts', 'Scène équipée, soirées culturelles et galas', 'gallery/spectacle.jpg', 7, '2026-11-27 14:21:29', '2026-11-27 14:21:29'),
(8, 1, 'restaurant', 'Hall d\'Accueil & Réception', 'Accueil personnalisé 24h/24 et conciergerie', 'gallery/reception.jpg', 8, '2026-11-27 14:21:29', '2026-11-27 14:21:29');

-- --------------------------------------------------------

--
-- Structure de la table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
CREATE TABLE IF NOT EXISTS `hotels` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL DEFAULT 'Abidjan',
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `deployment_mode` enum('cloud','local') NOT NULL DEFAULT 'cloud',
  `plan_type` enum('monthly','annual','lifetime') NOT NULL DEFAULT 'monthly',
  `monthly_fee` int(10) UNSIGNED NOT NULL DEFAULT 50000,
  `max_rooms` int(10) UNSIGNED NOT NULL DEFAULT 30,
  `status` enum('active','suspended','expired') NOT NULL DEFAULT 'active',
  `expires_at` date DEFAULT NULL,
  `machine_fingerprint` varchar(255) DEFAULT NULL,
  `license_key` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `city`, `phone`, `email`, `deployment_mode`, `plan_type`, `monthly_fee`, `max_rooms`, `status`, `expires_at`, `machine_fingerprint`, `license_key`, `created_at`, `updated_at`) VALUES
(1, 'Grand Hôtel Lagune Abidjan', 'Abidjan', NULL, 'reception@grandhotellagune.ci', 'local', 'lifetime', 0, 50, 'active', NULL, NULL, NULL, '2026-12-12 22:57:04', '2026-12-15 12:09:58'),
(2, 'Hôtel Assinie Beach', 'Abidjan', '0407050602', NULL, 'cloud', 'monthly', 78000, 30, 'active', '2027-06-12', '', 'eyJpdiI6Ik1YQkRpTEU1UzBQaStiS0JzSW9tOFE9PSIsInZhbHVlIjoiVklEQy8wNlNLQ0ZTWUdQRm1ncnhaOUp2dEk5cXJxckxRbENlbWFpY1k1VVFUZmNCNVdiOVU2c1N6UVdwZkhoeUdUd2puV3dCeW9jK3VSTWlBSWJ3R3FXRmhvb0hUNE9lVXcreDg5LzZuL2QzNG44V3V2Z3dzdUZyV1lKYSs3OEkzQkIwY0hiL3hGVk4xRHlJSUxlMnArTTRmMXMxSTU1a2lIbW00aTZBWUhIbURoMXB1UVBaQ2FXOHIyNDNhOFJNdFJKRWRteE9Wd0d5cFFvR2dLaEIydXhZRThPTEpKTGxyUVFyT3ZiTmxIMD0iLCJtYWMiOiJlMTVjNGUxM2ZjMGFiZTg4OGIyNGMyNjk5NWYyMzA2OTU4MmQ3YTNhNDQxNmFkMzRjOWU3MDE5YmQxYjI1MWUxIiwidGFnIjoiIn0=', '2026-12-12 23:49:56', '2026-12-30 10:09:11'),
(3, 'Hotel Wochouon de Tafiré', 'Tafiré', '0707584639', NULL, 'cloud', 'monthly', 100000, 30, 'active', '2029-02-14', '', 'eyJpdiI6Ik83OUFVcXlqNjNVREV0VnFVeVdxT3c9PSIsInZhbHVlIjoiVFhiUWJJN0FzZHYrZ0wwNjRoWEZXdFplUnRjRWJDamYrOFRXQVJTYkt6Uzd0NGtyTVVZVCtjNDhmMFRJaUpsSFY1b21mYjdtdjJBSGthUVJYZ0ZPWS9OVHJwYzVDL0Z2TFVteElMdEJDRWF5Mkh4NnhWNitQVHpHNlh0MlVFWFNyeStZRW1oa1RpNFUxUG44aHNNTThQYmMyeGhpYjJoZEZZckxWWWJzbWlwa3luREE4ZzVPOVo2RjNrbVRDK29HbkpzVEZTc1hnWW9RWnM0MHVEZVM2K3Y3d3VlWHZYSzFSS3RxTnN4T2FTZTZUUnMraXJMT0tHRkNZR3ZFeXluRiIsIm1hYyI6ImRlN2IyZTMyMGJmNjYzZjY0N2ExMmU5ZGYyYzE0YmEwNmMwZDYyZDZjZWFmMDNhMzI0NzliZDFlZjQzNTI5ZDkiLCJ0YWciOiIifQ==', '2026-12-14 12:58:46', '2026-12-30 10:09:00'),
(4, 'Hôtel Test Cocody', 'Abidjan, Côte d\'Ivoire', '+225 07 01 02 03 04', 'test.cocody@hotel.ci', 'local', 'annual', 125000, 30, 'active', '2027-12-30', NULL, 'eyJpdiI6Im8zSUJEb2tma0kxME5iU1JVVngyYUE9PSIsInZhbHVlIjoiSHcwOGlUcmVJWGtkZGRNMVcvTExuUVV3Q1RUYTNLaC80djJzQzArY0RMTnlpc1U3Z1VWa2RnL1l6Y1FXV0F4bmRkQUE4MTVjM09NUGFoM1BoS3lYZmsvWkJyWHlKRUs2L0ladXJWeGVBL21QNmZYNDZLd2Z1OE52QmoyeHAyek0xTWJPUEhMem5WRXZnUktzdjNqL1laSm53R2xjdElLUUMyTXhsQitGamdhWVI2WTFOZ0IxdnIraWRyVjZPZ1M4emxzRFF2b0NnWmVzZTlibDI2d2d3QVFYd1ZZMlYybDVKRHpseUZFbmdMRT0iLCJtYWMiOiI0ZjhlNTQzZTEzZThhYWUyYTI3N2ZlMDAzYzRhNmI2ZjllM2ViZmYwOTRkMDNmZDVlNzcxNjk1MjE2MTAxMTBkIiwidGFnIjoiIn0=', '2026-12-30 09:26:05', '2026-12-30 09:26:31'),
(5, 'Hotel Test Treichville', 'Abidjan, Treichville, Côte d\'Ivoire', '0707584396', 'blaise@hotel.ci', 'cloud', 'monthly', 100000, 30, 'active', '2027-12-30', NULL, 'eyJpdiI6ImtueFdXNTNiNk84VHNtOEE4L1NXN3c9PSIsInZhbHVlIjoiUEJKdEJtUkErSDEyVjlzdnBZTDJRd3hzU0FZNWI2RE1nbUxTRk04MXFsb2s5SWZBUFFUb2gyMjNDbk05MnJzWVc0eUdkeklmbG1DZEg3NlpCb0xtdDRYK0luYkpxdm42eUFsZVRLczJnd3AwUHNpZmxscDdDemQxRUwwQXA1TkxmeFJrWWN2L0F2bk9hZUIzTE8xelprbU0xbzNLY2JiMkRqMnZiZEFDTDYvSnM1a2lmTTB4dzlQOFBwTk4zMHNSTWVQUGk3TkJ5OGhvVVlvK0VaYit5VmdqbnYxUGd3ZDhnS3dEaGlsQ3lSdz0iLCJtYWMiOiI1OGZmYzkwYTkxZmExNmUyMWE2MGEyNzRiM2NlZjYzMDk5ZDk1NDFmMGUwMTZkNzFhMDVhMWQ5OThhZGY0YzA2IiwidGFnIjoiIn0=', '2026-12-30 12:53:50', '2026-12-30 12:54:05'),
(6, 'hotel Test Adjamé', 'Abidjan, Adjamé Côte d\'Ivoire', '0124536966', 'sieben@hotel.ci', 'local', 'annual', 125000, 30, 'active', '2027-12-30', NULL, 'eyJpdiI6IkNSeENkWXNJSkxCSnVmWllGckNMeUE9PSIsInZhbHVlIjoiSDhaRVpUOW5rSlNHVjNkbnJOVEw0M2pZRzFMTG1DdXBsdkNHL3RXdmlIdGJGUmlLNzEyeE5Tb01RK0kxUWNWYWlZejc0U0Z3dGhnam5TNG5ZcDYwcm83WVpsQ0E2VjFBaXlwNndHWHR6YytHSDlBRjd1TUpDSWhFMnNZTzBmRWVpYi9MWWhzTk5hSy9WNkk1NVRSNG1EbVdQNkNlNXJMUlFHMStURi8yVFA2WmM2U0U1ekVvZ253T2tTbXdacFlPSkF1UkQzL0cyTzZLd2FLWll3emZNZUJZWUt5MXBQRmR4TFk0VjUxUERmMD0iLCJtYWMiOiI3YjRmNWY3YzdlY2FkNGYyMjg0ZjAyOWI5ZDk4NTRiYTVhMDFhNTAxMzNjZWM4MDY3MDg0ZmUwNzhjYzA4ZDI2IiwidGFnIjoiIn0=', '2026-12-30 12:58:40', '2026-12-30 12:58:50'),
(7, 'Hotel Test Songon', 'Songon Côte d\'Ivoire', '0584365858', 'coul@hotel.ci', 'cloud', 'monthly', 100000, 30, 'active', '2027-03-30', NULL, 'eyJpdiI6IjY3VnVBUXZVWHVDbDZNbWswR0FXZHc9PSIsInZhbHVlIjoiS0J4ajJJclNkR2JrdEpEYUtwMlZJWjI0ZkFDNXR0V1FYQm5Qb2R6MndWbmJxMTBvYUkvSU82S29QUFFpUG5VNHpYeTBiclA2UkpSV2syVWZrd3VnNjIvUFV2ZzRRMEd6aE9mRE9ORCtPTjVBcXVKdHJYbmdQM0FtV2krUDZHa3c4ZnZ5eDk4OXhXdUF0cTdmT3V3WlYwMCt0VW1Ya2QxQ0QwR3BHamxSNFhoYVhaUEpkOWI1Sk0vQkJmQU13ei9LUWdRZWowQTIzM3dzN2RudUwzQzBCbVgvT1BuSU9tc2NwQXJwM05sRzhsYz0iLCJtYWMiOiIyNTI3OGZhYjE3YzE4OWQ4N2ZjMWFjMDYxZDBiMTVkNTA4MzliM2IxZWRjNmY1OTAwMDdkYTY1OGU0ZDlhYTg5IiwidGFnIjoiIn0=', '2026-12-30 13:09:40', '2026-12-30 13:13:50');

-- --------------------------------------------------------

--
-- Structure de la table `hotel_activities`
--

DROP TABLE IF EXISTS `hotel_activities`;
CREATE TABLE IF NOT EXISTS `hotel_activities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `category` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `unit` varchar(255) NOT NULL DEFAULT 'forfait',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hotel_activities_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `hotel_activities`
--

INSERT INTO `hotel_activities` (`id`, `hotel_id`, `category`, `name`, `price`, `unit`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'piscine', 'Pass Piscine Journée + Transat', 10000.00, 'personne', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11'),
(2, 1, 'spa', 'Massage Relaxant (1h)', 25000.00, 'séance', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11'),
(4, 1, 'seminaire', 'Location Salle de Séminaire Équipée', 150000.00, 'journée', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11'),
(5, 1, 'navette', 'Navette Aéroport Félix Houphouët-Boigny', 15000.00, 'trajet', 1, '2026-11-16 09:55:11', '2026-11-16 09:55:11');

-- --------------------------------------------------------

--
-- Structure de la table `hotel_payments`
--

DROP TABLE IF EXISTS `hotel_payments`;
CREATE TABLE IF NOT EXISTS `hotel_payments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `months_count` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `amount` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'wave',
  `currency_code` varchar(10) NOT NULL DEFAULT 'XOF',
  `exchange_rate` decimal(12,4) NOT NULL DEFAULT 1.0000,
  `foreign_amount` decimal(15,2) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `notes` text DEFAULT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `fne_reference` varchar(100) DEFAULT NULL,
  `fne_qr_data` text DEFAULT NULL,
  `fne_token` text DEFAULT NULL,
  `fne_status` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hotel_payments_receipt_number_unique` (`receipt_number`),
  KEY `hotel_payments_hotel_id_index` (`hotel_id`)
) ENGINE=Aria AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `hotel_payments`
--

INSERT INTO `hotel_payments` (`id`, `hotel_id`, `receipt_number`, `months_count`, `amount`, `payment_method`, `currency_code`, `exchange_rate`, `foreign_amount`, `reference`, `period_start`, `period_end`, `notes`, `invoice_id`, `fne_reference`, `fne_qr_data`, `fne_token`, `fne_status`, `created_at`, `updated_at`) VALUES
(1, 3, 'SUB-20261214-0001', 2, 200000, 'wave', 'XOF', 1.0000, NULL, 'n°145', '2027-12-14', '2028-02-14', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-14 14:29:18', '2026-12-14 14:29:18'),
(2, 2, 'SUB-20261215-0002', 1, 78000, 'wave', 'XOF', 1.0000, NULL, NULL, '2027-02-12', '2027-03-12', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-15 13:32:38', '2026-12-15 13:32:38'),
(3, 3, 'SUB-20261215-0003', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-02-14', '2028-03-14', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-15 13:37:50', '2026-12-15 13:37:50'),
(4, 3, 'SUB-20261215-0004', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-03-14', '2028-04-14', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-15 13:37:54', '2026-12-15 13:37:54'),
(5, 3, 'SUB-20261215-0005', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-04-14', '2028-05-14', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-15 13:37:59', '2026-12-15 13:37:59'),
(6, 3, 'SUB-20261215-0006', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-05-14', '2028-06-14', NULL, 44, 'FNE-MOCK-20261215-6HQQJLXW', 'https://dgi.gouv.ci8525329e-a06a-4f22-b44a-91696f0acfe8', NULL, 'certified', '2026-12-15 13:40:09', '2026-12-15 13:40:09'),
(7, 2, 'SUB-20261215-0007', 1, 78000, 'wave', 'XOF', 1.0000, NULL, NULL, '2027-03-12', '2027-04-12', NULL, 45, 'FNE-MOCK-20261215-ICJ0MDXO', 'https://dgi.gouv.cia2ef54c4-a3a9-4f27-a287-8c5304a936b8', NULL, 'certified', '2026-12-15 13:40:17', '2026-12-15 13:40:17'),
(8, 2, 'SUB-20261215-0008', 1, 78000, 'wave', 'XOF', 1.0000, NULL, NULL, '2027-04-12', '2027-05-12', NULL, 46, 'FNE-MOCK-20261215-5CMD2BIV', 'https://dgi.gouv.ci39c191f7-9fe9-473a-a1bb-f278f45e2d14', NULL, 'certified', '2026-12-15 15:38:55', '2026-12-15 15:38:55'),
(9, 3, 'SUB-20261215-0009', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-06-14', '2028-07-14', NULL, 47, 'FNE-MOCK-20261215-3MRPCQN5', 'https://dgi.gouv.cife208ee4-be8e-4d1a-a385-661c6beef9f9', NULL, 'certified', '2026-12-15 15:41:35', '2026-12-15 15:41:36'),
(10, 3, 'SUB-20261215-0010', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-07-14', '2028-08-14', NULL, 48, 'FNE-MOCK-20261215-5UDPDK47', 'https://dgi.gouv.ci5beb414e-a098-4b7f-970e-f97ef3577d17', NULL, 'certified', '2026-12-15 15:43:37', '2026-12-15 15:43:37'),
(11, 3, 'SUB-20261215-0011', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-08-14', '2028-09-14', NULL, 49, 'FNE-MOCK-20261215-4WKIC2GP', 'https://dgi.gouv.cic2d7984d-28ad-48a6-9d35-d8a8f5744b47', NULL, 'certified', '2026-12-15 15:45:25', '2026-12-15 15:45:25'),
(12, 3, 'SUB-20261215-0012', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-09-14', '2028-10-14', NULL, 50, 'FNE-MOCK-20261215-WKQ6SMFH', 'https://dgi.gouv.cie3b9e83e-1fa2-492e-8673-87ec8517c9e4', NULL, 'certified', '2026-12-15 15:47:58', '2026-12-15 15:47:58'),
(13, 3, 'SUB-20261215-0013', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-10-14', '2028-11-14', NULL, 51, 'FNE-MOCK-20261215-04AWQFQV', 'https://dgi.gouv.ci46374bed-564b-4323-b0ee-a8d405b5a52b', NULL, 'certified', '2026-12-15 15:49:17', '2026-12-15 15:49:17'),
(14, 3, 'SUB-20261215-0014', 1, 100000, 'wave', 'XOF', 1.0000, NULL, NULL, '2028-11-14', '2028-12-14', NULL, 52, 'FNE-MOCK-20261215-NXPK34H0', 'https://dgi.gouv.cie666c2d5-0688-4e11-9791-9567a5ba2299', NULL, 'certified', '2026-12-15 16:23:30', '2026-12-15 16:23:30'),
(15, 3, 'SUB-20261217-0015', 1, 100001, 'wave', 'EUR', 655.9570, 152.45, NULL, '2028-12-14', '2029-01-14', NULL, 53, 'FNE-MOCK-20261217-SA32UJU8', 'https://dgi.gouv.cib96cc9c9-ce68-4a37-960d-37a849c8556e', NULL, 'certified', '2026-12-17 09:28:02', '2026-12-17 09:28:02'),
(16, 3, 'SUB-20261217-0016', 1, 100001, 'wave', 'EUR', 655.9570, 152.45, NULL, '2029-01-14', '2029-02-14', NULL, 54, 'FNE-MOCK-20261217-1ECVVWPK', 'https://dgi.gouv.ci9671fdd9-d80d-49a7-8938-a5cefb73a29d', NULL, 'certified', '2026-12-17 12:51:14', '2026-12-17 12:51:14'),
(17, 2, 'SUB-20261217-0017', 1, 77999, 'virement', 'USD', 612.8150, 127.28, NULL, '2027-05-12', '2027-06-12', NULL, 55, 'FNE-MOCK-20261217-NVBSEDYI', 'https://dgi.gouv.ci6d9d29f3-ec4c-4295-9b9d-7f3dc7caa2af', NULL, 'certified', '2026-12-17 15:44:43', '2026-12-17 15:44:43'),
(18, 4, 'SUB-20261230-0018', 12, 1275000, 'wave', 'XOF', 1.0000, NULL, 'SAAS-20261230092605-G8TYX', '2026-12-30', '2027-12-30', 'Souscription en ligne automatisée', 56, 'FNE-MOCK-20261230-OVGOQ0LF', 'https://dgi.gouv.cie834e0ab-eb33-43d6-918c-771d895a7ec7', NULL, 'certified', '2026-12-30 09:26:31', '2026-12-30 09:26:31'),
(19, 5, 'SUB-20261230-0019', 12, 1020000, 'card', 'XOF', 1.0000, NULL, 'SAAS-20261230125351-MTPXU', '2026-12-30', '2027-12-30', 'Souscription en ligne (CARD)', 57, 'FNE-MOCK-20261230-ZJHVSHJW', 'https://dgi.gouv.cicd481a3e-4062-40ec-b766-fe787ab68679', NULL, 'certified', '2026-12-30 12:54:05', '2026-12-30 12:54:05'),
(20, 6, 'SUB-20261230-0020', 12, 1275000, 'wave', 'XOF', 1.0000, NULL, 'SAAS-20261230125840-GZSIY', '2026-12-30', '2027-12-30', 'Souscription en ligne (WAVE)', 58, 'FNE-MOCK-20261230-W4LUGKA1', 'https://dgi.gouv.ciad2cfd49-7ead-470e-bb13-750592f04d32', NULL, 'certified', '2026-12-30 12:58:50', '2026-12-30 12:58:50'),
(21, 7, 'SUB-20261230-0021', 3, 300000, 'orange_money', 'XOF', 1.0000, NULL, 'SAAS-20261230130940-BO0MZ', '2026-12-30', '2027-03-30', 'Souscription en ligne (ORANGE_MONEY)', 59, 'FNE-MOCK-20261230-Q3WDE0J1', 'https://dgi.gouv.ci21fdc720-0c58-4b60-9e66-bc0347d9be2d', NULL, 'certified', '2026-12-30 13:13:50', '2026-12-30 13:13:50');

-- --------------------------------------------------------

--
-- Structure de la table `hotel_settings`
--

DROP TABLE IF EXISTS `hotel_settings`;
CREATE TABLE IF NOT EXISTS `hotel_settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `hotel_name` varchar(255) NOT NULL DEFAULT 'Hotel Manager Resort',
  `address` text DEFAULT NULL,
  `phones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`phones`)),
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `ncc` varchar(255) DEFAULT NULL,
  `rccm` varchar(255) DEFAULT NULL,
  `vat_rate` decimal(5,2) NOT NULL DEFAULT 18.00,
  `eur_rate` decimal(12,3) NOT NULL DEFAULT 655.957,
  `usd_rate` decimal(12,3) NOT NULL DEFAULT 610.000,
  `gbp_rate` decimal(12,3) NOT NULL DEFAULT 770.000,
  `tourist_tax_per_night` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ticket_retention_days` int(10) UNSIGNED NOT NULL DEFAULT 2,
  `bank_accounts` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bank_accounts`)),
  `fne_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `fne_mode` enum('mock','sandbox','production') NOT NULL DEFAULT 'mock',
  `fne_api_url` varchar(255) DEFAULT NULL,
  `fne_api_key` text DEFAULT NULL,
  `fne_point_of_sale` varchar(255) NOT NULL DEFAULT 'CAISSE-01',
  `payment_gateway_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `payment_gateway_provider` varchar(255) NOT NULL DEFAULT 'cinetpay',
  `payment_gateway_mode` varchar(255) NOT NULL DEFAULT 'sandbox',
  `payment_site_id` varchar(255) DEFAULT NULL,
  `payment_api_key` text DEFAULT NULL,
  `payment_secret_key` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cnps_employee_rate` decimal(5,2) NOT NULL DEFAULT 6.30,
  `cnps_ceiling` decimal(14,2) NOT NULL DEFAULT 3375000.00,
  `cnps_employer_retirement_rate` decimal(5,2) NOT NULL DEFAULT 7.70,
  `cnps_employer_pf_at_rate` decimal(5,2) NOT NULL DEFAULT 7.75,
  `cnps_pf_at_ceiling` decimal(14,2) NOT NULL DEFAULT 70000.00,
  `fdfp_rate` decimal(5,2) NOT NULL DEFAULT 1.20,
  `its_ricf_per_part` decimal(12,2) NOT NULL DEFAULT 11000.00,
  `its_brackets` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`its_brackets`)),
  PRIMARY KEY (`id`),
  KEY `hotel_settings_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=145 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `hotel_settings`
--

INSERT INTO `hotel_settings` (`id`, `hotel_id`, `hotel_name`, `address`, `phones`, `email`, `website`, `logo`, `ncc`, `rccm`, `vat_rate`, `eur_rate`, `usd_rate`, `gbp_rate`, `tourist_tax_per_night`, `ticket_retention_days`, `bank_accounts`, `fne_enabled`, `fne_mode`, `fne_api_url`, `fne_api_key`, `fne_point_of_sale`, `payment_gateway_enabled`, `payment_gateway_provider`, `payment_gateway_mode`, `payment_site_id`, `payment_api_key`, `payment_secret_key`, `created_at`, `updated_at`, `cnps_employee_rate`, `cnps_ceiling`, `cnps_employer_retirement_rate`, `cnps_employer_pf_at_rate`, `cnps_pf_at_ceiling`, `fdfp_rate`, `its_ricf_per_part`, `its_brackets`) VALUES
(1, 1, 'Grand Hôtel Lagune Abidjan', 'Boulevard Lagunaire, Cocody, Abidjan', '[\"\\u2022 +225 0707 58 43 96\",\"+225 05 84 36 58 58\"]', 'reception@grandhotellagune.ci', 'https://grandhotellagune.ci', 'logos/ILUn5Ks18MyFmKcV9dse8HhODXokWym865NiXp8P.jpg', '1948520 K', 'CI-ABJ-2026-B-12345', 18.00, 655.957, 612.815, 781.972, 1500.00, 2, '[{\"bank\":\"NSIA Banque CI\",\"iban\":\"CI93 CI04 2012 3400 5678 9012 34\"},{\"bank\":\"SGBCI\",\"iban\":\"CI93 CI00 8011 1100 2233 4455 66\"}]', 1, 'mock', NULL, NULL, 'CAISSE-01', 1, 'cinetpay', 'sandbox', NULL, NULL, NULL, '2026-12-05 00:12:43', '2026-12-17 13:06:23', 6.30, 3375000.00, 7.70, 7.75, 70000.00, 1.20, 11000.00, NULL),
(124, 1, 'Hotel Wochouon de Tafiré', NULL, '[]', NULL, NULL, 'logos/MHJOsUhpXxmOJlUK4WlpHiB7rPCUNnElYCvgkmgM.jpg', NULL, NULL, 18.00, 655.957, 612.815, 781.972, 0.00, 2, '[]', 1, 'mock', 'http://54.247.95.218', NULL, 'CAISSE-01', 1, 'cinetpay', 'sandbox', NULL, NULL, NULL, '2026-12-14 13:13:00', '2026-12-17 13:06:23', 6.30, 3375000.00, 7.70, 7.75, 70000.00, 1.20, 11000.00, NULL),
(142, 3, 'Hotel Wochouon de Tafiré', 'Tafiré', '[\"\\u2022 +225 0707 58 43 96\"]', NULL, NULL, NULL, NULL, NULL, 18.00, 655.957, 612.815, 781.972, 0.00, 2, '[]', 0, 'mock', 'http://54.247.95.218', NULL, 'CAISSE-01', 0, 'cinetpay', 'sandbox', NULL, NULL, NULL, '2026-12-15 11:58:06', '2026-12-30 10:09:00', 6.30, 3375000.00, 7.70, 7.75, 70000.00, 1.20, 11000.00, NULL),
(141, 2, 'Hôtel Assinie Beach', NULL, '[]', NULL, NULL, 'logos/bpGHSBFciyoCBPGGao1rNHa9bFPCfeLUeFW8sKrW.jpg', NULL, NULL, 18.00, 655.957, 612.815, 781.972, 0.00, 2, '[]', 0, 'mock', 'http://54.247.95.218', NULL, 'CAISSE-01', 0, 'cinetpay', 'sandbox', NULL, NULL, NULL, '2026-12-14 13:57:59', '2026-12-30 10:09:11', 6.30, 3375000.00, 7.70, 7.75, 70000.00, 1.20, 11000.00, NULL),
(143, NULL, 'HOTEL MANAGER SAAS', 'Plateau, Abidjan, Côte d\'Ivoire', '[\"\\u2022 +225 0707 58 43 96\",\"0584365858\"]', NULL, NULL, 'logos/PToOg0if664pDn7tLOW0NSe6ShDRfK5Ld1tqyIMz.jpg', NULL, NULL, 18.00, 655.957, 612.815, 781.972, 0.00, 2, '[]', 1, 'mock', 'http://54.247.95.218', NULL, 'CAISSE-SAAS-01', 1, 'cinetpay', 'sandbox', NULL, NULL, NULL, '2026-12-15 12:53:41', '2026-12-17 13:14:20', 6.30, 3375000.00, 7.70, 7.75, 70000.00, 1.20, 11000.00, NULL),
(144, 4, 'Hôtel Test Cocody', 'Abidjan, Côte d\'Ivoire', '[\"+225 07 01 02 03 04\",\"\",\"\"]', 'test.cocody@hotel.ci', NULL, NULL, NULL, NULL, 18.00, 655.957, 610.000, 770.000, 0.00, 2, '[{\"bank\":\"\",\"iban\":\"\"}]', 0, 'mock', 'http://54.247.95.218', NULL, 'CAISSE-01', 0, 'cinetpay', 'sandbox', NULL, NULL, NULL, '2026-12-30 09:38:17', '2026-12-30 09:38:17', 6.30, 3375000.00, 7.70, 7.75, 70000.00, 1.20, 11000.00, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `housekeepers`
--

DROP TABLE IF EXISTS `housekeepers`;
CREATE TABLE IF NOT EXISTS `housekeepers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `housekeepers_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `housekeepers`
--

INSERT INTO `housekeepers` (`id`, `hotel_id`, `full_name`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Koné Mariam', '047581233', 1, '2026-11-13 14:32:25', '2026-11-13 14:32:25'),
(2, 1, 'Assetou Sawadogo', '0124536966', 1, '2026-11-13 14:32:58', '2026-11-13 14:32:58'),
(3, 1, 'Agnero gertrude', '012345678', 1, '2026-11-13 14:33:16', '2026-11-13 14:33:16'),
(4, 1, 'Kouassi Aya Brigitte', '07 08 11 22 33', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(5, 1, 'Traoré Aminata', '05 44 55 66 77', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(6, 1, 'Yao Adjoua Clarisse', '01 02 03 04 05', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(7, 1, 'Diabaté Fatoumata', '07 58 96 32 14', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58'),
(8, 1, 'Bamba Souleymane', '05 88 77 66 55', 1, '2026-11-13 15:16:58', '2026-11-13 15:16:58');

-- --------------------------------------------------------

--
-- Structure de la table `housekeeping_logs`
--

DROP TABLE IF EXISTS `housekeeping_logs`;
CREATE TABLE IF NOT EXISTS `housekeeping_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `housekeeper_name` varchar(255) DEFAULT NULL,
  `action_type` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `housekeeping_logs_room_id_foreign` (`room_id`),
  KEY `housekeeping_logs_user_id_foreign` (`user_id`),
  KEY `housekeeping_logs_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `housekeeping_logs`
--

INSERT INTO `housekeeping_logs` (`id`, `hotel_id`, `room_id`, `user_id`, `housekeeper_name`, `action_type`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-11-27 08:09:58', '2026-11-27 08:09:58'),
(2, 1, 4, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-11-27 08:10:00', '2026-11-27 08:10:00'),
(3, 1, 2, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-01 11:54:39', '2026-12-01 11:54:39'),
(4, 1, 10, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-01 11:54:45', '2026-12-01 11:54:45'),
(5, 1, 11, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-01 11:54:48', '2026-12-01 11:54:48'),
(6, 1, 3, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 09:15:21', '2026-12-03 09:15:21'),
(7, 1, 13, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 09:15:24', '2026-12-03 09:15:24'),
(8, 1, 1, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 10:16:40', '2026-12-03 10:16:40'),
(9, 1, 4, 1, NULL, 'maintenance_report', '[Urgent] Incident Technique : Climatiseur', '2026-12-03 16:06:48', '2026-12-03 16:06:48'),
(10, 1, 1, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-03 16:08:58', '2026-12-03 16:08:58'),
(11, 1, 11, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-04 08:25:20', '2026-12-04 08:25:20'),
(12, 1, 4, 1, 'Kone moussa (Frigoriste)', 'maintenance_resolved', 'Réparation terminée (Kone moussa (Frigoriste)) : Remplacement de condensateur • Coût pièces/intervention : 25 000 F CFA', '2026-12-04 08:26:26', '2026-12-04 08:26:26'),
(13, 1, 4, 1, 'Kone moussa (Frigoriste)', 'maintenance_resolved', 'Réparation terminée (Kone moussa (Frigoriste)) : Remplacement de condensateur • Coût pièces/intervention : 25 000 F CFA', '2026-12-04 08:30:12', '2026-12-04 08:30:12'),
(14, 1, 4, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-04 09:00:28', '2026-12-04 09:00:28'),
(15, 1, 6, 1, 'Équipe Technique', 'maintenance_resolved', 'Réparation terminée (Équipe Technique) : Remplacement Climatiseur • Coût pièces/intervention : 150 000 F CFA', '2026-12-04 09:22:04', '2026-12-04 09:22:04'),
(16, 1, 6, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-04 09:29:14', '2026-12-04 09:29:14'),
(17, 1, 2, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-09 13:47:18', '2026-12-09 13:47:18'),
(18, 1, 1, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:42:56', '2026-12-12 22:42:56'),
(19, 1, 2, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:42:59', '2026-12-12 22:42:59'),
(20, 1, 3, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:43:01', '2026-12-12 22:43:01'),
(21, 1, 4, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:43:03', '2026-12-12 22:43:03'),
(22, 1, 6, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:43:08', '2026-12-12 22:43:08'),
(23, 1, 9, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:43:14', '2026-12-12 22:43:14'),
(24, 1, 10, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:43:20', '2026-12-12 22:43:20'),
(25, 1, 15, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:43:26', '2026-12-12 22:43:26'),
(26, 1, 16, 1, 'Non assigné', 'checkout_clean', 'Nettoyage complet après départ validé (Agent : Non assigné).', '2026-12-12 22:43:33', '2026-12-12 22:43:33');

-- --------------------------------------------------------

--
-- Structure de la table `housekeeping_schedules`
--

DROP TABLE IF EXISTS `housekeeping_schedules`;
CREATE TABLE IF NOT EXISTS `housekeeping_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  KEY `housekeeping_schedules_housekeeper_id_foreign` (`housekeeper_id`),
  KEY `housekeeping_schedules_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED DEFAULT NULL,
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
  KEY `idx_invoices_client_ncc` (`client_ncc`(250)),
  KEY `invoices_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `invoices`
--

INSERT INTO `invoices` (`id`, `hotel_id`, `invoice_number`, `reservation_id`, `user_id`, `cashier_name`, `client_name`, `client_ncc`, `client_phone`, `client_email`, `invoice_type`, `subtotal_ht`, `tax_amount`, `tourist_tax`, `total_ttc`, `payment_method`, `fne_status`, `fne_reference`, `fne_token`, `fne_qr_data`, `fne_qr_image_path`, `fne_point_of_sale`, `fne_certified_at`, `fne_raw_response`, `fne_error_message`, `parent_invoice_id`, `is_credit_note`, `created_at`, `updated_at`) VALUES
(1, 1, 'FAC-DEMO-20261205-001243', NULL, NULL, NULL, 'SOCIÉTÉ IVOIRIENNE DE DISTRIBUTION (SID)', '0912345 M', '+225 05 00 00 00 02', 'comptabilite@sid.ci', 'B2B', 150000.00, 27000.00, 3000.00, 180000.00, 'card', 'certified', 'FNE-MOCK-20261205-33VLQCRS', 'bd0a9163-8fb4-4ced-8b12-c13a300093d3', 'https://dgi.gouv.cibd0a9163-8fb4-4ced-8b12-c13a300093d3', NULL, 'CAISSE-01', '2026-12-05 00:12:43', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-33VLQCRS\",\"token\":\"bd0a9163-8fb4-4ced-8b12-c13a300093d3\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cibd0a9163-8fb4-4ced-8b12-c13a300093d3\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T00:12:43+00:00\"}', NULL, NULL, 0, '2026-12-05 00:12:43', '2026-12-05 00:12:43'),
(2, 1, 'AV-20261205-KXSV7', NULL, NULL, NULL, 'SOCIÉTÉ IVOIRIENNE DE DISTRIBUTION (SID)', '0912345 M', '+225 05 00 00 00 02', 'comptabilite@sid.ci', 'B2B', 150000.00, 27000.00, 3000.00, 180000.00, 'card', 'certified', 'FNE-MOCK-20261205-DZX4PAWQ', 'dec0914b-acfb-42ef-b357-6e0bf9152a63', 'https://dgi.gouv.cidec0914b-acfb-42ef-b357-6e0bf9152a63', NULL, 'CAISSE-01', '2026-12-05 01:09:06', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-DZX4PAWQ\",\"token\":\"dec0914b-acfb-42ef-b357-6e0bf9152a63\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cidec0914b-acfb-42ef-b357-6e0bf9152a63\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T01:09:06+00:00\"}', NULL, 1, 1, '2026-12-05 01:09:06', '2026-12-05 01:09:06'),
(3, 1, 'FAC-20261205-5269', 13, 1, 'Admin', 'Client Chambre Chambre 116', NULL, '120425637', NULL, 'B2C', 245762.71, 44237.29, 0.00, 290000.00, 'cash', 'certified', 'FNE-MOCK-20261205-O9FHMF2P', '3128c9ee-3485-4cb2-a4b8-adc4122e528c', 'https://dgi.gouv.ci3128c9ee-3485-4cb2-a4b8-adc4122e528c', NULL, 'CAISSE-01', '2026-12-05 10:23:33', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-O9FHMF2P\",\"token\":\"3128c9ee-3485-4cb2-a4b8-adc4122e528c\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci3128c9ee-3485-4cb2-a4b8-adc4122e528c\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T10:23:33+00:00\"}', NULL, NULL, 0, '2026-12-05 10:23:33', '2026-12-05 10:23:33'),
(4, 1, 'FAC-20261205-6391', NULL, 1, 'Admin', 'Table n° Table 7', NULL, NULL, NULL, 'B2C', 58050.85, 10449.15, 0.00, 68500.00, 'cash', 'certified', 'FNE-MOCK-20261205-LP2FVHJD', 'c828374b-57a7-45b2-b48d-425984065bb2', 'https://dgi.gouv.cic828374b-57a7-45b2-b48d-425984065bb2', NULL, 'CAISSE-01', '2026-12-05 21:00:59', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-LP2FVHJD\",\"token\":\"c828374b-57a7-45b2-b48d-425984065bb2\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cic828374b-57a7-45b2-b48d-425984065bb2\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:00:59+00:00\"}', NULL, NULL, 0, '2026-12-05 21:00:59', '2026-12-05 21:00:59'),
(5, 1, 'FAC-20261205-8991', NULL, 1, 'Admin', 'Sieben S\'apple', NULL, '0407859624', 'coulsie@gmail.com', 'B2C', 228813.56, 41186.44, 0.00, 270000.00, 'orange_money', 'certified', 'FNE-MOCK-20261205-P8NGT9RS', 'bbc68630-c9cb-401f-a66b-ed5f3eaa89cc', 'https://dgi.gouv.cibbc68630-c9cb-401f-a66b-ed5f3eaa89cc', NULL, 'CAISSE-01', '2026-12-05 21:30:03', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-P8NGT9RS\",\"token\":\"bbc68630-c9cb-401f-a66b-ed5f3eaa89cc\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cibbc68630-c9cb-401f-a66b-ed5f3eaa89cc\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:30:03+00:00\"}', NULL, NULL, 0, '2026-12-05 21:30:03', '2026-12-05 21:30:03'),
(6, 1, 'FAC-20261205-3575', NULL, 1, 'Admin', 'Client Chambre Chambre 102', NULL, NULL, NULL, 'B2C', 80508.47, 14491.53, 0.00, 95000.00, 'cash', 'certified', 'FNE-MOCK-20261205-8GEYNZQC', '6f66d019-9d33-4114-adfb-0bed9ddd15a2', 'https://dgi.gouv.ci6f66d019-9d33-4114-adfb-0bed9ddd15a2', NULL, 'CAISSE-01', '2026-12-05 21:40:05', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-8GEYNZQC\",\"token\":\"6f66d019-9d33-4114-adfb-0bed9ddd15a2\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci6f66d019-9d33-4114-adfb-0bed9ddd15a2\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:40:05+00:00\"}', NULL, NULL, 0, '2026-12-05 21:40:05', '2026-12-05 21:40:05'),
(7, 1, 'FAC-20261205-0191', NULL, 1, 'Admin', 'Client Chambre Chambre 102', NULL, NULL, NULL, 'B2C', 46610.17, 8389.83, 0.00, 55000.00, 'cash', 'certified', 'FNE-MOCK-20261205-RABE8BHK', '21256be4-9f6b-4289-a959-520acb6db433', 'https://dgi.gouv.ci21256be4-9f6b-4289-a959-520acb6db433', NULL, 'CAISSE-01', '2026-12-05 21:40:23', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261205-RABE8BHK\",\"token\":\"21256be4-9f6b-4289-a959-520acb6db433\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci21256be4-9f6b-4289-a959-520acb6db433\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-05T21:40:23+00:00\"}', NULL, NULL, 0, '2026-12-05 21:40:23', '2026-12-05 21:40:23'),
(8, 1, 'FAC-20261206-3235', NULL, 1, 'Admin', 'Sieben S\'apple', NULL, '0407859624', 'coulsie@gmail.com', 'B2C', 97033.90, 17466.10, 0.00, 114500.00, 'cash', 'certified', 'FNE-MOCK-20261206-DES3ELSZ', 'cf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301', 'https://dgi.gouv.cicf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301', NULL, 'CAISSE-01', '2026-12-06 12:04:13', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-DES3ELSZ\",\"token\":\"cf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cicf9fadbf-4e3b-4dae-95c7-2cc7bf7ed301\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:04:13+00:00\"}', NULL, NULL, 0, '2026-12-06 12:04:13', '2026-12-06 12:04:13'),
(9, 1, 'FAC-20261206-8457', NULL, 1, 'Admin', 'Table n° Table 4', NULL, NULL, NULL, 'B2C', 74152.54, 13347.46, 0.00, 87500.00, 'cash', 'certified', 'FNE-MOCK-20261206-5AOYSRJR', '5aa5874b-072e-4b1a-8e71-18143fe42cee', 'https://dgi.gouv.ci5aa5874b-072e-4b1a-8e71-18143fe42cee', NULL, 'CAISSE-01', '2026-12-06 12:07:05', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-5AOYSRJR\",\"token\":\"5aa5874b-072e-4b1a-8e71-18143fe42cee\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci5aa5874b-072e-4b1a-8e71-18143fe42cee\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:07:05+00:00\"}', NULL, NULL, 0, '2026-12-06 12:07:05', '2026-12-06 12:07:05'),
(10, 1, 'FAC-20261206-8698', NULL, 1, 'Admin', 'Yoro Sylvanus', NULL, NULL, NULL, 'B2C', 386016.95, 69483.05, 0.00, 455500.00, 'cash', 'certified', 'FNE-MOCK-20261206-ZAODVZTJ', '10d53a37-aa81-4c3f-9c24-29472431ab69', 'https://dgi.gouv.ci10d53a37-aa81-4c3f-9c24-29472431ab69', NULL, 'CAISSE-01', '2026-12-06 12:49:06', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-ZAODVZTJ\",\"token\":\"10d53a37-aa81-4c3f-9c24-29472431ab69\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci10d53a37-aa81-4c3f-9c24-29472431ab69\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:49:06+00:00\"}', NULL, NULL, 0, '2026-12-06 12:49:06', '2026-12-06 12:49:06'),
(11, 1, 'FAC-20261206-5425', NULL, 1, 'Admin', 'Jules Yéboua', NULL, NULL, NULL, 'B2C', 97033.90, 17466.10, 0.00, 114500.00, 'cash', 'certified', 'FNE-MOCK-20261206-4H6MRVMV', 'e921384e-ad11-492c-8196-51980d774c48', 'https://dgi.gouv.cie921384e-ad11-492c-8196-51980d774c48', NULL, 'CAISSE-01', '2026-12-06 12:51:15', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-4H6MRVMV\",\"token\":\"e921384e-ad11-492c-8196-51980d774c48\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cie921384e-ad11-492c-8196-51980d774c48\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:51:15+00:00\"}', NULL, NULL, 0, '2026-12-06 12:51:15', '2026-12-06 12:51:15'),
(12, 1, 'FAC-20261206-7575', NULL, 1, 'Admin', 'Table n° Table 4', NULL, NULL, NULL, 'B2C', 74152.54, 13347.46, 0.00, 87500.00, 'cash', 'certified', 'FNE-MOCK-20261206-WPVOCVFT', 'abb62f05-c3f3-41de-a91b-79c604856dd2', 'https://dgi.gouv.ciabb62f05-c3f3-41de-a91b-79c604856dd2', NULL, 'CAISSE-01', '2026-12-06 12:51:34', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-WPVOCVFT\",\"token\":\"abb62f05-c3f3-41de-a91b-79c604856dd2\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ciabb62f05-c3f3-41de-a91b-79c604856dd2\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T12:51:34+00:00\"}', NULL, NULL, 0, '2026-12-06 12:51:34', '2026-12-06 12:51:34'),
(13, 1, 'FAC-20261206-5465', NULL, 1, 'Admin', 'Jules Yéboua', NULL, NULL, NULL, 'B2C', 97033.90, 17466.10, 0.00, 114500.00, 'cash', 'certified', 'FNE-MOCK-20261206-VXQPC8WV', 'a5067934-b8ea-4c23-bee9-7f1e78c04be9', 'https://dgi.gouv.cia5067934-b8ea-4c23-bee9-7f1e78c04be9', NULL, 'CAISSE-01', '2026-12-06 13:03:46', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-VXQPC8WV\",\"token\":\"a5067934-b8ea-4c23-bee9-7f1e78c04be9\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cia5067934-b8ea-4c23-bee9-7f1e78c04be9\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T13:03:46+00:00\"}', NULL, NULL, 0, '2026-12-06 13:03:46', '2026-12-06 13:03:46'),
(14, 1, 'FAC-20261206-2746', NULL, 1, 'Admin', 'Yoro Sylvanus', NULL, NULL, NULL, 'B2C', 386016.95, 69483.05, 0.00, 455500.00, 'cash', 'certified', 'FNE-MOCK-20261206-4LY8EWXW', '44a7f41c-463e-40fd-aab0-1fde7be6d05c', 'https://dgi.gouv.ci44a7f41c-463e-40fd-aab0-1fde7be6d05c', NULL, 'CAISSE-01', '2026-12-06 13:07:28', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-4LY8EWXW\",\"token\":\"44a7f41c-463e-40fd-aab0-1fde7be6d05c\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci44a7f41c-463e-40fd-aab0-1fde7be6d05c\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T13:07:28+00:00\"}', NULL, NULL, 0, '2026-12-06 13:07:28', '2026-12-06 13:07:28'),
(15, 1, 'FAC-20261206-9444', NULL, 1, 'Admin', 'Client Chambre Chambre 110', NULL, NULL, NULL, 'B2C', 386016.95, 69483.05, 0.00, 455500.00, 'wave', 'certified', 'FNE-MOCK-20261206-7F4EJOHX', '4189286a-4750-4e32-abb3-32df3da3fbc9', 'https://dgi.gouv.ci4189286a-4750-4e32-abb3-32df3da3fbc9', NULL, 'CAISSE-01', '2026-12-06 13:24:23', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261206-7F4EJOHX\",\"token\":\"4189286a-4750-4e32-abb3-32df3da3fbc9\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci4189286a-4750-4e32-abb3-32df3da3fbc9\",\"ncc\":\"1845920 K\",\"certified_at\":\"2026-12-06T13:24:23+00:00\"}', NULL, NULL, 0, '2026-12-06 13:24:23', '2026-12-06 13:24:23'),
(16, 1, 'FAC-20261207-1073', NULL, 1, 'Admin', 'Table n° Salon VIP', NULL, NULL, NULL, 'B2C', 50000.00, 9000.00, 0.00, 59000.00, 'cash', 'certified', 'FNE-MOCK-20261207-IYOZYIL3', 'bfc1f303-9ccf-4680-9880-feaf03cd6920', 'https://dgi.gouv.cibfc1f303-9ccf-4680-9880-feaf03cd6920', NULL, 'CAISSE-01', '2026-12-07 09:58:38', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-IYOZYIL3\",\"token\":\"bfc1f303-9ccf-4680-9880-feaf03cd6920\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cibfc1f303-9ccf-4680-9880-feaf03cd6920\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T09:58:38+00:00\"}', NULL, NULL, 0, '2026-12-07 09:58:38', '2026-12-07 09:58:38'),
(17, 1, 'FAC-20261207-8362', NULL, 1, 'Admin', 'Client Pressing Externe', NULL, NULL, NULL, 'B2C', 9322.03, 1677.97, 0.00, 11000.00, 'cash', 'certified', 'FNE-MOCK-20261207-T90HQK4H', 'dbaceded-79ca-4907-9600-94060fa6302d', 'https://dgi.gouv.cidbaceded-79ca-4907-9600-94060fa6302d', NULL, 'CAISSE-01', '2026-12-07 10:05:59', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-T90HQK4H\",\"token\":\"dbaceded-79ca-4907-9600-94060fa6302d\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cidbaceded-79ca-4907-9600-94060fa6302d\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T10:05:59+00:00\"}', NULL, NULL, 0, '2026-12-07 10:05:59', '2026-12-07 10:05:59'),
(18, 1, 'FAC-20261207-6944', NULL, 1, 'Admin', 'Client Lavage Auto Externe', NULL, NULL, NULL, 'B2C', 6355.93, 1144.07, 0.00, 7500.00, 'cash', 'certified', 'FNE-MOCK-20261207-OPLKHXCJ', '859c2b80-1f46-41e6-91b1-454552ef7c51', 'https://dgi.gouv.ci859c2b80-1f46-41e6-91b1-454552ef7c51', NULL, 'CAISSE-01', '2026-12-07 10:07:49', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-OPLKHXCJ\",\"token\":\"859c2b80-1f46-41e6-91b1-454552ef7c51\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci859c2b80-1f46-41e6-91b1-454552ef7c51\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T10:07:49+00:00\"}', NULL, NULL, 0, '2026-12-07 10:07:49', '2026-12-07 10:07:49'),
(19, 1, 'FAC-20261207-9749', NULL, 1, 'Admin', 'Amara Kanté', NULL, NULL, NULL, 'B2C', 4237.29, 762.71, 0.00, 5000.00, 'cash', 'certified', 'FNE-MOCK-20261207-MGJAAR2D', '5ab52431-0a73-492e-972c-8f3c14dc20a8', 'https://dgi.gouv.ci5ab52431-0a73-492e-972c-8f3c14dc20a8', NULL, 'CAISSE-01', '2026-12-07 11:06:47', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-MGJAAR2D\",\"token\":\"5ab52431-0a73-492e-972c-8f3c14dc20a8\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci5ab52431-0a73-492e-972c-8f3c14dc20a8\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T11:06:47+00:00\"}', NULL, NULL, 0, '2026-12-07 11:06:47', '2026-12-07 11:06:47'),
(20, 1, 'FAC-20261207-4884', NULL, 1, 'Admin', 'Silué Yaya', NULL, NULL, NULL, 'B2C', 22881.36, 4118.64, 0.00, 27000.00, 'cash', 'certified', 'FNE-MOCK-20261207-INXXGECY', '0d777496-436c-49eb-93af-96c20afc67e7', 'https://dgi.gouv.ci0d777496-436c-49eb-93af-96c20afc67e7', NULL, 'CAISSE-01', '2026-12-07 11:06:52', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-INXXGECY\",\"token\":\"0d777496-436c-49eb-93af-96c20afc67e7\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci0d777496-436c-49eb-93af-96c20afc67e7\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T11:06:52+00:00\"}', NULL, NULL, 0, '2026-12-07 11:06:52', '2026-12-07 11:06:52'),
(21, 1, 'FAC-20261207-9234', NULL, 1, 'Admin', 'Ettien Franck', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'cash', 'certified', 'FNE-MOCK-20261207-WWPAW55J', '3046c1fd-6dfa-4d35-9739-5ed92a4eb1cc', 'https://dgi.gouv.ci3046c1fd-6dfa-4d35-9739-5ed92a4eb1cc', NULL, 'CAISSE-01', '2026-12-07 11:06:57', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-WWPAW55J\",\"token\":\"3046c1fd-6dfa-4d35-9739-5ed92a4eb1cc\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci3046c1fd-6dfa-4d35-9739-5ed92a4eb1cc\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T11:06:57+00:00\"}', NULL, NULL, 0, '2026-12-07 11:06:57', '2026-12-07 11:06:57'),
(22, 1, 'FAC-20261207-2298', NULL, 1, 'Admin', 'Koné Ibrahim', NULL, NULL, NULL, 'B2C', 42372.88, 7627.12, 0.00, 50000.00, 'wave', 'certified', 'FNE-MOCK-20261207-V2TRWMR4', 'd27df07c-6336-464d-a1f9-6e221d018c6f', 'https://dgi.gouv.cid27df07c-6336-464d-a1f9-6e221d018c6f', NULL, 'CAISSE-01', '2026-12-07 11:07:00', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-V2TRWMR4\",\"token\":\"d27df07c-6336-464d-a1f9-6e221d018c6f\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cid27df07c-6336-464d-a1f9-6e221d018c6f\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T11:07:00+00:00\"}', NULL, NULL, 0, '2026-12-07 11:07:00', '2026-12-07 11:07:00'),
(23, 1, 'FAC-20261207-7595', NULL, 1, 'Admin', 'Abade Luc Romuald', NULL, NULL, NULL, 'B2C', 15254.24, 2745.76, 0.00, 18000.00, 'cash', 'certified', 'FNE-MOCK-20261207-AZEZ5KDN', '9152ee89-0aea-4b23-bc34-3cd136e2f8a6', 'https://dgi.gouv.ci9152ee89-0aea-4b23-bc34-3cd136e2f8a6', NULL, 'CAISSE-01', '2026-12-07 11:07:04', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-AZEZ5KDN\",\"token\":\"9152ee89-0aea-4b23-bc34-3cd136e2f8a6\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci9152ee89-0aea-4b23-bc34-3cd136e2f8a6\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T11:07:04+00:00\"}', NULL, NULL, 0, '2026-12-07 11:07:04', '2026-12-07 11:07:04'),
(24, 1, 'FAC-20261207-2482', NULL, 1, 'Admin', 'Agodio Toti Lazarre', NULL, NULL, NULL, 'B2C', 76271.19, 13728.81, 0.00, 90000.00, 'cash', 'certified', 'FNE-MOCK-20261207-VRKSCWSG', '03e69283-1ccb-4abc-8624-49d56cb7a00a', 'https://dgi.gouv.ci03e69283-1ccb-4abc-8624-49d56cb7a00a', NULL, 'CAISSE-01', '2026-12-07 11:07:08', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-VRKSCWSG\",\"token\":\"03e69283-1ccb-4abc-8624-49d56cb7a00a\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci03e69283-1ccb-4abc-8624-49d56cb7a00a\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T11:07:08+00:00\"}', NULL, NULL, 0, '2026-12-07 11:07:08', '2026-12-07 11:07:08'),
(25, 1, 'FAC-20261207-8629', NULL, 1, 'Admin', 'Silué Vali', NULL, NULL, NULL, 'B2C', 63559.32, 11440.68, 0.00, 75000.00, 'cash', 'certified', 'FNE-MOCK-20261207-SQKADIRX', 'e2efb749-a577-48e8-8c24-1f603fb97c9a', 'https://dgi.gouv.cie2efb749-a577-48e8-8c24-1f603fb97c9a', NULL, 'CAISSE-01', '2026-12-07 11:54:49', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-SQKADIRX\",\"token\":\"e2efb749-a577-48e8-8c24-1f603fb97c9a\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cie2efb749-a577-48e8-8c24-1f603fb97c9a\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T11:54:49+00:00\"}', NULL, NULL, 0, '2026-12-07 11:54:49', '2026-12-07 11:54:49'),
(26, 1, 'FAC-20261207-9772', NULL, 1, 'Admin', 'Kone Guy Richard', NULL, '0707967509', 'guyrichardkone@gmail.com', 'B2C', 254237.29, 45762.71, 0.00, 300000.00, 'all', 'certified', 'FNE-MOCK-20261207-JAP2E5GN', '6be5fce9-3551-4227-b778-c2f87003c16e', 'https://dgi.gouv.ci6be5fce9-3551-4227-b778-c2f87003c16e', NULL, 'CAISSE-01', '2026-12-07 12:07:57', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-JAP2E5GN\",\"token\":\"6be5fce9-3551-4227-b778-c2f87003c16e\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci6be5fce9-3551-4227-b778-c2f87003c16e\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T12:07:57+00:00\"}', NULL, NULL, 0, '2026-12-07 12:07:57', '2026-12-07 12:07:57'),
(27, 1, 'FAC-20261207-2622', NULL, 1, 'Admin', 'Kouadio Seraphin', NULL, '2135999', NULL, 'B2C', 97457.63, 17542.37, 0.00, 115000.00, 'mobile_money', 'certified', 'FNE-MOCK-20261207-HBPRGL6M', '6ac59efa-04bb-44a5-836e-1fa9374fbd35', 'https://dgi.gouv.ci6ac59efa-04bb-44a5-836e-1fa9374fbd35', NULL, 'CAISSE-01', '2026-12-07 12:11:05', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-HBPRGL6M\",\"token\":\"6ac59efa-04bb-44a5-836e-1fa9374fbd35\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci6ac59efa-04bb-44a5-836e-1fa9374fbd35\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T12:11:05+00:00\"}', NULL, NULL, 0, '2026-12-07 12:11:05', '2026-12-07 12:11:05'),
(28, 1, 'FAC-20261207-7471', NULL, 1, 'Admin', 'Table n° Salon VIP', NULL, NULL, NULL, 'B2C', 182627.12, 32872.88, 0.00, 215500.00, 'cash', 'certified', 'FNE-MOCK-20261207-VXO6VCC1', 'e78c5e06-5122-4e3e-9cca-d1cfc5ba9cc0', 'https://dgi.gouv.cie78c5e06-5122-4e3e-9cca-d1cfc5ba9cc0', NULL, 'CAISSE-01', '2026-12-07 12:12:47', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-VXO6VCC1\",\"token\":\"e78c5e06-5122-4e3e-9cca-d1cfc5ba9cc0\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cie78c5e06-5122-4e3e-9cca-d1cfc5ba9cc0\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T12:12:47+00:00\"}', NULL, NULL, 0, '2026-12-07 12:12:47', '2026-12-07 12:12:47'),
(29, 1, 'FAC-20261207-2835', NULL, 1, 'Admin', 'Client Comptoir', NULL, NULL, NULL, 'B2C', 105932.20, 19067.80, 0.00, 125000.00, 'Espèces', 'certified', 'FNE-MOCK-20261207-W0SZVO4J', '6ccce6ec-dedd-4df5-b2e6-575587a6b181', 'https://dgi.gouv.ci6ccce6ec-dedd-4df5-b2e6-575587a6b181', NULL, 'CAISSE-01', '2026-12-07 13:50:34', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261207-W0SZVO4J\",\"token\":\"6ccce6ec-dedd-4df5-b2e6-575587a6b181\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci6ccce6ec-dedd-4df5-b2e6-575587a6b181\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-07T13:50:34+00:00\"}', NULL, NULL, 0, '2026-12-07 13:50:34', '2026-12-07 13:50:34'),
(30, 1, 'FAC-20261209-0824', 15, 1, 'Admin', 'Jules Yéboua', NULL, '0145789623', NULL, 'B2C', 124576.27, 22423.73, 3000.00, 150000.00, 'cash', 'certified', 'FNE-MOCK-20261209-MANF5FQ5', '3f04d074-691a-4eda-902d-9014fbf93214', 'https://dgi.gouv.ci3f04d074-691a-4eda-902d-9014fbf93214', NULL, 'CAISSE-01', '2026-12-09 13:46:39', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261209-MANF5FQ5\",\"token\":\"3f04d074-691a-4eda-902d-9014fbf93214\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci3f04d074-691a-4eda-902d-9014fbf93214\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-09T13:46:39+00:00\"}', NULL, NULL, 0, '2026-12-09 13:46:39', '2026-12-09 13:46:39'),
(31, 1, 'FAC-20261209-7623', 14, 1, 'Admin', 'Kone Guy Richard', NULL, '0707967509', 'guyrichardkone@gmail.com', 'B2C', 250423.73, 45076.27, 4500.00, 300000.00, 'all', 'certified', 'FNE-MOCK-20261209-6JZHBWWA', '05eb9199-41b7-4afd-b90c-4f53d6a897bc', 'https://dgi.gouv.ci05eb9199-41b7-4afd-b90c-4f53d6a897bc', NULL, 'CAISSE-01', '2026-12-09 13:49:10', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261209-6JZHBWWA\",\"token\":\"05eb9199-41b7-4afd-b90c-4f53d6a897bc\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci05eb9199-41b7-4afd-b90c-4f53d6a897bc\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-09T13:49:10+00:00\"}', NULL, NULL, 0, '2026-12-09 13:49:10', '2026-12-09 13:49:10'),
(32, 1, 'FAC-20261209-4080', 18, 1, 'Admin', 'Josué Abraham', NULL, '0707070784', NULL, 'B2C', 73728.81, 13271.19, 3000.00, 90000.00, 'cash', 'certified', 'FNE-MOCK-20261209-5RT5BF1S', '74e6413b-3b9d-49ea-8e9d-dfd98862bb2e', 'https://dgi.gouv.ci74e6413b-3b9d-49ea-8e9d-dfd98862bb2e', NULL, 'CAISSE-01', '2026-12-09 13:49:40', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261209-5RT5BF1S\",\"token\":\"74e6413b-3b9d-49ea-8e9d-dfd98862bb2e\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci74e6413b-3b9d-49ea-8e9d-dfd98862bb2e\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-09T13:49:40+00:00\"}', NULL, NULL, 0, '2026-12-09 13:49:40', '2026-12-09 13:49:40'),
(33, 1, 'FAC-20261210-3903', 16, 5, 'COULIBALY SIE YACOUBA', 'Silué Vali', NULL, '2135999', NULL, 'B2C', 186864.41, 33635.59, 4500.00, 225000.00, 'cash', 'certified', 'FNE-MOCK-20261210-QJKFUNWU', '7e1a6948-9613-4eba-abcd-b3070b79f398', 'https://dgi.gouv.ci7e1a6948-9613-4eba-abcd-b3070b79f398', NULL, 'CAISSE-01', '2026-12-10 15:31:38', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261210-QJKFUNWU\",\"token\":\"7e1a6948-9613-4eba-abcd-b3070b79f398\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci7e1a6948-9613-4eba-abcd-b3070b79f398\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-10T15:31:38+00:00\"}', NULL, NULL, 0, '2026-12-10 15:31:38', '2026-12-10 15:31:38'),
(34, 1, 'FAC-20261210-1170', 10, 5, 'COULIBALY SIE YACOUBA', 'Yoro Sylvanus', NULL, '0405021326', NULL, 'B2C', 473728.81, 85271.19, 10500.00, 569500.00, 'cash', 'certified', 'FNE-MOCK-20261210-71Q8UULC', 'd76d11ca-6752-487c-b5e2-49ae68c7cf4b', 'https://dgi.gouv.cid76d11ca-6752-487c-b5e2-49ae68c7cf4b', NULL, 'CAISSE-01', '2026-12-10 15:31:45', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261210-71Q8UULC\",\"token\":\"d76d11ca-6752-487c-b5e2-49ae68c7cf4b\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cid76d11ca-6752-487c-b5e2-49ae68c7cf4b\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-10T15:31:45+00:00\"}', NULL, NULL, 0, '2026-12-10 15:31:45', '2026-12-10 15:31:45'),
(35, 1, 'FAC-20261212-0973', 21, 1, 'Admin', 'Adama Kamara', NULL, '0105696969', NULL, 'B2C', 124576.27, 22423.73, 3000.00, 150000.00, 'cash', 'certified', 'FNE-MOCK-20261212-EETDZZOF', 'b21522e5-bb27-426b-b7bd-36eef2399a29', 'https://dgi.gouv.cib21522e5-bb27-426b-b7bd-36eef2399a29', NULL, 'CAISSE-01', '2026-12-12 22:40:35', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261212-EETDZZOF\",\"token\":\"b21522e5-bb27-426b-b7bd-36eef2399a29\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cib21522e5-bb27-426b-b7bd-36eef2399a29\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-12T22:40:35+00:00\"}', NULL, NULL, 0, '2026-12-12 22:40:35', '2026-12-12 22:40:35'),
(36, 1, 'FAC-20261212-0443', 17, 1, 'Admin', 'Kouadio Seraphin', NULL, '2135999', NULL, 'B2C', 184322.03, 33177.97, 7500.00, 225000.00, 'mobile_money', 'certified', 'FNE-MOCK-20261212-4DIIRIXW', '49324e56-aa63-44a3-bda6-279ce4c10b5e', 'https://dgi.gouv.ci49324e56-aa63-44a3-bda6-279ce4c10b5e', NULL, 'CAISSE-01', '2026-12-12 22:40:43', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261212-4DIIRIXW\",\"token\":\"49324e56-aa63-44a3-bda6-279ce4c10b5e\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci49324e56-aa63-44a3-bda6-279ce4c10b5e\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-12T22:40:43+00:00\"}', NULL, NULL, 0, '2026-12-12 22:40:43', '2026-12-12 22:40:43'),
(37, 1, 'FAC-20261212-8223', 19, 1, 'Admin', 'Yeo Doulourou', NULL, '0104020607', 'doulourou@gmail.com', 'B2C', 186864.41, 33635.59, 4500.00, 225000.00, 'cash', 'certified', 'FNE-MOCK-20261212-G37RGIVZ', '327f5bc9-a551-48b5-9114-89ffab683319', 'https://dgi.gouv.ci327f5bc9-a551-48b5-9114-89ffab683319', NULL, 'CAISSE-01', '2026-12-12 22:41:57', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261212-G37RGIVZ\",\"token\":\"327f5bc9-a551-48b5-9114-89ffab683319\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci327f5bc9-a551-48b5-9114-89ffab683319\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-12T22:41:57+00:00\"}', NULL, NULL, 0, '2026-12-12 22:41:57', '2026-12-12 22:41:57'),
(38, 1, 'FAC-20261212-2009', 20, 1, 'Admin', 'Kouassi Jean-Marc', NULL, '07 08 09 10 11', NULL, 'B2C', 73728.81, 13271.19, 3000.00, 90000.00, 'cash', 'certified', 'FNE-MOCK-20261212-9R3DEWKA', '01d7e549-4102-43e6-b0d1-c8c1f463750b', 'https://dgi.gouv.ci01d7e549-4102-43e6-b0d1-c8c1f463750b', NULL, 'CAISSE-01', '2026-12-12 22:42:00', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261212-9R3DEWKA\",\"token\":\"01d7e549-4102-43e6-b0d1-c8c1f463750b\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci01d7e549-4102-43e6-b0d1-c8c1f463750b\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-12T22:42:00+00:00\"}', NULL, NULL, 0, '2026-12-12 22:42:00', '2026-12-12 22:42:00'),
(39, 1, 'FAC-20261215-3112', 24, 1, 'Admin', 'KOFFI YAO', NULL, '0708091011', NULL, 'B2C', 36864.41, 6635.59, 1500.00, 45000.00, 'cash', 'certified', 'FNE-MOCK-20261215-RK3UOD7R', '33786f17-4c98-4cc0-b64b-8b0fcd5ab5d3', 'https://dgi.gouv.ci33786f17-4c98-4cc0-b64b-8b0fcd5ab5d3', NULL, 'CAISSE-01', '2026-12-15 10:29:45', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-RK3UOD7R\",\"token\":\"33786f17-4c98-4cc0-b64b-8b0fcd5ab5d3\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci33786f17-4c98-4cc0-b64b-8b0fcd5ab5d3\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-15T10:29:45+00:00\"}', NULL, NULL, 0, '2026-12-15 10:29:45', '2026-12-15 10:29:45'),
(40, 1, 'FAC-20261215-8336', 25, 1, 'Admin', 'KAMAGATé MOUSSA', NULL, '0584365858', 'coulsie@live.fr', 'B2C', 36864.41, 6635.59, 1500.00, 45000.00, 'cash', 'certified', 'FNE-MOCK-20261215-A2TU2UOX', '42a1dce6-c5ca-4e39-a903-69d3770838e1', 'https://dgi.gouv.ci42a1dce6-c5ca-4e39-a903-69d3770838e1', NULL, 'CAISSE-01', '2026-12-15 10:31:03', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-A2TU2UOX\",\"token\":\"42a1dce6-c5ca-4e39-a903-69d3770838e1\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci42a1dce6-c5ca-4e39-a903-69d3770838e1\",\"ncc\":\"1948520 K\",\"certified_at\":\"2026-12-15T10:31:03+00:00\"}', NULL, NULL, 0, '2026-12-15 10:31:03', '2026-12-15 10:31:03'),
(41, 1, 'FAC-20261215-7572', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-MZP3VBKN', '2d505d30-7a79-4808-8dbe-e40164f6c161', 'https://dgi.gouv.ci2d505d30-7a79-4808-8dbe-e40164f6c161', NULL, 'CAISSE-SAAS-01', '2026-12-15 13:37:50', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-MZP3VBKN\",\"token\":\"2d505d30-7a79-4808-8dbe-e40164f6c161\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci2d505d30-7a79-4808-8dbe-e40164f6c161\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T13:37:50+00:00\"}', NULL, NULL, 0, '2026-12-15 13:37:50', '2026-12-15 13:37:50'),
(42, 1, 'FAC-20261215-4677', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-LQTF1DQW', 'a59a8533-e486-4bef-87d1-f1a995ecb091', 'https://dgi.gouv.cia59a8533-e486-4bef-87d1-f1a995ecb091', NULL, 'CAISSE-SAAS-01', '2026-12-15 13:37:54', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-LQTF1DQW\",\"token\":\"a59a8533-e486-4bef-87d1-f1a995ecb091\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cia59a8533-e486-4bef-87d1-f1a995ecb091\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T13:37:54+00:00\"}', NULL, NULL, 0, '2026-12-15 13:37:54', '2026-12-15 13:37:54'),
(43, NULL, 'FAC-20261215-6925', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-WWUILHRV', 'edab2b6e-c467-401b-89eb-2eff8a66a37d', 'https://dgi.gouv.ciedab2b6e-c467-401b-89eb-2eff8a66a37d', NULL, 'CAISSE-SAAS-01', '2026-12-15 13:37:59', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-WWUILHRV\",\"token\":\"edab2b6e-c467-401b-89eb-2eff8a66a37d\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ciedab2b6e-c467-401b-89eb-2eff8a66a37d\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T13:37:59+00:00\"}', NULL, NULL, 0, '2026-12-15 13:37:59', '2026-12-15 13:37:59'),
(44, NULL, 'FAC-20261215-3303', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-6HQQJLXW', '8525329e-a06a-4f22-b44a-91696f0acfe8', 'https://dgi.gouv.ci8525329e-a06a-4f22-b44a-91696f0acfe8', NULL, 'CAISSE-SAAS-01', '2026-12-15 13:40:09', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-6HQQJLXW\",\"token\":\"8525329e-a06a-4f22-b44a-91696f0acfe8\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci8525329e-a06a-4f22-b44a-91696f0acfe8\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T13:40:09+00:00\"}', NULL, NULL, 0, '2026-12-15 13:40:09', '2026-12-15 13:40:09'),
(45, NULL, 'FAC-20261215-8759', NULL, 8, 'Super Administrateur', 'Hôtel Assinie Beach', NULL, NULL, NULL, 'B2C', 66101.69, 11898.31, 0.00, 78000.00, 'wave', 'certified', 'FNE-MOCK-20261215-ICJ0MDXO', 'a2ef54c4-a3a9-4f27-a287-8c5304a936b8', 'https://dgi.gouv.cia2ef54c4-a3a9-4f27-a287-8c5304a936b8', NULL, 'CAISSE-SAAS-01', '2026-12-15 13:40:17', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-ICJ0MDXO\",\"token\":\"a2ef54c4-a3a9-4f27-a287-8c5304a936b8\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cia2ef54c4-a3a9-4f27-a287-8c5304a936b8\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T13:40:17+00:00\"}', NULL, NULL, 0, '2026-12-15 13:40:17', '2026-12-15 13:40:17'),
(46, NULL, 'FAC-20261215-5213', NULL, 8, 'Super Administrateur', 'Hôtel Assinie Beach', NULL, NULL, NULL, 'B2C', 66101.69, 11898.31, 0.00, 78000.00, 'wave', 'certified', 'FNE-MOCK-20261215-5CMD2BIV', '39c191f7-9fe9-473a-a1bb-f278f45e2d14', 'https://dgi.gouv.ci39c191f7-9fe9-473a-a1bb-f278f45e2d14', NULL, 'CAISSE-SAAS-01', '2026-12-15 15:38:55', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-5CMD2BIV\",\"token\":\"39c191f7-9fe9-473a-a1bb-f278f45e2d14\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci39c191f7-9fe9-473a-a1bb-f278f45e2d14\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T15:38:55+00:00\"}', NULL, NULL, 0, '2026-12-15 15:38:55', '2026-12-15 15:38:55'),
(47, NULL, 'FAC-20261215-3045', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-3MRPCQN5', 'fe208ee4-be8e-4d1a-a385-661c6beef9f9', 'https://dgi.gouv.cife208ee4-be8e-4d1a-a385-661c6beef9f9', NULL, 'CAISSE-SAAS-01', '2026-12-15 15:41:36', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-3MRPCQN5\",\"token\":\"fe208ee4-be8e-4d1a-a385-661c6beef9f9\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cife208ee4-be8e-4d1a-a385-661c6beef9f9\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T15:41:36+00:00\"}', NULL, NULL, 0, '2026-12-15 15:41:35', '2026-12-15 15:41:36'),
(48, NULL, 'FAC-20261215-3380', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-5UDPDK47', '5beb414e-a098-4b7f-970e-f97ef3577d17', 'https://dgi.gouv.ci5beb414e-a098-4b7f-970e-f97ef3577d17', NULL, 'CAISSE-SAAS-01', '2026-12-15 15:43:37', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-5UDPDK47\",\"token\":\"5beb414e-a098-4b7f-970e-f97ef3577d17\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci5beb414e-a098-4b7f-970e-f97ef3577d17\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T15:43:37+00:00\"}', NULL, NULL, 0, '2026-12-15 15:43:37', '2026-12-15 15:43:37'),
(49, NULL, 'FAC-20261215-6515', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-4WKIC2GP', 'c2d7984d-28ad-48a6-9d35-d8a8f5744b47', 'https://dgi.gouv.cic2d7984d-28ad-48a6-9d35-d8a8f5744b47', NULL, 'CAISSE-SAAS-01', '2026-12-15 15:45:25', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-4WKIC2GP\",\"token\":\"c2d7984d-28ad-48a6-9d35-d8a8f5744b47\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cic2d7984d-28ad-48a6-9d35-d8a8f5744b47\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T15:45:25+00:00\"}', NULL, NULL, 0, '2026-12-15 15:45:25', '2026-12-15 15:45:25'),
(50, NULL, 'FAC-20261215-0272', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-WKQ6SMFH', 'e3b9e83e-1fa2-492e-8673-87ec8517c9e4', 'https://dgi.gouv.cie3b9e83e-1fa2-492e-8673-87ec8517c9e4', NULL, 'CAISSE-SAAS-01', '2026-12-15 15:47:58', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-WKQ6SMFH\",\"token\":\"e3b9e83e-1fa2-492e-8673-87ec8517c9e4\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cie3b9e83e-1fa2-492e-8673-87ec8517c9e4\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T15:47:58+00:00\"}', NULL, NULL, 0, '2026-12-15 15:47:58', '2026-12-15 15:47:58'),
(51, NULL, 'FAC-20261215-6901', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-04AWQFQV', '46374bed-564b-4323-b0ee-a8d405b5a52b', 'https://dgi.gouv.ci46374bed-564b-4323-b0ee-a8d405b5a52b', NULL, 'CAISSE-SAAS-01', '2026-12-15 15:49:17', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-04AWQFQV\",\"token\":\"46374bed-564b-4323-b0ee-a8d405b5a52b\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci46374bed-564b-4323-b0ee-a8d405b5a52b\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T15:49:17+00:00\"}', NULL, NULL, 0, '2026-12-15 15:49:17', '2026-12-15 15:49:17'),
(52, NULL, 'FAC-20261215-9756', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84745.76, 15254.24, 0.00, 100000.00, 'wave', 'certified', 'FNE-MOCK-20261215-NXPK34H0', 'e666c2d5-0688-4e11-9791-9567a5ba2299', 'https://dgi.gouv.cie666c2d5-0688-4e11-9791-9567a5ba2299', NULL, 'CAISSE-SAAS-01', '2026-12-15 16:23:30', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261215-NXPK34H0\",\"token\":\"e666c2d5-0688-4e11-9791-9567a5ba2299\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cie666c2d5-0688-4e11-9791-9567a5ba2299\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-15T16:23:30+00:00\"}', NULL, NULL, 0, '2026-12-15 16:23:30', '2026-12-15 16:23:30'),
(53, NULL, 'FAC-20261217-0083', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84746.61, 15254.39, 0.00, 100001.00, 'wave', 'certified', 'FNE-MOCK-20261217-SA32UJU8', 'b96cc9c9-ce68-4a37-960d-37a849c8556e', 'https://dgi.gouv.cib96cc9c9-ce68-4a37-960d-37a849c8556e', NULL, 'CAISSE-SAAS-01', '2026-12-17 09:28:02', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261217-SA32UJU8\",\"token\":\"b96cc9c9-ce68-4a37-960d-37a849c8556e\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cib96cc9c9-ce68-4a37-960d-37a849c8556e\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-17T09:28:02+00:00\"}', NULL, NULL, 0, '2026-12-17 09:28:02', '2026-12-17 09:28:02'),
(54, NULL, 'FAC-20261217-7282', NULL, 8, 'Super Administrateur', 'Hotel Wochouon de Tafiré', NULL, NULL, NULL, 'B2C', 84746.61, 15254.39, 0.00, 100001.00, 'wave', 'certified', 'FNE-MOCK-20261217-1ECVVWPK', '9671fdd9-d80d-49a7-8938-a5cefb73a29d', 'https://dgi.gouv.ci9671fdd9-d80d-49a7-8938-a5cefb73a29d', NULL, 'CAISSE-SAAS-01', '2026-12-17 12:51:14', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261217-1ECVVWPK\",\"token\":\"9671fdd9-d80d-49a7-8938-a5cefb73a29d\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci9671fdd9-d80d-49a7-8938-a5cefb73a29d\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-17T12:51:14+00:00\"}', NULL, NULL, 0, '2026-12-17 12:51:14', '2026-12-17 12:51:14'),
(55, NULL, 'FAC-20261217-8140', NULL, 8, 'Super Administrateur', 'Hôtel Assinie Beach', NULL, NULL, NULL, 'B2C', 66100.85, 11898.15, 0.00, 77999.00, 'virement', 'certified', 'FNE-MOCK-20261217-NVBSEDYI', '6d9d29f3-ec4c-4295-9b9d-7f3dc7caa2af', 'https://dgi.gouv.ci6d9d29f3-ec4c-4295-9b9d-7f3dc7caa2af', NULL, 'CAISSE-SAAS-01', '2026-12-17 15:44:43', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261217-NVBSEDYI\",\"token\":\"6d9d29f3-ec4c-4295-9b9d-7f3dc7caa2af\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci6d9d29f3-ec4c-4295-9b9d-7f3dc7caa2af\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-17T15:44:43+00:00\"}', NULL, NULL, 0, '2026-12-17 15:44:43', '2026-12-17 15:44:43'),
(56, NULL, 'FAC-20261230-3408', NULL, 8, 'Super Administrateur', 'Hôtel Test Cocody', NULL, '+225 07 01 02 03 04', 'test.cocody@hotel.ci', 'B2C', 1080508.47, 194491.53, 0.00, 1275000.00, 'wave', 'certified', 'FNE-MOCK-20261230-OVGOQ0LF', 'e834e0ab-eb33-43d6-918c-771d895a7ec7', 'https://dgi.gouv.cie834e0ab-eb33-43d6-918c-771d895a7ec7', NULL, 'CAISSE-SAAS-01', '2026-12-30 09:26:31', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261230-OVGOQ0LF\",\"token\":\"e834e0ab-eb33-43d6-918c-771d895a7ec7\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cie834e0ab-eb33-43d6-918c-771d895a7ec7\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-30T09:26:31+00:00\"}', NULL, NULL, 0, '2026-12-30 09:26:31', '2026-12-30 09:26:31'),
(57, NULL, 'FAC-20261230-8258', NULL, 8, 'Super Administrateur', 'Hotel Test Treichville', NULL, '0707584396', 'blaise@hotel.ci', 'B2C', 864406.78, 155593.22, 0.00, 1020000.00, 'card', 'certified', 'FNE-MOCK-20261230-ZJHVSHJW', 'cd481a3e-4062-40ec-b766-fe787ab68679', 'https://dgi.gouv.cicd481a3e-4062-40ec-b766-fe787ab68679', NULL, 'CAISSE-SAAS-01', '2026-12-30 12:54:05', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261230-ZJHVSHJW\",\"token\":\"cd481a3e-4062-40ec-b766-fe787ab68679\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.cicd481a3e-4062-40ec-b766-fe787ab68679\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-30T12:54:05+00:00\"}', NULL, NULL, 0, '2026-12-30 12:54:05', '2026-12-30 12:54:05'),
(58, NULL, 'FAC-20261230-1172', NULL, 8, 'Super Administrateur', 'hotel Test Adjamé', NULL, '0124536966', 'sieben@hotel.ci', 'B2C', 1080508.47, 194491.53, 0.00, 1275000.00, 'wave', 'certified', 'FNE-MOCK-20261230-W4LUGKA1', 'ad2cfd49-7ead-470e-bb13-750592f04d32', 'https://dgi.gouv.ciad2cfd49-7ead-470e-bb13-750592f04d32', NULL, 'CAISSE-SAAS-01', '2026-12-30 12:58:50', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261230-W4LUGKA1\",\"token\":\"ad2cfd49-7ead-470e-bb13-750592f04d32\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ciad2cfd49-7ead-470e-bb13-750592f04d32\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-30T12:58:50+00:00\"}', NULL, NULL, 0, '2026-12-30 12:58:50', '2026-12-30 12:58:50'),
(59, NULL, 'FAC-20261230-7220', NULL, 8, 'Super Administrateur', 'Hotel Test Songon', NULL, '0584365858', 'coul@hotel.ci', 'B2C', 254237.29, 45762.71, 0.00, 300000.00, 'orange_money', 'certified', 'FNE-MOCK-20261230-Q3WDE0J1', '21fdc720-0c58-4b60-9e66-bc0347d9be2d', 'https://dgi.gouv.ci21fdc720-0c58-4b60-9e66-bc0347d9be2d', NULL, 'CAISSE-SAAS-01', '2026-12-30 13:13:50', '{\"status\":\"success\",\"mode\":\"mock\",\"reference\":\"FNE-MOCK-20261230-Q3WDE0J1\",\"token\":\"21fdc720-0c58-4b60-9e66-bc0347d9be2d\",\"qr_code_url\":\"https:\\/\\/dgi.gouv.ci21fdc720-0c58-4b60-9e66-bc0347d9be2d\",\"ncc\":\"0000000A\",\"certified_at\":\"2026-12-30T13:13:50+00:00\"}', NULL, NULL, 0, '2026-12-30 13:13:50', '2026-12-30 13:13:50');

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
) ENGINE=MyISAM AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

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
(20, 18, 'CAR_WASH', 'Prestation Lavage Auto (Reçu REC-20261207-0003)', 1.00, 6355.93, 0.00, '[\"TVA\"]', 6355.93, '2026-12-07 10:07:49', '2026-12-07 10:07:49'),
(21, 19, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 111 (Reçu REC-20261204-0001)', 1.00, 4237.29, 0.00, '[\"TVA\"]', 4237.29, '2026-12-07 11:06:47', '2026-12-07 11:06:47'),
(22, 20, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 101 (Reçu REC-20261203-0008)', 1.00, 22881.36, 0.00, '[\"TVA\"]', 22881.36, '2026-12-07 11:06:52', '2026-12-07 11:06:52'),
(23, 21, 'SHOW_TICKET', 'Billetterie Spectacle / Événement (Reçu REC-20261201-0005)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-07 11:06:57', '2026-12-07 11:06:57'),
(24, 22, 'RESERVATION_DEPOSIT', 'Prestation Hôtelière - reservation_deposit (Reçu REC-20261201-0002)', 1.00, 42372.88, 0.00, '[\"TVA\"]', 42372.88, '2026-12-07 11:07:00', '2026-12-07 11:07:00'),
(25, 23, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 101 (Reçu REC-20261203-0005)', 1.00, 15254.24, 0.00, '[\"TVA\"]', 15254.24, '2026-12-07 11:07:04', '2026-12-07 11:07:04'),
(26, 24, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 103 (Reçu REC-20261203-0001)', 1.00, 76271.19, 0.00, '[\"TVA\"]', 76271.19, '2026-12-07 11:07:08', '2026-12-07 11:07:08'),
(27, 25, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 106 (Reçu REC-20261207-0005)', 1.00, 63559.32, 0.00, '[\"TVA\"]', 63559.32, '2026-12-07 11:54:49', '2026-12-07 11:54:49'),
(28, 26, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 115 (Reçu TXN-20261207120529-GWMS8)', 1.00, 254237.29, 0.00, '[\"TVA\"]', 254237.29, '2026-12-07 12:07:57', '2026-12-07 12:07:57'),
(29, 27, 'ROOM_BOOKING', 'Hébergement Hôtel - Ch. Chambre 109 (Reçu TXN-20261207120938-BMHB3)', 1.00, 97457.63, 0.00, '[\"TVA\"]', 97457.63, '2026-12-07 12:11:05', '2026-12-07 12:11:05'),
(30, 28, 'RESTAURANT', 'Restauration & Bar (Reçu REC-20261207-0007)', 1.00, 182627.12, 0.00, '[\"TVA\"]', 182627.12, '2026-12-07 12:12:47', '2026-12-07 12:12:47'),
(31, 29, 'SPA', 'Prestation Hôtelière - spa (Reçu REC-20261207-0011)', 1.00, 105932.20, 0.00, '[\"TVA\"]', 105932.20, '2026-12-07 13:50:34', '2026-12-07 13:50:34'),
(32, 30, 'CH-Chambre 102', 'Hébergement Chambre Chambre 102 - LUXE (2 nuit(s))', 2.00, 62288.14, 0.00, '[\"TVA\"]', 124576.27, '2026-12-09 13:46:39', '2026-12-09 13:46:39'),
(33, 30, 'TAX-SEJOUR', 'Taxe touristique / de séjour (2 nuit(s))', 2.00, 1500.00, 0.00, '[\"EXO\"]', 3000.00, '2026-12-09 13:46:39', '2026-12-09 13:46:39'),
(34, 31, 'CH-Chambre 115', 'Hébergement Chambre Chambre 115 - SUITE VIP (3 nuit(s))', 3.00, 83474.58, 0.00, '[\"TVA\"]', 250423.73, '2026-12-09 13:49:10', '2026-12-09 13:49:10'),
(35, 31, 'TAX-SEJOUR', 'Taxe touristique / de séjour (3 nuit(s))', 3.00, 1500.00, 0.00, '[\"EXO\"]', 4500.00, '2026-12-09 13:49:10', '2026-12-09 13:49:10'),
(36, 32, 'CH-Chambre 101', 'Hébergement Chambre Chambre 101 - STANDARD (2 nuit(s))', 2.00, 36864.41, 0.00, '[\"TVA\"]', 73728.81, '2026-12-09 13:49:40', '2026-12-09 13:49:40'),
(37, 32, 'TAX-SEJOUR', 'Taxe touristique / de séjour (2 nuit(s))', 2.00, 1500.00, 0.00, '[\"EXO\"]', 3000.00, '2026-12-09 13:49:40', '2026-12-09 13:49:40'),
(38, 33, 'CH-Chambre 106', 'Hébergement Chambre Chambre 106 - LUXE (3 nuit(s))', 3.00, 62288.14, 0.00, '[\"TVA\"]', 186864.41, '2026-12-10 15:31:38', '2026-12-10 15:31:38'),
(39, 33, 'TAX-SEJOUR', 'Taxe touristique / de séjour (3 nuit(s))', 3.00, 1500.00, 0.00, '[\"EXO\"]', 4500.00, '2026-12-10 15:31:38', '2026-12-10 15:31:38'),
(40, 34, 'CH-Chambre 110', 'Hébergement Chambre Chambre 110 - LUXE (7 nuit(s))', 7.00, 62288.14, 0.00, '[\"TVA\"]', 436016.95, '2026-12-10 15:31:45', '2026-12-10 15:31:45'),
(41, 34, 'TAX-SEJOUR', 'Taxe touristique / de séjour (7 nuit(s))', 7.00, 1500.00, 0.00, '[\"EXO\"]', 10500.00, '2026-12-10 15:31:45', '2026-12-10 15:31:45'),
(42, 34, 'RESTO-CH', 'Consommations Restaurant & Bar (Chambre Chambre 110)', 1.00, 25000.00, 0.00, '[\"TVA\"]', 25000.00, '2026-12-10 15:31:45', '2026-12-10 15:31:45'),
(43, 34, 'EXTRAS-CH', 'Prestations Annexes (Pressing, Loisirs / Salles - Ch. Chambre 110)', 1.00, 12711.86, 0.00, '[\"TVA\"]', 12711.86, '2026-12-10 15:31:45', '2026-12-10 15:31:45'),
(44, 35, 'CH-Chambre 104', 'Hébergement Chambre Chambre 104 - LUXE (2 nuit(s))', 2.00, 62288.14, 0.00, '[\"TVA\"]', 124576.27, '2026-12-12 22:40:35', '2026-12-12 22:40:35'),
(45, 35, 'TAX-SEJOUR', 'Taxe touristique / de séjour (2 nuit(s))', 2.00, 1500.00, 0.00, '[\"EXO\"]', 3000.00, '2026-12-12 22:40:35', '2026-12-12 22:40:35'),
(46, 36, 'CH-Chambre 109', 'Hébergement Chambre Chambre 109 - STANDARD (5 nuit(s))', 5.00, 36864.41, 0.00, '[\"TVA\"]', 184322.03, '2026-12-12 22:40:43', '2026-12-12 22:40:43'),
(47, 36, 'TAX-SEJOUR', 'Taxe touristique / de séjour (5 nuit(s))', 5.00, 1500.00, 0.00, '[\"EXO\"]', 7500.00, '2026-12-12 22:40:43', '2026-12-12 22:40:43'),
(48, 37, 'CH-Chambre 102', 'Hébergement Chambre Chambre 102 - LUXE (3 nuit(s))', 3.00, 62288.14, 0.00, '[\"TVA\"]', 186864.41, '2026-12-12 22:41:57', '2026-12-12 22:41:57'),
(49, 37, 'TAX-SEJOUR', 'Taxe touristique / de séjour (3 nuit(s))', 3.00, 1500.00, 0.00, '[\"EXO\"]', 4500.00, '2026-12-12 22:41:57', '2026-12-12 22:41:57'),
(50, 38, 'CH-Chambre 103', 'Hébergement Chambre Chambre 103 - STANDARD (2 nuit(s))', 2.00, 36864.41, 0.00, '[\"TVA\"]', 73728.81, '2026-12-12 22:42:00', '2026-12-12 22:42:00'),
(51, 38, 'TAX-SEJOUR', 'Taxe touristique / de séjour (2 nuit(s))', 2.00, 1500.00, 0.00, '[\"EXO\"]', 3000.00, '2026-12-12 22:42:00', '2026-12-12 22:42:00'),
(52, 39, 'CH-Chambre 105', 'Hébergement Chambre Chambre 105 - STANDARD (1 nuit(s))', 1.00, 36864.41, 0.00, '[\"TVA\"]', 36864.41, '2026-12-15 10:29:45', '2026-12-15 10:29:45'),
(53, 39, 'TAX-SEJOUR', 'Taxe touristique / de séjour (1 nuit(s))', 1.00, 1500.00, 0.00, '[\"EXO\"]', 1500.00, '2026-12-15 10:29:45', '2026-12-15 10:29:45'),
(54, 40, 'CH-Chambre 109', 'Hébergement Chambre Chambre 109 - STANDARD (1 nuit(s))', 1.00, 36864.41, 0.00, '[\"TVA\"]', 36864.41, '2026-12-15 10:31:03', '2026-12-15 10:31:03'),
(55, 40, 'TAX-SEJOUR', 'Taxe touristique / de séjour (1 nuit(s))', 1.00, 1500.00, 0.00, '[\"EXO\"]', 1500.00, '2026-12-15 10:31:03', '2026-12-15 10:31:03'),
(56, 41, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/02/2028 au 14/03/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 13:37:50', '2026-12-15 13:37:50'),
(57, 42, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/03/2028 au 14/04/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 13:37:54', '2026-12-15 13:37:54'),
(58, 43, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/04/2028 au 14/05/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 13:37:59', '2026-12-15 13:37:59'),
(59, 44, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/05/2028 au 14/06/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 13:40:09', '2026-12-15 13:40:09'),
(60, 45, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 12/03/2027 au 12/04/2027)', 1.00, 66101.69, 0.00, '[\"TVA\"]', 66101.69, '2026-12-15 13:40:17', '2026-12-15 13:40:17'),
(61, 46, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 12/04/2027 au 12/05/2027)', 1.00, 66101.69, 0.00, '[\"TVA\"]', 66101.69, '2026-12-15 15:38:55', '2026-12-15 15:38:55'),
(62, 47, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/06/2028 au 14/07/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 15:41:35', '2026-12-15 15:41:35'),
(63, 48, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/07/2028 au 14/08/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 15:43:37', '2026-12-15 15:43:37'),
(64, 49, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/08/2028 au 14/09/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 15:45:25', '2026-12-15 15:45:25'),
(65, 50, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/09/2028 au 14/10/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 15:47:58', '2026-12-15 15:47:58'),
(66, 51, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/10/2028 au 14/11/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 15:49:17', '2026-12-15 15:49:17'),
(67, 52, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/11/2028 au 14/12/2028)', 1.00, 84745.76, 0.00, '[\"TVA\"]', 84745.76, '2026-12-15 16:23:30', '2026-12-15 16:23:30'),
(68, 53, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/12/2028 au 14/01/2029) — Règlement : 152,45 EUR', 1.00, 84746.61, 0.00, '[\"TVA\"]', 84746.61, '2026-12-17 09:28:02', '2026-12-17 09:28:02'),
(69, 54, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 14/01/2029 au 14/02/2029) — Règlement : 152,45 EUR', 1.00, 84746.61, 0.00, '[\"TVA\"]', 84746.61, '2026-12-17 12:51:14', '2026-12-17 12:51:14'),
(70, 55, 'SAAS_SUBSCRIPTION', 'Abonnement Logiciel Hotel Manager (1 mois : 12/05/2027 au 12/06/2027) — Règlement : 127,28 USD', 1.00, 66100.85, 0.00, '[\"TVA\"]', 66100.85, '2026-12-17 15:44:43', '2026-12-17 15:44:43'),
(71, 56, 'SAAS_SUBSCRIPTION', 'Souscription Hotel Manager (12 mois) - Hôtel Test Cocody', 1.00, 1080508.47, 0.00, '[\"TVA\"]', 1080508.47, '2026-12-30 09:26:31', '2026-12-30 09:26:31'),
(72, 57, 'SAAS_SUBSCRIPTION', 'Souscription Hotel Manager (12 mois) - Hotel Test Treichville', 1.00, 864406.78, 0.00, '[\"TVA\"]', 864406.78, '2026-12-30 12:54:05', '2026-12-30 12:54:05'),
(73, 58, 'SAAS_SUBSCRIPTION', 'Souscription Hotel Manager (12 mois) - hotel Test Adjamé', 1.00, 1080508.47, 0.00, '[\"TVA\"]', 1080508.47, '2026-12-30 12:58:50', '2026-12-30 12:58:50'),
(74, 59, 'SAAS_SUBSCRIPTION', 'Souscription Hotel Manager (3 mois) - Hotel Test Songon', 1.00, 254237.29, 0.00, '[\"TVA\"]', 254237.29, '2026-12-30 13:13:50', '2026-12-30 13:13:50');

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
) ENGINE=MyISAM AUTO_INCREMENT=259 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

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
(8, 58, 12, 'REC-20261204-0010-P03', 'Kobé Guy Richard', '0707967509', NULL, NULL, '2026-12-04 18:59:55', '2026-12-04 18:59:55'),
(9, 77, 11, 'REC-20261207-0012-P01', 'KONE YAYA', '0405021326', NULL, NULL, '2026-12-07 14:04:29', '2026-12-07 14:04:29'),
(10, 85, 14, 'REC-20261207-0020-P01', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(11, 85, 14, 'REC-20261207-0020-P02', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(12, 85, 14, 'REC-20261207-0020-P03', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(13, 85, 14, 'REC-20261207-0020-P04', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(14, 85, 14, 'REC-20261207-0020-P05', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(15, 85, 14, 'REC-20261207-0020-P06', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(16, 85, 14, 'REC-20261207-0020-P07', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(17, 85, 14, 'REC-20261207-0020-P08', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(18, 85, 14, 'REC-20261207-0020-P09', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(19, 85, 14, 'REC-20261207-0020-P10', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(20, 85, 14, 'REC-20261207-0020-P11', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(21, 85, 14, 'REC-20261207-0020-P12', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(22, 85, 14, 'REC-20261207-0020-P13', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(23, 85, 14, 'REC-20261207-0020-P14', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(24, 85, 14, 'REC-20261207-0020-P15', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(25, 85, 14, 'REC-20261207-0020-P16', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(26, 85, 14, 'REC-20261207-0020-P17', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(27, 85, 14, 'REC-20261207-0020-P18', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(28, 85, 14, 'REC-20261207-0020-P19', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(29, 85, 14, 'REC-20261207-0020-P20', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(30, 85, 14, 'REC-20261207-0020-P21', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(31, 85, 14, 'REC-20261207-0020-P22', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(32, 85, 14, 'REC-20261207-0020-P23', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(33, 85, 14, 'REC-20261207-0020-P24', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(34, 85, 14, 'REC-20261207-0020-P25', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(35, 85, 14, 'REC-20261207-0020-P26', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(36, 85, 14, 'REC-20261207-0020-P27', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(37, 85, 14, 'REC-20261207-0020-P28', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(38, 85, 14, 'REC-20261207-0020-P29', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(39, 85, 14, 'REC-20261207-0020-P30', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(40, 85, 14, 'REC-20261207-0020-P31', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(41, 85, 14, 'REC-20261207-0020-P32', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(42, 85, 14, 'REC-20261207-0020-P33', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(43, 85, 14, 'REC-20261207-0020-P34', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(44, 85, 14, 'REC-20261207-0020-P35', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(45, 85, 14, 'REC-20261207-0020-P36', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(46, 85, 14, 'REC-20261207-0020-P37', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(47, 85, 14, 'REC-20261207-0020-P38', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(48, 85, 14, 'REC-20261207-0020-P39', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(49, 85, 14, 'REC-20261207-0020-P40', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(50, 85, 14, 'REC-20261207-0020-P41', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(51, 85, 14, 'REC-20261207-0020-P42', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(52, 85, 14, 'REC-20261207-0020-P43', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(53, 85, 14, 'REC-20261207-0020-P44', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(54, 85, 14, 'REC-20261207-0020-P45', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(55, 85, 14, 'REC-20261207-0020-P46', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(56, 85, 14, 'REC-20261207-0020-P47', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(57, 85, 14, 'REC-20261207-0020-P48', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(58, 85, 14, 'REC-20261207-0020-P49', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(59, 85, 14, 'REC-20261207-0020-P50', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(60, 85, 14, 'REC-20261207-0020-P51', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(61, 85, 14, 'REC-20261207-0020-P52', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(62, 85, 14, 'REC-20261207-0020-P53', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(63, 85, 14, 'REC-20261207-0020-P54', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(64, 85, 14, 'REC-20261207-0020-P55', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(65, 85, 14, 'REC-20261207-0020-P56', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(66, 85, 14, 'REC-20261207-0020-P57', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(67, 85, 14, 'REC-20261207-0020-P58', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(68, 85, 14, 'REC-20261207-0020-P59', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(69, 85, 14, 'REC-20261207-0020-P60', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(70, 85, 14, 'REC-20261207-0020-P61', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(71, 85, 14, 'REC-20261207-0020-P62', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(72, 85, 14, 'REC-20261207-0020-P63', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(73, 85, 14, 'REC-20261207-0020-P64', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(74, 85, 14, 'REC-20261207-0020-P65', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(75, 85, 14, 'REC-20261207-0020-P66', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(76, 85, 14, 'REC-20261207-0020-P67', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(77, 85, 14, 'REC-20261207-0020-P68', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(78, 85, 14, 'REC-20261207-0020-P69', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(79, 85, 14, 'REC-20261207-0020-P70', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(80, 85, 14, 'REC-20261207-0020-P71', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(81, 85, 14, 'REC-20261207-0020-P72', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(82, 85, 14, 'REC-20261207-0020-P73', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(83, 85, 14, 'REC-20261207-0020-P74', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(84, 85, 14, 'REC-20261207-0020-P75', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(85, 85, 14, 'REC-20261207-0020-P76', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(86, 85, 14, 'REC-20261207-0020-P77', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(87, 85, 14, 'REC-20261207-0020-P78', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(88, 85, 14, 'REC-20261207-0020-P79', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(89, 85, 14, 'REC-20261207-0020-P80', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(90, 85, 14, 'REC-20261207-0020-P81', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(91, 85, 14, 'REC-20261207-0020-P82', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(92, 85, 14, 'REC-20261207-0020-P83', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(93, 85, 14, 'REC-20261207-0020-P84', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(94, 85, 14, 'REC-20261207-0020-P85', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(95, 85, 14, 'REC-20261207-0020-P86', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(96, 85, 14, 'REC-20261207-0020-P87', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(97, 85, 14, 'REC-20261207-0020-P88', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(98, 85, 14, 'REC-20261207-0020-P89', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(99, 85, 14, 'REC-20261207-0020-P90', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(100, 85, 14, 'REC-20261207-0020-P91', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(101, 85, 14, 'REC-20261207-0020-P92', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(102, 85, 14, 'REC-20261207-0020-P93', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(103, 85, 14, 'REC-20261207-0020-P94', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(104, 85, 14, 'REC-20261207-0020-P95', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(105, 85, 14, 'REC-20261207-0020-P96', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(106, 85, 14, 'REC-20261207-0020-P97', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(107, 85, 14, 'REC-20261207-0020-P98', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(108, 85, 14, 'REC-20261207-0020-P99', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(109, 85, 14, 'REC-20261207-0020-P100', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(110, 85, 14, 'REC-20261207-0020-P101', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(111, 85, 14, 'REC-20261207-0020-P102', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(112, 85, 14, 'REC-20261207-0020-P103', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(113, 85, 14, 'REC-20261207-0020-P104', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(114, 85, 14, 'REC-20261207-0020-P105', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(115, 85, 14, 'REC-20261207-0020-P106', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(116, 85, 14, 'REC-20261207-0020-P107', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(117, 85, 14, 'REC-20261207-0020-P108', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(118, 85, 14, 'REC-20261207-0020-P109', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(119, 85, 14, 'REC-20261207-0020-P110', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(120, 85, 14, 'REC-20261207-0020-P111', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(121, 85, 14, 'REC-20261207-0020-P112', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(122, 85, 14, 'REC-20261207-0020-P113', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(123, 85, 14, 'REC-20261207-0020-P114', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(124, 85, 14, 'REC-20261207-0020-P115', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(125, 85, 14, 'REC-20261207-0020-P116', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(126, 85, 14, 'REC-20261207-0020-P117', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(127, 85, 14, 'REC-20261207-0020-P118', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(128, 85, 14, 'REC-20261207-0020-P119', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(129, 85, 14, 'REC-20261207-0020-P120', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(130, 85, 14, 'REC-20261207-0020-P121', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(131, 85, 14, 'REC-20261207-0020-P122', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(132, 85, 14, 'REC-20261207-0020-P123', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(133, 85, 14, 'REC-20261207-0020-P124', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(134, 85, 14, 'REC-20261207-0020-P125', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(135, 85, 14, 'REC-20261207-0020-P126', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(136, 85, 14, 'REC-20261207-0020-P127', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(137, 85, 14, 'REC-20261207-0020-P128', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(138, 85, 14, 'REC-20261207-0020-P129', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(139, 85, 14, 'REC-20261207-0020-P130', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(140, 85, 14, 'REC-20261207-0020-P131', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(141, 85, 14, 'REC-20261207-0020-P132', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(142, 85, 14, 'REC-20261207-0020-P133', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(143, 85, 14, 'REC-20261207-0020-P134', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(144, 85, 14, 'REC-20261207-0020-P135', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(145, 85, 14, 'REC-20261207-0020-P136', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(146, 85, 14, 'REC-20261207-0020-P137', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(147, 85, 14, 'REC-20261207-0020-P138', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(148, 85, 14, 'REC-20261207-0020-P139', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(149, 85, 14, 'REC-20261207-0020-P140', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(150, 85, 14, 'REC-20261207-0020-P141', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(151, 85, 14, 'REC-20261207-0020-P142', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(152, 85, 14, 'REC-20261207-0020-P143', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(153, 85, 14, 'REC-20261207-0020-P144', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(154, 85, 14, 'REC-20261207-0020-P145', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(155, 85, 14, 'REC-20261207-0020-P146', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(156, 85, 14, 'REC-20261207-0020-P147', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(157, 85, 14, 'REC-20261207-0020-P148', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(158, 85, 14, 'REC-20261207-0020-P149', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(159, 85, 14, 'REC-20261207-0020-P150', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(160, 85, 14, 'REC-20261207-0020-P151', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(161, 85, 14, 'REC-20261207-0020-P152', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(162, 85, 14, 'REC-20261207-0020-P153', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(163, 85, 14, 'REC-20261207-0020-P154', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(164, 85, 14, 'REC-20261207-0020-P155', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(165, 85, 14, 'REC-20261207-0020-P156', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(166, 85, 14, 'REC-20261207-0020-P157', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(167, 85, 14, 'REC-20261207-0020-P158', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(168, 85, 14, 'REC-20261207-0020-P159', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(169, 85, 14, 'REC-20261207-0020-P160', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(170, 85, 14, 'REC-20261207-0020-P161', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(171, 85, 14, 'REC-20261207-0020-P162', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(172, 85, 14, 'REC-20261207-0020-P163', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(173, 85, 14, 'REC-20261207-0020-P164', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(174, 85, 14, 'REC-20261207-0020-P165', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(175, 85, 14, 'REC-20261207-0020-P166', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(176, 85, 14, 'REC-20261207-0020-P167', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(177, 85, 14, 'REC-20261207-0020-P168', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(178, 85, 14, 'REC-20261207-0020-P169', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(179, 85, 14, 'REC-20261207-0020-P170', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(180, 85, 14, 'REC-20261207-0020-P171', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(181, 85, 14, 'REC-20261207-0020-P172', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(182, 85, 14, 'REC-20261207-0020-P173', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(183, 85, 14, 'REC-20261207-0020-P174', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(184, 85, 14, 'REC-20261207-0020-P175', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(185, 85, 14, 'REC-20261207-0020-P176', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(186, 85, 14, 'REC-20261207-0020-P177', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(187, 85, 14, 'REC-20261207-0020-P178', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(188, 85, 14, 'REC-20261207-0020-P179', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(189, 85, 14, 'REC-20261207-0020-P180', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(190, 85, 14, 'REC-20261207-0020-P181', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(191, 85, 14, 'REC-20261207-0020-P182', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(192, 85, 14, 'REC-20261207-0020-P183', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(193, 85, 14, 'REC-20261207-0020-P184', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(194, 85, 14, 'REC-20261207-0020-P185', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(195, 85, 14, 'REC-20261207-0020-P186', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(196, 85, 14, 'REC-20261207-0020-P187', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(197, 85, 14, 'REC-20261207-0020-P188', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(198, 85, 14, 'REC-20261207-0020-P189', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(199, 85, 14, 'REC-20261207-0020-P190', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(200, 85, 14, 'REC-20261207-0020-P191', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(201, 85, 14, 'REC-20261207-0020-P192', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(202, 85, 14, 'REC-20261207-0020-P193', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(203, 85, 14, 'REC-20261207-0020-P194', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(204, 85, 14, 'REC-20261207-0020-P195', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(205, 85, 14, 'REC-20261207-0020-P196', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(206, 85, 14, 'REC-20261207-0020-P197', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(207, 85, 14, 'REC-20261207-0020-P198', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(208, 85, 14, 'REC-20261207-0020-P199', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(209, 85, 14, 'REC-20261207-0020-P200', 'Mama Bouaké', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(210, 86, 13, 'REC-20261207-0021-P01', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(211, 86, 14, 'REC-20261207-0021-P02', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(212, 86, 14, 'REC-20261207-0021-P03', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(213, 86, 14, 'REC-20261207-0021-P04', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(214, 86, 14, 'REC-20261207-0021-P05', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(215, 86, 14, 'REC-20261207-0021-P06', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(216, 86, 14, 'REC-20261207-0021-P07', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(217, 86, 14, 'REC-20261207-0021-P08', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(218, 86, 14, 'REC-20261207-0021-P09', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(219, 86, 14, 'REC-20261207-0021-P10', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(220, 86, 14, 'REC-20261207-0021-P11', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(221, 86, 14, 'REC-20261207-0021-P12', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(222, 86, 14, 'REC-20261207-0021-P13', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(223, 86, 14, 'REC-20261207-0021-P14', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(224, 86, 14, 'REC-20261207-0021-P15', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(225, 86, 14, 'REC-20261207-0021-P16', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(226, 86, 14, 'REC-20261207-0021-P17', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(227, 86, 14, 'REC-20261207-0021-P18', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(228, 86, 14, 'REC-20261207-0021-P19', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(229, 86, 14, 'REC-20261207-0021-P20', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(230, 86, 14, 'REC-20261207-0021-P21', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(231, 86, 14, 'REC-20261207-0021-P22', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(232, 86, 14, 'REC-20261207-0021-P23', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(233, 86, 14, 'REC-20261207-0021-P24', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(234, 86, 14, 'REC-20261207-0021-P25', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(235, 86, 14, 'REC-20261207-0021-P26', 'Cyril Anoma', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(236, 87, 15, 'REC-20261207-0022-P01', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(237, 87, 15, 'REC-20261207-0022-P02', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(238, 87, 15, 'REC-20261207-0022-P03', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(239, 87, 15, 'REC-20261207-0022-P04', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(240, 87, 15, 'REC-20261207-0022-P05', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(241, 87, 16, 'REC-20261207-0022-P06', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(242, 87, 16, 'REC-20261207-0022-P07', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(243, 87, 16, 'REC-20261207-0022-P08', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(244, 87, 16, 'REC-20261207-0022-P09', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(245, 87, 16, 'REC-20261207-0022-P10', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(246, 87, 16, 'REC-20261207-0022-P11', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(247, 87, 16, 'REC-20261207-0022-P12', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(248, 87, 16, 'REC-20261207-0022-P13', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(249, 87, 16, 'REC-20261207-0022-P14', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(250, 87, 16, 'REC-20261207-0022-P15', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(251, 87, 17, 'REC-20261207-0022-P16', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(252, 87, 17, 'REC-20261207-0022-P17', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(253, 87, 17, 'REC-20261207-0022-P18', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(254, 87, 17, 'REC-20261207-0022-P19', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(255, 87, 17, 'REC-20261207-0022-P20', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(256, 87, 18, 'REC-20261207-0022-P21', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(257, 87, 18, 'REC-20261207-0022-P22', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(258, 87, 18, 'REC-20261207-0022-P23', 'Amara Kanté', 'Guichet Caisse', NULL, NULL, '2026-12-07 16:28:48', '2026-12-07 16:28:48');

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
-- Structure de la table `lost_and_founds`
--

DROP TABLE IF EXISTS `lost_and_founds`;
CREATE TABLE IF NOT EXISTS `lost_and_founds` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `ticket_number` varchar(50) NOT NULL,
  `record_type` varchar(20) NOT NULL DEFAULT 'lost_item',
  `item_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `baggage_count` int(11) NOT NULL DEFAULT 1,
  `location_found` varchar(255) DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `guest_name` varchar(255) DEFAULT NULL,
  `guest_phone` varchar(50) DEFAULT NULL,
  `guest_email` varchar(191) DEFAULT NULL,
  `found_by` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'stored',
  `found_at` timestamp NULL DEFAULT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  `returned_to_name` varchar(255) DEFAULT NULL,
  `returned_to_id_card` varchar(255) DEFAULT NULL,
  `handled_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lost_and_founds_ticket_number_unique` (`ticket_number`),
  KEY `lost_and_founds_room_id_index` (`room_id`),
  KEY `lost_and_founds_customer_id_index` (`customer_id`),
  KEY `lost_and_founds_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lost_and_founds`
--

INSERT INTO `lost_and_founds` (`id`, `hotel_id`, `ticket_number`, `record_type`, `item_name`, `description`, `baggage_count`, `location_found`, `room_id`, `customer_id`, `guest_name`, `guest_phone`, `guest_email`, `found_by`, `photo_path`, `status`, `found_at`, `returned_at`, `returned_to_name`, `returned_to_id_card`, `handled_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'OT-20261212-001', 'lost_item', 'Chargeur rapide iPhone USB-C', 'Câble blanc + adaptateur Apple retrouvé sur la table de chevet', 1, 'Chambre 102', 1, NULL, 'Yeo Doulourou', '0104020607', NULL, 'Koné Mariam', NULL, 'stored', '2026-12-12 08:09:36', NULL, NULL, NULL, NULL, '2026-12-12 08:09:36', '2026-12-12 08:09:36'),
(2, 1, 'BAG-20261212-002', 'luggage', '2 Valises Samsonite + Sacoche PC', 'Valise noire grand format + valise cabine grise', 3, 'Bagagerie Réception', NULL, NULL, 'Yoro Sylvanus', '0405021326', NULL, 'Réception', NULL, 'stored', '2026-12-12 08:09:57', NULL, NULL, NULL, NULL, '2026-12-12 08:09:57', '2026-12-12 08:09:57'),
(3, 1, 'OT-20261211-003', 'lost_item', 'Montre bracelet cuir marron', 'Boîtier doré retrouvé dans la salle de bain', 1, 'Chambre 101', NULL, NULL, 'Josué Abraham', '0707070784', NULL, 'Assetou Sawadogo', NULL, 'returned', '2026-12-11 08:10:18', '2026-12-12 08:10:18', 'Josué Abraham', 'CI014257', NULL, '2026-12-11 08:10:18', '2026-12-12 08:10:18');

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
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `magnetic_cards`
--

INSERT INTO `magnetic_cards` (`id`, `card_uid`, `security_token`, `room_id`, `stay_type`, `duration_days`, `duration_hours`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'RFID_P9GPBY', 'XTUVEVeTGrSeJCb73iKdr2Vm85elmLBu', 10, 'nightly', 3, NULL, '2026-11-26 12:00:00', 0, '2026-11-23 16:32:02', '2026-12-03 16:08:01'),
(2, 'RFID_WCV75S', 'SwF3cipDk3tvTxhCiECeonr1vSTr7gP0', 10, 'nightly', 5, NULL, '2026-12-10 12:00:00', 0, '2026-11-23 16:43:42', '2026-12-10 15:31:45'),
(3, 'RFID_BW8IMQ', 'g5qHnK3Swc8SotqBvfYV86ORSuRsnF1Z', 1, 'hourly', 0, 3, '2026-12-03 14:30:59', 0, '2026-12-03 11:30:59', '2026-12-03 14:53:39'),
(4, 'RFID_TWSJAH', '7NPHXYoLdYGqJIiCL78ceHP4L0sRJlIj', 11, 'hourly', 0, 6, '2026-12-03 18:58:05', 0, '2026-12-03 12:58:05', '2026-12-04 08:06:15'),
(5, 'RFID_ENV5RI', 'y0rY8hpLbPe6zm1bmrHbwwhHI0apPzwh', 16, 'nightly', 5, NULL, '2026-12-09 12:00:00', 0, '2026-12-04 09:24:22', '2026-12-05 10:23:33'),
(6, 'RFID_XMVFBH', 'IYTEC0lMtF7jE47v6JMhfukc78uyWWOS', 2, 'nightly', 2, NULL, '2026-12-07 12:00:00', 0, '2026-12-05 21:34:37', '2026-12-09 13:46:39'),
(7, 'RFID_99KKX3', 'nSEApfTrbZVeWOwplKXcZZniYMg96rPz', 6, 'nightly', 3, NULL, '2026-12-10 12:00:00', 0, '2026-12-07 11:53:54', '2026-12-10 15:31:38'),
(8, 'RFID_AVIPPR', 'EMvrxRBzgFLJ85vD9CInoTNLC6767FQ2', 9, 'nightly', 5, NULL, '2026-12-12 12:00:00', 0, '2026-12-07 12:09:04', '2026-12-12 22:40:43'),
(9, 'RFID_44I5BN', 'ArhRfHv3C2VkIBx2UTg7VTi80PJg422o', 8, 'nightly', 3, NULL, '2026-12-20 12:00:00', 1, '2026-12-17 10:17:18', '2026-12-17 10:17:18');

-- --------------------------------------------------------

--
-- Structure de la table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `location_type` varchar(191) NOT NULL DEFAULT 'restaurant',
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `menu_items`
--

INSERT INTO `menu_items` (`id`, `hotel_id`, `name`, `description`, `price`, `location_type`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 1, 'Garba de Luxe au Thon', 'Attiéké local avec darne de thon frit, piments et oignons frais.', 3500.00, 'restaurant', 1, '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(2, 1, 'Cocktail l\'Abidjanaise', 'Mélange rafraîchissant à base de fruits exotiques et de liqueur locale.', 6000.00, 'bar_piscine', 1, '2026-10-31 09:07:47', '2026-11-13 09:17:01'),
(3, 1, 'Poulet Braisé', 'Attiéké ou du Riz', 7500.00, 'restaurant', 1, '2026-11-13 09:00:47', '2026-11-13 09:00:47'),
(4, 1, 'Vin Valpierre', NULL, 5000.00, 'restaurant', 1, '2026-11-13 09:01:19', '2026-11-13 09:01:19'),
(5, 1, 'Poisson Braisé', 'Attiéké', 5000.00, 'restaurant', 1, '2026-11-13 09:21:13', '2026-11-13 09:21:13'),
(6, 1, 'Coca Cola 33cl', NULL, 1500.00, 'restaurant', 1, '2026-11-13 09:23:17', '2026-11-13 09:23:17'),
(7, 1, 'Placali sauce Djoumblé', 'Placali accompagné de la sauce graine et djoumglé', 2500.00, 'restaurant', 1, '2026-12-08 15:42:25', '2026-12-08 15:42:25');

-- --------------------------------------------------------

--
-- Structure de la table `menu_item_ingredients`
--

DROP TABLE IF EXISTS `menu_item_ingredients`;
CREATE TABLE IF NOT EXISTS `menu_item_ingredients` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_item_id` bigint(20) UNSIGNED NOT NULL,
  `stock_item_id` bigint(20) UNSIGNED NOT NULL,
  `quantity_required` decimal(10,3) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_menu_stock_ingredient` (`menu_item_id`,`stock_item_id`),
  KEY `menu_item_ingredients_menu_item_id_index` (`menu_item_id`),
  KEY `menu_item_ingredients_stock_item_id_index` (`stock_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `menu_item_ingredients`
--

INSERT INTO `menu_item_ingredients` (`id`, `menu_item_id`, `stock_item_id`, `quantity_required`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 0.500, '2026-12-08 14:31:23', '2026-12-08 14:31:23'),
(2, 1, 9, 0.250, '2026-12-08 14:31:23', '2026-12-08 14:31:23'),
(3, 2, 8, 1.000, '2026-12-08 14:31:23', '2026-12-08 14:31:23'),
(4, 1, 10, 0.500, '2026-12-08 14:31:30', '2026-12-08 14:31:30'),
(5, 1, 12, 0.250, '2026-12-08 14:31:30', '2026-12-08 14:31:30'),
(6, 2, 11, 1.000, '2026-12-08 14:31:30', '2026-12-08 14:31:30'),
(7, 5, 10, 0.500, '2026-12-08 15:19:25', '2026-12-08 15:19:25');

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
) ENGINE=MyISAM AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(52, '2026_12_06_145156_add_archive_indexes_to_invoices_and_billings', 33),
(53, '2026_12_07_111845_add_payment_gateway_fields_to_hotel_settings_table', 34),
(54, '2026_12_08_080920_add_ticket_retention_and_event_archive', 35),
(55, '2026_12_08_135515_create_menu_item_ingredients_table', 36),
(56, '2026_12_08_165932_add_vat_fields_to_expenses_table', 37),
(57, '2026_12_08_174537_create_referrers_and_commissions_tables', 38),
(58, '2026_12_08_180735_add_referrer_id_to_reservations_table', 39),
(59, '2026_12_09_101040_upgrade_companies_and_reservations_for_corporate_billing', 40),
(60, '2026_12_10_141941_add_matricule_and_password_flag_to_users_table', 41),
(61, '2026_12_10_153732_add_password_reset_requested_to_users_table', 42),
(62, '2026_12_11_091410_create_employees_and_payrolls_tables', 43),
(63, '2026_12_11_095221_add_configurable_ivorian_payroll_settings', 44),
(64, '2026_12_11_112650_link_hr_shifts_and_attendances_to_employees', 45),
(65, '2026_12_11_140620_add_loyalty_points_and_tiers_to_customers', 46),
(66, '2026_12_11_142954_alter_vip_level_column_on_customers', 47),
(67, '2026_12_11_143422_create_pricing_rules_table', 48),
(68, '2026_12_12_074825_create_lost_and_founds_table', 49),
(69, '2026_12_12_082541_add_pre_checkin_and_id_scans_to_reservations_and_customers', 50),
(70, '2026_12_12_093127_add_iot_energy_fields_to_rooms', 51),
(71, '2026_12_12_225558_create_hotels_and_licenses_table', 52),
(72, '2026_12_12_232829_add_hotel_id_to_tenant_tables', 53),
(73, '2026_12_13_002655_add_hotel_id_to_secondary_tables', 54),
(74, '2026_12_14_085611_add_hotel_id_to_billing_and_services_tables', 55),
(75, '2026_12_14_090515_add_hotel_id_to_invoices_and_activities', 56),
(76, '2026_12_14_094608_add_hotel_id_to_lost_and_founds_table', 57),
(77, '2026_12_14_103045_add_hotel_id_to_housekeeping_tables', 58),
(78, '2026_12_14_103526_add_hotel_id_to_guest_portal_tables', 59),
(79, '2026_12_14_105806_add_hotel_id_to_event_inquiries_table', 60),
(80, '2026_12_14_112331_add_hotel_id_to_hr_and_payroll_tables', 61),
(81, '2026_12_14_113653_add_hotel_id_to_gallery_and_audit_tables', 62),
(82, '2026_12_14_115106_add_hotel_id_to_service_catalogs_table', 63),
(83, '2026_12_14_140202_create_hotel_payments_table', 64),
(84, '2026_12_15_121220_add_fne_columns_to_hotel_payments_table', 65),
(85, '2026_12_15_125301_make_hotel_id_nullable_in_hotel_settings_table', 66);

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
(1, 'App\\Models\\User', 5),
(1, 'App\\Models\\User', 6),
(1, 'App\\Models\\User', 7),
(2, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 3),
(5, 'App\\Models\\User', 4);

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `restaurant_table_id` bigint(20) UNSIGNED DEFAULT NULL,
  `room_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(191) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_restaurant_table_id_foreign` (`restaurant_table_id`),
  KEY `orders_room_id_foreign` (`room_id`),
  KEY `room_id` (`room_id`),
  KEY `orders_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`id`, `hotel_id`, `restaurant_table_id`, `room_id`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 4, 24500.00, 'paid', '2026-11-23 16:44:40', '2026-11-24 11:31:46'),
(2, 1, 2, 10, 39500.00, 'paid', '2026-11-24 09:41:53', '2026-11-24 09:45:15'),
(3, 1, 12, 1, 73000.00, 'paid', '2026-11-24 11:30:48', '2026-11-24 15:09:48'),
(4, 1, 2, 4, 96000.00, 'paid', '2026-12-01 09:54:27', '2026-12-01 09:56:10'),
(5, 1, 4, NULL, 68500.00, 'paid', '2026-12-01 11:08:37', '2026-12-03 09:09:59'),
(6, 1, NULL, 10, 45000.00, 'paid', '2026-12-03 10:17:41', '2026-12-04 09:25:22'),
(7, 1, NULL, 10, 10500.00, 'paid', '2026-12-04 15:29:22', '2026-12-04 15:31:59'),
(8, 1, 7, 10, 29500.00, 'paid', '2026-12-04 15:38:36', '2026-12-17 10:29:29'),
(9, 1, 10, 16, 16000.00, 'paid', '2026-12-04 18:57:23', '2026-12-05 01:08:02'),
(10, 1, 13, 2, 114500.00, 'paid', '2026-12-06 11:59:12', '2026-12-06 11:59:57'),
(11, 1, 12, NULL, 87500.00, 'paid', '2026-12-06 12:06:01', '2026-12-06 12:06:33'),
(12, 1, 13, NULL, 59000.00, 'paid', '2026-12-07 09:57:06', '2026-12-07 09:57:46'),
(13, 1, 13, NULL, 215500.00, 'paid', '2026-12-07 12:11:54', '2026-12-07 12:12:24'),
(14, 1, 8, NULL, 94000.00, 'paid', '2026-12-07 12:31:32', '2026-12-17 10:17:42');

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
) ENGINE=MyISAM AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(54, 12, 6, 6, 1500.00, '2026-12-07 09:57:06', '2026-12-07 09:57:06'),
(55, 13, 1, 5, 3500.00, '2026-12-07 12:11:54', '2026-12-07 12:11:54'),
(56, 13, 2, 8, 6000.00, '2026-12-07 12:11:54', '2026-12-07 12:11:54'),
(57, 13, 3, 10, 7500.00, '2026-12-07 12:11:54', '2026-12-07 12:11:54'),
(58, 13, 4, 7, 5000.00, '2026-12-07 12:11:54', '2026-12-07 12:11:54'),
(59, 13, 5, 5, 5000.00, '2026-12-07 12:11:54', '2026-12-07 12:11:54'),
(60, 13, 6, 10, 1500.00, '2026-12-07 12:11:54', '2026-12-07 12:11:54'),
(61, 14, 1, 4, 3500.00, '2026-12-07 12:31:32', '2026-12-07 12:31:32'),
(62, 14, 2, 3, 6000.00, '2026-12-07 12:31:32', '2026-12-07 12:31:32'),
(63, 14, 3, 3, 7500.00, '2026-12-07 12:31:32', '2026-12-07 12:31:32'),
(64, 14, 4, 3, 5000.00, '2026-12-07 12:31:32', '2026-12-07 12:31:32'),
(65, 14, 5, 4, 5000.00, '2026-12-07 12:31:32', '2026-12-07 12:31:32'),
(66, 14, 6, 3, 1500.00, '2026-12-07 12:31:32', '2026-12-07 12:31:32');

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
-- Structure de la table `payrolls`
--

DROP TABLE IF EXISTS `payrolls`;
CREATE TABLE IF NOT EXISTS `payrolls` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `period` varchar(7) NOT NULL,
  `fiscal_parts` decimal(3,1) NOT NULL DEFAULT 1.0,
  `base_salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `bonuses` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cnps_deduction` decimal(12,2) NOT NULL DEFAULT 0.00,
  `its_deduction` decimal(12,2) NOT NULL DEFAULT 0.00,
  `other_deductions` decimal(12,2) NOT NULL DEFAULT 0.00,
  `advances_deducted` decimal(12,2) NOT NULL DEFAULT 0.00,
  `fdfp_employer` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cnps_employer` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'paid',
  `payment_method` varchar(50) DEFAULT NULL,
  `expense_voucher` varchar(60) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `paid_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payrolls_employee_id_period_unique` (`employee_id`,`period`),
  KEY `payrolls_employee_id_index` (`employee_id`),
  KEY `payrolls_period_index` (`period`),
  KEY `payrolls_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `payrolls`
--

INSERT INTO `payrolls` (`id`, `hotel_id`, `employee_id`, `period`, `fiscal_parts`, `base_salary`, `bonuses`, `cnps_deduction`, `its_deduction`, `other_deductions`, `advances_deducted`, `fdfp_employer`, `cnps_employer`, `net_salary`, `status`, `payment_method`, `expense_voucher`, `paid_at`, `paid_by`, `created_at`, `updated_at`) VALUES
(1, 1, 3, '2026-12', 1.0, 150000.00, 0.00, 2500.00, 0.00, 3500.00, 25000.00, 0.00, 0.00, 119000.00, 'paid', 'Virement', 'DEP-20261211-001', '2026-12-11 09:46:57', 5, '2026-12-11 09:46:57', '2026-12-11 09:46:57'),
(2, 1, 5, '2026-12', 1.0, 150000.00, 0.00, 9450.00, 0.00, 0.00, 0.00, 0.00, 0.00, 140550.00, 'paid', 'Espèces', 'DEP-20261211-002', '2026-12-11 10:13:52', 5, '2026-12-11 10:13:52', '2026-12-11 10:13:52'),
(3, 1, 1, '2026-12', 1.0, 150000.00, 0.00, 9450.00, 0.00, 0.00, 0.00, 0.00, 0.00, 140550.00, 'paid', 'Espèces', 'DEP-20261211-003', '2026-12-11 10:15:02', 5, '2026-12-11 10:15:02', '2026-12-11 10:15:02'),
(4, 1, 13, '2026-12', 1.0, 90000.00, 0.00, 5670.00, 2400.00, 0.00, 0.00, 1080.00, 12355.00, 81930.00, 'paid', 'Espèces', 'DEP-20261211-004', '2026-12-11 10:30:46', 5, '2026-12-11 10:30:46', '2026-12-11 10:30:46'),
(5, 1, 4, '2026-12', 1.0, 150000.00, 0.00, 9450.00, 12000.00, 0.00, 0.00, 1800.00, 16975.00, 128550.00, 'paid', 'Espèces', 'DEP-20261211-005', '2026-12-11 12:12:40', 5, '2026-12-11 12:12:40', '2026-12-11 12:12:40');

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
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(23, 'gerer_rh', 'web', '2026-11-17 12:58:19', '2026-11-17 12:58:19'),
(28, 'scanner_billets', 'web', '2026-12-10 11:32:33', '2026-12-10 11:32:33');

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
-- Structure de la table `pricing_rules`
--

DROP TABLE IF EXISTS `pricing_rules`;
CREATE TABLE IF NOT EXISTS `pricing_rules` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `rule_type` varchar(30) NOT NULL DEFAULT 'season',
  `room_type` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `days_of_week` varchar(50) DEFAULT NULL,
  `adjustment_type` varchar(20) NOT NULL DEFAULT 'percent',
  `adjustment_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `priority` int(11) NOT NULL DEFAULT 10,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pricing_rules_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `pricing_rules`
--

INSERT INTO `pricing_rules` (`id`, `hotel_id`, `name`, `rule_type`, `room_type`, `start_date`, `end_date`, `days_of_week`, `adjustment_type`, `adjustment_value`, `priority`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Majoration Fêtes de fin d\'année', 'season', NULL, '2026-12-18', '2026-12-31', '5,6,0', 'percent', 5.00, 10, 1, '2026-12-11 16:10:34', '2026-12-11 16:10:55');

-- --------------------------------------------------------

--
-- Structure de la table `referral_commissions`
--

DROP TABLE IF EXISTS `referral_commissions`;
CREATE TABLE IF NOT EXISTS `referral_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `referrer_id` bigint(20) UNSIGNED NOT NULL,
  `source_type` varchar(50) NOT NULL DEFAULT 'reservation',
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference_label` varchar(255) NOT NULL,
  `base_amount` decimal(12,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL,
  `commission_amount` decimal(12,2) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `expense_voucher` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `paid_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_commissions_referrer_id_index` (`referrer_id`),
  KEY `referral_commissions_source_id_index` (`source_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `referral_commissions`
--

INSERT INTO `referral_commissions` (`id`, `referrer_id`, `source_type`, `source_id`, `reference_label`, `base_amount`, `commission_rate`, `commission_amount`, `status`, `payment_method`, `expense_voucher`, `paid_at`, `paid_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'reservation', 4, 'RES-00004 • Ch. Chambre 111 (Coulibaly Sie Yacouba)', 25000.00, 15.00, 3750.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-08 21:38:51', '2026-12-08 21:38:51'),
(2, 2, 'reservation', 13, 'RES-00013 • Ch. Chambre 116 (Raoul Yassoungo)', 290000.00, 10.00, 29000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-08 21:40:32', '2026-12-08 21:40:32'),
(3, 3, 'reservation', 15, 'RES-00015 • Ch. Chambre 102 (Jules Yéboua)', 150000.00, 10.00, 15000.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-08 21:42:54', '2026-12-08 21:42:54'),
(4, 1, 'reservation', 18, 'RES-00018 • Ch. Chambre 101 (Josué Abraham)', 90000.00, 15.00, 13500.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-08 21:49:50', '2026-12-08 21:49:50'),
(5, 1, 'reservation', 20, 'RES-00020 • Ch. Chambre 103 (Kouassi Jean-Marc)', 90000.00, 15.00, 13500.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-09 07:33:03', '2026-12-09 07:33:03'),
(6, 1, 'reservation', 23, 'RES-00023 • Ch. Chambre 105 (Georges Weah)', 231750.00, 15.00, 34763.00, 'pending', NULL, NULL, NULL, NULL, '2026-12-11 16:29:31', '2026-12-11 16:29:31');

-- --------------------------------------------------------

--
-- Structure de la table `referrers`
--

DROP TABLE IF EXISTS `referrers`;
CREATE TABLE IF NOT EXISTS `referrers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'agence',
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `default_commission_rate` decimal(5,2) NOT NULL DEFAULT 10.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referrers_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Déchargement des données de la table `referrers`
--

INSERT INTO `referrers` (`id`, `hotel_id`, `name`, `type`, `phone`, `email`, `default_commission_rate`, `is_active`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'booking.com', 'ota', '0584365858', 'coulsie@gmail.com', 15.00, 1, 'facturation mensuelle', '2026-12-08 21:37:01', '2026-12-08 21:37:01'),
(2, 1, 'Ivoire voyage', 'agence', '0707967509', 'ivoire@gmail.com', 10.00, 1, 'facturation mensuelle', '2026-12-08 21:40:08', '2026-12-08 21:40:08'),
(3, 1, 'Yves Koné', 'guide', '0125436897', 'yveskone@gmail.com', 10.00, 1, 'facturation mensuelle', '2026-12-08 21:42:21', '2026-12-08 21:42:21');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `referrer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `nights` int(11) NOT NULL DEFAULT 1,
  `total_amount` decimal(10,2) NOT NULL,
  `deposit_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('confirmed','checked_in','checked_out','completed','cancelled') NOT NULL DEFAULT 'confirmed',
  `pre_checkin_token` varchar(64) DEFAULT NULL,
  `pre_checked_in_at` timestamp NULL DEFAULT NULL,
  `estimated_arrival_time` varchar(10) DEFAULT NULL,
  `corporate_settled_at` timestamp NULL DEFAULT NULL,
  `corporate_billing_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reminder_sent_at` timestamp NULL DEFAULT NULL,
  `provenance` varchar(255) DEFAULT NULL,
  `destination` varchar(255) DEFAULT NULL,
  `special_requests` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_pre_checkin_token_unique` (`pre_checkin_token`),
  KEY `reservations_customer_id_foreign` (`customer_id`),
  KEY `reservations_room_id_foreign` (`room_id`),
  KEY `reservations_referrer_id_index` (`referrer_id`),
  KEY `reservations_company_id_index` (`company_id`),
  KEY `reservations_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `hotel_id`, `customer_id`, `room_id`, `company_id`, `referrer_id`, `check_in_date`, `check_out_date`, `nights`, `total_amount`, `deposit_paid`, `status`, `pre_checkin_token`, `pre_checked_in_at`, `estimated_arrival_time`, `corporate_settled_at`, `corporate_billing_id`, `reminder_sent_at`, `provenance`, `destination`, `special_requests`, `created_at`, `updated_at`) VALUES
(1, 1, 23, 1, NULL, NULL, '2026-11-24', '2026-11-26', 2, 90000.00, 11000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Abidjan', NULL, '2026-11-23 16:15:30', '2026-11-27 08:09:31'),
(2, 1, 26, 2, NULL, NULL, '2026-11-26', '2026-11-30', 4, 300000.00, 120000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Abidjan', NULL, '2026-11-24 13:12:45', '2026-11-30 15:23:07'),
(3, 1, 23, 1, NULL, NULL, '2026-11-28', '2026-11-29', 1, 45000.00, 0.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Abidjan', 'Abidjan', '15h30', '2026-11-27 13:37:34', '2026-11-30 15:23:48'),
(4, 1, 27, 11, NULL, NULL, '2026-11-28', '2026-11-29', 1, 25000.00, 0.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Abidjan', 'Abidjan', '17h30', '2026-11-27 13:52:17', '2026-11-30 15:23:44'),
(7, 1, 21, 1, NULL, NULL, '2026-12-01', '2026-12-03', 2, 90000.00, 72000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Aboisso', 'Abidjan', NULL, '2026-12-01 08:48:57', '2026-12-03 10:15:51'),
(6, 1, 29, 3, NULL, NULL, '2026-12-01', '2026-12-03', 2, 90000.00, 0.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Amsterdam', 'Abidjan', '22H30', '2026-11-30 09:48:02', '2026-12-03 09:06:30'),
(8, 1, 30, 13, NULL, NULL, '2026-12-02', '2026-12-03', 1, 50000.00, 50000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Divo', 'Abidjan', 'Acompte Mobile Money (Wave) : 50 000 F CFA • Réf Tx : 50000 | Note client : 13h45', '2026-12-01 09:32:30', '2026-12-03 09:14:20'),
(9, 1, 31, 4, NULL, NULL, '2026-12-01', '2026-12-03', 2, 150000.00, 75000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Duékou', 'Abidjan', 'Acompte Mobile Money (Wave) : 75 000 F CFA • Réf Tx : 75000 | Note client : 13h00', '2026-12-01 09:35:18', '2026-12-03 09:02:26'),
(10, 1, 7, 10, NULL, NULL, '2026-12-03', '2026-12-10', 7, 525000.00, 80000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Accra', 'Abidjan', 'Délogement Ch.Chambre 104 -> Ch.Chambre 106 (Panne de climatisation) | Délogement Ch.Chambre 106 -> Ch.Chambre 110 (eau)', '2026-12-01 15:34:22', '2026-12-10 15:31:45'),
(11, 1, 32, 1, NULL, NULL, '2026-12-03', '2026-12-04', 0, 27000.00, 18000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Passage Day-Use (3h)', '2026-12-03 11:58:37', '2026-12-03 15:11:08'),
(12, 1, 33, 11, NULL, NULL, '2026-12-03', '2026-12-04', 0, 30000.00, 25000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Passage Day-Use (6h)', '2026-12-03 12:58:05', '2026-12-04 08:23:18'),
(13, 1, 34, 16, NULL, NULL, '2026-12-04', '2026-12-09', 5, 290000.00, 215000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Check-in direct comptoir', '2026-12-04 09:24:22', '2026-12-05 10:23:33'),
(14, 1, 35, 15, NULL, NULL, '2026-12-06', '2026-12-09', 3, 300000.00, 0.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Songon', 'Abidjan', 'Règlement prévu à l\'arrivée (Site Web) | Note client : 14h30', '2026-12-04 18:54:35', '2026-12-09 13:49:10'),
(15, 1, 36, 2, NULL, NULL, '2026-12-05', '2026-12-07', 2, 150000.00, 55000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Check-in direct comptoir', '2026-12-05 21:34:37', '2026-12-09 13:46:39'),
(16, 1, 37, 6, NULL, NULL, '2026-12-07', '2026-12-10', 3, 225000.00, 150000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Check-in direct comptoir', '2026-12-07 11:53:54', '2026-12-10 15:31:38'),
(17, 1, 38, 9, NULL, NULL, '2026-12-07', '2026-12-12', 5, 225000.00, 110000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Check-in direct comptoir', '2026-12-07 12:09:04', '2026-12-12 22:40:43'),
(18, 1, 39, 1, NULL, NULL, '2026-12-09', '2026-12-11', 2, 90000.00, 30000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Libreville', 'Abidjan', NULL, '2026-12-08 21:46:00', '2026-12-09 13:49:39'),
(19, 1, 40, 2, NULL, NULL, '2026-12-09', '2026-12-12', 3, 225000.00, 75000.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'amsterdaA', 'Abidjan', 'Acompte Mobile Money (Wave) : 75 000 F CFA • Réf Tx : REDSE | Note client : 17h30', '2026-12-08 22:48:38', '2026-12-12 22:41:57'),
(20, 1, 41, 3, NULL, 1, '2026-12-09', '2026-12-11', 2, 90000.00, 0.00, 'completed', NULL, NULL, NULL, NULL, NULL, NULL, 'Tingrela', 'Abidjan', NULL, '2026-12-09 07:33:03', '2026-12-12 22:42:00'),
(21, 1, 42, 4, 1, NULL, '2026-12-09', '2026-12-11', 2, 135000.00, 135000.00, 'completed', NULL, NULL, NULL, '2026-12-09 11:33:11', 89, NULL, 'Londre', 'Abidjan', NULL, '2026-12-09 11:30:29', '2026-12-12 22:40:35'),
(22, 1, 43, 15, NULL, NULL, '2026-12-17', '2026-12-21', 4, 415000.00, 100000.00, 'checked_in', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Abidjan', NULL, '2026-12-11 16:22:12', '2026-12-17 10:27:12'),
(23, 1, 44, 5, NULL, 1, '2026-12-17', '2026-12-22', 5, 231750.00, 150000.00, 'checked_in', '1r1OuXVfuhuCSCF2R6wESZen13viM1ItvF3rGCNc', '2026-12-12 10:54:50', NULL, NULL, NULL, NULL, NULL, 'Abidjan', NULL, '2026-12-11 16:29:31', '2026-12-17 10:27:15'),
(24, 1, 45, 5, NULL, NULL, '2026-12-13', '2026-12-14', 1, 45000.00, 0.00, 'completed', '6ilkmwds5UC9YoXBtfB07xHP3ywFascDhCZpTuKs', '2026-12-12 12:04:35', '14:00', NULL, NULL, NULL, 'Divo', 'Abidjan', NULL, '2026-12-12 09:54:25', '2026-12-15 10:29:45'),
(25, 1, 46, 9, NULL, NULL, '2026-12-13', '2026-12-14', 1, 45000.00, 0.00, 'completed', 'uk9CsAp0Wh5yisKjOWFzHEGBZsCWFy97oDDcqGOF', '2026-12-12 13:08:48', '14:00', NULL, NULL, NULL, 'Sassandra', 'Abidjan', '16h30\nRèglement prévu à l\'arrivée (Site Web)', '2026-12-12 13:07:46', '2026-12-15 10:31:03'),
(26, 1, 47, 8, NULL, NULL, '2026-12-17', '2026-12-20', 3, 225000.00, 75000.00, 'checked_in', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Check-in direct comptoir', '2026-12-17 10:17:18', '2026-12-17 10:17:18');

-- --------------------------------------------------------

--
-- Structure de la table `restaurant_tables`
--

DROP TABLE IF EXISTS `restaurant_tables`;
CREATE TABLE IF NOT EXISTS `restaurant_tables` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `number` varchar(20) NOT NULL,
  `location_type` varchar(191) NOT NULL DEFAULT 'restaurant',
  `status` varchar(191) NOT NULL DEFAULT 'free',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `restaurant_tables_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `restaurant_tables`
--

INSERT INTO `restaurant_tables` (`id`, `hotel_id`, `number`, `location_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Table 5', 'restaurant', 'free', '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(2, 1, 'Transat B2', 'bar_piscine', 'occupied', '2026-10-31 09:07:47', '2026-10-31 09:07:47'),
(3, 1, 'Table 6', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(4, 1, 'Table 7', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(5, 1, 'Table 8', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(6, 1, 'Table 9', 'terrasse', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(7, 1, 'Table 10', 'terrasse', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(8, 1, 'Table VIP', 'restaurant', 'free', '2026-11-16 09:18:35', '2026-11-16 09:18:35'),
(9, 1, 'Table 1', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(10, 1, 'Table 2', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(11, 1, 'Table 3', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(12, 1, 'Table 4', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(13, 1, 'Salon VIP', 'restaurant', 'free', '2026-11-16 09:19:58', '2026-11-16 09:19:58'),
(14, 1, 'Transat B1', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18'),
(15, 1, 'Transat B3', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18'),
(16, 1, 'Transat B4', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18'),
(17, 1, 'Transat B5', 'bar_piscine', 'free', '2026-11-16 09:21:18', '2026-11-16 09:21:18');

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
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37'),
(2, 'receptionniste', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37'),
(3, 'restauration', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37'),
(4, 'gouvernante', 'web', '2026-11-17 09:00:24', '2026-11-17 09:00:24'),
(5, 'controleur', 'web', '2026-12-10 11:25:18', '2026-12-10 11:25:18');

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
(27, 1),
(28, 5);

-- --------------------------------------------------------

--
-- Structure de la table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `number` varchar(50) NOT NULL,
  `type` varchar(191) NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'available',
  `ac_power_state` varchar(20) NOT NULL DEFAULT 'eco',
  `target_temperature` tinyint(3) UNSIGNED NOT NULL DEFAULT 24,
  `iot_device_ip` varchar(100) DEFAULT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `hourly_rate` decimal(10,2) NOT NULL DEFAULT 5000.00,
  `allow_hourly` tinyint(1) NOT NULL DEFAULT 1,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rooms_number_unique` (`number`),
  KEY `rooms_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `rooms`
--

INSERT INTO `rooms` (`id`, `hotel_id`, `number`, `type`, `status`, `ac_power_state`, `target_temperature`, `iot_device_ip`, `price_per_night`, `hourly_rate`, `allow_hourly`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Chambre 101', 'Standard', 'available', 'off', 28, NULL, 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-12-12 22:42:56'),
(2, 1, 'Chambre 102', 'Luxe', 'available', 'off', 28, NULL, 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-12 22:42:59'),
(3, 1, 'Chambre 103', 'Standard', 'available', 'off', 28, NULL, 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-12-12 22:43:01'),
(4, 1, 'Chambre 104', 'Luxe', 'available', 'off', 28, NULL, 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-12 22:43:03'),
(5, 1, 'Chambre 105', 'Standard', 'occupied', 'eco', 26, NULL, 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-12-17 10:27:15'),
(6, 1, 'Chambre 106', 'Luxe', 'available', 'off', 28, NULL, 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-12 22:43:08'),
(7, 1, 'Chambre 107', 'Standard', 'available', 'eco', 26, NULL, 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-12-12 11:14:22'),
(8, 1, 'Chambre 108', 'Luxe', 'occupied', 'off', 28, NULL, 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-17 10:17:18'),
(9, 1, 'Chambre 109', 'Standard', 'cleaning', 'eco', 26, NULL, 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-10-31 09:07:47', '2026-12-15 10:31:03'),
(10, 1, 'Chambre 110', 'Luxe', 'available', 'off', 28, NULL, 75000.00, 15000.00, 1, 'rooms/luxe.jpg', '2026-10-31 09:07:47', '2026-12-12 22:43:20'),
(11, 1, 'Chambre 111', 'Suite Junior', 'available', 'off', 28, NULL, 25000.00, 5000.00, 1, 'rooms/suite-junior.jpg', '2026-11-13 08:56:51', '2026-12-12 11:04:50'),
(12, 1, 'Chambre 112', 'Standard', 'available', 'off', 28, NULL, 45000.00, 9000.00, 1, 'rooms/standard.jpg', '2026-11-13 08:57:16', '2026-12-12 11:04:50'),
(13, 1, 'Chambre 113', 'Standard', 'available', 'off', 28, NULL, 50000.00, 10000.00, 1, 'rooms/standard.jpg', '2026-11-13 09:16:41', '2026-12-12 11:04:50'),
(14, 1, 'Chambre 114', 'Double', 'available', 'off', 28, NULL, 55000.00, 11000.00, 1, 'rooms/double.jpg', '2026-11-13 09:19:18', '2026-12-12 11:04:50'),
(15, 1, 'Chambre 115', 'Suite VIP', 'occupied', 'off', 28, NULL, 100000.00, 20000.00, 1, 'rooms/suite-vip.jpg', '2026-11-13 09:19:53', '2026-12-17 10:27:12'),
(16, 1, 'Chambre 116', 'Standard', 'available', 'off', 28, NULL, 58000.00, 5000.00, 1, 'rooms/kIkYadgY5yonGJWdDKKKvPGD2Wfk5kCCQAYF3kXn.jpg', '2026-12-03 12:34:24', '2026-12-12 22:43:33');

-- --------------------------------------------------------

--
-- Structure de la table `room_access_logs`
--

DROP TABLE IF EXISTS `room_access_logs`;
CREATE TABLE IF NOT EXISTS `room_access_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `magnetic_card_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(191) NOT NULL,
  `scanned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `room_access_logs_room_id_foreign` (`room_id`),
  KEY `room_access_logs_magnetic_card_id_foreign` (`magnetic_card_id`),
  KEY `room_access_logs_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `room_requests`
--

DROP TABLE IF EXISTS `room_requests`;
CREATE TABLE IF NOT EXISTS `room_requests` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_requests_room_id_foreign` (`room_id`),
  KEY `room_requests_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `room_requests`
--

INSERT INTO `room_requests` (`id`, `hotel_id`, `room_id`, `type`, `details`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 'serviettes', NULL, 'completed', '2026-12-03 10:31:23', '2026-12-03 10:57:40'),
(2, 1, 4, 'reveil', NULL, 'completed', '2026-12-03 10:58:39', '2026-12-03 10:59:32'),
(3, 1, 4, 'reveil', 'Reveillez moi à 10h et un taxi pour le plateau à 10h45', 'completed', '2026-12-03 11:00:14', '2026-12-03 15:11:55'),
(4, 1, 4, 'serviettes', NULL, 'completed', '2026-12-03 11:10:11', '2026-12-03 11:11:00'),
(5, 1, 4, 'Prolongation (+1 nuit)', 'Supplément estimé : 75 000 F CFA — Demandé depuis le portail chambre', 'completed', '2026-12-03 14:26:44', '2026-12-03 14:27:31'),
(6, 1, 4, 'Prolongation (+1 nuit)', 'Supplément estimé : 75 000 F CFA — Demandé depuis le portail chambre', 'completed', '2026-12-03 14:32:31', '2026-12-03 14:32:43'),
(7, 1, 11, 'serviettes', NULL, 'completed', '2026-12-03 14:33:30', '2026-12-03 14:33:40'),
(8, 1, 11, 'Prolongation (+1h)', 'Supplément estimé : 5 000 F CFA — Demandé depuis le portail chambre', 'completed', '2026-12-03 14:39:12', '2026-12-03 14:39:21'),
(9, 1, 10, 'serviettes', NULL, 'completed', '2026-12-04 15:22:05', '2026-12-04 18:46:34'),
(10, 1, 10, 'maintenance', NULL, 'completed', '2026-12-04 18:48:19', '2026-12-04 18:49:03');

-- --------------------------------------------------------

--
-- Structure de la table `saas_fiscal_configs`
--

DROP TABLE IF EXISTS `saas_fiscal_configs`;
CREATE TABLE IF NOT EXISTS `saas_fiscal_configs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `fiscal_year` smallint(5) UNSIGNED NOT NULL,
  `tax_regime` varchar(20) NOT NULL DEFAULT 'RSI',
  `regime_label` varchar(100) NOT NULL DEFAULT 'Reel Simplifie d Imposition (RSI)',
  `vat_applicable` tinyint(1) NOT NULL DEFAULT 1,
  `vat_rate` decimal(5,2) NOT NULL DEFAULT 18.00,
  `ca_tax_label` varchar(100) NOT NULL DEFAULT 'IMF / Impot sur CA (DGI)',
  `ca_tax_rate` decimal(5,2) NOT NULL DEFAULT 0.50,
  `monthly_payroll` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `cnps_rate` decimal(5,2) NOT NULL DEFAULT 15.45,
  `fdfp_rate` decimal(5,2) NOT NULL DEFAULT 1.60,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fiscal_year` (`fiscal_year`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `saas_fiscal_configs`
--

INSERT INTO `saas_fiscal_configs` (`id`, `fiscal_year`, `tax_regime`, `regime_label`, `vat_applicable`, `vat_rate`, `ca_tax_label`, `ca_tax_rate`, `monthly_payroll`, `cnps_rate`, `fdfp_rate`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2026, 'RSI', 'Réel Simplifié d\'Imposition (RSI)', 1, 18.00, 'IMF DGI (0,5 % CA TTC)', 0.50, 0, 15.45, 1.60, NULL, '2026-12-17 15:57:00', '2026-12-17 16:14:54'),
(2, 2027, 'RSI', 'R?el Simplifi? d\'Imposition (RSI)', 1, 18.00, 'IMF DGI (0,5 % CA TTC)', 0.50, 0, 15.45, 1.60, NULL, '2026-12-17 15:57:00', '2026-12-17 15:57:00');

-- --------------------------------------------------------

--
-- Structure de la table `service_catalogs`
--

DROP TABLE IF EXISTS `service_catalogs`;
CREATE TABLE IF NOT EXISTS `service_catalogs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `category` enum('pressing','car_wash') NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_catalogs_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `service_catalogs`
--

INSERT INTO `service_catalogs` (`id`, `hotel_id`, `category`, `name`, `price`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'pressing', 'Pantalon', 1000.00, 1, '2026-11-12 12:37:25', '2026-11-12 12:37:25'),
(2, 1, 'pressing', 'Chemise', 1000.00, 1, '2026-11-12 12:37:41', '2026-11-12 12:37:41'),
(3, 1, 'pressing', 'Ensemble costume', 2000.00, 1, '2026-11-12 12:38:09', '2026-11-12 12:38:09'),
(4, 1, 'pressing', 'Boubou long', 2000.00, 1, '2026-11-12 12:38:27', '2026-11-12 12:38:27'),
(5, 1, 'pressing', 'jean', 1500.00, 1, '2026-11-12 12:38:39', '2026-11-12 12:38:39'),
(6, 1, 'pressing', 'Serviette', 1000.00, 1, '2026-11-12 12:39:05', '2026-11-12 12:39:05'),
(7, 1, 'pressing', 'Chaussure', 1000.00, 1, '2026-11-12 12:39:21', '2026-11-12 12:39:21'),
(8, 1, 'pressing', 'kepi', 500.00, 1, '2026-11-12 12:39:33', '2026-11-12 12:39:33'),
(9, 1, 'car_wash', 'SUV', 2500.00, 1, '2026-11-12 12:39:57', '2026-11-12 12:39:57'),
(10, 1, 'car_wash', 'Camion', 5000.00, 1, '2026-11-12 12:40:13', '2026-11-12 12:40:13'),
(11, 1, 'car_wash', 'voiture ordinaire', 2000.00, 1, '2026-11-12 12:40:37', '2026-11-12 12:40:37'),
(12, 1, 'pressing', 'Tapis petit', 2000.00, 1, '2026-11-12 12:44:55', '2026-11-12 12:44:55'),
(13, 1, 'pressing', 'Tapis Grand', 5000.00, 1, '2026-11-12 12:45:35', '2026-11-12 12:45:35');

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
('1m4rU7V7lQEfVywuoHYBD5J1k7B8Uk3P5thObUTv', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJtQUJpcHdqZUhzelU4YW0wSmV0bDZvdk9CSDZTZnNSWklKcHFDY1h0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zb3VzY3JpcmUiLCJyb3V0ZSI6InB1YmxpYy5zdWJzY3JpYmUuZm9ybSJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo4LCJwYXNzd29yZF9oYXNoX3dlYiI6IjQzNjdkYmE0N2ZmZjg2YWMwNzgyNThjNDRjZmQ2YTkzMDhkZTQyYWNmZGU4Y2QyMDA0NGNjNjQ3YjllMDk5YTcifQ==', 1798635250),
('JunDbqwQaWwhhyJvEvOxCffqe4KhmnDAp1MJHQ1p', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJGVDR6M2NMODB6cUt6cFFpbk5kRGFqQ1N4ZXNOWHN2NlQzSWRkaDdiIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631803),
('C8SjmSSUbtRT3gifjJuM4gpYa3x9qQU4ZBJNTCkt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJBMHdzbHh3czEzZ0JuZ3NJZThyN215eDlZalY1c2JwaTNySzZOUjNoIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631803),
('bQxV4x9Grc5FUMENU9g7DCyVPWiAdPAdtUh18Zqw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJsYlBpRm1aakZod0ZreXZkTlJKSGNjZzFsWWliY3R1UldXR0ZYeU9MIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631803),
('VxCN252Hr5mW8ze28yd5Icb49DzNZmEl5MxBdM61', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ2c2xpNno1V0ZOamlVaHJOVkl0S3dqMHRuTlkzTU9FU2dlZWJoYldEIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631802),
('KWnGblbGoSw6wkpvuyW6y254Cgdzk962oHDlDKTE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ5ODJQdGh1RTdnekY5WHM4b05xZHpoQXZpS0h3S2xNYWNDNE5rTzdTIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631801),
('mTtG08bsFpUyJK5IgbpmS8LVXf9nST92hp2AaKZt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJLZk0zNmdhVFBVQ1dLUTlqaDZFN0VSSzhhV3pmRkg2dXVPYTdNZXBuIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631802),
('jVEYz66djtUTVzYVhEbhhdI0LRpUWfevJJ8tARsd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJhcHJHcWxmODhBaFpscUZqRzFkdGtqaTFNRE43TURjSjBHcEhQaXprIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631801),
('VaKP6sx2le1x2pxHaCyx3mDfPs9A5SgvH2qY6j28', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJOcW80VEpyUFVZNGx5ZnR4NGdLNWRtcjZENlgwYnNNemNTUWg1N0IxIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631801),
('JEnazDkpQ7tgul2tqiqsL1LlKSZNMcEMu6kTsH8p', 8, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJlTlBuVzdwT3ZmNFNQMWp5djFwRXB6cUxuWHlxOGROUldtSk1nNnB2IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3N1cGVyYWRtaW5cL2hvdGVscyIsInJvdXRlIjoic3VwZXJhZG1pbi5ob3RlbHMuaW5kZXgifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjgsInBhc3N3b3JkX2hhc2hfd2ViIjoiNDM2N2RiYTQ3ZmZmODZhYzA3ODI1OGM0NGNmZDZhOTMwOGRlNDJhY2ZkZThjZDIwMDQ0Y2M2NDdiOWUwOTlhNyJ9', 1798625352),
('OzSQnnDPATwnRRecJ3pPPmYniUL6cr2odDfjelcx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiI2a1pSUGEwR0RUdE5SbDRyS3lnMEZoRkRNWDZVc0ZhTUQ5T3JxZUpPIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631769),
('aXHlNPL0XDHRPuNzhCSLsBj5GMfCuJC7XYS90pdg', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJydnBUVWIzOXI4NTY4NHRzU3FSNkxZQ3NkdXo0dHRXS0xSMFVOeFVaIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631770),
('knKgun7yAbuQcx3JlLQ83GceaHPnyuDrgLpcyM6x', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJWazFGREJ5YXp6bE5NVHRLNkUybnBpcUVnNzJpVTZ4ZUlrQnhIMWc5IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631770),
('BInaHsWzwc6ciUd71XPWqItMSl7NGivRce2IoBIZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJCV2NGUFVCc3oxa0RuSjFwU3pNaUk1dE9ER3h1OXNpQWpoMXZsQ0ttIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631770),
('jG38Yfj4HAIlrvFhlpQxoygOQlEirYUMnQMREGNR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ6SDRJbnhCMXlLeEs5eWd3dVdtUTdNeldYbkg2U1JLQWxVR0lyMVM2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631773),
('kamg46zpANRBDArAtQX8T9Aa8qwSS1ieVKrvCI27', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ4RUxGdU5WYk9wbXd2eHdoclN5YW11NDZ1dXdtOU5kcEJLYkF6ekQwIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631773),
('J3uLzGUj2tfjmlpswopiRuDiKyzGsRCGhgxJIr4H', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJXclBiVTVhTWtPRW84NkhvWUNsalVGUFhycEtvQVpERXJmYU1LTUROIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631773),
('52jQ8BSenjSWch2vYBUAsV4C2kkdmf5RQJH2z5mZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiI0T3YxaDNjMW9iMnE1N1hyZjJGQXQ3U1YyTHJzSzhmVDdDc2VSS3c1IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631774),
('spYdXkvssDdhOeTvftFRb8Z8eP8h3uF37F82gLbh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJLRnJGNEtHa2dkZXBoVFVUMnVNaUxzcElJWFRWcFpYRjVaR05URmQ1IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631775),
('deWMgCDwBjFgfPVW3GIAoIiNdUAoto9BofpCw7sN', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJieDh1WHpHUzJCU01pVUIzZ0h1SHZmbnR4NFBsQThMRU4zT2dScExzIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631775),
('REsxOwWxo7g2YaWxpQZztK9BEcttavfdfaM84MVz', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJmaElrZXZ1R1pmSm4wU0RMVnBtb3ZaQnltWkk1VmE0Ym1jNDFEZVlzIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631776),
('uenAERs0R1ngdd7DwhvkAJ90ddCF6kT4Zr93enkf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJtV1Ewd1dQSXYyMFBmWWNMTWl4WTVYZU5hS213SWozWXF6SGIwM0xiIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631776),
('aOsDv3s8aa3I9PkTzbIgRq2ZDcnn8c8milqOivBf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIxVlNJbEpMSlhKM2ZseTJNd1VGczVieFBvZEd5NFNyVFNFaUswMVRiIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631780),
('IuZP6hkWPc0f8u4FH4q6nXB1yc8ReE2EHtLnlvcR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJrUzNWMzk4QlFBUEpRcXo2NXdoSzhGeUxvM0lyZFdPREtiYmVmaFVyIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631780),
('MMAgcPvHKPtXZiFBsIBgdHQIDKl1tGx2ZJQuQkNk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJVWlZ4U2pXWm10MmtVeEx0S2NCTUJpeG9keWx2VnJKRm54SmpHaU9EIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631780),
('mlOwLaGJMA5l7mGN3b35aCO4duMDhxyyURCHXp1K', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJGV2RRd0UwT3ExdXRJSW1KeGFkeVM5cUxrTmE0M3RXSmdEckFxa3dhIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631780),
('rs8ubLhaz8RuvWYYa1RPnieZfJKjD8iKYwfwaDjA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJlMjNQdmZKN2wyakpSWWNkazFFNDUxSHZ1YjNIR1lWOUQ0aGVVTUhiIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631781),
('BLl7SlvFGKNxbH72xAvtq7EQiYDA8MalJpOl3VX1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJlZ1VjRWVqM1l1a1JsYnVhbkZaSmlGOElLUHJIQ3RmRGhGUU5NUmpBIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631781),
('cmrhGIM5EbmSYTigYIuypPJJnFQ7zoVVXapTVr9Z', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ6RzMxTm8xdkVrbEo4bnpmZUYwTmtaRWtVRUVucFpkTWZjbEk4WTNSIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631781),
('bLjSc1HuwE3NjxvIX2sChYTYIkcjoJaMDZ4LhV71', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJYZDRvWmh3S1A0QmtuZGt1eEd1d2FzQ2E5Yk8yWm9VM2lnY0ptU1VIIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631781),
('PybR5tT1YUJi4kQZ1wXXi0v2GeGlqemG6LJxpQLE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJjM2hJRFByck5VWU1oSjR1QnhIdDFXelY2VjRQZDg1bllhd3dnUDJtIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631782),
('0kCkTtGM0dQHq7HjSXf61EbyWdhsWAhvYLcGFMzB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIxekVWQVdoR0t0YlcyTmtuYlBQYWl3RXg1THA3cVl6V2JKMGdyRG9GIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631782),
('pi7wbWjODCFMdUg5T7EZT8XoAgI5iW1uZAxJonme', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJNbTdtdGIwRW5iRHY4VkU0d3Q0TFIxN2tKT01WcVBBREVtMmVkSDJjIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631782),
('8WSU2CcedVusbUyFAPXhKqL48Gth9YlS8xVHuL7s', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ6SkZzM1JhZ0s2WUUxekdOUDVLaTJIMHZXTlZsNXQ0OW8xTjFhZm95IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631782),
('Fp0dzjaywL2kNoA0u04M0qcuuC8p8XGt0MmGIZkK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJuVWVGeExvVHY4U2hYZnpVTnhFMUdIOG9PMWI3b1Faejd2NzVJZncwIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631783),
('cWAwfjGjGRhAp7xigdLo4UFfQyK2bt5A6oarBiNZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIzdndHWUE5amxyR09YWVBUa0l0bWtZaGlNZWRmWEcweXFoTGZZTXI2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631783),
('CmbR9u153XQMJxjlAaxpp7JwY4ehXhoyWGKyix1t', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJDUDlZeVVSQ2Q4aW9sSVBaSU5qMHdWZWwzejlnc0tPckVxTTJFeUNnIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631783),
('CPn5tsIhaUdC5TQ9tWWI7hNVlVgKAzELVDg4HakH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJSd1d1emM5MnQ0eGZGS2xLUW1DamU4NGZFWEpONFozbHoxd2ZGU084IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631783),
('90aqb18tCbbCw5frwEH7EwGJqqmbYusSkSv7wmsU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJJQW1ydXhJdFlLRWY4dmdSRVdYSWphR2NmZ0ROVFVidXI1ZHpXUXJ0IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631784),
('XpPjzwMRtR2jO8KpnHHjCuoujn38VTTFWnZtmyo9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJxZmhKb3ZYQ0lQc2tIRGlPZUVORkduUjM4QW1GM2JsUHhvTjNUQjRvIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631784),
('2Ei9H4R4s5q73vKo06fEAVpg6UxHxdsS9IEopGqR', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJrQ1BmRG1sMktObUNaeDNqNUlSdVJncFdtd3VrcVd3WWpYcHlhN041IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631784),
('kdzQh3vbG3ZPFvIeUmFdZQoKGuzKhkxWR3D2D00r', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJReGNjRHoxekRqWHNzV1lwYmY0SGlPVlRPMm5XZzdjeUJiM01yeFhyIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631784),
('SJaBSyFhJRifbtKicZx7Uvq3O9L3IifXZj2B5LqI', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiI3WkNxOXNLbGZBS01ZTjZxQVVoRE9TbWo2NkEyZzBsSTVRSXMxRlFqIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631785),
('Kpv6fMuL2VuEe2R3qxxr8nG1bFqEoq3riSo9f3W7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJhMjQ1ajhPT1ZGM2I2MW83U0VBaG1rM1hLNXdZSUVxVEZQSEpUZWhlIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631785),
('d9RBKK2PpZB6om3PP1Lknft9ljruGeANAr4TLNuJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJCVVJuU205dVNOV0VubkVBcUxQdHUwVVQ5a0I5NW80NWt0UDBQQjdHIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631785),
('G7tqmFqtGFtuAq1k103Bd0P94hPTRiDGR0uxFLNS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiI5VTVCam5CV1pxV2hHVjByUDJUREtNa0tsTXY0WU1waDJTT3hZNkg0IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631785),
('l8eTSqml0R3uz3CgT2k550nHRgRJd682N4AfdzNA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiI0MHE0QzN1bGE1c1NXalllb3FtbXlWMlJVWTZDM0h6eUI1TGVXS1k0IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631786),
('lRYT1C3YPGST5lOWsRgduTmvFLTkuKdZcNh59Lie', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJtbkdtbDlDSHNxeHF6T2ZBU1dXM2hrZmM2bThUY3BOQ2ZpYWZPVDFZIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631786),
('7kmEStMNuOu5khLx1N9ObZEq61qWx38DyAGHnrod', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIwcWI0cWk0b1gxenBrS1Bvd29sem15TXRPblkwbTRQSlBqaHpOYzk4IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631786),
('qjK1oTCMzOYE6KsUa1cR7g7A76cwKTwIJyBO1wET', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJDVDVCTk9jUDRFN3lIUmI2YWVNVm40emQwTG5mRldIUEVPNmo4cnRYIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631786),
('AUKbgCchs0e1jYESRLqH8KxLxU7XYT7TPU2oV4wU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIxSjB2T25WRW1wRzUwYnB4eFRMaXZLTlVtTzdVZElEUU02YW9wcWd2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631787),
('Q0RVFIkAD6vk6GxrqM90nhOg1PjgK2mOpp50Gag0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJsTmxjbWZ1SkJjRk84VElXaWpLd1lreEhickZiUWR5TWNJSnJ6OGQ2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631787),
('ypenmVdbZUQQxRRar84QiCpgD9dUivpGUJGLNK9K', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJtM3JPTGFhODZTcHU2S01VZ2VNQXdqRDdhdFp6b200OFFxbDZ4Z01MIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631787),
('Z9sSYnQ4elvnLcS4s8jOjTGhcS17I08goSWKIDSE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJseFl5ME5aaDhwSUoyUlZQNWFSd01uc0JrSlVTYllFRlNHSEdIT3M3IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631787),
('JUtD85LTtScwqhsiB0PlVf0hFoXYszu5dUuBHppb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJocDZUR3NWQUowRTRCTkNhZHcwU1VReHV4M3M0NHlXS3JRTWZ6ZGRHIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631787),
('Oj6uLA19I2rw26cSaNBLtntwJGiMTEsCtpcnMNFF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJNUGw5MmtjVldQVGIybE1pbzh0QmM4Wm0yRGhvWEl6ZDI4dHZwM1IzIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631788),
('hlBW9Ksjcl2Nw26cewiJE7FU6B5gpt4nXL7enWGa', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJYZFBhRVkwcWNCcGVPVVB3Q0lEb0ZLT1Vhenl2WjAxU0hMOFgxS2x2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631788),
('RWsRrf4Tivak4a1hTOnNJGgBJkjhHNtdnXURcHNh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJvb2M0UlNxNHVoV3RSNkVzelhtS280cDZRSEZGMUdaeW10OW00endlIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631788),
('DtCaX6hL5wC3HiOBDmZoz3y3c22m1RYbJ3hYwJoQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJVRHgweGJFT3dhSGowN3VsZFpmSlhaVWFIdEZ2RTBvTTNWVEV3U1RxIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631789),
('RWG69W0nIxkEJbP4SbHIvKW4013h5Ha6Rir2hiUF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJhcWZ2ckh4OEoxYVRWc0hoTnk5Und1R2JOeEJWUjRIQURoNlNRWjJZIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631789),
('FLaTShArKtk7WGqBBsjrrHY49VuFUhEB7OSWToNd', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ0eTBHQjhmMWp2ZElQSlpYU1h0RXJuTWJoTWM5V1ZhSEg0dWFhZklpIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631789),
('4PM3YImykhswCCI1DrOTpJxNlEXR3QpOjUYhegUL', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiI5WHV1bnM3UXYwMWkyUzkyeFZQUkZJV0FHcEFmTXV3VTZJRENSY0dwIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631789),
('p3ybRAy6brZPmITnUAMpZ5GtLr21IZHGK4BbEUfl', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJOU2wydHpUVVNTNnBVZFF4U1laZUdJaEdxVURFQ004Z1AyN1hlM2JrIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631789),
('NU074Jizkjd2zXSnBLushZhxOZXDH3B7gwWfjIAG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIxOW9UZEdBWUh5bVJKclZZZmsyekJpRG05a204RFNVN1ZvS3VNWjBBIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631790),
('oT9qgeMcoraMiDLuHK3sv4KbxQjeuVaLaqQ7wpWA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ6RHFqSGZSZzljVEp6RlpqczdFMXg5YU0wNUd2dWltS3VERWhraTlSIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631790),
('pw9iRMeB3oQKDKs6kmBQgbVdBo4RpKu3d35iVa8J', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJYeGZtWFJhdVNsbGh4U0lSUEs0dWhUWlBlNHNOVUFzNEc3bnA5WmM4IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631790),
('8pquftxLI8s5Pe2NHCoWgcbrl1bcY82q9PqMLmWf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJRdGJOc3BCQ0VvU2hDM255N0hsY3NhV0RWOG1XMVJCRDcyWGRxYkNvIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631790),
('k4VezdAYFTFqLTz4qeUng4J21ZA3zqu5g0aRGheH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiI2RDRhcENsNndUVVgyd1JxVFd4NGlITEhSWFAyM2NSVmlFYjV2S1VUIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631790),
('ML2pdIs1HW57ewZPrNDzIoBNHUqOMk7lYHl97mGA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJmRG1kRFFsVEJtcWg2aEdiODRta2NFWXI2VjFxMVQ2STF5YjFlSjY5IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631791),
('hZfWttmws4N6FmM2M3fZcXYHFfi0slYKtDLi72nG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJjUGM0dkpBWWNSY0tQVDUxYkdmY01Hd3MzOEVqTjdCTXFJRzdYSEM2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631791),
('JHiyGy0bjvPikHECwtZRV8mOkgt3MNoz1HyXy2U0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJnSDRyVWxrUlNHOTRrVUxsN2ZrTDIzZkNHZks1bW9OMFFJWnVGSVZyIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631791),
('yV1B6GniHas3B6Am1mHFKOuX9RsalDgbODejCR8x', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ3UXZFS3RocndENGJoNEpsenRRT0xZVWhrcExKWmRHQThmMHFLVHFpIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631791),
('fTGFcySVQk2TDR7nAz8O79wegHSVjl3fPjuPTcRH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJOdEFyN3VCekZMQUxzYTNkR0VGOWljNkE3VUF5THR0VVM1VTluSHJZIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631792),
('ItlQAtzdQMs7XRPub7pTxhNEcRCug4GzMZB2Q8pP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJSVjBnSjNHZkltSlZJTUQ5Y0d2b0lNWUM2aGtxZUdQNGhhb3Bld1ZhIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631792),
('NImEXIiaHaoageAFHo34ltIJ1ryIVtRjyqebUYud', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJkOHhjMGIxNXFsODNteUsxdzU0bFRFcDNkRWRnTFAwa09Vd09ocGF6IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631792),
('9uVTABdY3jfvh3TGqHmkWK0m7wD8GcSTgQxblVB2', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIwandtWEFKbGsyVTczN2VNVGxocjI1eHZ6NmxRNHZxNzdCMjNVMzlEIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631792),
('qGKiciGriTuHpsUcj4RmNb7VsxFQc8WX6uhGChL4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJES2FuUnhEMEpCSkllM3E2V1FWMXQ0aGJEYmdWR2pTVzFKYVBNcVBaIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631792),
('I7wXaU04Y1crWRMAHQ33PkecHHiJKilYgNe0JiVl', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJQY0duZFBQUEVJbmJUclB1OWRFOHJOd3NLQWpCRzk2cUNBTDhNaDFNIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631793),
('iidl1DvlmiKQHNv7F4V31hxoi7wLbkpyabuWeD1H', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJFdnMyVEduR2d1WFdXNGlsdjNYUGtlUEw5dUx0YzJZcFJuNXFxSUVtIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631793),
('SDP6fvOJUMi7GTpMrhJ1l49Rh0UE9Afqh08dMFHt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJTOGVibXFoZHB3U1NRUTY3bXBDYW9RdVczbVVaMUkxZ0ZLUlNSREV6IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631793),
('n8wuBYoEIMLcQ3aMjkyUfJ53IN4e0cjLyJL2qGbr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIzWHR1UFFUaG5LSzBMZ1V3YXduUGl4emhEcE5RU3NuY1VTWHR2OTkyIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631793),
('HtStFKSFCJF4ADFA0V4W9jr3WuovvuRur20VLpn6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiIxempJVEJ2TGUzenlMOWg4NWxqcWFJSnFCUVN1WWVCQ1Q2bUx6OWlSIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631794),
('z7XRVkqVhJUdWnEofdGPPLjM9dXOqqqqOoCwkO3P', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJwQnJRVktacldrWGg1YXF3RlNDZTJyM2ZUZml0WlowU2N1eXV1dDkwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631794),
('Z0JpfF2koufVS9UULtoKVRZ02jYbqKlrQJjUwlCL', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJrWGt3ZGFTbEFxV2JoV2loSzJzUGs5SjQwR3ZMOUdWNUlJSmZCSXVuIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631794),
('YmoZM1KO71O4I8VsIUrORI4s4KTz7yoG7wufUH8N', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJCY0NjcTlDRkZRdkVsRHpEMDBvbTQ4ZzZwYkFqZWd4VmZjRFU5anVlIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631795),
('iosBRLteOaiI31uSdDhVUU2fICYaDMAVhQgUteaH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJQODZUYzdwMmZFMVFJRlR1ajFFVFZhR1ZEOUM1UEZBUHdESnMyS0hGIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631795),
('BZjF8EZQriBNI45uIa3xsshVnQ4bXdcYajLcWOoA', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJjemhjdHN3ZkpuTFN0bzFlTEJYQnRZbDhkTnI3eEExbVBSVXRRWGI2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631795),
('ZeMLull8L9v9TnBM695RtxY4j1qm4KI4I5R6OOdi', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJXNVN1V01OdHRScmlTMVp2eFFVMVZzSkVGb0h3dU1zVklvU1d0NzVhIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631795),
('BPRrvBLMEURlCEvnLjd10DxMcch7HkSwb7g5c3Ko', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ5bWp0RmJ6SUNCQUdWQ29CUnJpYlM5SDNLV2Rpemd2bnlNckhLYmNLIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631796),
('gBoWmKYEuYFp4G4UmJ9YOeWnV1GTc8jfUCTxl6vg', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJ4b1hzQ3FBSGtKalgwOWxmckJNckhzaHdTWGhBYTdJUDlhUWpRbzJlIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631796),
('jiahm2cn17QjnKMCwZeIHGl5T1g6Uf7MLtoA3PjS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJJMTFrRTlOV2d5eEMya2xuQlI4NDdYYU5KV1lpUlRTYnhDdXQ1UVFZIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631796),
('kPPvBqoykF4hArInlOslKplTOw0rPdxt5rkLKOT0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJYbXU2SEc2QzVXR2VDU1hmbW5sU3dhbVI2TlhkZWZHTG1nTWJEYVVCIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631799),
('S3i8eqDSBwtVTKcfsl2MK4bsrgyDyQQ7gd4rAmHm', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJoU0xHaWhFMUZFMWIwWHdwVXZLVHhhTjZTbVBoa0hiakNaVWZ1bTZ5IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631800),
('IJ2LRwUfZTzeZt5of34dO4RP8cfVBdjVAOJgMt33', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJUTk0zRmhhMXRFc21mN3pTdUhnYTNJYkFtQXBFWHlSOWRvNWlWcHlXIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631800),
('wu5gBgahcXqtkbrpPpFbDQfVxodkV2DGjw1M7YHu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJUTVZ0eURZZnh1QlhCT2JlaVVPbjBSV1dZejFqWnB6Y1R6TW5sNEo0IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631800),
('fOu5OOCbaNLRN3MktpN57Y9vkBWWQa4NuoaLllbL', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJLRDNoV0xYTGJqdGtxVGlUVHVxcTVrVmpMQzNQV3hydTdlMDgxcEJpIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631800),
('aXOHVlufFAiKXiVQJ31dehZg9k38UKcc3Z741Gz3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJGeEtpMTc5dE5uWTl6c25JMG9Pb3NCbEVyZ1R5TWp2Y1puVldvUzVpIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631800),
('M83ey5RXfVBe6j3sAMSQmIDJG1PzxQedSgXApvQY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.110 Safari/537.36', 'eyJfdG9rZW4iOiJheWVMSEM3S2d6blhjT3c2cTdwODZZczdZbjA3NmdPM3h3Y21paVVRIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1798631801);

-- --------------------------------------------------------

--
-- Structure de la table `shows`
--

DROP TABLE IF EXISTS `shows`;
CREATE TABLE IF NOT EXISTS `shows` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `title` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `total_capacity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shows_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `shows`
--

INSERT INTO `shows` (`id`, `hotel_id`, `title`, `description`, `total_capacity`, `created_at`, `updated_at`) VALUES
(1, 1, 'Lougah François', 'Spectacle musical en direct dans la grande salle de l\'hôtel.', 200, '2026-10-31 09:07:47', '2026-11-11 10:01:10'),
(2, 1, 'Salle Ernesto Djédjé', 'En hommage au grand Artiste Ivoirien des années 80, père du Ziglibity', 5000, '2026-11-02 13:44:43', '2026-11-02 13:44:43'),
(3, 1, 'Paul Wassaba', 'Grande salle de spectacle', 7500, '2026-11-11 10:05:11', '2026-11-11 10:05:11');

-- --------------------------------------------------------

--
-- Structure de la table `show_bookings`
--

DROP TABLE IF EXISTS `show_bookings`;
CREATE TABLE IF NOT EXISTS `show_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  KEY `show_bookings_event_id_foreign` (`event_id`),
  KEY `show_bookings_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=646 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `show_bookings`
--

INSERT INTO `show_bookings` (`id`, `hotel_id`, `show_id`, `event_id`, `user_id`, `customer_name`, `room_id`, `seat_number`, `ticket_type`, `amount_paid`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 4, NULL, 'Aminata Kanté', 4, 'S-1', 'honneurs', 100000.00, 'confirmed', '2026-12-01 10:16:46', '2026-12-01 10:39:07'),
(2, 1, 1, 4, NULL, 'Amara Kanté', NULL, 'S-14', 'honneurs', 100000.00, 'confirmed', '2026-12-07 13:54:38', '2026-12-07 13:54:38'),
(3, 1, 1, 4, NULL, 'Koffi Samption', NULL, 'S-24', 'vip', 90000.00, 'confirmed', '2026-12-07 14:30:04', '2026-12-07 14:30:04'),
(4, 1, 1, 4, NULL, 'COULIBALY YOUSSEF', NULL, 'S-25', 'vip', 90000.00, 'confirmed', '2026-12-07 14:44:22', '2026-12-07 14:44:22'),
(5, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'H-16', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(6, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'H-17', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(7, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'H-18', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(8, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'H-19', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(9, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'H-20', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(10, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'G-1', 'gratuit', 20000.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(11, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-1', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(12, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-2', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(13, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-3', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(14, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-4', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(15, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-5', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(16, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-6', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(17, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-7', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(18, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-8', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(19, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-9', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(20, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-10', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(21, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-11', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(22, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-12', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(23, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-13', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(24, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-14', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(25, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-15', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(26, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-16', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(27, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-17', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(28, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-18', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(29, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-19', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(30, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-20', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(31, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-21', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(32, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-22', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(33, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-23', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(34, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-24', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(35, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-25', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(36, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-26', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(37, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-27', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(38, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-28', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(39, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-29', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(40, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-30', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(41, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-31', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(42, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-32', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(43, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-33', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(44, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-34', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(45, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-35', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(46, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-36', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(47, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-37', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(48, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-38', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(49, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-39', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(50, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-40', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(51, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-41', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(52, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-42', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(53, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-43', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(54, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-44', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(55, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-45', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(56, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-46', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(57, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-47', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(58, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-48', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(59, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-49', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(60, 1, 1, 4, NULL, 'KONE NAFATA', NULL, 'P-50', 'populaire', 148.00, 'confirmed', '2026-12-07 15:11:13', '2026-12-07 15:11:13'),
(61, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'H-21', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(62, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-51', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(63, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-52', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(64, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-53', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(65, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-54', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(66, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-55', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(67, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-56', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(68, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-57', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(69, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-58', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(70, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-59', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(71, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-60', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(72, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-61', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(73, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-62', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(74, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-63', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(75, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-64', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(76, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-65', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(77, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-66', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(78, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-67', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(79, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-68', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(80, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-69', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(81, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-70', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(82, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-71', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(83, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-72', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(84, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-73', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(85, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-74', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(86, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-75', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(87, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-76', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(88, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-77', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(89, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-78', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(90, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-79', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(91, 1, 1, 4, NULL, 'Raymonde Abié', NULL, 'P-80', 'populaire', 148.00, 'confirmed', '2026-12-07 15:16:18', '2026-12-07 15:16:18'),
(92, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'H-22', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(93, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'H-23', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(94, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-81', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(95, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-82', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(96, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-83', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(97, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-84', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(98, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-85', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(99, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-86', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(100, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-87', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(101, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-88', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(102, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-89', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(103, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-90', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(104, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-91', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(105, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-92', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(106, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-93', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(107, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-94', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(108, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-95', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(109, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-96', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(110, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-97', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(111, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-98', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(112, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-99', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(113, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-100', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(114, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-101', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(115, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-102', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(116, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-103', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(117, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-104', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(118, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-105', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(119, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-106', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(120, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-107', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(121, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-108', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(122, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-109', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(123, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-110', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(124, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-111', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(125, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-112', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(126, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-113', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(127, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-114', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(128, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-115', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(129, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-116', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(130, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-117', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(131, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-118', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(132, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-119', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(133, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-120', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(134, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-121', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(135, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-122', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(136, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-123', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(137, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-124', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(138, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-125', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(139, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-126', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(140, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-127', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(141, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-128', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(142, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-129', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(143, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-130', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(144, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-131', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(145, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-132', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(146, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-133', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(147, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-134', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(148, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-135', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(149, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-136', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(150, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-137', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(151, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-138', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(152, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-139', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(153, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-140', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(154, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-141', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(155, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-142', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(156, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-143', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(157, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-144', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(158, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-145', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(159, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-146', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(160, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-147', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(161, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-148', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(162, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-149', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(163, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-150', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(164, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-151', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(165, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-152', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(166, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-153', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(167, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-154', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(168, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-155', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(169, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-156', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(170, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-157', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(171, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-158', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(172, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-159', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(173, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-160', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(174, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-161', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(175, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-162', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(176, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-163', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(177, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-164', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(178, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-165', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(179, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-166', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(180, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-167', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(181, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-168', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(182, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-169', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(183, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-170', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(184, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-171', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(185, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-172', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(186, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-173', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(187, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-174', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(188, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-175', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(189, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-176', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(190, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-177', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(191, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-178', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(192, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-179', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(193, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-180', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(194, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-181', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(195, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-182', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(196, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-183', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(197, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-184', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(198, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-185', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(199, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-186', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(200, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-187', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(201, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-188', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(202, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-189', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(203, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-190', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(204, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-191', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(205, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-192', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(206, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-193', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(207, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-194', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(208, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-195', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(209, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-196', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(210, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-197', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(211, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-198', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(212, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-199', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(213, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-200', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(214, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-201', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(215, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-202', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(216, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-203', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(217, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-204', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(218, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-205', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(219, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-206', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(220, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-207', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(221, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-208', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(222, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-209', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(223, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-210', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(224, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-211', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(225, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-212', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(226, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-213', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(227, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-214', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(228, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-215', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(229, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-216', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(230, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-217', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(231, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-218', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(232, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-219', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(233, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-220', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(234, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-221', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(235, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-222', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(236, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-223', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(237, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-224', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(238, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-225', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(239, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-226', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(240, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-227', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(241, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-228', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:06', '2026-12-07 15:25:06'),
(242, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-229', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:07', '2026-12-07 15:25:07'),
(243, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-230', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:07', '2026-12-07 15:25:07'),
(244, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'H-24', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(245, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'H-25', 'honneurs', 100000.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(246, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-231', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(247, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-232', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(248, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-233', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(249, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-234', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(250, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-235', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(251, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-236', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(252, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-237', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(253, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-238', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(254, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-239', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(255, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-240', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(256, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-241', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(257, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-242', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(258, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-243', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(259, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-244', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(260, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-245', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(261, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-246', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(262, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-247', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(263, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-248', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(264, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-249', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(265, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-250', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(266, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-251', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(267, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-252', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(268, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-253', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(269, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-254', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(270, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-255', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(271, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-256', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(272, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-257', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(273, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-258', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(274, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-259', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(275, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-260', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(276, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-261', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(277, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-262', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(278, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-263', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(279, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-264', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(280, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-265', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(281, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-266', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(282, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-267', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(283, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-268', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(284, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-269', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(285, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-270', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(286, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-271', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(287, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-272', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(288, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-273', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(289, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-274', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(290, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-275', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(291, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-276', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(292, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-277', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(293, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-278', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(294, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-279', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(295, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-280', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(296, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-281', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(297, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-282', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(298, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-283', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(299, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-284', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(300, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-285', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(301, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-286', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(302, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-287', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(303, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-288', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(304, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-289', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(305, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-290', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(306, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-291', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(307, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-292', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(308, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-293', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(309, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-294', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(310, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-295', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(311, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-296', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(312, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-297', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(313, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-298', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(314, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-299', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(315, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-300', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(316, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-301', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(317, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-302', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(318, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-303', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(319, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-304', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(320, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-305', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(321, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-306', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(322, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-307', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(323, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-308', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(324, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-309', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(325, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-310', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(326, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-311', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(327, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-312', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(328, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-313', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(329, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-314', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(330, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-315', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(331, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-316', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(332, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-317', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(333, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-318', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(334, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-319', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(335, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-320', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(336, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-321', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(337, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-322', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(338, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-323', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(339, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-324', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(340, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-325', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(341, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-326', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(342, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-327', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(343, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-328', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(344, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-329', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(345, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-330', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(346, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-331', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(347, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-332', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(348, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-333', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(349, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-334', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(350, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-335', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(351, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-336', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(352, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-337', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(353, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-338', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(354, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-339', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(355, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-340', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(356, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-341', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(357, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-342', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(358, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-343', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(359, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-344', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(360, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-345', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(361, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-346', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(362, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-347', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(363, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-348', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(364, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-349', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(365, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-350', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(366, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-351', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(367, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-352', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(368, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-353', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(369, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-354', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(370, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-355', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(371, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-356', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(372, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-357', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(373, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-358', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(374, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-359', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(375, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-360', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(376, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-361', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(377, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-362', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(378, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-363', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(379, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-364', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(380, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-365', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(381, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-366', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(382, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-367', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(383, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-368', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(384, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-369', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(385, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-370', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(386, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-371', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(387, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-372', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(388, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-373', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51');
INSERT INTO `show_bookings` (`id`, `hotel_id`, `show_id`, `event_id`, `user_id`, `customer_name`, `room_id`, `seat_number`, `ticket_type`, `amount_paid`, `status`, `created_at`, `updated_at`) VALUES
(389, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-374', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(390, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-375', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(391, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-376', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(392, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-377', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(393, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-378', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(394, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-379', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(395, 1, 1, 4, NULL, 'KONE YAYA', NULL, 'P-380', 'populaire', 148.00, 'confirmed', '2026-12-07 15:25:51', '2026-12-07 15:25:51'),
(396, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-381', 'populaire', 148.00, 'confirmed', '2026-12-07 16:05:38', '2026-12-07 16:05:38'),
(397, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-382', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(398, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-383', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(399, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-384', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(400, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-385', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(401, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-386', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(402, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-387', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(403, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-388', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(404, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-389', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(405, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-390', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:45', '2026-12-07 16:12:45'),
(406, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-391', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(407, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-392', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(408, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-393', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(409, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-394', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(410, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-395', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(411, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-396', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(412, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-397', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(413, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-398', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(414, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-399', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(415, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-400', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(416, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-401', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(417, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-402', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(418, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-403', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(419, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-404', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(420, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-405', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(421, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-406', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(422, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-407', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(423, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-408', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(424, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-409', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(425, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-410', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(426, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-411', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(427, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-412', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(428, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-413', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(429, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-414', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(430, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-415', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(431, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-416', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(432, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-417', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(433, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-418', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(434, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-419', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(435, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-420', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(436, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-421', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(437, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-422', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(438, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-423', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(439, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-424', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(440, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-425', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(441, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-426', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(442, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-427', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(443, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-428', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(444, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-429', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(445, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-430', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(446, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-431', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(447, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-432', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(448, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-433', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(449, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-434', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(450, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-435', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(451, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-436', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(452, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-437', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(453, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-438', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(454, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-439', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(455, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-440', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(456, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-441', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(457, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-442', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(458, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-443', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(459, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-444', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(460, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-445', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(461, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-446', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(462, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-447', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(463, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-448', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(464, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-449', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(465, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-450', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(466, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-451', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(467, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-452', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(468, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-453', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(469, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-454', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(470, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-455', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(471, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-456', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(472, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-457', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(473, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-458', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(474, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-459', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(475, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-460', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(476, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-461', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(477, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-462', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(478, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-463', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(479, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-464', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(480, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-465', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(481, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-466', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(482, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-467', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(483, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-468', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(484, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-469', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(485, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-470', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(486, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-471', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(487, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-472', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(488, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-473', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(489, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-474', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(490, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-475', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(491, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-476', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(492, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-477', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(493, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-478', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(494, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-479', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(495, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-480', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(496, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-481', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(497, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-482', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(498, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-483', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(499, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-484', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(500, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-485', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(501, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-486', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(502, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-487', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(503, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-488', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(504, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-489', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(505, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-490', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(506, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-491', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(507, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-492', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(508, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-493', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(509, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-494', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(510, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-495', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(511, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-496', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(512, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-497', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(513, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-498', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(514, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-499', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(515, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-500', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(516, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-501', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(517, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-502', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(518, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-503', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(519, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-504', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(520, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-505', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(521, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-506', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:46', '2026-12-07 16:12:46'),
(522, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-507', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(523, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-508', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(524, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-509', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(525, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-510', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(526, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-511', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(527, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-512', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(528, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-513', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(529, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-514', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(530, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-515', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(531, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-516', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(532, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-517', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(533, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-518', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(534, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-519', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(535, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-520', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(536, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-521', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(537, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-522', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(538, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-523', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(539, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-524', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(540, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-525', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(541, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-526', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(542, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-527', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(543, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-528', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(544, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-529', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(545, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-530', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(546, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-531', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(547, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-532', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(548, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-533', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(549, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-534', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(550, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-535', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(551, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-536', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(552, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-537', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(553, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-538', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(554, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-539', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(555, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-540', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(556, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-541', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(557, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-542', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(558, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-543', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(559, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-544', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(560, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-545', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(561, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-546', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(562, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-547', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(563, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-548', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(564, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-549', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(565, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-550', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(566, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-551', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(567, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-552', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(568, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-553', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(569, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-554', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(570, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-555', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(571, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-556', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(572, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-557', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(573, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-558', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(574, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-559', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(575, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-560', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(576, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-561', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(577, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-562', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(578, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-563', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(579, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-564', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(580, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-565', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(581, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-566', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(582, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-567', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(583, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-568', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(584, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-569', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(585, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-570', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(586, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-571', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(587, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-572', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(588, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-573', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(589, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-574', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(590, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-575', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(591, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-576', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(592, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-577', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(593, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-578', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(594, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-579', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(595, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-580', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(596, 1, 1, 4, NULL, 'Mama Bouaké', NULL, 'P-581', 'populaire', 148.00, 'confirmed', '2026-12-07 16:12:47', '2026-12-07 16:12:47'),
(597, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'G-2', 'gratuit', 20000.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(598, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-582', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(599, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-583', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(600, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-584', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(601, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-585', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(602, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-586', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(603, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-587', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(604, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-588', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(605, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-589', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(606, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-590', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(607, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-591', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(608, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-592', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(609, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-593', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(610, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-594', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(611, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-595', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(612, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-596', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(613, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-597', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(614, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-598', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(615, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-599', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(616, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-600', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(617, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-601', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(618, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-602', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(619, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-603', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(620, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-604', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(621, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-605', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(622, 1, 1, 4, NULL, 'Cyril Anoma', NULL, 'P-606', 'populaire', 148.00, 'confirmed', '2026-12-07 16:14:05', '2026-12-07 16:14:05'),
(623, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'P-1', 'populaire', 10000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(624, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'P-2', 'populaire', 10000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(625, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'P-3', 'populaire', 10000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(626, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'P-4', 'populaire', 10000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(627, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'P-5', 'populaire', 10000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(628, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-1', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(629, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-2', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(630, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-3', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(631, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-4', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(632, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-5', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(633, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-6', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(634, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-7', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(635, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-8', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(636, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-9', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(637, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'V-10', 'vip', 50000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(638, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'H-1', 'honneurs', 100000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(639, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'H-2', 'honneurs', 100000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(640, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'H-3', 'honneurs', 100000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(641, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'H-4', 'honneurs', 100000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(642, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'H-5', 'honneurs', 100000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(643, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'G-1', 'gratuit', 75000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(644, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'G-2', 'gratuit', 75000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48'),
(645, 1, 2, 5, NULL, 'Amara Kanté', NULL, 'G-3', 'gratuit', 75000.00, 'confirmed', '2026-12-07 16:28:48', '2026-12-07 16:28:48');

-- --------------------------------------------------------

--
-- Structure de la table `space_bookings`
--

DROP TABLE IF EXISTS `space_bookings`;
CREATE TABLE IF NOT EXISTS `space_bookings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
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
  PRIMARY KEY (`id`),
  KEY `space_bookings_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `space_bookings`
--

INSERT INTO `space_bookings` (`id`, `hotel_id`, `space_id`, `company_id`, `room_id`, `client_name`, `client_phone`, `booking_date`, `start_time`, `end_time`, `pricing_type`, `attendees`, `total_amount`, `amount_paid`, `payment_status`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, 4, 'Client Chambre Chambre 104', NULL, '2026-11-24', '15:30:00', '20:45:00', 'hourly', 5, 75000.00, 75000.00, 'paid', 'confirmed', NULL, '2026-11-24 14:31:20', '2026-11-24 15:16:39'),
(2, 1, 3, NULL, NULL, 'Groupe ESA', '0751246355', '2026-11-25', '10:30:00', '17:00:00', 'hourly', 5, 87500.00, 87500.00, 'paid', 'confirmed', 'Pause Café', '2026-11-25 13:17:44', '2026-11-30 15:17:53'),
(3, 1, 3, NULL, NULL, 'Groupe ESA', '0751246355', '2026-11-25', '20:30:00', '23:00:00', 'hourly', 7, 52500.00, 52500.00, 'paid', 'confirmed', 'Pause Café', '2026-11-25 13:24:59', '2026-11-30 15:17:57'),
(4, 1, 2, NULL, NULL, 'Groupe ESA', '0751246355', '2026-11-25', '08:30:00', '17:00:00', 'full_day', 20, 250000.00, 250000.00, 'paid', 'confirmed', NULL, '2026-11-25 13:28:45', '2026-11-30 15:17:49'),
(5, 1, 2, NULL, NULL, 'Zamble bi balo', '0102010201', '2026-12-02', '08:30:00', '15:00:00', 'full_day', 30, 452500.00, 452500.00, 'paid', 'confirmed', 'Devis DEV-0002 | Salle: 100 000F | Forfait: 110 000F | Pause-café: 55 000F | Resto: 137 500F | Matériel: 50 000F', '2026-11-30 13:19:32', '2026-11-30 15:18:01'),
(6, 1, 3, NULL, NULL, 'Groupe ESA', '0751246355', '2026-12-01', '08:30:00', '17:00:00', 'full_day', 5, 75000.00, 75000.00, 'paid', 'confirmed', NULL, '2026-12-01 11:13:21', '2026-12-01 11:13:54'),
(7, 1, 1, NULL, NULL, 'Groupe DSESF', '0104070809', '2026-12-01', '08:30:00', '14:30:00', 'full_day', 10, 90000.00, 90000.00, 'paid', 'confirmed', 'Pause Café', '2026-12-01 11:25:12', '2026-12-03 09:10:27'),
(8, 1, 3, NULL, NULL, 'KJules N\'guettia', '0102035859', '2026-12-03', '09:00:00', '17:00:00', 'full_day', 20, 415000.00, 415000.00, 'paid', 'confirmed', 'Devis DEV-0001 | Salle: 125 000F | Forfait: 75 000F | Pause-café: 15 000F | Resto: 75 000F | Matériel: 125 000F', '2026-12-01 14:36:37', '2026-12-03 09:10:15'),
(9, 1, 2, NULL, NULL, 'Groupe ESA', '0751246355', '2026-12-07', '08:30:00', '17:00:00', 'full_day', 30, 250000.00, 250000.00, 'paid', 'confirmed', NULL, '2026-12-07 12:39:44', '2026-12-17 10:15:45');

-- --------------------------------------------------------

--
-- Structure de la table `staff_advances`
--

DROP TABLE IF EXISTS `staff_advances`;
CREATE TABLE IF NOT EXISTS `staff_advances` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `advance_date` date NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Espèces',
  `reason` varchar(255) DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_advances_user_id_foreign` (`user_id`),
  KEY `staff_advances_approved_by_foreign` (`approved_by`),
  KEY `staff_advances_employee_id_index` (`employee_id`),
  KEY `staff_advances_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `staff_advances`
--

INSERT INTO `staff_advances` (`id`, `hotel_id`, `user_id`, `employee_id`, `amount`, `advance_date`, `payment_method`, `reason`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 3, 25000.00, '2026-12-01', 'Espèces', 'Acompte', 1, '2026-12-01 11:30:51', '2026-12-01 11:30:51');

-- --------------------------------------------------------

--
-- Structure de la table `staff_attendances`
--

DROP TABLE IF EXISTS `staff_attendances`;
CREATE TABLE IF NOT EXISTS `staff_attendances` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `work_date` date NOT NULL,
  `clock_in` time DEFAULT NULL,
  `clock_out` time DEFAULT NULL,
  `status` enum('present','late','absent','off') NOT NULL DEFAULT 'present',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_attendances_user_id_foreign` (`user_id`),
  KEY `staff_attendances_employee_id_index` (`employee_id`),
  KEY `staff_attendances_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `staff_attendances`
--

INSERT INTO `staff_attendances` (`id`, `hotel_id`, `employee_id`, `user_id`, `work_date`, `clock_in`, `clock_out`, `status`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 8, NULL, '2026-12-11', '13:32:00', NULL, 'present', NULL, '2026-12-11 13:32:16', '2026-12-11 13:32:16'),
(2, 1, 7, NULL, '2026-12-11', '13:40:00', NULL, 'present', NULL, '2026-12-11 13:40:36', '2026-12-11 13:40:36'),
(3, 1, 13, NULL, '2026-12-11', '13:40:00', NULL, 'present', NULL, '2026-12-11 13:40:42', '2026-12-11 13:40:42'),
(4, 1, 12, NULL, '2026-12-11', '13:40:00', NULL, 'present', NULL, '2026-12-11 13:40:45', '2026-12-11 13:40:45'),
(5, 1, 6, NULL, '2026-12-11', '13:40:00', NULL, 'present', NULL, '2026-12-11 13:40:47', '2026-12-11 13:40:47'),
(6, 1, 10, NULL, '2026-12-11', NULL, NULL, 'absent', NULL, '2026-12-11 13:40:51', '2026-12-11 13:40:51'),
(7, 1, 9, NULL, '2026-12-11', '13:40:00', NULL, 'late', NULL, '2026-12-11 13:40:55', '2026-12-11 13:40:55'),
(8, 1, 1, 1, '2026-12-11', '13:41:00', NULL, 'present', NULL, '2026-12-11 13:41:13', '2026-12-11 13:41:13'),
(9, 1, 11, NULL, '2026-12-11', '13:41:00', NULL, 'present', NULL, '2026-12-11 13:41:09', '2026-12-11 13:41:09'),
(10, 1, 5, 5, '2026-12-11', '13:41:00', NULL, 'present', NULL, '2026-12-11 13:41:17', '2026-12-11 13:41:17'),
(11, 1, 3, 3, '2026-12-11', '13:41:00', NULL, 'present', NULL, '2026-12-11 13:41:20', '2026-12-11 13:41:20'),
(12, 1, 4, 4, '2026-12-11', '13:41:00', NULL, 'present', NULL, '2026-12-11 13:41:24', '2026-12-11 13:41:24'),
(13, 1, 2, 2, '2026-12-11', '13:41:00', NULL, 'present', NULL, '2026-12-11 13:41:27', '2026-12-11 13:41:27');

-- --------------------------------------------------------

--
-- Structure de la table `staff_shifts`
--

DROP TABLE IF EXISTS `staff_shifts`;
CREATE TABLE IF NOT EXISTS `staff_shifts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department` varchar(255) NOT NULL,
  `shift_date` date NOT NULL,
  `shift_type` enum('matin','soir','nuit','journee') NOT NULL DEFAULT 'journee',
  `hours_label` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_shifts_user_id_foreign` (`user_id`),
  KEY `staff_shifts_employee_id_index` (`employee_id`),
  KEY `staff_shifts_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `staff_shifts`
--

INSERT INTO `staff_shifts` (`id`, `hotel_id`, `employee_id`, `user_id`, `department`, `shift_date`, `shift_type`, `hours_label`, `created_at`, `updated_at`) VALUES
(1, 1, 8, NULL, 'Gouvernance', '2026-12-11', 'matin', '07h00 - 15h00', '2026-12-11 13:41:59', '2026-12-11 13:41:59'),
(2, 1, 7, NULL, 'Gouvernance', '2026-12-11', 'soir', '15h00 - 23h00', '2026-12-11 13:42:21', '2026-12-11 13:42:21'),
(3, 1, 13, NULL, 'Réception', '2026-12-11', 'nuit', '23h00 - 07h00', '2026-12-11 13:42:36', '2026-12-11 13:42:36');

-- --------------------------------------------------------

--
-- Structure de la table `stock_items`
--

DROP TABLE IF EXISTS `stock_items`;
CREATE TABLE IF NOT EXISTS `stock_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `category` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit` varchar(255) NOT NULL DEFAULT 'unité',
  `current_stock` decimal(10,2) NOT NULL DEFAULT 0.00,
  `alert_threshold` decimal(10,2) NOT NULL DEFAULT 5.00,
  `unit_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_items_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `stock_items`
--

INSERT INTO `stock_items` (`id`, `hotel_id`, `category`, `name`, `unit`, `current_stock`, `alert_threshold`, `unit_cost`, `created_at`, `updated_at`) VALUES
(1, 1, 'bar', 'Pack Eau Minérale Céleste (6x1.5L)', 'pack', 25.00, 5.00, 2500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(2, 1, 'bar', 'Casier Coca-Cola / Sucrerie (24)', 'casier', 12.00, 4.00, 8500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(3, 1, 'cuisine', 'Bouteille de Gaz B12 (12.5 kg)', 'bouteille', 4.00, 2.00, 5500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(4, 1, 'entretien', 'Bidon Eau de Javel 5L', 'bidon', 8.00, 3.00, 3000.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(5, 1, 'entretien', 'Papier Toilette (Paquet de 12)', 'paquet', 15.00, 5.00, 3500.00, '2026-11-17 12:21:05', '2026-11-17 12:21:05'),
(6, 1, 'linge', 'Serviette de Bain Blanche', 'pièce', 42.00, 10.00, 4500.00, '2026-11-17 12:21:05', '2026-11-19 11:18:40'),
(13, 1, 'cuisine', 'Attiéké', 'boule', 100.00, 10.00, 500.00, '2026-12-08 15:37:15', '2026-12-08 15:37:15'),
(8, 1, 'Boissons', 'Coca-Cola 33cl (Casier)', 'bouteille', 48.00, 12.00, 350.00, '2026-12-08 14:31:23', '2026-12-08 14:31:23'),
(14, 1, 'cuisine', 'Placali', 'boule', 100.00, 10.00, 500.00, '2026-12-08 15:38:16', '2026-12-08 15:38:16'),
(10, 1, 'Viandes & Volailles', 'Poulet entier fermier', 'kg', 25.00, 5.00, 2500.00, '2026-12-08 14:31:30', '2026-12-08 14:31:30'),
(15, 1, 'cuisine', 'sauce djoumglé Graine', '1 bole', 50.00, 5.00, 500.00, '2026-12-08 15:44:25', '2026-12-08 15:44:25'),
(12, 1, 'Épicerie & Céréales', 'Riz parfumé Jasmin', 'kg', 50.00, 10.00, 700.00, '2026-12-08 14:31:30', '2026-12-08 14:31:30'),
(16, 1, 'cuisine', 'Kplo', '10 gramme', 100.00, 10.00, 100.00, '2026-12-08 15:45:13', '2026-12-08 15:45:13'),
(17, 1, 'cuisine', 'Poisson Thon', '10', 75.00, 15.00, 1000.00, '2026-12-08 15:45:54', '2026-12-08 15:45:54'),
(18, 1, 'cuisine', 'Filet de boeuf', '100 gramme', 60.00, 10.00, 1500.00, '2026-12-08 15:46:44', '2026-12-08 15:46:44'),
(19, 1, 'cuisine', 'Escargot', '250 gramme', 50.00, 10.00, 1500.00, '2026-12-08 15:47:21', '2026-12-08 15:47:21');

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
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `stock_item_id`, `type`, `quantity`, `department`, `reason`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 13, 'in', 100.00, 'Économat', 'Stock initial à la création', 1, '2026-12-08 15:37:15', '2026-12-08 15:37:15'),
(2, 14, 'in', 100.00, 'Économat', 'Stock initial à la création', 1, '2026-12-08 15:38:16', '2026-12-08 15:38:16'),
(3, 15, 'in', 50.00, 'Économat', 'Stock initial à la création', 1, '2026-12-08 15:44:25', '2026-12-08 15:44:25'),
(4, 16, 'in', 100.00, 'Économat', 'Stock initial à la création', 1, '2026-12-08 15:45:13', '2026-12-08 15:45:13'),
(5, 17, 'in', 75.00, 'Économat', 'Stock initial à la création', 1, '2026-12-08 15:45:54', '2026-12-08 15:45:54'),
(6, 18, 'in', 60.00, 'Économat', 'Stock initial à la création', 1, '2026-12-08 15:46:44', '2026-12-08 15:46:44'),
(7, 19, 'in', 50.00, 'Économat', 'Stock initial à la création', 1, '2026-12-08 15:47:21', '2026-12-08 15:47:21');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `matricule` varchar(50) DEFAULT NULL,
  `name` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) NOT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 1,
  `password_reset_requested` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_matricule_unique` (`matricule`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `hotel_id`, `matricule`, `name`, `email`, `email_verified_at`, `password`, `must_change_password`, `password_reset_requested`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'Admin', 'admin@hotel.com', NULL, '$2y$12$htvzO0U02arS0zHdgZ/8v.QklB7jL6ulIVwMgTH.LTVtq0G5nBXC2', 0, 0, 'b9VFZx2xLJW0AW9mCYJUZmJ9KjFcYEkv5xhWZB8QLYkGSmQ3WsuSC0rx1TsT', '2026-10-31 09:07:47', '2026-12-14 12:44:25'),
(2, 1, NULL, 'Koné Nafata', 'nafie@gmail.com', NULL, '$2y$12$XM05cWyuEEjPsHuUVGrS9ucrDRHDAP3GuoH2MkreRMsAgcZoe2z/W', 0, 0, NULL, '2026-11-09 11:18:06', '2026-12-10 14:20:30'),
(3, 1, NULL, 'Coulibaly Youssef', 'youssef@yahoo.fr', NULL, '$2y$12$O5ng2kcBQvkdgGkdaYdKAeIQtUxduugJva2GLNnv7SL1Msd9ofAbW', 0, 0, NULL, '2026-11-17 09:23:23', '2026-12-10 14:20:30'),
(4, 1, NULL, 'Doumbia Awa', 'coulsie@live.fr', NULL, '$2y$12$6jPNOAPvb7AFnIDQPdHiWOYHTZYxUMuMbvFetu3pq77OGI2xrA9Me', 0, 0, NULL, '2026-12-10 13:50:23', '2026-12-10 14:20:30'),
(5, 1, '287688C', 'COULIBALY SIE YACOUBA', 'coulsie@gmail.com', NULL, '$2y$12$fQVReBRpqIq9M2vRr.M6S.MR6POz.FZ6bVZbQTPj.PYcDjQHoWHGe', 0, 0, NULL, '2026-12-10 15:25:50', '2026-12-11 09:44:31'),
(6, 2, 'ASS01', 'adminAssinie', 'assinie@hotel.ci', NULL, '$2y$12$nScJjdo3cWt37lklr82Hwe0X/oMo/0oXITujh7/uQQVBV4Axb1N4G', 0, 0, NULL, '2026-12-12 23:49:57', '2026-12-13 00:15:41'),
(7, 3, '287688D', 'Coulibaly Abou Gozana', 'yacouba.coulibaly@dgi.gouv.ci', NULL, '$2y$12$9TWcxjvkkxyxjSnmaSeun.Ym4m5W/7AKsmGsO0bEoVclCDtbetwva', 0, 0, NULL, '2026-12-14 12:58:46', '2026-12-14 13:12:19'),
(8, NULL, 'SADMIN01', 'Super Administrateur', 'superadmin@hotel.ci', NULL, '$2y$12$diLnaB9OjJRbz3kEFdGSGOXHwfAtDBBxtjn.2m.G6i0ee/CdL1Bcu', 0, 0, NULL, '2026-12-15 12:58:48', '2026-12-29 11:36:38'),
(9, 4, NULL, 'Kouassi Jean', 'test.cocody@hotel.ci', NULL, '$2y$12$/I7Qi51pjCspyPQen7biu.DdcKlN4DLfcv.zeyB6ERWxza86h72y6', 0, 0, NULL, '2026-12-30 09:26:05', '2026-12-30 09:48:52'),
(10, 5, NULL, 'Blaise Amalaman', 'blaise@hotel.ci', NULL, '$2y$12$DANkYXeew4DSxlAtW.hOjeXdPhh4tvvql25gzZbA/6yMMZXT16ZSa', 1, 0, NULL, '2026-12-30 12:53:51', '2026-12-30 12:53:51'),
(11, 6, NULL, 'Coulibaly Sie Yacouba', 'sieben@hotel.ci', NULL, '$2y$12$.FGa2LA162YZIaQEbkSPDe4BIeGUMqW8MTq3bZl3EVjL8IquuWVF2', 1, 0, NULL, '2026-12-30 12:58:40', '2026-12-30 12:58:40'),
(12, 7, NULL, 'Coulibaly Sie Yacouba', 'coul@hotel.ci', NULL, '$2y$12$IVHXbCRNzuyH2yiF5f9RG.nOEpx0s9HoYYOrbJntr8brVq6KggTcS', 1, 0, NULL, '2026-12-30 13:09:40', '2026-12-30 13:09:40');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
