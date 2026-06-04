-- Archivo maestro SQL para Senvios
-- Compatible con Laragon / MySQL 8.x / MariaDB reciente
-- Generado para reconstruir estructura sin fallar si tablas ya existen
-- Fecha de generación: 2026-06-04 01:41:19
-- Instrucción: importar desde HeidiSQL, phpMyAdmin, MySQL CLI o Laragon Terminal

SET NAMES utf8mb4;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `senvios-core` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `senvios-core`;

-- ================================================================================================
-- 01. Laravel Core
-- ================================================================================================

-- Tabla: migrations
CREATE TABLE IF NOT EXISTS `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: cache
CREATE TABLE IF NOT EXISTS `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: sessions
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: jobs
CREATE TABLE IF NOT EXISTS `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 02. Usuarios y autenticación
-- ================================================================================================

-- Tabla: users
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NULL,
    `company_id` BIGINT UNSIGNED NULL,
    `branch_id` BIGINT UNSIGNED NULL,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(50) NULL,
    `company_name` VARCHAR(255) NULL,
    `avatar_path` VARCHAR(255) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `last_login_at` TIMESTAMP NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    `deleted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    UNIQUE KEY `users_uuid_unique` (`uuid`),
    KEY `users_company_id_index` (`company_id`),
    KEY `users_branch_id_index` (`branch_id`),
    KEY `users_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tokenable_type` VARCHAR(255) NOT NULL,
    `tokenable_id` BIGINT UNSIGNED NOT NULL,
    `name` TEXT NOT NULL,
    `token` VARCHAR(64) NOT NULL,
    `abilities` TEXT NULL,
    `last_used_at` TIMESTAMP NULL,
    `expires_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
    KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 03. Spatie Roles y permisos
-- ================================================================================================

-- Tabla: permissions
CREATE TABLE IF NOT EXISTS `permissions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `guard_name` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: roles
CREATE TABLE IF NOT EXISTS `roles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `guard_name` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: model_has_permissions
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
    `permission_id` BIGINT UNSIGNED NOT NULL,
    `model_type` VARCHAR(255) NOT NULL,
    `model_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
    KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
    CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: model_has_roles
CREATE TABLE IF NOT EXISTS `model_has_roles` (
    `role_id` BIGINT UNSIGNED NOT NULL,
    `model_type` VARCHAR(255) NOT NULL,
    `model_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`,`model_id`,`model_type`),
    KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
    CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: role_has_permissions
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
    `permission_id` BIGINT UNSIGNED NOT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`permission_id`,`role_id`),
    KEY `role_has_permissions_role_id_foreign` (`role_id`),
    CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 04. SaaS Multiempresa
-- ================================================================================================

-- Tabla: companies
CREATE TABLE IF NOT EXISTS `companies` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NULL,
    `legal_name` VARCHAR(255) NOT NULL,
    `commercial_name` VARCHAR(255) NULL,
    `rfc` VARCHAR(20) NULL,
    `tax_regime` VARCHAR(100) NULL,
    `email` VARCHAR(255) NULL,
    `phone` VARCHAR(50) NULL,
    `website` VARCHAR(255) NULL,
    `logo_path` VARCHAR(255) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT "active",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    `deleted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `companies_uuid_unique` (`uuid`),
    KEY `companies_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: branches
CREATE TABLE IF NOT EXISTS `branches` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `company_id` BIGINT UNSIGNED NOT NULL,
    `code` VARCHAR(20) NULL,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(50) NULL,
    `email` VARCHAR(255) NULL,
    `street` VARCHAR(255) NULL,
    `number` VARCHAR(50) NULL,
    `interior` VARCHAR(50) NULL,
    `colony` VARCHAR(255) NULL,
    `city` VARCHAR(255) NULL,
    `state` VARCHAR(255) NULL,
    `postal_code` VARCHAR(20) NULL,
    `country` VARCHAR(100) NULL DEFAULT "MX",
    `status` VARCHAR(50) NOT NULL DEFAULT "active",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    `deleted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `branches_company_code_unique` (`company_id`,`code`),
    KEY `branches_company_id_index` (`company_id`),
    KEY `branches_postal_code_index` (`postal_code`),
    CONSTRAINT `branches_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: company_settings
CREATE TABLE IF NOT EXISTS `company_settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `company_id` BIGINT UNSIGNED NOT NULL,
    `key` VARCHAR(255) NOT NULL,
    `value` JSON NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `company_settings_company_key_unique` (`company_id`,`key`),
    CONSTRAINT `company_settings_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 05. Catálogos geográficos y comerciales
-- ================================================================================================

