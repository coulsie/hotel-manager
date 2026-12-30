-- MODELE VIERGE HOTEL MANAGER
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `activity_bookings`;
CREATE TABLE `activity_bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `hotel_activity_id` bigint(20) unsigned NOT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `user_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `billings`;
CREATE TABLE `billings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned DEFAULT NULL,
  `invoice_id` bigint(20) unsigned DEFAULT NULL,
  `receipt_number` varchar(191) NOT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `event_ticket_id` bigint(20) unsigned DEFAULT NULL,
  `space_booking_id` bigint(20) unsigned DEFAULT NULL,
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
) ENGINE=MyISAM AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(191) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(191) NOT NULL,
  `owner` varchar(191) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `companies`;
CREATE TABLE `companies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `conference_spaces`;
CREATE TABLE `conference_spaces` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `name` varchar(255) NOT NULL,
  `category` enum('reunion','seminaire','coworking') NOT NULL DEFAULT 'reunion',
  `capacity` int(10) unsigned NOT NULL DEFAULT 10,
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

DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `company_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `matricule` varchar(50) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL DEFAULT 'Agent Polyvalent',
  `department` varchar(255) NOT NULL DEFAULT 'Hébergement',
  `phone` varchar(50) DEFAULT NULL,
  `cnps_number` varchar(50) DEFAULT NULL,
  `fiscal_parts` decimal(3,1) NOT NULL DEFAULT 1.0,
  `base_salary` decimal(12,2) NOT NULL DEFAULT 0.00,
  `hire_date` date DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `housekeeper_id` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_matricule_unique` (`matricule`),
  KEY `employees_user_id_index` (`user_id`),
  KEY `employees_housekeeper_id_index` (`housekeeper_id`),
  KEY `employees_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `event_inquiries`;
CREATE TABLE `event_inquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `event_tickets`;
CREATE TABLE `event_tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint(20) unsigned NOT NULL,
  `ticket_type` varchar(191) NOT NULL,
  `total_capacity` int(11) NOT NULL,
  `available_seats` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `event_tickets_event_id_foreign` (`event_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `show_id` bigint(20) unsigned NOT NULL,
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

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `expense_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expenses_voucher_number_unique` (`voucher_number`) USING HASH,
  KEY `expenses_user_id_foreign` (`user_id`),
  KEY `expenses_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `extra_services`;
CREATE TABLE `extra_services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `category` enum('pressing','car_wash') NOT NULL,
  `service_name` varchar(191) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(191) DEFAULT NULL,
  `work_status` enum('pending','ready') NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `extra_services_room_id_foreign` (`room_id`),
  KEY `extra_services_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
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

DROP TABLE IF EXISTS `gallery_items`;
CREATE TABLE `gallery_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `hotel_activities`;
CREATE TABLE `hotel_activities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `hotel_payments`;
CREATE TABLE `hotel_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `months_count` int(10) unsigned NOT NULL DEFAULT 1,
  `amount` bigint(20) unsigned NOT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'wave',
  `currency_code` varchar(10) NOT NULL DEFAULT 'XOF',
  `exchange_rate` decimal(12,4) NOT NULL DEFAULT 1.0000,
  `foreign_amount` decimal(15,2) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `notes` text DEFAULT NULL,
  `invoice_id` bigint(20) unsigned DEFAULT NULL,
  `fne_reference` varchar(100) DEFAULT NULL,
  `fne_qr_data` text DEFAULT NULL,
  `fne_token` text DEFAULT NULL,
  `fne_status` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hotel_payments_receipt_number_unique` (`receipt_number`),
  KEY `hotel_payments_hotel_id_index` (`hotel_id`)
) ENGINE=Aria AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci PAGE_CHECKSUM=1;

DROP TABLE IF EXISTS `hotel_settings`;
CREATE TABLE `hotel_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned DEFAULT NULL,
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
  `ticket_retention_days` int(10) unsigned NOT NULL DEFAULT 2,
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