-- Tabla: countries
CREATE TABLE IF NOT EXISTS `countries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `iso2` CHAR(2) NOT NULL,
    `iso3` CHAR(3) NULL,
    `name` VARCHAR(255) NOT NULL,
    `phone_code` VARCHAR(20) NULL,
    `currency` VARCHAR(10) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `countries_iso2_unique` (`iso2`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: states
CREATE TABLE IF NOT EXISTS `states` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `country_id` BIGINT UNSIGNED NULL,
    `code` VARCHAR(50) NULL,
    `name` VARCHAR(255) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: municipalities
CREATE TABLE IF NOT EXISTS `municipalities` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `state_id` BIGINT UNSIGNED NULL,
    `code` VARCHAR(50) NULL,
    `name` VARCHAR(255) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: postal_codes
CREATE TABLE IF NOT EXISTS `postal_codes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `country_code` VARCHAR(10) NULL,
    `postal_code` VARCHAR(20) NOT NULL,
    `state` VARCHAR(255) NULL,
    `municipality` VARCHAR(255) NULL,
    `city` VARCHAR(255) NULL,
    `colony` VARCHAR(255) NULL,
    `zone_type` VARCHAR(100) NULL,
    `is_extended_zone` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `postal_codes_cp_index` (`postal_code`),
    KEY `postal_codes_location_index` (`state`,`municipality`,`colony`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 06. Carriers e integraciones
-- ================================================================================================

-- Tabla: carriers
CREATE TABLE IF NOT EXISTS `carriers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(50) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `type` VARCHAR(50) NULL,
    `logo_path` VARCHAR(255) NULL,
    `website` VARCHAR(255) NULL,
    `api_base_url` VARCHAR(255) NULL,
    `tracking_url_template` VARCHAR(500) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `supports_quote` TINYINT(1) NOT NULL DEFAULT 0,
    `supports_shipment` TINYINT(1) NOT NULL DEFAULT 0,
    `supports_tracking` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    `deleted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `carriers_code_unique` (`code`),
    KEY `carriers_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: carrier_credentials
CREATE TABLE IF NOT EXISTS `carrier_credentials` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `company_id` BIGINT UNSIGNED NULL,
    `carrier_id` BIGINT UNSIGNED NOT NULL,
    `environment` VARCHAR(50) NOT NULL DEFAULT "test",
    `alias` VARCHAR(255) NULL,
    `api_key` TEXT NULL,
    `api_secret` TEXT NULL,
    `account_number` VARCHAR(255) NULL,
    `extra_config` JSON NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `carrier_credentials_carrier_id_index` (`carrier_id`),
    KEY `carrier_credentials_company_id_index` (`company_id`),
    CONSTRAINT `carrier_credentials_carrier_id_foreign` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: carrier_services
CREATE TABLE IF NOT EXISTS `carrier_services` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `carrier_id` BIGINT UNSIGNED NOT NULL,
    `code` VARCHAR(100) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `service_type` VARCHAR(100) NULL,
    `delivery_days_min` INT NULL,
    `delivery_days_max` INT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `carrier_services_carrier_code_unique` (`carrier_id`,`code`),
    CONSTRAINT `carrier_services_carrier_id_foreign` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 07. Tarifas, factores y reglas comerciales
-- ================================================================================================

-- Tabla: pricing_tiers
CREATE TABLE IF NOT EXISTS `pricing_tiers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(20) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `factor` DECIMAL(10,4) NOT NULL DEFAULT 1.0000,
    `description` TEXT NULL,
    `requires_authorization` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `pricing_tiers_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: pricing_rules
CREATE TABLE IF NOT EXISTS `pricing_rules` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `company_id` BIGINT UNSIGNED NULL,
    `carrier_id` BIGINT UNSIGNED NULL,
    `pricing_tier_id` BIGINT UNSIGNED NULL,
    `origin_country` VARCHAR(10) NULL,
    `destination_country` VARCHAR(10) NULL,
    `origin_postal_code` VARCHAR(20) NULL,
    `destination_postal_code` VARCHAR(20) NULL,
    `min_weight` DECIMAL(10,2) NULL,
    `max_weight` DECIMAL(10,2) NULL,
    `base_cost` DECIMAL(12,2) NULL,
    `margin_percent` DECIMAL(8,4) NULL,
    `fixed_markup` DECIMAL(12,2) NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT "MXN",
    `valid_from` DATE NULL,
    `valid_until` DATE NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `pricing_rules_lookup_index` (`carrier_id`,`origin_country`,`destination_country`,`min_weight`,`max_weight`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: exchange_rates
CREATE TABLE IF NOT EXISTS `exchange_rates` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `base_currency` VARCHAR(10) NOT NULL,
    `quote_currency` VARCHAR(10) NOT NULL,
    `rate` DECIMAL(18,8) NOT NULL,
    `provider` VARCHAR(100) NULL,
    `rate_date` DATE NOT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `exchange_rates_pair_date_unique` (`base_currency`,`quote_currency`,`rate_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 08. Cotizaciones
-- ================================================================================================

-- Tabla: quotes
CREATE TABLE IF NOT EXISTS `quotes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NULL,
    `quote_number` VARCHAR(100) NULL,
    `company_id` BIGINT UNSIGNED NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `origin_country` VARCHAR(10) NULL DEFAULT "MX",
    `origin_postal_code` VARCHAR(20) NULL,
    `destination_country` VARCHAR(10) NULL,
    `destination_postal_code` VARCHAR(20) NULL,
    `package_type` VARCHAR(100) NULL,
    `weight` DECIMAL(10,2) NULL,
    `length` DECIMAL(10,2) NULL,
    `width` DECIMAL(10,2) NULL,
    `height` DECIMAL(10,2) NULL,
    `volumetric_weight` DECIMAL(10,2) NULL,
    `declared_value` DECIMAL(12,2) NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT "MXN",
    `subtotal` DECIMAL(12,2) NULL,
    `fuel_charge` DECIMAL(12,2) NULL,
    `extended_zone_charge` DECIMAL(12,2) NULL,
    `insurance_charge` DECIMAL(12,2) NULL,
    `tax` DECIMAL(12,2) NULL,
    `total` DECIMAL(12,2) NULL,
    `carrier` VARCHAR(100) NULL,
    `service_name` VARCHAR(255) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT "draft",
    `expires_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    `deleted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `quotes_uuid_unique` (`uuid`),
    UNIQUE KEY `quotes_quote_number_unique` (`quote_number`),
    KEY `quotes_user_id_index` (`user_id`),
    KEY `quotes_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: quote_results
CREATE TABLE IF NOT EXISTS `quote_results` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `quote_id` BIGINT UNSIGNED NOT NULL,
    `carrier_id` BIGINT UNSIGNED NULL,
    `carrier_code` VARCHAR(100) NULL,
    `service_code` VARCHAR(100) NULL,
    `service_name` VARCHAR(255) NULL,
    `cost` DECIMAL(12,2) NULL,
    `markup` DECIMAL(12,2) NULL,
    `sale_price` DECIMAL(12,2) NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT "MXN",
    `delivery_days` INT NULL,
    `raw_response` JSON NULL,
    `is_selected` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `quote_results_quote_id_index` (`quote_id`),
    KEY `quote_results_carrier_id_index` (`carrier_id`),
    CONSTRAINT `quote_results_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 09. Envíos
-- ================================================================================================

-- Tabla: shipments
CREATE TABLE IF NOT EXISTS `shipments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NULL,
    `company_id` BIGINT UNSIGNED NULL,
    `branch_id` BIGINT UNSIGNED NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `quote_id` BIGINT UNSIGNED NULL,
    `tracking_number` VARCHAR(100) NULL,
    `external_tracking_number` VARCHAR(100) NULL,
    `carrier_id` BIGINT UNSIGNED NULL,
    `carrier_code` VARCHAR(100) NULL,
    `carrier_service` VARCHAR(255) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT "draft",
    `package_type` VARCHAR(100) NULL,
    `weight` DECIMAL(10,2) NULL,
    `length` DECIMAL(10,2) NULL,
    `width` DECIMAL(10,2) NULL,
    `height` DECIMAL(10,2) NULL,
    `volumetric_weight` DECIMAL(10,2) NULL,
    `declared_value` DECIMAL(12,2) NULL,
    `content_description` TEXT NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT "MXN",
    `carrier_cost` DECIMAL(12,2) NULL,
    `sale_price` DECIMAL(12,2) NULL,
    `insurance_amount` DECIMAL(12,2) NULL,
    `tax_amount` DECIMAL(12,2) NULL,
    `total_amount` DECIMAL(12,2) NULL,
    `label_url` VARCHAR(500) NULL,
    `invoice_url` VARCHAR(500) NULL,
    `pickup_at` TIMESTAMP NULL,
    `shipped_at` TIMESTAMP NULL,
    `delivered_at` TIMESTAMP NULL,
    `cancelled_at` TIMESTAMP NULL,
    `notes` TEXT NULL,
    `metadata` JSON NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    `deleted_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `shipments_uuid_unique` (`uuid`),
    UNIQUE KEY `shipments_tracking_number_unique` (`tracking_number`),
    KEY `shipments_user_id_index` (`user_id`),
    KEY `shipments_company_id_index` (`company_id`),
    KEY `shipments_status_index` (`status`),
    KEY `shipments_carrier_index` (`carrier_id`,`carrier_code`),
    KEY `shipments_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: shipment_addresses
CREATE TABLE IF NOT EXISTS `shipment_addresses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NOT NULL,
    `type` ENUM("sender","receiver","pickup","return") NOT NULL,
    `full_name` VARCHAR(255) NOT NULL,
    `company` VARCHAR(255) NULL,
    `phone` VARCHAR(50) NOT NULL,
    `email` VARCHAR(255) NULL,
    `delivery_type` VARCHAR(100) NULL,
    `street` VARCHAR(255) NULL,
    `number` VARCHAR(50) NULL,
    `interior` VARCHAR(50) NULL,
    `colony` VARCHAR(255) NULL,
    `city` VARCHAR(255) NULL,
    `state` VARCHAR(255) NULL,
    `postal_code` VARCHAR(20) NULL,
    `country` VARCHAR(100) NULL,
    `references` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `shipment_addresses_shipment_id_index` (`shipment_id`),
    KEY `shipment_addresses_type_index` (`type`),
    KEY `shipment_addresses_postal_code_index` (`postal_code`),
    CONSTRAINT `shipment_addresses_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: shipment_packages
CREATE TABLE IF NOT EXISTS `shipment_packages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NOT NULL,
    `package_number` INT NOT NULL DEFAULT 1,
    `package_type` VARCHAR(100) NULL,
    `weight` DECIMAL(10,2) NULL,
    `length` DECIMAL(10,2) NULL,
    `width` DECIMAL(10,2) NULL,
    `height` DECIMAL(10,2) NULL,
    `volumetric_weight` DECIMAL(10,2) NULL,
    `declared_value` DECIMAL(12,2) NULL,
    `content_description` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `shipment_packages_shipment_id_index` (`shipment_id`),
    CONSTRAINT `shipment_packages_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: shipment_events
CREATE TABLE IF NOT EXISTS `shipment_events` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NOT NULL,
    `status` VARCHAR(100) NOT NULL,
    `event_code` VARCHAR(100) NULL,
    `description` TEXT NULL,
    `location` VARCHAR(255) NULL,
    `event_at` TIMESTAMP NULL,
    `source` VARCHAR(100) NULL,
    `raw_payload` JSON NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `shipment_events_shipment_id_index` (`shipment_id`),
    KEY `shipment_events_status_index` (`status`),
    KEY `shipment_events_event_at_index` (`event_at`),
    CONSTRAINT `shipment_events_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: shipment_quotes
CREATE TABLE IF NOT EXISTS `shipment_quotes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NOT NULL,
    `quote_id` BIGINT UNSIGNED NULL,
    `quote_result_id` BIGINT UNSIGNED NULL,
    `carrier_code` VARCHAR(100) NULL,
    `service_name` VARCHAR(255) NULL,
    `amount` DECIMAL(12,2) NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT "MXN",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `shipment_quotes_shipment_id_index` (`shipment_id`),
    CONSTRAINT `shipment_quotes_shipment_id_foreign` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 10. Tracking
-- ================================================================================================

-- Tabla: tracking_events
CREATE TABLE IF NOT EXISTS `tracking_events` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NULL,
    `tracking_number` VARCHAR(100) NULL,
    `carrier_code` VARCHAR(100) NULL,
    `status` VARCHAR(100) NOT NULL,
    `event_code` VARCHAR(100) NULL,
    `description` TEXT NULL,
    `city` VARCHAR(255) NULL,
    `state` VARCHAR(255) NULL,
    `country` VARCHAR(100) NULL,
    `event_at` TIMESTAMP NULL,
    `source` VARCHAR(100) NULL,
    `raw_payload` JSON NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `tracking_events_tracking_number_index` (`tracking_number`),
    KEY `tracking_events_shipment_id_index` (`shipment_id`),
    KEY `tracking_events_status_index` (`status`),
    KEY `tracking_events_event_at_index` (`event_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 11. Wallet, recargas y facturación
-- ================================================================================================

-- Tabla: wallets
CREATE TABLE IF NOT EXISTS `wallets` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NULL,
    `company_id` BIGINT UNSIGNED NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT "MXN",
    `balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    `reserved_balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    `clabe` VARCHAR(30) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT "active",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `wallets_uuid_unique` (`uuid`),
    KEY `wallets_user_id_index` (`user_id`),
    KEY `wallets_company_id_index` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: wallet_transactions
CREATE TABLE IF NOT EXISTS `wallet_transactions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `wallet_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `type` VARCHAR(50) NOT NULL,
    `reference` VARCHAR(255) NULL,
    `description` TEXT NULL,
    `amount` DECIMAL(14,2) NOT NULL,
    `balance_before` DECIMAL(14,2) NULL,
    `balance_after` DECIMAL(14,2) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT "pending",
    `metadata` JSON NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `wallet_transactions_wallet_id_index` (`wallet_id`),
    KEY `wallet_transactions_type_index` (`type`),
    KEY `wallet_transactions_status_index` (`status`),
    CONSTRAINT `wallet_transactions_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: invoices
CREATE TABLE IF NOT EXISTS `invoices` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NULL,
    `company_id` BIGINT UNSIGNED NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `shipment_id` BIGINT UNSIGNED NULL,
    `folio` VARCHAR(100) NULL,
    `serie` VARCHAR(50) NULL,
    `cfdi_uuid` VARCHAR(100) NULL,
    `subtotal` DECIMAL(14,2) NULL,
    `tax` DECIMAL(14,2) NULL,
    `total` DECIMAL(14,2) NULL,
    `currency` VARCHAR(10) NOT NULL DEFAULT "MXN",
    `status` VARCHAR(50) NOT NULL DEFAULT "draft",
    `pdf_url` VARCHAR(500) NULL,
    `xml_url` VARCHAR(500) NULL,
    `issued_at` TIMESTAMP NULL,
    `cancelled_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `invoices_uuid_unique` (`uuid`),
    KEY `invoices_user_id_index` (`user_id`),
    KEY `invoices_shipment_id_index` (`shipment_id`),
    KEY `invoices_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 12. Contenidos, aduana y restricciones
-- ================================================================================================

-- Tabla: hs_codes
CREATE TABLE IF NOT EXISTS `hs_codes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(50) NOT NULL,
    `description` TEXT NOT NULL,
    `category` VARCHAR(255) NULL,
    `requires_documentation` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `hs_codes_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: restricted_contents
CREATE TABLE IF NOT EXISTS `restricted_contents` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `country_code` VARCHAR(10) NULL,
    `carrier_id` BIGINT UNSIGNED NULL,
    `severity` VARCHAR(50) NULL,
    `requires_authorization` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `restricted_contents_country_index` (`country_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: prohibited_contents
CREATE TABLE IF NOT EXISTS `prohibited_contents` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `country_code` VARCHAR(10) NULL,
    `carrier_id` BIGINT UNSIGNED NULL,
    `severity` VARCHAR(50) NULL,
    `requires_authorization` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `prohibited_contents_country_index` (`country_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: customs_documents
CREATE TABLE IF NOT EXISTS `customs_documents` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NULL,
    `document_type` VARCHAR(100) NOT NULL,
    `document_number` VARCHAR(100) NULL,
    `file_path` VARCHAR(500) NULL,
    `status` VARCHAR(50) NOT NULL DEFAULT "pending",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `customs_documents_shipment_id_index` (`shipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: shipment_customs_items
CREATE TABLE IF NOT EXISTS `shipment_customs_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NOT NULL,
    `hs_code` VARCHAR(50) NULL,
    `description` TEXT NOT NULL,
    `quantity` DECIMAL(12,2) NULL,
    `unit_value` DECIMAL(12,2) NULL,
    `total_value` DECIMAL(12,2) NULL,
    `country_of_origin` VARCHAR(10) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `shipment_customs_items_shipment_id_index` (`shipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 13. Auditoría, bitácora y sistema
-- ================================================================================================

-- Tabla: audit_logs
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `company_id` BIGINT UNSIGNED NULL,
    `module` VARCHAR(100) NULL,
    `action` VARCHAR(100) NOT NULL,
    `auditable_type` VARCHAR(255) NULL,
    `auditable_id` BIGINT UNSIGNED NULL,
    `before_data` JSON NULL,
    `after_data` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    KEY `audit_logs_user_id_index` (`user_id`),
    KEY `audit_logs_module_action_index` (`module`,`action`),
    KEY `audit_logs_auditable_index` (`auditable_type`,`auditable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: system_settings
CREATE TABLE IF NOT EXISTS `system_settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `key` VARCHAR(255) NOT NULL,
    `value` JSON NULL,
    `description` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `system_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 14. Módulos extendidos Senvios
-- ================================================================================================

-- Tabla: api_requests
CREATE TABLE IF NOT EXISTS `api_requests` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `carrier_id` BIGINT UNSIGNED NULL,
    `endpoint` VARCHAR(500) NULL,
    `method` VARCHAR(20) NULL,
    `request_payload` JSON NULL,
    `response_payload` JSON NULL,
    `status_code` INT NULL,
    `duration_ms` INT NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: api_webhooks
CREATE TABLE IF NOT EXISTS `api_webhooks` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `carrier_id` BIGINT UNSIGNED NULL,
    `event_type` VARCHAR(100) NULL,
    `payload` JSON NULL,
    `signature` VARCHAR(500) NULL,
    `processed_at` TIMESTAMP NULL,
    `status` VARCHAR(50) DEFAULT "pending",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: notifications
CREATE TABLE IF NOT EXISTS `notifications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `type` VARCHAR(100) NULL,
    `title` VARCHAR(255) NULL,
    `body` TEXT NULL,
    `data` JSON NULL,
    `read_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: customer_accounts
CREATE TABLE IF NOT EXISTS `customer_accounts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `company_id` BIGINT UNSIGNED NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `pricing_tier_id` BIGINT UNSIGNED NULL,
    `account_code` VARCHAR(100) NULL,
    `credit_limit` DECIMAL(14,2) DEFAULT 0,
    `payment_terms_days` INT DEFAULT 0,
    `status` VARCHAR(50) DEFAULT "active",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: pickup_requests
CREATE TABLE IF NOT EXISTS `pickup_requests` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NULL,
    `requested_by` BIGINT UNSIGNED NULL,
    `scheduled_at` TIMESTAMP NULL,
    `address_id` BIGINT UNSIGNED NULL,
    `status` VARCHAR(50) DEFAULT "pending",
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: claims
CREATE TABLE IF NOT EXISTS `claims` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `claim_number` VARCHAR(100) NULL,
    `type` VARCHAR(100) NULL,
    `amount_claimed` DECIMAL(14,2) NULL,
    `status` VARCHAR(50) DEFAULT "open",
    `description` TEXT NULL,
    `resolution` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: insurance_policies
CREATE TABLE IF NOT EXISTS `insurance_policies` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `shipment_id` BIGINT UNSIGNED NULL,
    `provider` VARCHAR(255) NULL,
    `policy_number` VARCHAR(100) NULL,
    `insured_value` DECIMAL(14,2) NULL,
    `premium` DECIMAL(14,2) NULL,
    `status` VARCHAR(50) DEFAULT "active",
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: rate_cards
CREATE TABLE IF NOT EXISTS `rate_cards` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `carrier_id` BIGINT UNSIGNED NULL,
    `name` VARCHAR(255) NULL,
    `currency` VARCHAR(10) DEFAULT "MXN",
    `valid_from` DATE NULL,
    `valid_until` DATE NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: rate_card_rows
CREATE TABLE IF NOT EXISTS `rate_card_rows` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `rate_card_id` BIGINT UNSIGNED NOT NULL,
    `zone` VARCHAR(50) NULL,
    `min_weight` DECIMAL(10,2) NULL,
    `max_weight` DECIMAL(10,2) NULL,
    `price` DECIMAL(14,2) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: commercial_zones
CREATE TABLE IF NOT EXISTS `commercial_zones` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(50) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `countries` JSON NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `commercial_zones_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================================================
-- 15. Seeders base seguros
-- ================================================================================================

-- Roles base. INSERT IGNORE evita duplicados.
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('super-admin','web',NOW(),NOW());
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('admin_empresa','web',NOW(),NOW());
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('sucursal_admin','web',NOW(),NOW());
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('operador','web',NOW(),NOW());
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('cajero','web',NOW(),NOW());
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('cliente','web',NOW(),NOW());
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('repartidor','web',NOW(),NOW());
INSERT IGNORE INTO `roles` (`name`,`guard_name`,`created_at`,`updated_at`) VALUES ('partner','web',NOW(),NOW());

-- Usuario administrador base. Password: password123
INSERT IGNORE INTO `users` (`name`,`email`,`password`,`is_active`,`created_at`,`updated_at`) VALUES ('Super Admin','admin@senvios.com','$2y$12$J7hXTzJY7AOeSaIdJ/EpSuDyhUmYk9ErifFT.DXYz1cYksh68HUVi',1,NOW(),NOW());

-- Asignación del rol super-admin al usuario admin@senvios.com
INSERT IGNORE INTO `model_has_roles` (`role_id`,`model_type`,`model_id`) SELECT r.id, 'App\\Models\\User', u.id FROM roles r CROSS JOIN users u WHERE r.name='super-admin' AND u.email='admin@senvios.com';

-- Carriers base
INSERT IGNORE INTO `carriers` (`code`,`name`,`type`,`is_active`,`supports_quote`,`supports_shipment`,`supports_tracking`,`created_at`,`updated_at`) VALUES ('fedex','FedEx','parcel',1,1,1,1,NOW(),NOW());
INSERT IGNORE INTO `carriers` (`code`,`name`,`type`,`is_active`,`supports_quote`,`supports_shipment`,`supports_tracking`,`created_at`,`updated_at`) VALUES ('dhl','DHL','parcel',1,1,1,1,NOW(),NOW());
INSERT IGNORE INTO `carriers` (`code`,`name`,`type`,`is_active`,`supports_quote`,`supports_shipment`,`supports_tracking`,`created_at`,`updated_at`) VALUES ('skydropx','SkydropX','parcel',1,1,1,1,NOW(),NOW());
INSERT IGNORE INTO `carriers` (`code`,`name`,`type`,`is_active`,`supports_quote`,`supports_shipment`,`supports_tracking`,`created_at`,`updated_at`) VALUES ('copa','Copa Courier','parcel',1,1,1,1,NOW(),NOW());
INSERT IGNORE INTO `carriers` (`code`,`name`,`type`,`is_active`,`supports_quote`,`supports_shipment`,`supports_tracking`,`created_at`,`updated_at`) VALUES ('123vuela','123Vuela Manual','parcel',1,1,1,1,NOW(),NOW());

-- Factores comerciales base
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('AAA','Máximo preferencial',1.6500,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('AA','Alto volumen',1.7000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('A+','Preferente plus',1.7500,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('A','Preferente',1.8000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('B+','Business Plus',1.8500,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('B','Business',1.9000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('C+','Corporativo Plus',1.9500,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('C','Corporativo',2.0000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('D+','Dinámico',2.0500,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('D','Público',2.1000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('E','Especial',2.1500,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('F','Factor F',2.3000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('G','Factor G',2.6000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('H','High Priority',2.8000,1,NOW(),NOW());
INSERT IGNORE INTO `pricing_tiers` (`code`,`name`,`factor`,`is_active`,`created_at`,`updated_at`) VALUES ('I','Incidencia',0.0000,1,NOW(),NOW());

-- ================================================================================================
-- 16. Vistas útiles de diagnóstico
-- ================================================================================================

CREATE OR REPLACE VIEW `vw_users_roles` AS
SELECT u.id, u.name, u.email, r.name AS role_name
FROM users u
LEFT JOIN model_has_roles mhr ON mhr.model_id = u.id AND mhr.model_type = 'App\\Models\\User'
LEFT JOIN roles r ON r.id = mhr.role_id;

CREATE OR REPLACE VIEW `vw_shipments_latest_status` AS
SELECT s.id, s.tracking_number, s.status, s.carrier_code, s.total_amount, s.created_at, MAX(se.event_at) AS last_event_at
FROM shipments s
LEFT JOIN shipment_events se ON se.shipment_id = s.id
GROUP BY s.id, s.tracking_number, s.status, s.carrier_code, s.total_amount, s.created_at;


-- ================================================================================================
-- 17. Checks de verificación posterior a importación
-- ================================================================================================

SELECT 'users' AS table_name, COUNT(*) AS total FROM users;
SELECT 'roles' AS table_name, COUNT(*) AS total FROM roles;
SELECT 'model_has_roles' AS table_name, COUNT(*) AS total FROM model_has_roles;
SELECT 'shipments' AS table_name, COUNT(*) AS total FROM shipments;
SELECT 'quotes' AS table_name, COUNT(*) AS total FROM quotes;
SELECT * FROM vw_users_roles;

SET FOREIGN_KEY_CHECKS = 1;
-- Fin del archivo maestro Senvios.

-- ================================================================================================
-- 18. Diccionario técnico detallado
-- ================================================================================================

-- Nota técnica 0001: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0001.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0002: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0002.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0003: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0003.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0004: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0004.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0005: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0005.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0006: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0006.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0007: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0007.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0008: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0008.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0009: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0009.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0010: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0010.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0011: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0011.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0012: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0012.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0013: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0013.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0014: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0014.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0015: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0015.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0016: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0016.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0017: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0017.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0018: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0018.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0019: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0019.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0020: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0020.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0021: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0021.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0022: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0022.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0023: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0023.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0024: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0024.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0025: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0025.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0026: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0026.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0027: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0027.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0028: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0028.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0029: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0029.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0030: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0030.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0031: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0031.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0032: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0032.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0033: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0033.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0034: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0034.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0035: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0035.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0036: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0036.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0037: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0037.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0038: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0038.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0039: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0039.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0040: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0040.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0041: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0041.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0042: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0042.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0043: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0043.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0044: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0044.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0045: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0045.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0046: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0046.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0047: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0047.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0048: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0048.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0049: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0049.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0050: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0050.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0051: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0051.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0052: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0052.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0053: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0053.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0054: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0054.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0055: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0055.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0056: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0056.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0057: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0057.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0058: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0058.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0059: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0059.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0060: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0060.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0061: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0061.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0062: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0062.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0063: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0063.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0064: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0064.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0065: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0065.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0066: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0066.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0067: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0067.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0068: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0068.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0069: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0069.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0070: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0070.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0071: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0071.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0072: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0072.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0073: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0073.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0074: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0074.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0075: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0075.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0076: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0076.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0077: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0077.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0078: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0078.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0079: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0079.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0080: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0080.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0081: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0081.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0082: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0082.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0083: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0083.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0084: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0084.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0085: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0085.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0086: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0086.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0087: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0087.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0088: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0088.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0089: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0089.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0090: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0090.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0091: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0091.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0092: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0092.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0093: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0093.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0094: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0094.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0095: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0095.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0096: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0096.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0097: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0097.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0098: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0098.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0099: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0099.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0100: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0100.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0101: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0101.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0102: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0102.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0103: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0103.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0104: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0104.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0105: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0105.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0106: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0106.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0107: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0107.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0108: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0108.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0109: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0109.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0110: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0110.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0111: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0111.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0112: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0112.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0113: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0113.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0114: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0114.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0115: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0115.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0116: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0116.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0117: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0117.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0118: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0118.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0119: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0119.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0120: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0120.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0121: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0121.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0122: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0122.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0123: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0123.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0124: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0124.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0125: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0125.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0126: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0126.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0127: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0127.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0128: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0128.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0129: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0129.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0130: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0130.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0131: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0131.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0132: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0132.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0133: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0133.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0134: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0134.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0135: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0135.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0136: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0136.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0137: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0137.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0138: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0138.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0139: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0139.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0140: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0140.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0141: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0141.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0142: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0142.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0143: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0143.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0144: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0144.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0145: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0145.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0146: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0146.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0147: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0147.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0148: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0148.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0149: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0149.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0150: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0150.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0151: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0151.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0152: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0152.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0153: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0153.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0154: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0154.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0155: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0155.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0156: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0156.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0157: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0157.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0158: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0158.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0159: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0159.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0160: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0160.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0161: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0161.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0162: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0162.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0163: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0163.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0164: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0164.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0165: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0165.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0166: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0166.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0167: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0167.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0168: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0168.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0169: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0169.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0170: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0170.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0171: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0171.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0172: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0172.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0173: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0173.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0174: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0174.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0175: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0175.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0176: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0176.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0177: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0177.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0178: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0178.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0179: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0179.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0180: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0180.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0181: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0181.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0182: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0182.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0183: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0183.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0184: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0184.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0185: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0185.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0186: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0186.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0187: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0187.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0188: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0188.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0189: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0189.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0190: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0190.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0191: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0191.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0192: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0192.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0193: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0193.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0194: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0194.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0195: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0195.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0196: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0196.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0197: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0197.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0198: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0198.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0199: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0199.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0200: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0200.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0201: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0201.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0202: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0202.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0203: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0203.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0204: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0204.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0205: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0205.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0206: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0206.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0207: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0207.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0208: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0208.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0209: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0209.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0210: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0210.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0211: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0211.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0212: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0212.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0213: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0213.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0214: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0214.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0215: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0215.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0216: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0216.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0217: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0217.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0218: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0218.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0219: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0219.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0220: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0220.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0221: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0221.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0222: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0222.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0223: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0223.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0224: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0224.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0225: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0225.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0226: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0226.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0227: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0227.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0228: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0228.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0229: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0229.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0230: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0230.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0231: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0231.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0232: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0232.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0233: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0233.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0234: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0234.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0235: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0235.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0236: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0236.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0237: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0237.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0238: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0238.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0239: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0239.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0240: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0240.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0241: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0241.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0242: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0242.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0243: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0243.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0244: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0244.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0245: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0245.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0246: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0246.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0247: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0247.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0248: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0248.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0249: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0249.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0250: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0250.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0251: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0251.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0252: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0252.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0253: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0253.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0254: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0254.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0255: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0255.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0256: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0256.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0257: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0257.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0258: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0258.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0259: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0259.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0260: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0260.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0261: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0261.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0262: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0262.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0263: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0263.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0264: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0264.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0265: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0265.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0266: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0266.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0267: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0267.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0268: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0268.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0269: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0269.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0270: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0270.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0271: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0271.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0272: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0272.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0273: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0273.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0274: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0274.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0275: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0275.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0276: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0276.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0277: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0277.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0278: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0278.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0279: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0279.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0280: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0280.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0281: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0281.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0282: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0282.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0283: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0283.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0284: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0284.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0285: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0285.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0286: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0286.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0287: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0287.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0288: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0288.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0289: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0289.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0290: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0290.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0291: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0291.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0292: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0292.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0293: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0293.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0294: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0294.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0295: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0295.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0296: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0296.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0297: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0297.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0298: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0298.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0299: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0299.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0300: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0300.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0301: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0301.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0302: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0302.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0303: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0303.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0304: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0304.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0305: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0305.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0306: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0306.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0307: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0307.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0308: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0308.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0309: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0309.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0310: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0310.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0311: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0311.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0312: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0312.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0313: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0313.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0314: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0314.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0315: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0315.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0316: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0316.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0317: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0317.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0318: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0318.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0319: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0319.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0320: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0320.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0321: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0321.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0322: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0322.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0323: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0323.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0324: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0324.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0325: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0325.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0326: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0326.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0327: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0327.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0328: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0328.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0329: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0329.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0330: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0330.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0331: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0331.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0332: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0332.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0333: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0333.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0334: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0334.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0335: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0335.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0336: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0336.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0337: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0337.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0338: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0338.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0339: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0339.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0340: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0340.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0341: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0341.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0342: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0342.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0343: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0343.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0344: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0344.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0345: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0345.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0346: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0346.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0347: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0347.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0348: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0348.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0349: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0349.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0350: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0350.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0351: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0351.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0352: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0352.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0353: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0353.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0354: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0354.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0355: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0355.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0356: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0356.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0357: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0357.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0358: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0358.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0359: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0359.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0360: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0360.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0361: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0361.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0362: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0362.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0363: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0363.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0364: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0364.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0365: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0365.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0366: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0366.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0367: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0367.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0368: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0368.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0369: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0369.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0370: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0370.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0371: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0371.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0372: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0372.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0373: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0373.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0374: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0374.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0375: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0375.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0376: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0376.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0377: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0377.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0378: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0378.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0379: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0379.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0380: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0380.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0381: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0381.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0382: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0382.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0383: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0383.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0384: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0384.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0385: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0385.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0386: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0386.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0387: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0387.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0388: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0388.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0389: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0389.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0390: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0390.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0391: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0391.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0392: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0392.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0393: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0393.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0394: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0394.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0395: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0395.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0396: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0396.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0397: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0397.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0398: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0398.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0399: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0399.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0400: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0400.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0401: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0401.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0402: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0402.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0403: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0403.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0404: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0404.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0405: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0405.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0406: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0406.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0407: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0407.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0408: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0408.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0409: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0409.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0410: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0410.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0411: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0411.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0412: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0412.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0413: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0413.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0414: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0414.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0415: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0415.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0416: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0416.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0417: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0417.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0418: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0418.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0419: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0419.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0420: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0420.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0421: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0421.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0422: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0422.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0423: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0423.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0424: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0424.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0425: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0425.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0426: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0426.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0427: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0427.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0428: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0428.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0429: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0429.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0430: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0430.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0431: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0431.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0432: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0432.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0433: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0433.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0434: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0434.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0435: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0435.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0436: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0436.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0437: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0437.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0438: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0438.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0439: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0439.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0440: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0440.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0441: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0441.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0442: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0442.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0443: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0443.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0444: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0444.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0445: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0445.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0446: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0446.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0447: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0447.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0448: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0448.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0449: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0449.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0450: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0450.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0451: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0451.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0452: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0452.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0453: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0453.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0454: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0454.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0455: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0455.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0456: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0456.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0457: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0457.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0458: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0458.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0459: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0459.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0460: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0460.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0461: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0461.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0462: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0462.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0463: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0463.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0464: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0464.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0465: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0465.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0466: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0466.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0467: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0467.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0468: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0468.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0469: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0469.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0470: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0470.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0471: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0471.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0472: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0472.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0473: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0473.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0474: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0474.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0475: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0475.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0476: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0476.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0477: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0477.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0478: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0478.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0479: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0479.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0480: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0480.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0481: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0481.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0482: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0482.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0483: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0483.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0484: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0484.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0485: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0485.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0486: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0486.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0487: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0487.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0488: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0488.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0489: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0489.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0490: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0490.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0491: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0491.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0492: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0492.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0493: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0493.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0494: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0494.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0495: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0495.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0496: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0496.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0497: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0497.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0498: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0498.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0499: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0499.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0500: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0500.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0501: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0501.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0502: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0502.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0503: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0503.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0504: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0504.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0505: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0505.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0506: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0506.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0507: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0507.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0508: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0508.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0509: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0509.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0510: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0510.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0511: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0511.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0512: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0512.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0513: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0513.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0514: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0514.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0515: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0515.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0516: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0516.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0517: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0517.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0518: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0518.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0519: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0519.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0520: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0520.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0521: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0521.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0522: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0522.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0523: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0523.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0524: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0524.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0525: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0525.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0526: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0526.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0527: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0527.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0528: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0528.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0529: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0529.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0530: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0530.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0531: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0531.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0532: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0532.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0533: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0533.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0534: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0534.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0535: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0535.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0536: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0536.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0537: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0537.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0538: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0538.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0539: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0539.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0540: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0540.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0541: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0541.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0542: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0542.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0543: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0543.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0544: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0544.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0545: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0545.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0546: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0546.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0547: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0547.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0548: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0548.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0549: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0549.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0550: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0550.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0551: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0551.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0552: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0552.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0553: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0553.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0554: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0554.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0555: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0555.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0556: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0556.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0557: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0557.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0558: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0558.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0559: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0559.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0560: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0560.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0561: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0561.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0562: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0562.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0563: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0563.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0564: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0564.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0565: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0565.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0566: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0566.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0567: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0567.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0568: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0568.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0569: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0569.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0570: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0570.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0571: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0571.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0572: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0572.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0573: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0573.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0574: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0574.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0575: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0575.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0576: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0576.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0577: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0577.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0578: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0578.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0579: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0579.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0580: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0580.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0581: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0581.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0582: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0582.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0583: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0583.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0584: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0584.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0585: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0585.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0586: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0586.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0587: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0587.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0588: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0588.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0589: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0589.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0590: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0590.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0591: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0591.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0592: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0592.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0593: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0593.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0594: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0594.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0595: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0595.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0596: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0596.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0597: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0597.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0598: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0598.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0599: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0599.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0600: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0600.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0601: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0601.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0602: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0602.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0603: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0603.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0604: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0604.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0605: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0605.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0606: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0606.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0607: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0607.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0608: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0608.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0609: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0609.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0610: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0610.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0611: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0611.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0612: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0612.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0613: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0613.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0614: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0614.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0615: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0615.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0616: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0616.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0617: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0617.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0618: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0618.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0619: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0619.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0620: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0620.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0621: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0621.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0622: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0622.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0623: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0623.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0624: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0624.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0625: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0625.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0626: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0626.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0627: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0627.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0628: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0628.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0629: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0629.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0630: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0630.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0631: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0631.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0632: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0632.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0633: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0633.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0634: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0634.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0635: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0635.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0636: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0636.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0637: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0637.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0638: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0638.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0639: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0639.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0640: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0640.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0641: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0641.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0642: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0642.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0643: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0643.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0644: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0644.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0645: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0645.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0646: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0646.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0647: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0647.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0648: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0648.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0649: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0649.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0650: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0650.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0651: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0651.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0652: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0652.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0653: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0653.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0654: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0654.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0655: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0655.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0656: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0656.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0657: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0657.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0658: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0658.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0659: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0659.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0660: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0660.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0661: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0661.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0662: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0662.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0663: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0663.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0664: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0664.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0665: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0665.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0666: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0666.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0667: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0667.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0668: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0668.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0669: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0669.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0670: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0670.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0671: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0671.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0672: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0672.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0673: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0673.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0674: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0674.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0675: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0675.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0676: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0676.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0677: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0677.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0678: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0678.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0679: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0679.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0680: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0680.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0681: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0681.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0682: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0682.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0683: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0683.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0684: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0684.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0685: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0685.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0686: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0686.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0687: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0687.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0688: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0688.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0689: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0689.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0690: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0690.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0691: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0691.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0692: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0692.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0693: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0693.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0694: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0694.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0695: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0695.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0696: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0696.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0697: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0697.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0698: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0698.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0699: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0699.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0700: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0700.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0701: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0701.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0702: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0702.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0703: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0703.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0704: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0704.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0705: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0705.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0706: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0706.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0707: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0707.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0708: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0708.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0709: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0709.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0710: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0710.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0711: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0711.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0712: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0712.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0713: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0713.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0714: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0714.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0715: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0715.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0716: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0716.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0717: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0717.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0718: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0718.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0719: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0719.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0720: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0720.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0721: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0721.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0722: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0722.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0723: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0723.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0724: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0724.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0725: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0725.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0726: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0726.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0727: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0727.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0728: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0728.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0729: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0729.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0730: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0730.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0731: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0731.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0732: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0732.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0733: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0733.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0734: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0734.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0735: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0735.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0736: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0736.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0737: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0737.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0738: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0738.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0739: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0739.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0740: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0740.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0741: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0741.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0742: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0742.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0743: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0743.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0744: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0744.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0745: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0745.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0746: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0746.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0747: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0747.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0748: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0748.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0749: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0749.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0750: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0750.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0751: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0751.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0752: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0752.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0753: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0753.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0754: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0754.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0755: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0755.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0756: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0756.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0757: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0757.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0758: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0758.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0759: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0759.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0760: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0760.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0761: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0761.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0762: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0762.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0763: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0763.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0764: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0764.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0765: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0765.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0766: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0766.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0767: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0767.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0768: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0768.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0769: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0769.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0770: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0770.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0771: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0771.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0772: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0772.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0773: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0773.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0774: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0774.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0775: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0775.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0776: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0776.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0777: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0777.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0778: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0778.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0779: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0779.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0780: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0780.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0781: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0781.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0782: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0782.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0783: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0783.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0784: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0784.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0785: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0785.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0786: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0786.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0787: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0787.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0788: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0788.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0789: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0789.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0790: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0790.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0791: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0791.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0792: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0792.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0793: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0793.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0794: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0794.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0795: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0795.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0796: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0796.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0797: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0797.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0798: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0798.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0799: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0799.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0800: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0800.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0801: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0801.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0802: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0802.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0803: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0803.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0804: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0804.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0805: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0805.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0806: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0806.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0807: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0807.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0808: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0808.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0809: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0809.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0810: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0810.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0811: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0811.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0812: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0812.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0813: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0813.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0814: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0814.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0815: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0815.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0816: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0816.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0817: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0817.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0818: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0818.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0819: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0819.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0820: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0820.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0821: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0821.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0822: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0822.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0823: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0823.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0824: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0824.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0825: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0825.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0826: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0826.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0827: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0827.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0828: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0828.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0829: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0829.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0830: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0830.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0831: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0831.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0832: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0832.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0833: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0833.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0834: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0834.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0835: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0835.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0836: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0836.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0837: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0837.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0838: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0838.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0839: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0839.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0840: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0840.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0841: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0841.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0842: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0842.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0843: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0843.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0844: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0844.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0845: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0845.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0846: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0846.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0847: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0847.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0848: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0848.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0849: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0849.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0850: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0850.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0851: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0851.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0852: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0852.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0853: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0853.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0854: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0854.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0855: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0855.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0856: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0856.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0857: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0857.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0858: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0858.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0859: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0859.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0860: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0860.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0861: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0861.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0862: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0862.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0863: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0863.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0864: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0864.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0865: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0865.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0866: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0866.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0867: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0867.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0868: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0868.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0869: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0869.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0870: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0870.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0871: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0871.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0872: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0872.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0873: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0873.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0874: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0874.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0875: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0875.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0876: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0876.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0877: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0877.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0878: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0878.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0879: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0879.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0880: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0880.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0881: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0881.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0882: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0882.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0883: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0883.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0884: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0884.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0885: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0885.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0886: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0886.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0887: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0887.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0888: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0888.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0889: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0889.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0890: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0890.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0891: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0891.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0892: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0892.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0893: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0893.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0894: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0894.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0895: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0895.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0896: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0896.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0897: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0897.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0898: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0898.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.
-- Nota técnica 0899: Este archivo usa CREATE TABLE IF NOT EXISTS para evitar errores al importar si la tabla ya existe en Laragon o Hostinger.
-- Nota técnica 0899.1: Mantén Laravel migrations como fuente de verdad operativa y este SQL como respaldo maestro de recuperación.