DROP TABLE IF EXISTS `hotels`;
CREATE TABLE `hotels` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL DEFAULT 'Abidjan',
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `deployment_mode` enum('cloud','local') NOT NULL DEFAULT 'cloud',
  `plan_type` enum('monthly','annual','lifetime') NOT NULL DEFAULT 'monthly',
  `monthly_fee` int(10) unsigned NOT NULL DEFAULT 50000,
  `max_rooms` int(10) unsigned NOT NULL DEFAULT 30,
  `status` enum('active','suspended','expired') NOT NULL DEFAULT 'active',
  `expires_at` date DEFAULT NULL,
  `machine_fingerprint` varchar(255) DEFAULT NULL,
  `license_key` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `housekeepers`;
CREATE TABLE `housekeepers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `housekeepers_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `housekeeping_logs`;
CREATE TABLE `housekeeping_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `room_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `housekeeping_schedules`;
CREATE TABLE `housekeeping_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `work_date` date NOT NULL,
  `room_id` bigint(20) unsigned NOT NULL,
  `housekeeper_id` bigint(20) unsigned NOT NULL,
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

DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE `invoice_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint(20) unsigned NOT NULL,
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
) ENGINE=MyISAM AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE `invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned DEFAULT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `reservation_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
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
  `parent_invoice_id` bigint(20) unsigned DEFAULT NULL,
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
) ENGINE=MyISAM AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `issued_tickets`;
CREATE TABLE `issued_tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `billing_id` bigint(20) unsigned NOT NULL,
  `event_ticket_id` bigint(20) unsigned NOT NULL,
  `ticket_code` varchar(255) NOT NULL,
  `holder_name` varchar(255) NOT NULL,
  `holder_phone` varchar(255) NOT NULL,
  `holder_email` varchar(255) DEFAULT NULL,
  `scanned_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=259 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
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

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `lost_and_founds`;
CREATE TABLE `lost_and_founds` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `ticket_number` varchar(50) NOT NULL,
  `record_type` varchar(20) NOT NULL DEFAULT 'lost_item',
  `item_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `baggage_count` int(11) NOT NULL DEFAULT 1,
  `location_found` varchar(255) DEFAULT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
  `customer_id` bigint(20) unsigned DEFAULT NULL,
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
  `handled_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lost_and_founds_ticket_number_unique` (`ticket_number`),
  KEY `lost_and_founds_room_id_index` (`room_id`),
  KEY `lost_and_founds_customer_id_index` (`customer_id`),
  KEY `lost_and_founds_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `magnetic_cards`;
CREATE TABLE `magnetic_cards` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `card_uid` varchar(50) NOT NULL,
  `security_token` varchar(100) NOT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
  `stay_type` varchar(20) NOT NULL DEFAULT 'nightly',
  `duration_days` int(11) NOT NULL DEFAULT 1,
  `duration_hours` int(10) unsigned DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `magnetic_cards_card_uid_unique` (`card_uid`),
  KEY `magnetic_cards_room_id_foreign` (`room_id`),
  KEY `room_id` (`room_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `menu_item_ingredients`;
CREATE TABLE `menu_item_ingredients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `menu_item_id` bigint(20) unsigned NOT NULL,
  `stock_item_id` bigint(20) unsigned NOT NULL,
  `quantity_required` decimal(10,3) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_menu_stock_ingredient` (`menu_item_id`,`stock_item_id`),
  KEY `menu_item_ingredients_menu_item_id_index` (`menu_item_id`),
  KEY `menu_item_ingredients_stock_item_id_index` (`stock_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE `menu_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2026_10_29_094312_create_rooms_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2026_10_29_094313_create_magnetic_cards_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2026_10_29_094314_create_room_access_logs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2026_10_29_101725_create_personal_access_tokens_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2026_10_29_102632_create_menu_items_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2026_10_29_102633_create_restaurant_tables_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('10', '2026_10_29_102634_create_orders_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('11', '2026_10_29_102635_create_order_items_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('12', '2026_10_29_103025_create_shows_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('13', '2026_10_29_103026_create_show_bookings_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('14', '2026_10_30_113332_create_events_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('15', '2026_10_30_114045_alter_shows_table_to_venues', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('16', '2026_10_30_124424_add_ticket_details_to_show_bookings_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('17', '2026_11_02_103309_alter_events_and_create_event_tickets_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('18', '2026_11_03_120322_create_billings_table', '3');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('19', '2026_11_04_103210_create_customers_table', '4');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('20', '2026_11_04_142545_add_duration_days_to_magnetic_cards_table', '5');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('21', '2026_11_09_094800_create_permission_tables', '6');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('22', '2026_11_09_142840_add_event_id_to_show_bookings_table', '7');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('23', '2026_11_09_143246_make_user_id_nullable_in_show_bookings_table', '8');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('24', '2026_11_12_115657_create_service_catalogs_table', '9');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('25', '2026_11_12_115658_create_extra_services_table', '9');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('26', '2026_11_13_102611_add_police_fields_to_customers_table', '10');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('27', '2026_11_13_102612_create_reservations_table', '10');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('28', '2026_11_13_141936_create_housekeeping_logs_table', '11');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('29', '2026_11_13_142436_create_housekeeping_planning_tables', '12');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('30', '2026_11_16_095138_create_hotel_activities_tables', '13');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('31', '2026_11_16_101739_create_expenses_table', '14');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('32', '2026_11_17_120614_create_stock_management_tables', '15');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('33', '2026_11_17_122336_create_room_requests_table', '16');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('34', '2026_11_17_124315_add_crm_and_companies_tables', '17');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('35', '2026_11_17_125718_create_hr_management_tables', '18');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('37', '2026_11_24_133004_create_conference_spaces_tables', '19');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('38', '2026_11_25_134717_add_space_booking_id_to_billings_table', '20');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('39', '2026_11_27_124412_add_image_to_rooms_table', '21');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('40', '2026_11_27_142034_create_gallery_items_table', '22');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('41', '2026_11_30_095104_create_event_inquiries_table', '23');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('42', '2026_11_30_113856_add_quote_fields_to_event_inquiries_table', '24');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('43', '2026_11_30_114809_add_catering_unit_price_to_event_inquiries_table', '25');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('44', '2026_11_30_115846_add_detailed_lines_to_event_inquiries_table', '26');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('45', '2026_12_03_120000_add_hourly_day_use_support', '27');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('46', '2026_12_04_125855_create_issued_tickets_table', '28');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('47', '2026_12_04_224950_create_hotel_settings_table', '29');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('48', '2026_12_04_230633_create_invoices_table', '30');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('49', '2026_12_04_234923_create_invoice_items_table', '30');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('50', '2026_12_05_095139_add_tax_settings_and_cashier_to_hotel_tables', '31');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('51', '2026_12_05_202117_add_invoice_id_to_billings_table', '32');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('52', '2026_12_06_145156_add_archive_indexes_to_invoices_and_billings', '33');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('53', '2026_12_07_111845_add_payment_gateway_fields_to_hotel_settings_table', '34');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('54', '2026_12_08_080920_add_ticket_retention_and_event_archive', '35');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('55', '2026_12_08_135515_create_menu_item_ingredients_table', '36');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('56', '2026_12_08_165932_add_vat_fields_to_expenses_table', '37');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('57', '2026_12_08_174537_create_referrers_and_commissions_tables', '38');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('58', '2026_12_08_180735_add_referrer_id_to_reservations_table', '39');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('59', '2026_12_09_101040_upgrade_companies_and_reservations_for_corporate_billing', '40');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('60', '2026_12_10_141941_add_matricule_and_password_flag_to_users_table', '41');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('61', '2026_12_10_153732_add_password_reset_requested_to_users_table', '42');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('62', '2026_12_11_091410_create_employees_and_payrolls_tables', '43');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('63', '2026_12_11_095221_add_configurable_ivorian_payroll_settings', '44');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('64', '2026_12_11_112650_link_hr_shifts_and_attendances_to_employees', '45');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('65', '2026_12_11_140620_add_loyalty_points_and_tiers_to_customers', '46');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('66', '2026_12_11_142954_alter_vip_level_column_on_customers', '47');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('67', '2026_12_11_143422_create_pricing_rules_table', '48');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('68', '2026_12_12_074825_create_lost_and_founds_table', '49');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('69', '2026_12_12_082541_add_pre_checkin_and_id_scans_to_reservations_and_customers', '50');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('70', '2026_12_12_093127_add_iot_energy_fields_to_rooms', '51');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('71', '2026_12_12_225558_create_hotels_and_licenses_table', '52');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('72', '2026_12_12_232829_add_hotel_id_to_tenant_tables', '53');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('73', '2026_12_13_002655_add_hotel_id_to_secondary_tables', '54');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('74', '2026_12_14_085611_add_hotel_id_to_billing_and_services_tables', '55');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('75', '2026_12_14_090515_add_hotel_id_to_invoices_and_activities', '56');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('76', '2026_12_14_094608_add_hotel_id_to_lost_and_founds_table', '57');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('77', '2026_12_14_103045_add_hotel_id_to_housekeeping_tables', '58');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('78', '2026_12_14_103526_add_hotel_id_to_guest_portal_tables', '59');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('79', '2026_12_14_105806_add_hotel_id_to_event_inquiries_table', '60');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('80', '2026_12_14_112331_add_hotel_id_to_hr_and_payroll_tables', '61');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('81', '2026_12_14_113653_add_hotel_id_to_gallery_and_audit_tables', '62');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('82', '2026_12_14_115106_add_hotel_id_to_service_catalogs_table', '63');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('83', '2026_12_14_140202_create_hotel_payments_table', '64');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('84', '2026_12_15_121220_add_fne_columns_to_hotel_payments_table', '65');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('85', '2026_12_15_125301_make_hotel_id_nullable_in_hotel_settings_table', '66');

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `menu_item_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_order` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_menu_item_id_foreign` (`menu_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `restaurant_table_id` bigint(20) unsigned DEFAULT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `payrolls`;
CREATE TABLE `payrolls` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `employee_id` bigint(20) unsigned NOT NULL,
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
  `paid_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payrolls_employee_id_period_unique` (`employee_id`,`period`),
  KEY `payrolls_employee_id_index` (`employee_id`),
  KEY `payrolls_period_index` (`period`),
  KEY `payrolls_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`) USING HASH
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('27', 'voir_audit_logs', 'web', '2026-12-01 13:00:11', '2026-12-01 13:00:11');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('26', 'modifier_tarifs', 'web', '2026-12-01 13:00:11', '2026-12-01 13:00:11');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('25', 'supprimer_recu', 'web', '2026-12-01 13:00:11', '2026-12-01 13:00:11');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('5', 'configurer_salles', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('24', 'gerer_conferences', 'web', '2026-11-25 09:14:46', '2026-11-25 09:14:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('7', 'voir_dashboard', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('8', 'gerer_checkin', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('9', 'voir_iot', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('10', 'voir_chambres', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('11', 'gerer_menage', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('12', 'gerer_restauration', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('13', 'gerer_services', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('14', 'gerer_encours', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('15', 'voir_grand_livre', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('16', 'voir_rapport_z', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('17', 'gerer_billetterie', 'web', '2026-11-12 15:41:06', '2026-11-12 15:41:06');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('18', 'voir_rack', 'web', '2026-11-17 09:03:46', '2026-11-17 09:03:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('19', 'gerer_activites', 'web', '2026-11-17 09:03:46', '2026-11-17 09:03:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('20', 'gerer_depenses', 'web', '2026-11-17 09:03:46', '2026-11-17 09:03:46');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('21', 'gerer_stock', 'web', '2026-11-17 12:07:40', '2026-11-17 12:07:40');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('22', 'gerer_crm', 'web', '2026-11-17 12:45:48', '2026-11-17 12:45:48');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('23', 'gerer_rh', 'web', '2026-11-17 12:58:19', '2026-11-17 12:58:19');
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('28', 'scanner_billets', 'web', '2026-12-10 11:32:33', '2026-12-10 11:32:33');

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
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

DROP TABLE IF EXISTS `pricing_rules`;
CREATE TABLE `pricing_rules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `referral_commissions`;
CREATE TABLE `referral_commissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `referrer_id` bigint(20) unsigned NOT NULL,
  `source_type` varchar(50) NOT NULL DEFAULT 'reservation',
  `source_id` bigint(20) unsigned DEFAULT NULL,
  `reference_label` varchar(255) NOT NULL,
  `base_amount` decimal(12,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL,
  `commission_amount` decimal(12,2) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `expense_voucher` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `paid_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `referral_commissions_referrer_id_index` (`referrer_id`),
  KEY `referral_commissions_source_id_index` (`source_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

DROP TABLE IF EXISTS `referrers`;
CREATE TABLE `referrers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `customer_id` bigint(20) unsigned NOT NULL,
  `room_id` bigint(20) unsigned NOT NULL,
  `company_id` bigint(20) unsigned DEFAULT NULL,
  `referrer_id` bigint(20) unsigned DEFAULT NULL,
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
  `corporate_billing_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `restaurant_tables`;
CREATE TABLE `restaurant_tables` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `number` varchar(20) NOT NULL,
  `location_type` varchar(191) NOT NULL DEFAULT 'restaurant',
  `status` varchar(191) NOT NULL DEFAULT 'free',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `restaurant_tables_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('5', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('7', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('7', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('7', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('7', '4');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('8', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('8', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('8', '4');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('9', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('9', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('9', '4');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('10', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('10', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('10', '4');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('11', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('11', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('12', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('12', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('12', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('13', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('13', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('14', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('14', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('14', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('15', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('16', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('16', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('16', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('17', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('17', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('18', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('18', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('19', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('19', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('20', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('20', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('20', '3');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('21', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('22', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('22', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('23', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('24', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('24', '2');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('25', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('26', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('27', '1');
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES ('28', '5');

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`) USING HASH
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('1', 'admin', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('2', 'receptionniste', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('3', 'restauration', 'web', '2026-11-09 09:50:37', '2026-11-09 09:50:37');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('4', 'gouvernante', 'web', '2026-11-17 09:00:24', '2026-11-17 09:00:24');
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES ('5', 'controleur', 'web', '2026-12-10 11:25:18', '2026-12-10 11:25:18');

DROP TABLE IF EXISTS `room_access_logs`;
CREATE TABLE `room_access_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `room_id` bigint(20) unsigned NOT NULL,
  `magnetic_card_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(191) NOT NULL,
  `scanned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `room_access_logs_room_id_foreign` (`room_id`),
  KEY `room_access_logs_magnetic_card_id_foreign` (`magnetic_card_id`),
  KEY `room_access_logs_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `room_requests`;
CREATE TABLE `room_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `room_id` bigint(20) unsigned NOT NULL,
  `type` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `room_requests_room_id_foreign` (`room_id`),
  KEY `room_requests_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `number` varchar(50) NOT NULL,
  `type` varchar(191) NOT NULL,
  `status` varchar(191) NOT NULL DEFAULT 'available',
  `ac_power_state` varchar(20) NOT NULL DEFAULT 'eco',
  `target_temperature` tinyint(3) unsigned NOT NULL DEFAULT 24,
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

DROP TABLE IF EXISTS `saas_fiscal_configs`;
CREATE TABLE `saas_fiscal_configs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fiscal_year` smallint(5) unsigned NOT NULL,
  `tax_regime` varchar(20) NOT NULL DEFAULT 'RSI',
  `regime_label` varchar(100) NOT NULL DEFAULT 'Reel Simplifie d Imposition (RSI)',
  `vat_applicable` tinyint(1) NOT NULL DEFAULT 1,
  `vat_rate` decimal(5,2) NOT NULL DEFAULT 18.00,
  `ca_tax_label` varchar(100) NOT NULL DEFAULT 'IMF / Impot sur CA (DGI)',
  `ca_tax_rate` decimal(5,2) NOT NULL DEFAULT 0.50,
  `monthly_payroll` bigint(20) unsigned NOT NULL DEFAULT 0,
  `cnps_rate` decimal(5,2) NOT NULL DEFAULT 15.45,
  `fdfp_rate` decimal(5,2) NOT NULL DEFAULT 1.60,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fiscal_year` (`fiscal_year`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `service_catalogs`;
CREATE TABLE `service_catalogs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `category` enum('pressing','car_wash') NOT NULL,
  `name` varchar(191) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_catalogs_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(191) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `show_bookings`;
CREATE TABLE `show_bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `show_id` bigint(20) unsigned NOT NULL,
  `event_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(191) DEFAULT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `shows`;
CREATE TABLE `shows` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `title` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `total_capacity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shows_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `space_bookings`;
CREATE TABLE `space_bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `space_id` bigint(20) unsigned NOT NULL,
  `company_id` bigint(20) unsigned DEFAULT NULL,
  `room_id` bigint(20) unsigned DEFAULT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_phone` varchar(255) DEFAULT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `pricing_type` enum('hourly','half_day','full_day') NOT NULL DEFAULT 'full_day',
  `attendees` int(10) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `staff_advances`;
CREATE TABLE `staff_advances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `employee_id` bigint(20) unsigned DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `advance_date` date NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'Espèces',
  `reason` varchar(255) DEFAULT NULL,
  `approved_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `staff_advances_user_id_foreign` (`user_id`),
  KEY `staff_advances_approved_by_foreign` (`approved_by`),
  KEY `staff_advances_employee_id_index` (`employee_id`),
  KEY `staff_advances_hotel_id_index` (`hotel_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `staff_attendances`;
CREATE TABLE `staff_attendances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `employee_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `staff_shifts`;
CREATE TABLE `staff_shifts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
  `employee_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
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

DROP TABLE IF EXISTS `stock_items`;
CREATE TABLE `stock_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned NOT NULL DEFAULT 1,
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

DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE `stock_movements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `stock_item_id` bigint(20) unsigned NOT NULL,
  `type` enum('in','out','loss') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_stock_item_id_foreign` (`stock_item_id`),
  KEY `stock_movements_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `hotel_id` bigint(20) unsigned DEFAULT NULL,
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
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `hotels` (`id`, `name`, `city`, `deployment_mode`, `plan_type`, `monthly_fee`, `max_rooms`, `status`, `created_at`, `updated_at`) VALUES (1, 'Mon Etablissement Hotelier', 'Abidjan', 'local', 'lifetime', 0, 100, 'active', NOW(), NOW());
INSERT INTO `hotel_settings` (`id`, `hotel_id`, `hotel_name`, `address`, `phones`, `bank_accounts`, `vat_rate`, `tourist_tax_per_night`, `ticket_retention_days`, `fne_enabled`, `fne_mode`, `fne_api_url`, `fne_point_of_sale`, `payment_gateway_enabled`, `payment_gateway_provider`, `payment_gateway_mode`, `created_at`, `updated_at`) VALUES (1, 1, 'Mon Etablissement Hotelier', 'Abidjan, Cote d''Ivoire', '["","",""]', '[{"bank":"","iban":""}]', 18.00, 0, 2, 0, 'mock', 'http://54.247.95.218', 'CAISSE-01', 0, 'cinetpay', 'sandbox', NOW(), NOW());
INSERT INTO `users` (`id`, `hotel_id`, `matricule`, `name`, `email`, `password`, `must_change_password`, `created_at`, `updated_at`) VALUES (1, 1, 'ADM001', 'Administrateur Hotel', 'admin@hotel.ci', '$2y$12$F0O.NFDGC8mBreBjNu/lnOmd1wVLuRc7ctZHYKWLmVpDsGFtKD78i', 1, NOW(), NOW());
INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES (1, 'App\\Models\\User', 1);

SET FOREIGN_KEY_CHECKS=1;
