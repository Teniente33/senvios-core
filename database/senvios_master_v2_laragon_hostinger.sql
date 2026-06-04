-- ============================================================
-- Senvios Master SQL V2
-- Base de datos: senvios-core
-- Generado: 2026-06-04 01:52:30
-- Motor: MySQL 8 / MariaDB compatible / Laragon / Hostinger
-- Modo: idempotente en tablas y constraints principales
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================

-- Senvios Core - 100 tablas normalizadas 3FN
-- Base de datos: senvios-core
-- Generado para MySQL 8 / MariaDB compatible / Laravel
-- Nota: se renombraron tablas duplicadas del bloque 51-100 para evitar choques:
--   document_types => customs_document_types
--   carrier_accounts => integration_carrier_accounts
--   carrier_credentials => integration_carrier_credentials
--   carrier_services => integration_carrier_services
--   rate_cards => advanced_rate_cards
--   shipment_documents => operational_shipment_documents
--   audit_logs => system_audit_logs
-- Las FK a tablas no incluidas en los 100 documentos se dejan como campos indexados sin constraint.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `senvios-core` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `senvios-core`;



-- Tabla 1: companies
CREATE TABLE IF NOT EXISTS `companies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `legal_name` VARCHAR(180) NOT NULL,
  `trade_name` VARCHAR(120) NOT NULL,
  `tax_id` VARCHAR(20) NULL,
  `country_id` BIGINT UNSIGNED NULL,
  `status` ENUM('active','suspended','inactive') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_companies_country_id` (`country_id`),
  KEY `idx_companies_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 2: branches
CREATE TABLE IF NOT EXISTS `branches` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `code` VARCHAR(30) NOT NULL,
  `address_id` BIGINT UNSIGNED NULL,
  `is_main` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_branches_company_id` (`company_id`),
  KEY `idx_branches_address_id` (`address_id`),
  KEY `idx_branches_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 3: users
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL,
  `status` ENUM('active','inactive','blocked') NOT NULL DEFAULT 'active',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `idx_users_company_id` (`company_id`),
  KEY `idx_users_branch_id` (`branch_id`),
  KEY `idx_users_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 4: roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(80) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL DEFAULT 'web',
  `slug` VARCHAR(80) NULL,
  `description` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`),
  KEY `idx_roles_company_id` (`company_id`),
  KEY `idx_roles_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 5: permissions
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `module` VARCHAR(80) NULL,
  `action` VARCHAR(80) NULL,
  `name` VARCHAR(255) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL DEFAULT 'web',
  `slug` VARCHAR(120) NULL,
  `description` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`),
  KEY `idx_permissions_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 6: role_permission
CREATE TABLE IF NOT EXISTS `role_permission` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `granted_by_user_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_role_permission_role_id` (`role_id`),
  KEY `idx_role_permission_permission_id` (`permission_id`),
  KEY `idx_role_permission_granted_by_user_id` (`granted_by_user_id`),
  KEY `idx_role_permission_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 7: user_role
CREATE TABLE IF NOT EXISTS `user_role` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_role_user_id` (`user_id`),
  KEY `idx_user_role_role_id` (`role_id`),
  KEY `idx_user_role_branch_id` (`branch_id`),
  KEY `idx_user_role_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 8: audit_logs
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `auditable_type` VARCHAR(120) NOT NULL,
  `auditable_id` BIGINT UNSIGNED NOT NULL,
  `event` VARCHAR(60) NOT NULL,
  `old_values` JSON NULL,
  `new_values` JSON NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_audit_logs_company_id` (`company_id`),
  KEY `idx_audit_logs_user_id` (`user_id`),
  KEY `idx_audit_logs_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 9: countries
CREATE TABLE IF NOT EXISTS `countries` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `iso2` CHAR(2) NOT NULL,
  `iso3` CHAR(3) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `phone_code` VARCHAR(10) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_countries_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 10: states
CREATE TABLE IF NOT EXISTS `states` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `country_id` BIGINT UNSIGNED NOT NULL,
  `code` VARCHAR(20) NULL,
  `name` VARCHAR(120) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_states_country_id` (`country_id`),
  KEY `idx_states_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 11: municipalities
CREATE TABLE IF NOT EXISTS `municipalities` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `state_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `code` VARCHAR(20) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_municipalities_state_id` (`state_id`),
  KEY `idx_municipalities_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 12: postal_codes
CREATE TABLE IF NOT EXISTS `postal_codes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `country_id` BIGINT UNSIGNED NOT NULL,
  `state_id` BIGINT UNSIGNED NOT NULL,
  `municipality_id` BIGINT UNSIGNED NOT NULL,
  `postal_code` VARCHAR(15) NOT NULL,
  `is_remote_area` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_postal_codes_country_id` (`country_id`),
  KEY `idx_postal_codes_state_id` (`state_id`),
  KEY `idx_postal_codes_municipality_id` (`municipality_id`),
  KEY `idx_postal_codes_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 13: neighborhoods
CREATE TABLE IF NOT EXISTS `neighborhoods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `postal_code_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(160) NOT NULL,
  `settlement_type` VARCHAR(80) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_neighborhoods_postal_code_id` (`postal_code_id`),
  KEY `idx_neighborhoods_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 14: addresses
CREATE TABLE IF NOT EXISTS `addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `country_id` BIGINT UNSIGNED NOT NULL,
  `state_id` BIGINT UNSIGNED NOT NULL,
  `municipality_id` BIGINT UNSIGNED NOT NULL,
  `postal_code_id` BIGINT UNSIGNED NOT NULL,
  `neighborhood_id` BIGINT UNSIGNED NULL,
  `street` VARCHAR(180) NOT NULL,
  `external_number` VARCHAR(30) NULL,
  `internal_number` VARCHAR(30) NULL,
  `references` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_addresses_country_id` (`country_id`),
  KEY `idx_addresses_state_id` (`state_id`),
  KEY `idx_addresses_municipality_id` (`municipality_id`),
  KEY `idx_addresses_postal_code_id` (`postal_code_id`),
  KEY `idx_addresses_neighborhood_id` (`neighborhood_id`),
  KEY `idx_addresses_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 15: clients
CREATE TABLE IF NOT EXISTS `clients` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `client_type` ENUM('individual','business') NOT NULL,
  `legal_name` VARCHAR(180) NOT NULL,
  `tax_id` VARCHAR(20) NULL,
  `email` VARCHAR(160) NULL,
  `phone` VARCHAR(40) NULL,
  `default_rate_tier_id` BIGINT UNSIGNED NULL,
  `status` ENUM('active','inactive') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_clients_company_id` (`company_id`),
  KEY `idx_clients_default_rate_tier_id` (`default_rate_tier_id`),
  KEY `idx_clients_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 16: contacts
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(140) NOT NULL,
  `email` VARCHAR(160) NULL,
  `phone` VARCHAR(40) NULL,
  `position` VARCHAR(80) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_contacts_client_id` (`client_id`),
  KEY `idx_contacts_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 17: client_addresses
CREATE TABLE IF NOT EXISTS `client_addresses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id` BIGINT UNSIGNED NOT NULL,
  `address_id` BIGINT UNSIGNED NOT NULL,
  `label` VARCHAR(80) NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_client_addresses_client_id` (`client_id`),
  KEY `idx_client_addresses_address_id` (`address_id`),
  KEY `idx_client_addresses_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 18: rate_tiers
CREATE TABLE IF NOT EXISTS `rate_tiers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(10) NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) NULL,
  `priority_order` SMALLINT NOT NULL,
  `requires_authorization` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rate_tiers_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 19: carriers
CREATE TABLE IF NOT EXISTS `carriers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `logo_path` VARCHAR(255) NULL,
  `carrier_type` ENUM('courier','cargo','airline','local') NOT NULL,
  `status` ENUM('active','inactive') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carriers_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 20: carrier_accounts
CREATE TABLE IF NOT EXISTS `carrier_accounts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `carrier_id` BIGINT UNSIGNED NOT NULL,
  `alias` VARCHAR(80) NOT NULL,
  `account_number` VARCHAR(120) NULL,
  `environment` ENUM('sandbox','production') NOT NULL,
  `status` ENUM('active','inactive') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carrier_accounts_company_id` (`company_id`),
  KEY `idx_carrier_accounts_carrier_id` (`carrier_id`),
  KEY `idx_carrier_accounts_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 21: carrier_credentials
CREATE TABLE IF NOT EXISTS `carrier_credentials` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `carrier_account_id` BIGINT UNSIGNED NOT NULL,
  `key_name` VARCHAR(80) NOT NULL,
  `encrypted_value` TEXT NOT NULL,
  `expires_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carrier_credentials_carrier_account_id` (`carrier_account_id`),
  KEY `idx_carrier_credentials_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 22: service_types
CREATE TABLE IF NOT EXISTS `service_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `description` VARCHAR(255) NULL,
  `is_international` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_service_types_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 23: carrier_services
CREATE TABLE IF NOT EXISTS `carrier_services` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `carrier_id` BIGINT UNSIGNED NOT NULL,
  `service_type_id` BIGINT UNSIGNED NOT NULL,
  `code` VARCHAR(80) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `status` ENUM('active','inactive') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carrier_services_carrier_id` (`carrier_id`),
  KEY `idx_carrier_services_service_type_id` (`service_type_id`),
  KEY `idx_carrier_services_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 24: zone_groups
CREATE TABLE IF NOT EXISTS `zone_groups` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_zone_groups_company_id` (`company_id`),
  KEY `idx_zone_groups_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 25: zones
CREATE TABLE IF NOT EXISTS `zones` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `zone_group_id` BIGINT UNSIGNED NOT NULL,
  `code` VARCHAR(40) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `origin_country_id` BIGINT UNSIGNED NULL,
  `destination_country_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_zones_zone_group_id` (`zone_group_id`),
  KEY `idx_zones_origin_country_id` (`origin_country_id`),
  KEY `idx_zones_destination_country_id` (`destination_country_id`),
  KEY `idx_zones_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 26: zone_postal_code
CREATE TABLE IF NOT EXISTS `zone_postal_code` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `zone_id` BIGINT UNSIGNED NOT NULL,
  `postal_code_id` BIGINT UNSIGNED NOT NULL,
  `direction` ENUM('origin','destination','both') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_zone_postal_code_zone_id` (`zone_id`),
  KEY `idx_zone_postal_code_postal_code_id` (`postal_code_id`),
  KEY `idx_zone_postal_code_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 27: weight_brackets
CREATE TABLE IF NOT EXISTS `weight_brackets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `min_weight_kg` DECIMAL(10,3) NOT NULL,
  `max_weight_kg` DECIMAL(10,3) NOT NULL,
  `label` VARCHAR(40) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_weight_brackets_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 28: rate_cards
CREATE TABLE IF NOT EXISTS `rate_cards` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `carrier_service_id` BIGINT UNSIGNED NULL,
  `rate_tier_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `currency` CHAR(3) NOT NULL,
  `valid_from` DATE NOT NULL,
  `valid_to` DATE NULL,
  `status` ENUM('draft','active','archived') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rate_cards_company_id` (`company_id`),
  KEY `idx_rate_cards_carrier_service_id` (`carrier_service_id`),
  KEY `idx_rate_cards_rate_tier_id` (`rate_tier_id`),
  KEY `idx_rate_cards_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 29: rate_card_items
CREATE TABLE IF NOT EXISTS `rate_card_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rate_card_id` BIGINT UNSIGNED NOT NULL,
  `zone_id` BIGINT UNSIGNED NOT NULL,
  `weight_bracket_id` BIGINT UNSIGNED NOT NULL,
  `base_price` DECIMAL(12,2) NOT NULL,
  `extra_kg_price` DECIMAL(12,2) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rate_card_items_rate_card_id` (`rate_card_id`),
  KEY `idx_rate_card_items_zone_id` (`zone_id`),
  KEY `idx_rate_card_items_weight_bracket_id` (`weight_bracket_id`),
  KEY `idx_rate_card_items_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 30: surcharge_types
CREATE TABLE IF NOT EXISTS `surcharge_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `calculation_type` ENUM('fixed','percent','per_kg') NOT NULL,
  `is_taxable` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_surcharge_types_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 31: rate_surcharges
CREATE TABLE IF NOT EXISTS `rate_surcharges` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rate_card_id` BIGINT UNSIGNED NOT NULL,
  `surcharge_type_id` BIGINT UNSIGNED NOT NULL,
  `value` DECIMAL(12,4) NOT NULL,
  `min_amount` DECIMAL(12,2) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rate_surcharges_rate_card_id` (`rate_card_id`),
  KEY `idx_rate_surcharges_surcharge_type_id` (`surcharge_type_id`),
  KEY `idx_rate_surcharges_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 32: pricing_rules
CREATE TABLE IF NOT EXISTS `pricing_rules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `rate_tier_id` BIGINT UNSIGNED NULL,
  `carrier_id` BIGINT UNSIGNED NULL,
  `rule_name` VARCHAR(120) NOT NULL,
  `factor` DECIMAL(8,4) NOT NULL,
  `fixed_markup` DECIMAL(12,2) NULL,
  `priority` SMALLINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pricing_rules_company_id` (`company_id`),
  KEY `idx_pricing_rules_rate_tier_id` (`rate_tier_id`),
  KEY `idx_pricing_rules_carrier_id` (`carrier_id`),
  KEY `idx_pricing_rules_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 33: tariff_authorizations
CREATE TABLE IF NOT EXISTS `tariff_authorizations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rate_card_id` BIGINT UNSIGNED NOT NULL,
  `requested_by_user_id` BIGINT UNSIGNED NOT NULL,
  `approved_by_user_id` BIGINT UNSIGNED NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL,
  `comments` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tariff_authorizations_rate_card_id` (`rate_card_id`),
  KEY `idx_tariff_authorizations_requested_by_user_id` (`requested_by_user_id`),
  KEY `idx_tariff_authorizations_approved_by_user_id` (`approved_by_user_id`),
  KEY `idx_tariff_authorizations_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 34: customs_codes
CREATE TABLE IF NOT EXISTS `customs_codes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `hs_code` VARCHAR(20) NOT NULL,
  `customs_number` VARCHAR(50) NULL,
  `description` VARCHAR(255) NOT NULL,
  `unit_of_measure` VARCHAR(30) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customs_codes_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 35: commodity_categories
CREATE TABLE IF NOT EXISTS `commodity_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `description` VARCHAR(255) NULL,
  `risk_level` ENUM('low','medium','high') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_commodity_categories_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 36: commodity_items
CREATE TABLE IF NOT EXISTS `commodity_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `commodity_category_id` BIGINT UNSIGNED NOT NULL,
  `customs_code_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(160) NOT NULL,
  `description` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_commodity_items_commodity_category_id` (`commodity_category_id`),
  KEY `idx_commodity_items_customs_code_id` (`customs_code_id`),
  KEY `idx_commodity_items_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 37: content_restrictions
CREATE TABLE IF NOT EXISTS `content_restrictions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `commodity_item_id` BIGINT UNSIGNED NOT NULL,
  `country_id` BIGINT UNSIGNED NULL,
  `restriction_type` ENUM('prohibited','restricted','documentation_required') NOT NULL,
  `rule_summary` TEXT NOT NULL,
  `effective_from` DATE NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_content_restrictions_commodity_item_id` (`commodity_item_id`),
  KEY `idx_content_restrictions_country_id` (`country_id`),
  KEY `idx_content_restrictions_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 38: document_types
CREATE TABLE IF NOT EXISTS `document_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `description` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_document_types_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 39: shipment_documents
CREATE TABLE IF NOT EXISTS `shipment_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `document_type_id` BIGINT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL,
  `reviewed_by_user_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shipment_documents_shipment_id` (`shipment_id`),
  KEY `idx_shipment_documents_document_type_id` (`document_type_id`),
  KEY `idx_shipment_documents_reviewed_by_user_id` (`reviewed_by_user_id`),
  KEY `idx_shipment_documents_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 40: quotes
CREATE TABLE IF NOT EXISTS `quotes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NOT NULL,
  `client_id` BIGINT UNSIGNED NULL,
  `origin_address_id` BIGINT UNSIGNED NOT NULL,
  `destination_address_id` BIGINT UNSIGNED NOT NULL,
  `status` ENUM('draft','quoted','accepted','expired','cancelled') NOT NULL,
  `expires_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quotes_company_id` (`company_id`),
  KEY `idx_quotes_branch_id` (`branch_id`),
  KEY `idx_quotes_client_id` (`client_id`),
  KEY `idx_quotes_origin_address_id` (`origin_address_id`),
  KEY `idx_quotes_destination_address_id` (`destination_address_id`),
  KEY `idx_quotes_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 41: quote_packages
CREATE TABLE IF NOT EXISTS `quote_packages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quote_id` BIGINT UNSIGNED NOT NULL,
  `quantity` SMALLINT NOT NULL,
  `weight_kg` DECIMAL(10,3) NOT NULL,
  `length_cm` DECIMAL(10,2) NOT NULL,
  `width_cm` DECIMAL(10,2) NOT NULL,
  `height_cm` DECIMAL(10,2) NOT NULL,
  `volumetric_weight_kg` DECIMAL(10,3) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quote_packages_quote_id` (`quote_id`),
  KEY `idx_quote_packages_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 42: quote_rates
CREATE TABLE IF NOT EXISTS `quote_rates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quote_id` BIGINT UNSIGNED NOT NULL,
  `carrier_service_id` BIGINT UNSIGNED NOT NULL,
  `carrier_account_id` BIGINT UNSIGNED NULL,
  `base_cost` DECIMAL(12,2) NOT NULL,
  `sell_price` DECIMAL(12,2) NOT NULL,
  `currency` CHAR(3) NOT NULL,
  `delivery_estimate` VARCHAR(120) NULL,
  `raw_response` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quote_rates_quote_id` (`quote_id`),
  KEY `idx_quote_rates_carrier_service_id` (`carrier_service_id`),
  KEY `idx_quote_rates_carrier_account_id` (`carrier_account_id`),
  KEY `idx_quote_rates_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 43: shipments
CREATE TABLE IF NOT EXISTS `shipments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NOT NULL,
  `quote_id` BIGINT UNSIGNED NULL,
  `client_id` BIGINT UNSIGNED NOT NULL,
  `tracking_number` VARCHAR(80) NOT NULL,
  `carrier_tracking_number` VARCHAR(100) NULL,
  `carrier_service_id` BIGINT UNSIGNED NOT NULL,
  `origin_address_id` BIGINT UNSIGNED NOT NULL,
  `destination_address_id` BIGINT UNSIGNED NOT NULL,
  `status` ENUM('created','paid','in_transit','delivered','incident','cancelled') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shipments_company_id` (`company_id`),
  KEY `idx_shipments_branch_id` (`branch_id`),
  KEY `idx_shipments_quote_id` (`quote_id`),
  KEY `idx_shipments_client_id` (`client_id`),
  KEY `idx_shipments_carrier_service_id` (`carrier_service_id`),
  KEY `idx_shipments_origin_address_id` (`origin_address_id`),
  KEY `idx_shipments_destination_address_id` (`destination_address_id`),
  KEY `idx_shipments_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 44: shipment_packages
CREATE TABLE IF NOT EXISTS `shipment_packages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `quantity` SMALLINT NOT NULL,
  `weight_kg` DECIMAL(10,3) NOT NULL,
  `chargeable_weight_kg` DECIMAL(10,3) NOT NULL,
  `length_cm` DECIMAL(10,2) NOT NULL,
  `width_cm` DECIMAL(10,2) NOT NULL,
  `height_cm` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shipment_packages_shipment_id` (`shipment_id`),
  KEY `idx_shipment_packages_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 45: shipment_charges
CREATE TABLE IF NOT EXISTS `shipment_charges` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `surcharge_type_id` BIGINT UNSIGNED NULL,
  `concept` VARCHAR(120) NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `tax_amount` DECIMAL(12,2) NOT NULL,
  `currency` CHAR(3) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shipment_charges_shipment_id` (`shipment_id`),
  KEY `idx_shipment_charges_surcharge_type_id` (`surcharge_type_id`),
  KEY `idx_shipment_charges_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 46: shipment_commodities
CREATE TABLE IF NOT EXISTS `shipment_commodities` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `commodity_item_id` BIGINT UNSIGNED NULL,
  `description` VARCHAR(255) NOT NULL,
  `quantity` DECIMAL(10,2) NOT NULL,
  `declared_value` DECIMAL(12,2) NOT NULL,
  `currency` CHAR(3) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shipment_commodities_shipment_id` (`shipment_id`),
  KEY `idx_shipment_commodities_commodity_item_id` (`commodity_item_id`),
  KEY `idx_shipment_commodities_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 47: tracking_events
CREATE TABLE IF NOT EXISTS `tracking_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `carrier_id` BIGINT UNSIGNED NULL,
  `event_code` VARCHAR(60) NOT NULL,
  `status` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `event_location` VARCHAR(160) NULL,
  `event_at` TIMESTAMP NOT NULL,
  `raw_payload` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tracking_events_shipment_id` (`shipment_id`),
  KEY `idx_tracking_events_carrier_id` (`carrier_id`),
  KEY `idx_tracking_events_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 48: tracking_status_map
CREATE TABLE IF NOT EXISTS `tracking_status_map` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `carrier_id` BIGINT UNSIGNED NOT NULL,
  `carrier_code` VARCHAR(80) NOT NULL,
  `internal_status` VARCHAR(80) NOT NULL,
  `description` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tracking_status_map_carrier_id` (`carrier_id`),
  KEY `idx_tracking_status_map_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 49: incidents
CREATE TABLE IF NOT EXISTS `incidents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `incident_type` VARCHAR(80) NOT NULL,
  `severity` ENUM('low','medium','high','critical') NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('open','in_review','resolved','rejected') NOT NULL,
  `reported_by_user_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_incidents_shipment_id` (`shipment_id`),
  KEY `idx_incidents_reported_by_user_id` (`reported_by_user_id`),
  KEY `idx_incidents_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 50: proof_of_delivery
CREATE TABLE IF NOT EXISTS `proof_of_delivery` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `received_by` VARCHAR(140) NULL,
  `signature_path` VARCHAR(255) NULL,
  `photo_path` VARCHAR(255) NULL,
  `delivered_at` TIMESTAMP NOT NULL,
  `captured_by_user_id` BIGINT UNSIGNED NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_proof_of_delivery_shipment_id` (`shipment_id`),
  KEY `idx_proof_of_delivery_captured_by_user_id` (`captured_by_user_id`),
  KEY `idx_proof_of_delivery_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 51: content_categories
CREATE TABLE IF NOT EXISTS `content_categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `parent_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) NOT NULL,
  `risk_level` VARCHAR(30) NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_content_categories_deleted_at` (`deleted_at`),
  KEY `idx_content_categories_parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 52: content_items
CREATE TABLE IF NOT EXISTS `content_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `content_category_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(180) NOT NULL,
  `description` TEXT NULL,
  `requires_msds` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_content_items_deleted_at` (`deleted_at`),
  KEY `idx_content_items_content_category_id` (`content_category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 53: hs_codes
CREATE TABLE IF NOT EXISTS `hs_codes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `code` VARCHAR(20) NOT NULL,
  `country_id` BIGINT UNSIGNED NULL,
  `description` TEXT NOT NULL,
  `duty_rate_percent` DECIMAL(8,4) NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_hs_codes_deleted_at` (`deleted_at`),
  KEY `idx_hs_codes_country_id` (`country_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 54: content_hs_code_mappings
CREATE TABLE IF NOT EXISTS `content_hs_code_mappings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `content_item_id` BIGINT UNSIGNED NOT NULL,
  `hs_code_id` BIGINT UNSIGNED NOT NULL,
  `confidence_level` VARCHAR(30) NOT NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_content_hs_code_mappings_deleted_at` (`deleted_at`),
  KEY `idx_content_hs_code_mappings_content_item_id` (`content_item_id`),
  KEY `idx_content_hs_code_mappings_hs_code_id` (`hs_code_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 55: prohibited_content_rules
CREATE TABLE IF NOT EXISTS `prohibited_content_rules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `content_item_id` BIGINT UNSIGNED NULL,
  `content_category_id` BIGINT UNSIGNED NULL,
  `country_id` BIGINT UNSIGNED NULL,
  `carrier_id` BIGINT UNSIGNED NULL,
  `rule_type` VARCHAR(40) NOT NULL,
  `legal_basis` TEXT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_prohibited_content_rules_deleted_at` (`deleted_at`),
  KEY `idx_prohibited_content_rules_content_item_id` (`content_item_id`),
  KEY `idx_prohibited_content_rules_content_category_id` (`content_category_id`),
  KEY `idx_prohibited_content_rules_country_id` (`country_id`),
  KEY `idx_prohibited_content_rules_carrier_id` (`carrier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 56: customs_document_types (original: document_types)
CREATE TABLE IF NOT EXISTS `customs_document_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `code` VARCHAR(50) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `domain` VARCHAR(80) NOT NULL,
  `requires_expiration_date` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customs_document_types_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 57: restricted_content_documents
CREATE TABLE IF NOT EXISTS `restricted_content_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `prohibited_content_rule_id` BIGINT UNSIGNED NOT NULL,
  `document_type_id` BIGINT UNSIGNED NOT NULL,
  `is_mandatory` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_restricted_content_documents_deleted_at` (`deleted_at`),
  KEY `idx_restricted_content_documents_prohibited_content_rule_id` (`prohibited_content_rule_id`),
  KEY `idx_restricted_content_documents_document_type_id` (`document_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 58: customs_declarations
CREATE TABLE IF NOT EXISTS `customs_declarations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `declaration_number` VARCHAR(80) NULL,
  `incoterm_id` BIGINT UNSIGNED NULL,
  `customs_broker_id` BIGINT UNSIGNED NULL,
  `declared_value_total` DECIMAL(14,2) NOT NULL,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customs_declarations_deleted_at` (`deleted_at`),
  KEY `idx_customs_declarations_company_id` (`company_id`),
  KEY `idx_customs_declarations_branch_id` (`branch_id`),
  KEY `idx_customs_declarations_shipment_id` (`shipment_id`),
  KEY `idx_customs_declarations_incoterm_id` (`incoterm_id`),
  KEY `idx_customs_declarations_customs_broker_id` (`customs_broker_id`),
  KEY `idx_customs_declarations_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 59: customs_document_uploads
CREATE TABLE IF NOT EXISTS `customs_document_uploads` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `customs_declaration_id` BIGINT UNSIGNED NOT NULL,
  `document_type_id` BIGINT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `original_filename` VARCHAR(255) NOT NULL,
  `expires_at` DATE NULL,
  `verified_by_user_id` BIGINT UNSIGNED NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customs_document_uploads_deleted_at` (`deleted_at`),
  KEY `idx_customs_document_uploads_company_id` (`company_id`),
  KEY `idx_customs_document_uploads_branch_id` (`branch_id`),
  KEY `idx_customs_document_uploads_customs_declaration_id` (`customs_declaration_id`),
  KEY `idx_customs_document_uploads_document_type_id` (`document_type_id`),
  KEY `idx_customs_document_uploads_verified_by_user_id` (`verified_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 60: customs_holds
CREATE TABLE IF NOT EXISTS `customs_holds` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `customs_declaration_id` BIGINT UNSIGNED NOT NULL,
  `hold_reason` VARCHAR(180) NOT NULL,
  `required_action` TEXT NULL,
  `opened_at` DATETIME NOT NULL,
  `resolved_at` DATETIME NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customs_holds_deleted_at` (`deleted_at`),
  KEY `idx_customs_holds_company_id` (`company_id`),
  KEY `idx_customs_holds_branch_id` (`branch_id`),
  KEY `idx_customs_holds_customs_declaration_id` (`customs_declaration_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 61: integration_carrier_accounts (original: carrier_accounts)
CREATE TABLE IF NOT EXISTS `integration_carrier_accounts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `carrier_id` BIGINT UNSIGNED NOT NULL,
  `alias` VARCHAR(120) NOT NULL,
  `account_number` VARCHAR(120) NULL,
  `environment` VARCHAR(30) NOT NULL,
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_integration_carrier_accounts_deleted_at` (`deleted_at`),
  KEY `idx_integration_carrier_accounts_company_id` (`company_id`),
  KEY `idx_integration_carrier_accounts_branch_id` (`branch_id`),
  KEY `idx_integration_carrier_accounts_carrier_id` (`carrier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 62: integration_carrier_credentials (original: carrier_credentials)
CREATE TABLE IF NOT EXISTS `integration_carrier_credentials` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `carrier_account_id` BIGINT UNSIGNED NOT NULL,
  `credential_key` VARCHAR(120) NOT NULL,
  `credential_value_encrypted` TEXT NOT NULL,
  `expires_at` DATETIME NULL,
  `last_rotated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_integration_carrier_credentials_deleted_at` (`deleted_at`),
  KEY `idx_integration_carrier_credentials_carrier_account_id` (`carrier_account_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 63: integration_carrier_services (original: carrier_services)
CREATE TABLE IF NOT EXISTS `integration_carrier_services` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `carrier_id` BIGINT UNSIGNED NOT NULL,
  `code` VARCHAR(80) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `transport_mode` VARCHAR(40) NOT NULL,
  `delivery_type` VARCHAR(40) NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_integration_carrier_services_deleted_at` (`deleted_at`),
  KEY `idx_integration_carrier_services_carrier_id` (`carrier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 64: carrier_api_requests
CREATE TABLE IF NOT EXISTS `carrier_api_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `carrier_account_id` BIGINT UNSIGNED NOT NULL,
  `shipment_id` BIGINT UNSIGNED NULL,
  `purpose` VARCHAR(80) NOT NULL,
  `request_hash` VARCHAR(128) NOT NULL,
  `status_code` INT NULL,
  `duration_ms` INT NULL,
  `requested_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carrier_api_requests_deleted_at` (`deleted_at`),
  KEY `idx_carrier_api_requests_company_id` (`company_id`),
  KEY `idx_carrier_api_requests_branch_id` (`branch_id`),
  KEY `idx_carrier_api_requests_carrier_account_id` (`carrier_account_id`),
  KEY `idx_carrier_api_requests_shipment_id` (`shipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 65: carrier_api_responses
CREATE TABLE IF NOT EXISTS `carrier_api_responses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `carrier_api_request_id` BIGINT UNSIGNED NOT NULL,
  `response_status` VARCHAR(40) NOT NULL,
  `external_reference` VARCHAR(150) NULL,
  `message` TEXT NULL,
  `raw_response_path` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carrier_api_responses_deleted_at` (`deleted_at`),
  KEY `idx_carrier_api_responses_carrier_api_request_id` (`carrier_api_request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 66: quote_batches
CREATE TABLE IF NOT EXISTS `quote_batches` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `customer_id` BIGINT UNSIGNED NULL,
  `origin_address_id` BIGINT UNSIGNED NOT NULL,
  `destination_address_id` BIGINT UNSIGNED NOT NULL,
  `requested_by_user_id` BIGINT UNSIGNED NULL,
  `channel` VARCHAR(50) NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quote_batches_deleted_at` (`deleted_at`),
  KEY `idx_quote_batches_company_id` (`company_id`),
  KEY `idx_quote_batches_branch_id` (`branch_id`),
  KEY `idx_quote_batches_customer_id` (`customer_id`),
  KEY `idx_quote_batches_origin_address_id` (`origin_address_id`),
  KEY `idx_quote_batches_destination_address_id` (`destination_address_id`),
  KEY `idx_quote_batches_requested_by_user_id` (`requested_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 67: quote_options
CREATE TABLE IF NOT EXISTS `quote_options` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `quote_batch_id` BIGINT UNSIGNED NOT NULL,
  `carrier_id` BIGINT UNSIGNED NULL,
  `carrier_service_id` BIGINT UNSIGNED NULL,
  `base_cost` DECIMAL(14,2) NOT NULL,
  `markup_amount` DECIMAL(14,2) NOT NULL,
  `total_price` DECIMAL(14,2) NOT NULL,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_quote_options_deleted_at` (`deleted_at`),
  KEY `idx_quote_options_quote_batch_id` (`quote_batch_id`),
  KEY `idx_quote_options_carrier_id` (`carrier_id`),
  KEY `idx_quote_options_carrier_service_id` (`carrier_service_id`),
  KEY `idx_quote_options_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 68: charge_types
CREATE TABLE IF NOT EXISTS `charge_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `code` VARCHAR(80) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `is_taxable` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_charge_types_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 69: quote_option_charges
CREATE TABLE IF NOT EXISTS `quote_option_charges` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `quote_option_id` BIGINT UNSIGNED NOT NULL,
  `charge_type_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `is_pass_through` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_quote_option_charges_deleted_at` (`deleted_at`),
  KEY `idx_quote_option_charges_quote_option_id` (`quote_option_id`),
  KEY `idx_quote_option_charges_charge_type_id` (`charge_type_id`),
  KEY `idx_quote_option_charges_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 70: pricing_factor_groups
CREATE TABLE IF NOT EXISTS `pricing_factor_groups` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `code` VARCHAR(30) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `priority` INT NOT NULL,
  `description` TEXT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pricing_factor_groups_deleted_at` (`deleted_at`),
  KEY `idx_pricing_factor_groups_company_id` (`company_id`),
  KEY `idx_pricing_factor_groups_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 71: pricing_factors
CREATE TABLE IF NOT EXISTS `pricing_factors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `pricing_factor_group_id` BIGINT UNSIGNED NOT NULL,
  `factor_type` VARCHAR(50) NOT NULL,
  `operation` VARCHAR(20) NOT NULL,
  `value` DECIMAL(12,4) NOT NULL,
  `applies_after_costs` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pricing_factors_deleted_at` (`deleted_at`),
  KEY `idx_pricing_factors_pricing_factor_group_id` (`pricing_factor_group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 72: customer_pricing_profiles
CREATE TABLE IF NOT EXISTS `customer_pricing_profiles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `pricing_factor_group_id` BIGINT UNSIGNED NOT NULL,
  `valid_from` DATE NOT NULL,
  `valid_to` DATE NULL,
  `authorized_by_user_id` BIGINT UNSIGNED NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customer_pricing_profiles_deleted_at` (`deleted_at`),
  KEY `idx_customer_pricing_profiles_company_id` (`company_id`),
  KEY `idx_customer_pricing_profiles_branch_id` (`branch_id`),
  KEY `idx_customer_pricing_profiles_customer_id` (`customer_id`),
  KEY `idx_customer_pricing_profiles_pricing_factor_group_id` (`pricing_factor_group_id`),
  KEY `idx_customer_pricing_profiles_authorized_by_user_id` (`authorized_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 73: pricing_approval_logs
CREATE TABLE IF NOT EXISTS `pricing_approval_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `pricing_factor_group_id` BIGINT UNSIGNED NULL,
  `customer_id` BIGINT UNSIGNED NULL,
  `requested_by_user_id` BIGINT UNSIGNED NOT NULL,
  `approved_by_user_id` BIGINT UNSIGNED NULL,
  `action` VARCHAR(80) NOT NULL,
  `reason` TEXT NULL,
  `approved_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pricing_approval_logs_deleted_at` (`deleted_at`),
  KEY `idx_pricing_approval_logs_company_id` (`company_id`),
  KEY `idx_pricing_approval_logs_branch_id` (`branch_id`),
  KEY `idx_pricing_approval_logs_pricing_factor_group_id` (`pricing_factor_group_id`),
  KEY `idx_pricing_approval_logs_customer_id` (`customer_id`),
  KEY `idx_pricing_approval_logs_requested_by_user_id` (`requested_by_user_id`),
  KEY `idx_pricing_approval_logs_approved_by_user_id` (`approved_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 74: advanced_rate_cards (original: rate_cards)
CREATE TABLE IF NOT EXISTS `advanced_rate_cards` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `carrier_id` BIGINT UNSIGNED NULL,
  `service_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(150) NOT NULL,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `valid_from` DATE NOT NULL,
  `valid_to` DATE NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_advanced_rate_cards_deleted_at` (`deleted_at`),
  KEY `idx_advanced_rate_cards_company_id` (`company_id`),
  KEY `idx_advanced_rate_cards_branch_id` (`branch_id`),
  KEY `idx_advanced_rate_cards_carrier_id` (`carrier_id`),
  KEY `idx_advanced_rate_cards_service_id` (`service_id`),
  KEY `idx_advanced_rate_cards_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 75: rate_card_weight_brackets
CREATE TABLE IF NOT EXISTS `rate_card_weight_brackets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `rate_card_id` BIGINT UNSIGNED NOT NULL,
  `zone_id` BIGINT UNSIGNED NULL,
  `min_weight_kg` DECIMAL(10,3) NOT NULL,
  `max_weight_kg` DECIMAL(10,3) NOT NULL,
  `base_price` DECIMAL(14,2) NOT NULL,
  `price_per_extra_kg` DECIMAL(14,2) NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rate_card_weight_brackets_deleted_at` (`deleted_at`),
  KEY `idx_rate_card_weight_brackets_rate_card_id` (`rate_card_id`),
  KEY `idx_rate_card_weight_brackets_zone_id` (`zone_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 76: tracking_sources
CREATE TABLE IF NOT EXISTS `tracking_sources` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `code` VARCHAR(80) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `is_automated` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tracking_sources_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 77: tracking_event_types
CREATE TABLE IF NOT EXISTS `tracking_event_types` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `code` VARCHAR(80) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `public_label` VARCHAR(150) NULL,
  `sort_order` INT NOT NULL,
  `is_terminal` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tracking_event_types_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 78: carrier_tracking_mappings
CREATE TABLE IF NOT EXISTS `carrier_tracking_mappings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `carrier_id` BIGINT UNSIGNED NOT NULL,
  `external_code` VARCHAR(120) NOT NULL,
  `external_description` VARCHAR(255) NULL,
  `tracking_event_type_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carrier_tracking_mappings_deleted_at` (`deleted_at`),
  KEY `idx_carrier_tracking_mappings_carrier_id` (`carrier_id`),
  KEY `idx_carrier_tracking_mappings_tracking_event_type_id` (`tracking_event_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 79: shipment_tracking_events
CREATE TABLE IF NOT EXISTS `shipment_tracking_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `tracking_event_type_id` BIGINT UNSIGNED NOT NULL,
  `tracking_source_id` BIGINT UNSIGNED NOT NULL,
  `event_location_id` BIGINT UNSIGNED NULL,
  `event_at` DATETIME NOT NULL,
  `description` TEXT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_shipment_tracking_events_deleted_at` (`deleted_at`),
  KEY `idx_shipment_tracking_events_company_id` (`company_id`),
  KEY `idx_shipment_tracking_events_branch_id` (`branch_id`),
  KEY `idx_shipment_tracking_events_shipment_id` (`shipment_id`),
  KEY `idx_shipment_tracking_events_tracking_event_type_id` (`tracking_event_type_id`),
  KEY `idx_shipment_tracking_events_tracking_source_id` (`tracking_source_id`),
  KEY `idx_shipment_tracking_events_event_location_id` (`event_location_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 80: tracking_sync_jobs
CREATE TABLE IF NOT EXISTS `tracking_sync_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `carrier_account_id` BIGINT UNSIGNED NOT NULL,
  `shipment_id` BIGINT UNSIGNED NULL,
  `tracking_number` VARCHAR(120) NOT NULL,
  `last_checked_at` DATETIME NULL,
  `next_check_at` DATETIME NULL,
  `attempt_count` INT NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tracking_sync_jobs_deleted_at` (`deleted_at`),
  KEY `idx_tracking_sync_jobs_company_id` (`company_id`),
  KEY `idx_tracking_sync_jobs_branch_id` (`branch_id`),
  KEY `idx_tracking_sync_jobs_carrier_account_id` (`carrier_account_id`),
  KEY `idx_tracking_sync_jobs_shipment_id` (`shipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 81: scan_devices
CREATE TABLE IF NOT EXISTS `scan_devices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `device_code` VARCHAR(80) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `assigned_user_id` BIGINT UNSIGNED NULL,
  `last_seen_at` DATETIME NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_scan_devices_deleted_at` (`deleted_at`),
  KEY `idx_scan_devices_company_id` (`company_id`),
  KEY `idx_scan_devices_branch_id` (`branch_id`),
  KEY `idx_scan_devices_assigned_user_id` (`assigned_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 82: scan_events
CREATE TABLE IF NOT EXISTS `scan_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `scan_device_id` BIGINT UNSIGNED NOT NULL,
  `shipment_id` BIGINT UNSIGNED NULL,
  `raw_barcode` VARCHAR(180) NOT NULL,
  `scan_action` VARCHAR(80) NOT NULL,
  `scanned_at` DATETIME NOT NULL,
  `processed_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_scan_events_deleted_at` (`deleted_at`),
  KEY `idx_scan_events_company_id` (`company_id`),
  KEY `idx_scan_events_branch_id` (`branch_id`),
  KEY `idx_scan_events_scan_device_id` (`scan_device_id`),
  KEY `idx_scan_events_shipment_id` (`shipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 83: operational_shipment_documents (original: shipment_documents)
CREATE TABLE IF NOT EXISTS `operational_shipment_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `document_type_id` BIGINT UNSIGNED NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `uploaded_by_user_id` BIGINT UNSIGNED NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_operational_shipment_documents_deleted_at` (`deleted_at`),
  KEY `idx_operational_shipment_documents_company_id` (`company_id`),
  KEY `idx_operational_shipment_documents_branch_id` (`branch_id`),
  KEY `idx_operational_shipment_documents_shipment_id` (`shipment_id`),
  KEY `idx_operational_shipment_documents_document_type_id` (`document_type_id`),
  KEY `idx_operational_shipment_documents_uploaded_by_user_id` (`uploaded_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 84: delivery_proofs
CREATE TABLE IF NOT EXISTS `delivery_proofs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `recipient_name` VARCHAR(180) NULL,
  `signature_path` VARCHAR(255) NULL,
  `photo_path` VARCHAR(255) NULL,
  `delivered_at` DATETIME NOT NULL,
  `captured_by_user_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  KEY `idx_delivery_proofs_deleted_at` (`deleted_at`),
  KEY `idx_delivery_proofs_company_id` (`company_id`),
  KEY `idx_delivery_proofs_branch_id` (`branch_id`),
  KEY `idx_delivery_proofs_shipment_id` (`shipment_id`),
  KEY `idx_delivery_proofs_captured_by_user_id` (`captured_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 85: shipment_incidents
CREATE TABLE IF NOT EXISTS `shipment_incidents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `incident_type` VARCHAR(80) NOT NULL,
  `severity` VARCHAR(40) NOT NULL,
  `description` TEXT NOT NULL,
  `opened_at` DATETIME NOT NULL,
  `closed_at` DATETIME NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shipment_incidents_deleted_at` (`deleted_at`),
  KEY `idx_shipment_incidents_company_id` (`company_id`),
  KEY `idx_shipment_incidents_branch_id` (`branch_id`),
  KEY `idx_shipment_incidents_shipment_id` (`shipment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 86: insurance_policies
CREATE TABLE IF NOT EXISTS `insurance_policies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(150) NOT NULL,
  `coverage_type` VARCHAR(80) NOT NULL,
  `coverage_percent` DECIMAL(8,4) NULL,
  `max_coverage_amount` DECIMAL(14,2) NULL,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_insurance_policies_deleted_at` (`deleted_at`),
  KEY `idx_insurance_policies_company_id` (`company_id`),
  KEY `idx_insurance_policies_branch_id` (`branch_id`),
  KEY `idx_insurance_policies_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 87: shipment_insurances
CREATE TABLE IF NOT EXISTS `shipment_insurances` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `insurance_policy_id` BIGINT UNSIGNED NOT NULL,
  `insured_value` DECIMAL(14,2) NOT NULL,
  `premium_amount` DECIMAL(14,2) NOT NULL,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_shipment_insurances_deleted_at` (`deleted_at`),
  KEY `idx_shipment_insurances_company_id` (`company_id`),
  KEY `idx_shipment_insurances_branch_id` (`branch_id`),
  KEY `idx_shipment_insurances_shipment_id` (`shipment_id`),
  KEY `idx_shipment_insurances_insurance_policy_id` (`insurance_policy_id`),
  KEY `idx_shipment_insurances_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 88: claim_cases
CREATE TABLE IF NOT EXISTS `claim_cases` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NOT NULL,
  `claim_number` VARCHAR(100) NOT NULL,
  `claim_type` VARCHAR(80) NOT NULL,
  `opened_by_user_id` BIGINT UNSIGNED NULL,
  `claimed_amount` DECIMAL(14,2) NULL,
  `currency_id` BIGINT UNSIGNED NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_claim_cases_deleted_at` (`deleted_at`),
  KEY `idx_claim_cases_company_id` (`company_id`),
  KEY `idx_claim_cases_branch_id` (`branch_id`),
  KEY `idx_claim_cases_shipment_id` (`shipment_id`),
  KEY `idx_claim_cases_opened_by_user_id` (`opened_by_user_id`),
  KEY `idx_claim_cases_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 89: claim_evidence_files
CREATE TABLE IF NOT EXISTS `claim_evidence_files` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `claim_case_id` BIGINT UNSIGNED NOT NULL,
  `document_type_id` BIGINT UNSIGNED NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `description` TEXT NULL,
  `uploaded_by_user_id` BIGINT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  KEY `idx_claim_evidence_files_deleted_at` (`deleted_at`),
  KEY `idx_claim_evidence_files_company_id` (`company_id`),
  KEY `idx_claim_evidence_files_branch_id` (`branch_id`),
  KEY `idx_claim_evidence_files_claim_case_id` (`claim_case_id`),
  KEY `idx_claim_evidence_files_document_type_id` (`document_type_id`),
  KEY `idx_claim_evidence_files_uploaded_by_user_id` (`uploaded_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 90: claim_resolutions
CREATE TABLE IF NOT EXISTS `claim_resolutions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `claim_case_id` BIGINT UNSIGNED NOT NULL,
  `resolution_type` VARCHAR(80) NOT NULL,
  `approved_amount` DECIMAL(14,2) NULL,
  `currency_id` BIGINT UNSIGNED NULL,
  `resolved_by_user_id` BIGINT UNSIGNED NOT NULL,
  `resolved_at` DATETIME NOT NULL,
  `notes` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_claim_resolutions_deleted_at` (`deleted_at`),
  KEY `idx_claim_resolutions_company_id` (`company_id`),
  KEY `idx_claim_resolutions_branch_id` (`branch_id`),
  KEY `idx_claim_resolutions_claim_case_id` (`claim_case_id`),
  KEY `idx_claim_resolutions_currency_id` (`currency_id`),
  KEY `idx_claim_resolutions_resolved_by_user_id` (`resolved_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 91: automation_rules
CREATE TABLE IF NOT EXISTS `automation_rules` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `name` VARCHAR(150) NOT NULL,
  `trigger_event` VARCHAR(120) NOT NULL,
  `priority` INT NOT NULL,
  `stop_processing` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_automation_rules_deleted_at` (`deleted_at`),
  KEY `idx_automation_rules_company_id` (`company_id`),
  KEY `idx_automation_rules_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 92: automation_rule_conditions
CREATE TABLE IF NOT EXISTS `automation_rule_conditions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `automation_rule_id` BIGINT UNSIGNED NOT NULL,
  `field_path` VARCHAR(180) NOT NULL,
  `operator` VARCHAR(30) NOT NULL,
  `expected_value` VARCHAR(255) NOT NULL,
  `condition_group` VARCHAR(50) NULL,
  PRIMARY KEY (`id`),
  KEY `idx_automation_rule_conditions_deleted_at` (`deleted_at`),
  KEY `idx_automation_rule_conditions_automation_rule_id` (`automation_rule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 93: automation_rule_actions
CREATE TABLE IF NOT EXISTS `automation_rule_actions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `automation_rule_id` BIGINT UNSIGNED NOT NULL,
  `action_type` VARCHAR(120) NOT NULL,
  `action_payload_path` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_automation_rule_actions_deleted_at` (`deleted_at`),
  KEY `idx_automation_rule_actions_automation_rule_id` (`automation_rule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 94: automation_rule_executions
CREATE TABLE IF NOT EXISTS `automation_rule_executions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `automation_rule_id` BIGINT UNSIGNED NOT NULL,
  `entity_type` VARCHAR(120) NOT NULL,
  `entity_id` BIGINT UNSIGNED NOT NULL,
  `result` VARCHAR(60) NOT NULL,
  `executed_at` DATETIME NOT NULL,
  `message` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_automation_rule_executions_deleted_at` (`deleted_at`),
  KEY `idx_automation_rule_executions_company_id` (`company_id`),
  KEY `idx_automation_rule_executions_branch_id` (`branch_id`),
  KEY `idx_automation_rule_executions_automation_rule_id` (`automation_rule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 95: rule_exception_overrides
CREATE TABLE IF NOT EXISTS `rule_exception_overrides` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `automation_rule_id` BIGINT UNSIGNED NOT NULL,
  `entity_type` VARCHAR(120) NOT NULL,
  `entity_id` BIGINT UNSIGNED NOT NULL,
  `override_type` VARCHAR(40) NOT NULL,
  `reason` TEXT NOT NULL,
  `authorized_by_user_id` BIGINT UNSIGNED NOT NULL,
  `valid_until` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rule_exception_overrides_deleted_at` (`deleted_at`),
  KEY `idx_rule_exception_overrides_company_id` (`company_id`),
  KEY `idx_rule_exception_overrides_branch_id` (`branch_id`),
  KEY `idx_rule_exception_overrides_automation_rule_id` (`automation_rule_id`),
  KEY `idx_rule_exception_overrides_authorized_by_user_id` (`authorized_by_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 96: fiscal_companies
CREATE TABLE IF NOT EXISTS `fiscal_companies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `legal_name` VARCHAR(180) NOT NULL,
  `rfc` VARCHAR(20) NOT NULL,
  `tax_regime` VARCHAR(80) NOT NULL,
  `postal_code` VARCHAR(10) NOT NULL,
  `certificate_path` VARCHAR(255) NULL,
  `key_path` VARCHAR(255) NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_fiscal_companies_deleted_at` (`deleted_at`),
  KEY `idx_fiscal_companies_company_id` (`company_id`),
  KEY `idx_fiscal_companies_branch_id` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 97: carta_porte_documents
CREATE TABLE IF NOT EXISTS `carta_porte_documents` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `shipment_id` BIGINT UNSIGNED NULL,
  `fiscal_company_id` BIGINT UNSIGNED NOT NULL,
  `uuid` VARCHAR(80) NULL,
  `series` VARCHAR(20) NULL,
  `folio` VARCHAR(40) NULL,
  `issued_at` DATETIME NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_carta_porte_documents_deleted_at` (`deleted_at`),
  KEY `idx_carta_porte_documents_company_id` (`company_id`),
  KEY `idx_carta_porte_documents_branch_id` (`branch_id`),
  KEY `idx_carta_porte_documents_shipment_id` (`shipment_id`),
  KEY `idx_carta_porte_documents_fiscal_company_id` (`fiscal_company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 98: carta_porte_goods
CREATE TABLE IF NOT EXISTS `carta_porte_goods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `carta_porte_document_id` BIGINT UNSIGNED NOT NULL,
  `shipment_content_line_id` BIGINT UNSIGNED NULL,
  `sat_product_code` VARCHAR(30) NOT NULL,
  `sat_unit_code` VARCHAR(30) NOT NULL,
  `weight_kg` DECIMAL(12,3) NOT NULL,
  `is_hazardous` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_carta_porte_goods_deleted_at` (`deleted_at`),
  KEY `idx_carta_porte_goods_carta_porte_document_id` (`carta_porte_document_id`),
  KEY `idx_carta_porte_goods_shipment_content_line_id` (`shipment_content_line_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 99: invoices
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `fiscal_company_id` BIGINT UNSIGNED NOT NULL,
  `uuid` VARCHAR(80) NULL,
  `subtotal` DECIMAL(14,2) NOT NULL,
  `tax_total` DECIMAL(14,2) NOT NULL,
  `total` DECIMAL(14,2) NOT NULL,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `status` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_invoices_deleted_at` (`deleted_at`),
  KEY `idx_invoices_company_id` (`company_id`),
  KEY `idx_invoices_branch_id` (`branch_id`),
  KEY `idx_invoices_customer_id` (`customer_id`),
  KEY `idx_invoices_fiscal_company_id` (`fiscal_company_id`),
  KEY `idx_invoices_currency_id` (`currency_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla 100: system_audit_logs (original: audit_logs)
CREATE TABLE IF NOT EXISTS `system_audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `company_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT UNSIGNED NULL,
  `user_id` BIGINT UNSIGNED NULL,
  `action` VARCHAR(120) NOT NULL,
  `entity_type` VARCHAR(120) NOT NULL,
  `entity_id` BIGINT UNSIGNED NULL,
  `ip_address` VARCHAR(45) NULL,
  `user_agent` VARCHAR(255) NULL,
  `performed_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_system_audit_logs_deleted_at` (`deleted_at`),
  KEY `idx_system_audit_logs_company_id` (`company_id`),
  KEY `idx_system_audit_logs_branch_id` (`branch_id`),
  KEY `idx_system_audit_logs_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- Laravel / Breeze / Sanctum / Spatie compatibility tables
-- ============================================================

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE IF NOT EXISTS `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` TEXT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `model_type` VARCHAR(255) NOT NULL,
  `model_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` BIGINT UNSIGNED NOT NULL,
  `model_type` VARCHAR(255) NOT NULL,
  `model_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================
-- Helpers para importar varias veces sin romper constraints
-- ============================================================

DROP PROCEDURE IF EXISTS add_fk_if_missing;
DELIMITER $$
CREATE PROCEDURE add_fk_if_missing(
  IN in_schema VARCHAR(128),
  IN in_table VARCHAR(128),
  IN in_constraint VARCHAR(128),
  IN in_sql TEXT
)
BEGIN
  IF NOT EXISTS (
    SELECT 1
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = in_schema
      AND TABLE_NAME = in_table
      AND CONSTRAINT_NAME = in_constraint
  ) THEN
    SET @ddl = in_sql;
    PREPARE stmt FROM @ddl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END$$
DELIMITER ;

-- ============================================================
-- Foreign keys válidas entre tablas principales
-- ============================================================

-- Foreign keys vÃ¡lidas entre las 100 tablas
CALL add_fk_if_missing(DATABASE(), 'companies', 'fk_companies_country_id_countries', 'ALTER TABLE `companies` ADD CONSTRAINT `fk_companies_country_id_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'branches', 'fk_branches_company_id_companies', 'ALTER TABLE `branches` ADD CONSTRAINT `fk_branches_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'branches', 'fk_branches_address_id_addresses', 'ALTER TABLE `branches` ADD CONSTRAINT `fk_branches_address_id_addresses` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'users', 'fk_users_company_id_companies', 'ALTER TABLE `users` ADD CONSTRAINT `fk_users_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'users', 'fk_users_branch_id_branches', 'ALTER TABLE `users` ADD CONSTRAINT `fk_users_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'roles', 'fk_roles_company_id_companies', 'ALTER TABLE `roles` ADD CONSTRAINT `fk_roles_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'role_permission', 'fk_role_permission_role_id_roles', 'ALTER TABLE `role_permission` ADD CONSTRAINT `fk_role_permission_role_id_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'role_permission', 'fk_role_permission_permission_id_permissions', 'ALTER TABLE `role_permission` ADD CONSTRAINT `fk_role_permission_permission_id_permissions` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'role_permission', 'fk_role_permission_granted_by_user_id_users', 'ALTER TABLE `role_permission` ADD CONSTRAINT `fk_role_permission_granted_by_user_id_users` FOREIGN KEY (`granted_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'user_role', 'fk_user_role_user_id_users', 'ALTER TABLE `user_role` ADD CONSTRAINT `fk_user_role_user_id_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'user_role', 'fk_user_role_role_id_roles', 'ALTER TABLE `user_role` ADD CONSTRAINT `fk_user_role_role_id_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'user_role', 'fk_user_role_branch_id_branches', 'ALTER TABLE `user_role` ADD CONSTRAINT `fk_user_role_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'audit_logs', 'fk_audit_logs_company_id_companies', 'ALTER TABLE `audit_logs` ADD CONSTRAINT `fk_audit_logs_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'audit_logs', 'fk_audit_logs_user_id_users', 'ALTER TABLE `audit_logs` ADD CONSTRAINT `fk_audit_logs_user_id_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'states', 'fk_states_country_id_countries', 'ALTER TABLE `states` ADD CONSTRAINT `fk_states_country_id_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'municipalities', 'fk_municipalities_state_id_states', 'ALTER TABLE `municipalities` ADD CONSTRAINT `fk_municipalities_state_id_states` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'postal_codes', 'fk_postal_codes_country_id_countries', 'ALTER TABLE `postal_codes` ADD CONSTRAINT `fk_postal_codes_country_id_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'postal_codes', 'fk_postal_codes_state_id_states', 'ALTER TABLE `postal_codes` ADD CONSTRAINT `fk_postal_codes_state_id_states` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'postal_codes', 'fk_postal_codes_municipality_id_municipalities', 'ALTER TABLE `postal_codes` ADD CONSTRAINT `fk_postal_codes_municipality_id_municipalities` FOREIGN KEY (`municipality_id`) REFERENCES `municipalities` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'neighborhoods', 'fk_neighborhoods_postal_code_id_postal_codes', 'ALTER TABLE `neighborhoods` ADD CONSTRAINT `fk_neighborhoods_postal_code_id_postal_codes` FOREIGN KEY (`postal_code_id`) REFERENCES `postal_codes` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'addresses', 'fk_addresses_country_id_countries', 'ALTER TABLE `addresses` ADD CONSTRAINT `fk_addresses_country_id_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'addresses', 'fk_addresses_state_id_states', 'ALTER TABLE `addresses` ADD CONSTRAINT `fk_addresses_state_id_states` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'addresses', 'fk_addresses_municipality_id_municipalities', 'ALTER TABLE `addresses` ADD CONSTRAINT `fk_addresses_municipality_id_municipalities` FOREIGN KEY (`municipality_id`) REFERENCES `municipalities` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'addresses', 'fk_addresses_postal_code_id_postal_codes', 'ALTER TABLE `addresses` ADD CONSTRAINT `fk_addresses_postal_code_id_postal_codes` FOREIGN KEY (`postal_code_id`) REFERENCES `postal_codes` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'addresses', 'fk_addresses_neighborhood_id_neighborhoods', 'ALTER TABLE `addresses` ADD CONSTRAINT `fk_addresses_neighborhood_id_neighborhoods` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'clients', 'fk_clients_company_id_companies', 'ALTER TABLE `clients` ADD CONSTRAINT `fk_clients_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'clients', 'fk_clients_default_rate_tier_id_rate_tiers', 'ALTER TABLE `clients` ADD CONSTRAINT `fk_clients_default_rate_tier_id_rate_tiers` FOREIGN KEY (`default_rate_tier_id`) REFERENCES `rate_tiers` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'contacts', 'fk_contacts_client_id_clients', 'ALTER TABLE `contacts` ADD CONSTRAINT `fk_contacts_client_id_clients` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'client_addresses', 'fk_client_addresses_client_id_clients', 'ALTER TABLE `client_addresses` ADD CONSTRAINT `fk_client_addresses_client_id_clients` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'client_addresses', 'fk_client_addresses_address_id_addresses', 'ALTER TABLE `client_addresses` ADD CONSTRAINT `fk_client_addresses_address_id_addresses` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_accounts', 'fk_carrier_accounts_company_id_companies', 'ALTER TABLE `carrier_accounts` ADD CONSTRAINT `fk_carrier_accounts_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_accounts', 'fk_carrier_accounts_carrier_id_carriers', 'ALTER TABLE `carrier_accounts` ADD CONSTRAINT `fk_carrier_accounts_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_credentials', 'fk_carrier_credentials_carrier_account_id_carrier_accounts', 'ALTER TABLE `carrier_credentials` ADD CONSTRAINT `fk_carrier_credentials_carrier_account_id_carrier_accounts` FOREIGN KEY (`carrier_account_id`) REFERENCES `carrier_accounts` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_services', 'fk_carrier_services_carrier_id_carriers', 'ALTER TABLE `carrier_services` ADD CONSTRAINT `fk_carrier_services_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_services', 'fk_carrier_services_service_type_id_service_types', 'ALTER TABLE `carrier_services` ADD CONSTRAINT `fk_carrier_services_service_type_id_service_types` FOREIGN KEY (`service_type_id`) REFERENCES `service_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'zone_groups', 'fk_zone_groups_company_id_companies', 'ALTER TABLE `zone_groups` ADD CONSTRAINT `fk_zone_groups_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'zones', 'fk_zones_zone_group_id_zone_groups', 'ALTER TABLE `zones` ADD CONSTRAINT `fk_zones_zone_group_id_zone_groups` FOREIGN KEY (`zone_group_id`) REFERENCES `zone_groups` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'zones', 'fk_zones_origin_country_id_countries', 'ALTER TABLE `zones` ADD CONSTRAINT `fk_zones_origin_country_id_countries` FOREIGN KEY (`origin_country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'zones', 'fk_zones_destination_country_id_countries', 'ALTER TABLE `zones` ADD CONSTRAINT `fk_zones_destination_country_id_countries` FOREIGN KEY (`destination_country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'zone_postal_code', 'fk_zone_postal_code_zone_id_zones', 'ALTER TABLE `zone_postal_code` ADD CONSTRAINT `fk_zone_postal_code_zone_id_zones` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'zone_postal_code', 'fk_zone_postal_code_postal_code_id_postal_codes', 'ALTER TABLE `zone_postal_code` ADD CONSTRAINT `fk_zone_postal_code_postal_code_id_postal_codes` FOREIGN KEY (`postal_code_id`) REFERENCES `postal_codes` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_cards', 'fk_rate_cards_company_id_companies', 'ALTER TABLE `rate_cards` ADD CONSTRAINT `fk_rate_cards_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_cards', 'fk_rate_cards_carrier_service_id_carrier_services', 'ALTER TABLE `rate_cards` ADD CONSTRAINT `fk_rate_cards_carrier_service_id_carrier_services` FOREIGN KEY (`carrier_service_id`) REFERENCES `carrier_services` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'rate_cards', 'fk_rate_cards_rate_tier_id_rate_tiers', 'ALTER TABLE `rate_cards` ADD CONSTRAINT `fk_rate_cards_rate_tier_id_rate_tiers` FOREIGN KEY (`rate_tier_id`) REFERENCES `rate_tiers` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_card_items', 'fk_rate_card_items_rate_card_id_rate_cards', 'ALTER TABLE `rate_card_items` ADD CONSTRAINT `fk_rate_card_items_rate_card_id_rate_cards` FOREIGN KEY (`rate_card_id`) REFERENCES `rate_cards` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_card_items', 'fk_rate_card_items_zone_id_zones', 'ALTER TABLE `rate_card_items` ADD CONSTRAINT `fk_rate_card_items_zone_id_zones` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_card_items', 'fk_rate_card_items_weight_bracket_id_weight_brackets', 'ALTER TABLE `rate_card_items` ADD CONSTRAINT `fk_rate_card_items_weight_bracket_id_weight_brackets` FOREIGN KEY (`weight_bracket_id`) REFERENCES `weight_brackets` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_surcharges', 'fk_rate_surcharges_rate_card_id_rate_cards', 'ALTER TABLE `rate_surcharges` ADD CONSTRAINT `fk_rate_surcharges_rate_card_id_rate_cards` FOREIGN KEY (`rate_card_id`) REFERENCES `rate_cards` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_surcharges', 'fk_rate_surcharges_surcharge_type_id_surcharge_types', 'ALTER TABLE `rate_surcharges` ADD CONSTRAINT `fk_rate_surcharges_surcharge_type_id_surcharge_types` FOREIGN KEY (`surcharge_type_id`) REFERENCES `surcharge_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'pricing_rules', 'fk_pricing_rules_company_id_companies', 'ALTER TABLE `pricing_rules` ADD CONSTRAINT `fk_pricing_rules_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'pricing_rules', 'fk_pricing_rules_rate_tier_id_rate_tiers', 'ALTER TABLE `pricing_rules` ADD CONSTRAINT `fk_pricing_rules_rate_tier_id_rate_tiers` FOREIGN KEY (`rate_tier_id`) REFERENCES `rate_tiers` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'pricing_rules', 'fk_pricing_rules_carrier_id_carriers', 'ALTER TABLE `pricing_rules` ADD CONSTRAINT `fk_pricing_rules_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'tariff_authorizations', 'fk_tariff_authorizations_rate_card_id_rate_cards', 'ALTER TABLE `tariff_authorizations` ADD CONSTRAINT `fk_tariff_authorizations_rate_card_id_rate_cards` FOREIGN KEY (`rate_card_id`) REFERENCES `rate_cards` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'tariff_authorizations', 'fk_tariff_authorizations_requested_by_user_id_users', 'ALTER TABLE `tariff_authorizations` ADD CONSTRAINT `fk_tariff_authorizations_requested_by_user_id_users` FOREIGN KEY (`requested_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'tariff_authorizations', 'fk_tariff_authorizations_approved_by_user_id_users', 'ALTER TABLE `tariff_authorizations` ADD CONSTRAINT `fk_tariff_authorizations_approved_by_user_id_users` FOREIGN KEY (`approved_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'commodity_items', 'fk_commodity_items_commodity_category_id_commodity_c_79cda558', 'ALTER TABLE `commodity_items` ADD CONSTRAINT `fk_commodity_items_commodity_category_id_commodity_c_79cda558` FOREIGN KEY (`commodity_category_id`) REFERENCES `commodity_categories` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'commodity_items', 'fk_commodity_items_customs_code_id_customs_codes', 'ALTER TABLE `commodity_items` ADD CONSTRAINT `fk_commodity_items_customs_code_id_customs_codes` FOREIGN KEY (`customs_code_id`) REFERENCES `customs_codes` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'content_restrictions', 'fk_content_restrictions_commodity_item_id_commodity_items', 'ALTER TABLE `content_restrictions` ADD CONSTRAINT `fk_content_restrictions_commodity_item_id_commodity_items` FOREIGN KEY (`commodity_item_id`) REFERENCES `commodity_items` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'content_restrictions', 'fk_content_restrictions_country_id_countries', 'ALTER TABLE `content_restrictions` ADD CONSTRAINT `fk_content_restrictions_country_id_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipment_documents', 'fk_shipment_documents_shipment_id_shipments', 'ALTER TABLE `shipment_documents` ADD CONSTRAINT `fk_shipment_documents_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_documents', 'fk_shipment_documents_document_type_id_document_types', 'ALTER TABLE `shipment_documents` ADD CONSTRAINT `fk_shipment_documents_document_type_id_document_types` FOREIGN KEY (`document_type_id`) REFERENCES `document_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_documents', 'fk_shipment_documents_reviewed_by_user_id_users', 'ALTER TABLE `shipment_documents` ADD CONSTRAINT `fk_shipment_documents_reviewed_by_user_id_users` FOREIGN KEY (`reviewed_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'quotes', 'fk_quotes_company_id_companies', 'ALTER TABLE `quotes` ADD CONSTRAINT `fk_quotes_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quotes', 'fk_quotes_branch_id_branches', 'ALTER TABLE `quotes` ADD CONSTRAINT `fk_quotes_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quotes', 'fk_quotes_client_id_clients', 'ALTER TABLE `quotes` ADD CONSTRAINT `fk_quotes_client_id_clients` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'quotes', 'fk_quotes_origin_address_id_addresses', 'ALTER TABLE `quotes` ADD CONSTRAINT `fk_quotes_origin_address_id_addresses` FOREIGN KEY (`origin_address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quotes', 'fk_quotes_destination_address_id_addresses', 'ALTER TABLE `quotes` ADD CONSTRAINT `fk_quotes_destination_address_id_addresses` FOREIGN KEY (`destination_address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_packages', 'fk_quote_packages_quote_id_quotes', 'ALTER TABLE `quote_packages` ADD CONSTRAINT `fk_quote_packages_quote_id_quotes` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_rates', 'fk_quote_rates_quote_id_quotes', 'ALTER TABLE `quote_rates` ADD CONSTRAINT `fk_quote_rates_quote_id_quotes` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_rates', 'fk_quote_rates_carrier_service_id_carrier_services', 'ALTER TABLE `quote_rates` ADD CONSTRAINT `fk_quote_rates_carrier_service_id_carrier_services` FOREIGN KEY (`carrier_service_id`) REFERENCES `carrier_services` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_rates', 'fk_quote_rates_carrier_account_id_carrier_accounts', 'ALTER TABLE `quote_rates` ADD CONSTRAINT `fk_quote_rates_carrier_account_id_carrier_accounts` FOREIGN KEY (`carrier_account_id`) REFERENCES `carrier_accounts` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipments', 'fk_shipments_company_id_companies', 'ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipments', 'fk_shipments_branch_id_branches', 'ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipments', 'fk_shipments_quote_id_quotes', 'ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_quote_id_quotes` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipments', 'fk_shipments_client_id_clients', 'ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_client_id_clients` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipments', 'fk_shipments_carrier_service_id_carrier_services', 'ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_carrier_service_id_carrier_services` FOREIGN KEY (`carrier_service_id`) REFERENCES `carrier_services` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipments', 'fk_shipments_origin_address_id_addresses', 'ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_origin_address_id_addresses` FOREIGN KEY (`origin_address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipments', 'fk_shipments_destination_address_id_addresses', 'ALTER TABLE `shipments` ADD CONSTRAINT `fk_shipments_destination_address_id_addresses` FOREIGN KEY (`destination_address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_packages', 'fk_shipment_packages_shipment_id_shipments', 'ALTER TABLE `shipment_packages` ADD CONSTRAINT `fk_shipment_packages_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_charges', 'fk_shipment_charges_shipment_id_shipments', 'ALTER TABLE `shipment_charges` ADD CONSTRAINT `fk_shipment_charges_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_charges', 'fk_shipment_charges_surcharge_type_id_surcharge_types', 'ALTER TABLE `shipment_charges` ADD CONSTRAINT `fk_shipment_charges_surcharge_type_id_surcharge_types` FOREIGN KEY (`surcharge_type_id`) REFERENCES `surcharge_types` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipment_commodities', 'fk_shipment_commodities_shipment_id_shipments', 'ALTER TABLE `shipment_commodities` ADD CONSTRAINT `fk_shipment_commodities_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_commodities', 'fk_shipment_commodities_commodity_item_id_commodity_items', 'ALTER TABLE `shipment_commodities` ADD CONSTRAINT `fk_shipment_commodities_commodity_item_id_commodity_items` FOREIGN KEY (`commodity_item_id`) REFERENCES `commodity_items` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'tracking_events', 'fk_tracking_events_shipment_id_shipments', 'ALTER TABLE `tracking_events` ADD CONSTRAINT `fk_tracking_events_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'tracking_events', 'fk_tracking_events_carrier_id_carriers', 'ALTER TABLE `tracking_events` ADD CONSTRAINT `fk_tracking_events_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'tracking_status_map', 'fk_tracking_status_map_carrier_id_carriers', 'ALTER TABLE `tracking_status_map` ADD CONSTRAINT `fk_tracking_status_map_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'incidents', 'fk_incidents_shipment_id_shipments', 'ALTER TABLE `incidents` ADD CONSTRAINT `fk_incidents_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'incidents', 'fk_incidents_reported_by_user_id_users', 'ALTER TABLE `incidents` ADD CONSTRAINT `fk_incidents_reported_by_user_id_users` FOREIGN KEY (`reported_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'proof_of_delivery', 'fk_proof_of_delivery_shipment_id_shipments', 'ALTER TABLE `proof_of_delivery` ADD CONSTRAINT `fk_proof_of_delivery_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'proof_of_delivery', 'fk_proof_of_delivery_captured_by_user_id_users', 'ALTER TABLE `proof_of_delivery` ADD CONSTRAINT `fk_proof_of_delivery_captured_by_user_id_users` FOREIGN KEY (`captured_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'content_categories', 'fk_content_categories_parent_id_content_categories', 'ALTER TABLE `content_categories` ADD CONSTRAINT `fk_content_categories_parent_id_content_categories` FOREIGN KEY (`parent_id`) REFERENCES `content_categories` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'content_items', 'fk_content_items_content_category_id_content_categories', 'ALTER TABLE `content_items` ADD CONSTRAINT `fk_content_items_content_category_id_content_categories` FOREIGN KEY (`content_category_id`) REFERENCES `content_categories` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'hs_codes', 'fk_hs_codes_country_id_countries', 'ALTER TABLE `hs_codes` ADD CONSTRAINT `fk_hs_codes_country_id_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'content_hs_code_mappings', 'fk_content_hs_code_mappings_content_item_id_content_items', 'ALTER TABLE `content_hs_code_mappings` ADD CONSTRAINT `fk_content_hs_code_mappings_content_item_id_content_items` FOREIGN KEY (`content_item_id`) REFERENCES `content_items` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'content_hs_code_mappings', 'fk_content_hs_code_mappings_hs_code_id_hs_codes', 'ALTER TABLE `content_hs_code_mappings` ADD CONSTRAINT `fk_content_hs_code_mappings_hs_code_id_hs_codes` FOREIGN KEY (`hs_code_id`) REFERENCES `hs_codes` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'prohibited_content_rules', 'fk_prohibited_content_rules_content_item_id_content_items', 'ALTER TABLE `prohibited_content_rules` ADD CONSTRAINT `fk_prohibited_content_rules_content_item_id_content_items` FOREIGN KEY (`content_item_id`) REFERENCES `content_items` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'prohibited_content_rules', 'fk_prohibited_content_rules_content_category_id_cont_22e939a8', 'ALTER TABLE `prohibited_content_rules` ADD CONSTRAINT `fk_prohibited_content_rules_content_category_id_cont_22e939a8` FOREIGN KEY (`content_category_id`) REFERENCES `content_categories` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'prohibited_content_rules', 'fk_prohibited_content_rules_country_id_countries', 'ALTER TABLE `prohibited_content_rules` ADD CONSTRAINT `fk_prohibited_content_rules_country_id_countries` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'prohibited_content_rules', 'fk_prohibited_content_rules_carrier_id_carriers', 'ALTER TABLE `prohibited_content_rules` ADD CONSTRAINT `fk_prohibited_content_rules_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'restricted_content_documents', 'fk_restricted_content_documents_prohibited_content_r_474ad1f1', 'ALTER TABLE `restricted_content_documents` ADD CONSTRAINT `fk_restricted_content_documents_prohibited_content_r_474ad1f1` FOREIGN KEY (`prohibited_content_rule_id`) REFERENCES `prohibited_content_rules` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'restricted_content_documents', 'fk_restricted_content_documents_document_type_id_cus_ad71b63d', 'ALTER TABLE `restricted_content_documents` ADD CONSTRAINT `fk_restricted_content_documents_document_type_id_cus_ad71b63d` FOREIGN KEY (`document_type_id`) REFERENCES `customs_document_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customs_declarations', 'fk_customs_declarations_company_id_companies', 'ALTER TABLE `customs_declarations` ADD CONSTRAINT `fk_customs_declarations_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customs_declarations', 'fk_customs_declarations_branch_id_branches', 'ALTER TABLE `customs_declarations` ADD CONSTRAINT `fk_customs_declarations_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'customs_declarations', 'fk_customs_declarations_shipment_id_shipments', 'ALTER TABLE `customs_declarations` ADD CONSTRAINT `fk_customs_declarations_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customs_document_uploads', 'fk_customs_document_uploads_company_id_companies', 'ALTER TABLE `customs_document_uploads` ADD CONSTRAINT `fk_customs_document_uploads_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customs_document_uploads', 'fk_customs_document_uploads_branch_id_branches', 'ALTER TABLE `customs_document_uploads` ADD CONSTRAINT `fk_customs_document_uploads_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'customs_document_uploads', 'fk_customs_document_uploads_customs_declaration_id_c_8735c1e5', 'ALTER TABLE `customs_document_uploads` ADD CONSTRAINT `fk_customs_document_uploads_customs_declaration_id_c_8735c1e5` FOREIGN KEY (`customs_declaration_id`) REFERENCES `customs_declarations` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customs_document_uploads', 'fk_customs_document_uploads_document_type_id_customs_d1358adc', 'ALTER TABLE `customs_document_uploads` ADD CONSTRAINT `fk_customs_document_uploads_document_type_id_customs_d1358adc` FOREIGN KEY (`document_type_id`) REFERENCES `customs_document_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customs_document_uploads', 'fk_customs_document_uploads_verified_by_user_id_users', 'ALTER TABLE `customs_document_uploads` ADD CONSTRAINT `fk_customs_document_uploads_verified_by_user_id_users` FOREIGN KEY (`verified_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'customs_holds', 'fk_customs_holds_company_id_companies', 'ALTER TABLE `customs_holds` ADD CONSTRAINT `fk_customs_holds_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customs_holds', 'fk_customs_holds_branch_id_branches', 'ALTER TABLE `customs_holds` ADD CONSTRAINT `fk_customs_holds_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'customs_holds', 'fk_customs_holds_customs_declaration_id_customs_declarations', 'ALTER TABLE `customs_holds` ADD CONSTRAINT `fk_customs_holds_customs_declaration_id_customs_declarations` FOREIGN KEY (`customs_declaration_id`) REFERENCES `customs_declarations` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'integration_carrier_accounts', 'fk_integration_carrier_accounts_company_id_companies', 'ALTER TABLE `integration_carrier_accounts` ADD CONSTRAINT `fk_integration_carrier_accounts_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'integration_carrier_accounts', 'fk_integration_carrier_accounts_branch_id_branches', 'ALTER TABLE `integration_carrier_accounts` ADD CONSTRAINT `fk_integration_carrier_accounts_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'integration_carrier_accounts', 'fk_integration_carrier_accounts_carrier_id_carriers', 'ALTER TABLE `integration_carrier_accounts` ADD CONSTRAINT `fk_integration_carrier_accounts_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'integration_carrier_credentials', 'fk_integration_carrier_credentials_carrier_account_i_d2fa836f', 'ALTER TABLE `integration_carrier_credentials` ADD CONSTRAINT `fk_integration_carrier_credentials_carrier_account_i_d2fa836f` FOREIGN KEY (`carrier_account_id`) REFERENCES `integration_carrier_accounts` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'integration_carrier_services', 'fk_integration_carrier_services_carrier_id_carriers', 'ALTER TABLE `integration_carrier_services` ADD CONSTRAINT `fk_integration_carrier_services_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_api_requests', 'fk_carrier_api_requests_company_id_companies', 'ALTER TABLE `carrier_api_requests` ADD CONSTRAINT `fk_carrier_api_requests_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_api_requests', 'fk_carrier_api_requests_branch_id_branches', 'ALTER TABLE `carrier_api_requests` ADD CONSTRAINT `fk_carrier_api_requests_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'carrier_api_requests', 'fk_carrier_api_requests_carrier_account_id_integrati_4482c911', 'ALTER TABLE `carrier_api_requests` ADD CONSTRAINT `fk_carrier_api_requests_carrier_account_id_integrati_4482c911` FOREIGN KEY (`carrier_account_id`) REFERENCES `integration_carrier_accounts` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_api_requests', 'fk_carrier_api_requests_shipment_id_shipments', 'ALTER TABLE `carrier_api_requests` ADD CONSTRAINT `fk_carrier_api_requests_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'carrier_api_responses', 'fk_carrier_api_responses_carrier_api_request_id_carr_2ae463b0', 'ALTER TABLE `carrier_api_responses` ADD CONSTRAINT `fk_carrier_api_responses_carrier_api_request_id_carr_2ae463b0` FOREIGN KEY (`carrier_api_request_id`) REFERENCES `carrier_api_requests` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_batches', 'fk_quote_batches_company_id_companies', 'ALTER TABLE `quote_batches` ADD CONSTRAINT `fk_quote_batches_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_batches', 'fk_quote_batches_branch_id_branches', 'ALTER TABLE `quote_batches` ADD CONSTRAINT `fk_quote_batches_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'quote_batches', 'fk_quote_batches_customer_id_clients', 'ALTER TABLE `quote_batches` ADD CONSTRAINT `fk_quote_batches_customer_id_clients` FOREIGN KEY (`customer_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'quote_batches', 'fk_quote_batches_origin_address_id_addresses', 'ALTER TABLE `quote_batches` ADD CONSTRAINT `fk_quote_batches_origin_address_id_addresses` FOREIGN KEY (`origin_address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_batches', 'fk_quote_batches_destination_address_id_addresses', 'ALTER TABLE `quote_batches` ADD CONSTRAINT `fk_quote_batches_destination_address_id_addresses` FOREIGN KEY (`destination_address_id`) REFERENCES `addresses` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_batches', 'fk_quote_batches_requested_by_user_id_users', 'ALTER TABLE `quote_batches` ADD CONSTRAINT `fk_quote_batches_requested_by_user_id_users` FOREIGN KEY (`requested_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'quote_options', 'fk_quote_options_quote_batch_id_quote_batches', 'ALTER TABLE `quote_options` ADD CONSTRAINT `fk_quote_options_quote_batch_id_quote_batches` FOREIGN KEY (`quote_batch_id`) REFERENCES `quote_batches` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_options', 'fk_quote_options_carrier_id_carriers', 'ALTER TABLE `quote_options` ADD CONSTRAINT `fk_quote_options_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'quote_options', 'fk_quote_options_carrier_service_id_integration_carr_7d89ba8e', 'ALTER TABLE `quote_options` ADD CONSTRAINT `fk_quote_options_carrier_service_id_integration_carr_7d89ba8e` FOREIGN KEY (`carrier_service_id`) REFERENCES `integration_carrier_services` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'quote_option_charges', 'fk_quote_option_charges_quote_option_id_quote_options', 'ALTER TABLE `quote_option_charges` ADD CONSTRAINT `fk_quote_option_charges_quote_option_id_quote_options` FOREIGN KEY (`quote_option_id`) REFERENCES `quote_options` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'quote_option_charges', 'fk_quote_option_charges_charge_type_id_charge_types', 'ALTER TABLE `quote_option_charges` ADD CONSTRAINT `fk_quote_option_charges_charge_type_id_charge_types` FOREIGN KEY (`charge_type_id`) REFERENCES `charge_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'pricing_factor_groups', 'fk_pricing_factor_groups_company_id_companies', 'ALTER TABLE `pricing_factor_groups` ADD CONSTRAINT `fk_pricing_factor_groups_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'pricing_factor_groups', 'fk_pricing_factor_groups_branch_id_branches', 'ALTER TABLE `pricing_factor_groups` ADD CONSTRAINT `fk_pricing_factor_groups_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'pricing_factors', 'fk_pricing_factors_pricing_factor_group_id_pricing_f_e1bb6c67', 'ALTER TABLE `pricing_factors` ADD CONSTRAINT `fk_pricing_factors_pricing_factor_group_id_pricing_f_e1bb6c67` FOREIGN KEY (`pricing_factor_group_id`) REFERENCES `pricing_factor_groups` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customer_pricing_profiles', 'fk_customer_pricing_profiles_company_id_companies', 'ALTER TABLE `customer_pricing_profiles` ADD CONSTRAINT `fk_customer_pricing_profiles_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customer_pricing_profiles', 'fk_customer_pricing_profiles_branch_id_branches', 'ALTER TABLE `customer_pricing_profiles` ADD CONSTRAINT `fk_customer_pricing_profiles_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'customer_pricing_profiles', 'fk_customer_pricing_profiles_customer_id_clients', 'ALTER TABLE `customer_pricing_profiles` ADD CONSTRAINT `fk_customer_pricing_profiles_customer_id_clients` FOREIGN KEY (`customer_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customer_pricing_profiles', 'fk_customer_pricing_profiles_pricing_factor_group_id_90297f28', 'ALTER TABLE `customer_pricing_profiles` ADD CONSTRAINT `fk_customer_pricing_profiles_pricing_factor_group_id_90297f28` FOREIGN KEY (`pricing_factor_group_id`) REFERENCES `pricing_factor_groups` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'customer_pricing_profiles', 'fk_customer_pricing_profiles_authorized_by_user_id_users', 'ALTER TABLE `customer_pricing_profiles` ADD CONSTRAINT `fk_customer_pricing_profiles_authorized_by_user_id_users` FOREIGN KEY (`authorized_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'pricing_approval_logs', 'fk_pricing_approval_logs_company_id_companies', 'ALTER TABLE `pricing_approval_logs` ADD CONSTRAINT `fk_pricing_approval_logs_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'pricing_approval_logs', 'fk_pricing_approval_logs_branch_id_branches', 'ALTER TABLE `pricing_approval_logs` ADD CONSTRAINT `fk_pricing_approval_logs_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'pricing_approval_logs', 'fk_pricing_approval_logs_pricing_factor_group_id_pri_de0d8705', 'ALTER TABLE `pricing_approval_logs` ADD CONSTRAINT `fk_pricing_approval_logs_pricing_factor_group_id_pri_de0d8705` FOREIGN KEY (`pricing_factor_group_id`) REFERENCES `pricing_factor_groups` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'pricing_approval_logs', 'fk_pricing_approval_logs_customer_id_clients', 'ALTER TABLE `pricing_approval_logs` ADD CONSTRAINT `fk_pricing_approval_logs_customer_id_clients` FOREIGN KEY (`customer_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'pricing_approval_logs', 'fk_pricing_approval_logs_requested_by_user_id_users', 'ALTER TABLE `pricing_approval_logs` ADD CONSTRAINT `fk_pricing_approval_logs_requested_by_user_id_users` FOREIGN KEY (`requested_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'pricing_approval_logs', 'fk_pricing_approval_logs_approved_by_user_id_users', 'ALTER TABLE `pricing_approval_logs` ADD CONSTRAINT `fk_pricing_approval_logs_approved_by_user_id_users` FOREIGN KEY (`approved_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'advanced_rate_cards', 'fk_advanced_rate_cards_company_id_companies', 'ALTER TABLE `advanced_rate_cards` ADD CONSTRAINT `fk_advanced_rate_cards_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'advanced_rate_cards', 'fk_advanced_rate_cards_branch_id_branches', 'ALTER TABLE `advanced_rate_cards` ADD CONSTRAINT `fk_advanced_rate_cards_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'advanced_rate_cards', 'fk_advanced_rate_cards_carrier_id_carriers', 'ALTER TABLE `advanced_rate_cards` ADD CONSTRAINT `fk_advanced_rate_cards_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'rate_card_weight_brackets', 'fk_rate_card_weight_brackets_rate_card_id_advanced_r_1bd76cd1', 'ALTER TABLE `rate_card_weight_brackets` ADD CONSTRAINT `fk_rate_card_weight_brackets_rate_card_id_advanced_r_1bd76cd1` FOREIGN KEY (`rate_card_id`) REFERENCES `advanced_rate_cards` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rate_card_weight_brackets', 'fk_rate_card_weight_brackets_zone_id_zones', 'ALTER TABLE `rate_card_weight_brackets` ADD CONSTRAINT `fk_rate_card_weight_brackets_zone_id_zones` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'carrier_tracking_mappings', 'fk_carrier_tracking_mappings_carrier_id_carriers', 'ALTER TABLE `carrier_tracking_mappings` ADD CONSTRAINT `fk_carrier_tracking_mappings_carrier_id_carriers` FOREIGN KEY (`carrier_id`) REFERENCES `carriers` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carrier_tracking_mappings', 'fk_carrier_tracking_mappings_tracking_event_type_id__0f43f28e', 'ALTER TABLE `carrier_tracking_mappings` ADD CONSTRAINT `fk_carrier_tracking_mappings_tracking_event_type_id__0f43f28e` FOREIGN KEY (`tracking_event_type_id`) REFERENCES `tracking_event_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_tracking_events', 'fk_shipment_tracking_events_company_id_companies', 'ALTER TABLE `shipment_tracking_events` ADD CONSTRAINT `fk_shipment_tracking_events_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_tracking_events', 'fk_shipment_tracking_events_branch_id_branches', 'ALTER TABLE `shipment_tracking_events` ADD CONSTRAINT `fk_shipment_tracking_events_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipment_tracking_events', 'fk_shipment_tracking_events_shipment_id_shipments', 'ALTER TABLE `shipment_tracking_events` ADD CONSTRAINT `fk_shipment_tracking_events_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_tracking_events', 'fk_shipment_tracking_events_tracking_event_type_id_t_e3038786', 'ALTER TABLE `shipment_tracking_events` ADD CONSTRAINT `fk_shipment_tracking_events_tracking_event_type_id_t_e3038786` FOREIGN KEY (`tracking_event_type_id`) REFERENCES `tracking_event_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_tracking_events', 'fk_shipment_tracking_events_tracking_source_id_track_c2209b61', 'ALTER TABLE `shipment_tracking_events` ADD CONSTRAINT `fk_shipment_tracking_events_tracking_source_id_track_c2209b61` FOREIGN KEY (`tracking_source_id`) REFERENCES `tracking_sources` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'tracking_sync_jobs', 'fk_tracking_sync_jobs_company_id_companies', 'ALTER TABLE `tracking_sync_jobs` ADD CONSTRAINT `fk_tracking_sync_jobs_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'tracking_sync_jobs', 'fk_tracking_sync_jobs_branch_id_branches', 'ALTER TABLE `tracking_sync_jobs` ADD CONSTRAINT `fk_tracking_sync_jobs_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'tracking_sync_jobs', 'fk_tracking_sync_jobs_carrier_account_id_integration_38abc18e', 'ALTER TABLE `tracking_sync_jobs` ADD CONSTRAINT `fk_tracking_sync_jobs_carrier_account_id_integration_38abc18e` FOREIGN KEY (`carrier_account_id`) REFERENCES `integration_carrier_accounts` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'tracking_sync_jobs', 'fk_tracking_sync_jobs_shipment_id_shipments', 'ALTER TABLE `tracking_sync_jobs` ADD CONSTRAINT `fk_tracking_sync_jobs_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'scan_devices', 'fk_scan_devices_company_id_companies', 'ALTER TABLE `scan_devices` ADD CONSTRAINT `fk_scan_devices_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'scan_devices', 'fk_scan_devices_branch_id_branches', 'ALTER TABLE `scan_devices` ADD CONSTRAINT `fk_scan_devices_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'scan_devices', 'fk_scan_devices_assigned_user_id_users', 'ALTER TABLE `scan_devices` ADD CONSTRAINT `fk_scan_devices_assigned_user_id_users` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'scan_events', 'fk_scan_events_company_id_companies', 'ALTER TABLE `scan_events` ADD CONSTRAINT `fk_scan_events_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'scan_events', 'fk_scan_events_branch_id_branches', 'ALTER TABLE `scan_events` ADD CONSTRAINT `fk_scan_events_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'scan_events', 'fk_scan_events_scan_device_id_scan_devices', 'ALTER TABLE `scan_events` ADD CONSTRAINT `fk_scan_events_scan_device_id_scan_devices` FOREIGN KEY (`scan_device_id`) REFERENCES `scan_devices` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'scan_events', 'fk_scan_events_shipment_id_shipments', 'ALTER TABLE `scan_events` ADD CONSTRAINT `fk_scan_events_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'operational_shipment_documents', 'fk_operational_shipment_documents_company_id_companies', 'ALTER TABLE `operational_shipment_documents` ADD CONSTRAINT `fk_operational_shipment_documents_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'operational_shipment_documents', 'fk_operational_shipment_documents_branch_id_branches', 'ALTER TABLE `operational_shipment_documents` ADD CONSTRAINT `fk_operational_shipment_documents_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'operational_shipment_documents', 'fk_operational_shipment_documents_shipment_id_shipments', 'ALTER TABLE `operational_shipment_documents` ADD CONSTRAINT `fk_operational_shipment_documents_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'operational_shipment_documents', 'fk_operational_shipment_documents_document_type_id_c_f8be7146', 'ALTER TABLE `operational_shipment_documents` ADD CONSTRAINT `fk_operational_shipment_documents_document_type_id_c_f8be7146` FOREIGN KEY (`document_type_id`) REFERENCES `customs_document_types` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'operational_shipment_documents', 'fk_operational_shipment_documents_uploaded_by_user_id_users', 'ALTER TABLE `operational_shipment_documents` ADD CONSTRAINT `fk_operational_shipment_documents_uploaded_by_user_id_users` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'delivery_proofs', 'fk_delivery_proofs_company_id_companies', 'ALTER TABLE `delivery_proofs` ADD CONSTRAINT `fk_delivery_proofs_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'delivery_proofs', 'fk_delivery_proofs_branch_id_branches', 'ALTER TABLE `delivery_proofs` ADD CONSTRAINT `fk_delivery_proofs_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'delivery_proofs', 'fk_delivery_proofs_shipment_id_shipments', 'ALTER TABLE `delivery_proofs` ADD CONSTRAINT `fk_delivery_proofs_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'delivery_proofs', 'fk_delivery_proofs_captured_by_user_id_users', 'ALTER TABLE `delivery_proofs` ADD CONSTRAINT `fk_delivery_proofs_captured_by_user_id_users` FOREIGN KEY (`captured_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipment_incidents', 'fk_shipment_incidents_company_id_companies', 'ALTER TABLE `shipment_incidents` ADD CONSTRAINT `fk_shipment_incidents_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_incidents', 'fk_shipment_incidents_branch_id_branches', 'ALTER TABLE `shipment_incidents` ADD CONSTRAINT `fk_shipment_incidents_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipment_incidents', 'fk_shipment_incidents_shipment_id_shipments', 'ALTER TABLE `shipment_incidents` ADD CONSTRAINT `fk_shipment_incidents_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'insurance_policies', 'fk_insurance_policies_company_id_companies', 'ALTER TABLE `insurance_policies` ADD CONSTRAINT `fk_insurance_policies_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'insurance_policies', 'fk_insurance_policies_branch_id_branches', 'ALTER TABLE `insurance_policies` ADD CONSTRAINT `fk_insurance_policies_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipment_insurances', 'fk_shipment_insurances_company_id_companies', 'ALTER TABLE `shipment_insurances` ADD CONSTRAINT `fk_shipment_insurances_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_insurances', 'fk_shipment_insurances_branch_id_branches', 'ALTER TABLE `shipment_insurances` ADD CONSTRAINT `fk_shipment_insurances_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'shipment_insurances', 'fk_shipment_insurances_shipment_id_shipments', 'ALTER TABLE `shipment_insurances` ADD CONSTRAINT `fk_shipment_insurances_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'shipment_insurances', 'fk_shipment_insurances_insurance_policy_id_insurance_58b97c34', 'ALTER TABLE `shipment_insurances` ADD CONSTRAINT `fk_shipment_insurances_insurance_policy_id_insurance_58b97c34` FOREIGN KEY (`insurance_policy_id`) REFERENCES `insurance_policies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'claim_cases', 'fk_claim_cases_company_id_companies', 'ALTER TABLE `claim_cases` ADD CONSTRAINT `fk_claim_cases_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'claim_cases', 'fk_claim_cases_branch_id_branches', 'ALTER TABLE `claim_cases` ADD CONSTRAINT `fk_claim_cases_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'claim_cases', 'fk_claim_cases_shipment_id_shipments', 'ALTER TABLE `claim_cases` ADD CONSTRAINT `fk_claim_cases_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'claim_cases', 'fk_claim_cases_opened_by_user_id_users', 'ALTER TABLE `claim_cases` ADD CONSTRAINT `fk_claim_cases_opened_by_user_id_users` FOREIGN KEY (`opened_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'claim_evidence_files', 'fk_claim_evidence_files_company_id_companies', 'ALTER TABLE `claim_evidence_files` ADD CONSTRAINT `fk_claim_evidence_files_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'claim_evidence_files', 'fk_claim_evidence_files_branch_id_branches', 'ALTER TABLE `claim_evidence_files` ADD CONSTRAINT `fk_claim_evidence_files_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'claim_evidence_files', 'fk_claim_evidence_files_claim_case_id_claim_cases', 'ALTER TABLE `claim_evidence_files` ADD CONSTRAINT `fk_claim_evidence_files_claim_case_id_claim_cases` FOREIGN KEY (`claim_case_id`) REFERENCES `claim_cases` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'claim_evidence_files', 'fk_claim_evidence_files_document_type_id_customs_doc_3b6ab510', 'ALTER TABLE `claim_evidence_files` ADD CONSTRAINT `fk_claim_evidence_files_document_type_id_customs_doc_3b6ab510` FOREIGN KEY (`document_type_id`) REFERENCES `customs_document_types` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'claim_evidence_files', 'fk_claim_evidence_files_uploaded_by_user_id_users', 'ALTER TABLE `claim_evidence_files` ADD CONSTRAINT `fk_claim_evidence_files_uploaded_by_user_id_users` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'claim_resolutions', 'fk_claim_resolutions_company_id_companies', 'ALTER TABLE `claim_resolutions` ADD CONSTRAINT `fk_claim_resolutions_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'claim_resolutions', 'fk_claim_resolutions_branch_id_branches', 'ALTER TABLE `claim_resolutions` ADD CONSTRAINT `fk_claim_resolutions_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'claim_resolutions', 'fk_claim_resolutions_claim_case_id_claim_cases', 'ALTER TABLE `claim_resolutions` ADD CONSTRAINT `fk_claim_resolutions_claim_case_id_claim_cases` FOREIGN KEY (`claim_case_id`) REFERENCES `claim_cases` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'claim_resolutions', 'fk_claim_resolutions_resolved_by_user_id_users', 'ALTER TABLE `claim_resolutions` ADD CONSTRAINT `fk_claim_resolutions_resolved_by_user_id_users` FOREIGN KEY (`resolved_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'automation_rules', 'fk_automation_rules_company_id_companies', 'ALTER TABLE `automation_rules` ADD CONSTRAINT `fk_automation_rules_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'automation_rules', 'fk_automation_rules_branch_id_branches', 'ALTER TABLE `automation_rules` ADD CONSTRAINT `fk_automation_rules_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'automation_rule_conditions', 'fk_automation_rule_conditions_automation_rule_id_aut_f3ab186b', 'ALTER TABLE `automation_rule_conditions` ADD CONSTRAINT `fk_automation_rule_conditions_automation_rule_id_aut_f3ab186b` FOREIGN KEY (`automation_rule_id`) REFERENCES `automation_rules` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'automation_rule_actions', 'fk_automation_rule_actions_automation_rule_id_automa_5d0b3a9a', 'ALTER TABLE `automation_rule_actions` ADD CONSTRAINT `fk_automation_rule_actions_automation_rule_id_automa_5d0b3a9a` FOREIGN KEY (`automation_rule_id`) REFERENCES `automation_rules` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'automation_rule_executions', 'fk_automation_rule_executions_company_id_companies', 'ALTER TABLE `automation_rule_executions` ADD CONSTRAINT `fk_automation_rule_executions_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'automation_rule_executions', 'fk_automation_rule_executions_branch_id_branches', 'ALTER TABLE `automation_rule_executions` ADD CONSTRAINT `fk_automation_rule_executions_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'automation_rule_executions', 'fk_automation_rule_executions_automation_rule_id_aut_d76d5e74', 'ALTER TABLE `automation_rule_executions` ADD CONSTRAINT `fk_automation_rule_executions_automation_rule_id_aut_d76d5e74` FOREIGN KEY (`automation_rule_id`) REFERENCES `automation_rules` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rule_exception_overrides', 'fk_rule_exception_overrides_company_id_companies', 'ALTER TABLE `rule_exception_overrides` ADD CONSTRAINT `fk_rule_exception_overrides_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rule_exception_overrides', 'fk_rule_exception_overrides_branch_id_branches', 'ALTER TABLE `rule_exception_overrides` ADD CONSTRAINT `fk_rule_exception_overrides_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'rule_exception_overrides', 'fk_rule_exception_overrides_automation_rule_id_autom_346b531a', 'ALTER TABLE `rule_exception_overrides` ADD CONSTRAINT `fk_rule_exception_overrides_automation_rule_id_autom_346b531a` FOREIGN KEY (`automation_rule_id`) REFERENCES `automation_rules` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'rule_exception_overrides', 'fk_rule_exception_overrides_authorized_by_user_id_users', 'ALTER TABLE `rule_exception_overrides` ADD CONSTRAINT `fk_rule_exception_overrides_authorized_by_user_id_users` FOREIGN KEY (`authorized_by_user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'fiscal_companies', 'fk_fiscal_companies_company_id_companies', 'ALTER TABLE `fiscal_companies` ADD CONSTRAINT `fk_fiscal_companies_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'fiscal_companies', 'fk_fiscal_companies_branch_id_branches', 'ALTER TABLE `fiscal_companies` ADD CONSTRAINT `fk_fiscal_companies_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'carta_porte_documents', 'fk_carta_porte_documents_company_id_companies', 'ALTER TABLE `carta_porte_documents` ADD CONSTRAINT `fk_carta_porte_documents_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carta_porte_documents', 'fk_carta_porte_documents_branch_id_branches', 'ALTER TABLE `carta_porte_documents` ADD CONSTRAINT `fk_carta_porte_documents_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'carta_porte_documents', 'fk_carta_porte_documents_shipment_id_shipments', 'ALTER TABLE `carta_porte_documents` ADD CONSTRAINT `fk_carta_porte_documents_shipment_id_shipments` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'carta_porte_documents', 'fk_carta_porte_documents_fiscal_company_id_fiscal_companies', 'ALTER TABLE `carta_porte_documents` ADD CONSTRAINT `fk_carta_porte_documents_fiscal_company_id_fiscal_companies` FOREIGN KEY (`fiscal_company_id`) REFERENCES `fiscal_companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'carta_porte_goods', 'fk_carta_porte_goods_carta_porte_document_id_carta_p_19136295', 'ALTER TABLE `carta_porte_goods` ADD CONSTRAINT `fk_carta_porte_goods_carta_porte_document_id_carta_p_19136295` FOREIGN KEY (`carta_porte_document_id`) REFERENCES `carta_porte_documents` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'invoices', 'fk_invoices_company_id_companies', 'ALTER TABLE `invoices` ADD CONSTRAINT `fk_invoices_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'invoices', 'fk_invoices_branch_id_branches', 'ALTER TABLE `invoices` ADD CONSTRAINT `fk_invoices_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'invoices', 'fk_invoices_customer_id_clients', 'ALTER TABLE `invoices` ADD CONSTRAINT `fk_invoices_customer_id_clients` FOREIGN KEY (`customer_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'invoices', 'fk_invoices_fiscal_company_id_fiscal_companies', 'ALTER TABLE `invoices` ADD CONSTRAINT `fk_invoices_fiscal_company_id_fiscal_companies` FOREIGN KEY (`fiscal_company_id`) REFERENCES `fiscal_companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'system_audit_logs', 'fk_system_audit_logs_company_id_companies', 'ALTER TABLE `system_audit_logs` ADD CONSTRAINT `fk_system_audit_logs_company_id_companies` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT;');
CALL add_fk_if_missing(DATABASE(), 'system_audit_logs', 'fk_system_audit_logs_branch_id_branches', 'ALTER TABLE `system_audit_logs` ADD CONSTRAINT `fk_system_audit_logs_branch_id_branches` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');
CALL add_fk_if_missing(DATABASE(), 'system_audit_logs', 'fk_system_audit_logs_user_id_users', 'ALTER TABLE `system_audit_logs` ADD CONSTRAINT `fk_system_audit_logs_user_id_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE ON DELETE SET NULL;');

-- Campos con referencia conceptual a tablas todavÃ­a no incluidas en este bloque:
-- TODO FK conceptual: advanced_rate_cards.currency_id -> currencies.id
-- TODO FK conceptual: advanced_rate_cards.service_id -> services.id
-- TODO FK conceptual: carta_porte_goods.shipment_content_line_id -> shipment_content_lines.id
-- TODO FK conceptual: claim_cases.currency_id -> currencies.id
-- TODO FK conceptual: claim_resolutions.currency_id -> currencies.id
-- TODO FK conceptual: customs_declarations.currency_id -> currencies.id
-- TODO FK conceptual: customs_declarations.customs_broker_id -> customs_brokers.id
-- TODO FK conceptual: customs_declarations.incoterm_id -> incoterms.id
-- TODO FK conceptual: insurance_policies.currency_id -> currencies.id
-- TODO FK conceptual: invoices.currency_id -> currencies.id
-- TODO FK conceptual: quote_option_charges.currency_id -> currencies.id
-- TODO FK conceptual: quote_options.currency_id -> currencies.id
-- TODO FK conceptual: shipment_insurances.currency_id -> currencies.id
-- TODO FK conceptual: shipment_tracking_events.event_location_id -> locations.id

-- ============================================================
-- Seed base mínimo para Senvios / Laragon
-- ============================================================

INSERT IGNORE INTO `countries` (`id`, `iso2`, `iso3`, `name`, `phone_code`, `created_at`, `updated_at`)
VALUES (1, 'MX', 'MEX', 'México', '+52', NOW(), NOW());

INSERT IGNORE INTO `companies` (`id`, `legal_name`, `trade_name`, `tax_id`, `country_id`, `status`, `created_at`, `updated_at`)
VALUES (1, 'Senvios', 'Senvios', NULL, 1, 'active', NOW(), NOW());

INSERT IGNORE INTO `roles` (`id`, `company_id`, `name`, `guard_name`, `slug`, `description`, `created_at`, `updated_at`)
VALUES
(1, NULL, 'super-admin', 'web', 'super-admin', 'Acceso total al sistema', NOW(), NOW()),
(2, NULL, 'admin_empresa', 'web', 'admin_empresa', 'Administrador de empresa', NOW(), NOW()),
(3, NULL, 'sucursal_admin', 'web', 'sucursal_admin', 'Administrador de sucursal', NOW(), NOW()),
(4, NULL, 'operador', 'web', 'operador', 'Operación logística', NOW(), NOW()),
(5, NULL, 'cajero', 'web', 'cajero', 'Caja y recargas', NOW(), NOW()),
(6, NULL, 'cliente', 'web', 'cliente', 'Cliente final', NOW(), NOW()),
(7, NULL, 'repartidor', 'web', 'repartidor', 'Repartidor/última milla', NOW(), NOW()),
(8, NULL, 'partner', 'web', 'partner', 'Socio/Agente comercial', NOW(), NOW());

INSERT IGNORE INTO `users` (`id`, `company_id`, `branch_id`, `name`, `email`, `password`, `status`, `is_active`, `created_at`, `updated_at`)
VALUES
(1, 1, NULL, 'Super Admin', 'admin@senvios.com', '$2y$12$0TRuM5c6y4UrTXkV8wqG7e1.fOaLU5z6zi1dFrjQj8S1fZ6VOAxGq', 'active', 1, NOW(), NOW()),
(2, 1, NULL, 'Operador', 'operador@senvios.com', '$2y$12$0TRuM5c6y4UrTXkV8wqG7e1.fOaLU5z6zi1dFrjQj8S1fZ6VOAxGq', 'active', 1, NOW(), NOW()),
(3, 1, NULL, 'Cliente Demo', 'cliente@senvios.com', '$2y$12$0TRuM5c6y4UrTXkV8wqG7e1.fOaLU5z6zi1dFrjQj8S1fZ6VOAxGq', 'active', 1, NOW(), NOW()),
(4, 1, NULL, 'Repartidor', 'repartidor@senvios.com', '$2y$12$0TRuM5c6y4UrTXkV8wqG7e1.fOaLU5z6zi1dFrjQj8S1fZ6VOAxGq', 'active', 1, NOW(), NOW()),
(5, 1, NULL, 'Partner', 'partner@senvios.com', '$2y$12$0TRuM5c6y4UrTXkV8wqG7e1.fOaLU5z6zi1dFrjQj8S1fZ6VOAxGq', 'active', 1, NOW(), NOW());

INSERT IGNORE INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(4, 'App\\Models\\User', 2),
(6, 'App\\Models\\User', 3),
(7, 'App\\Models\\User', 4),
(8, 'App\\Models\\User', 5);

INSERT IGNORE INTO `carriers` (`id`, `name`, `slug`, `carrier_type`, `status`, `created_at`, `updated_at`)
VALUES
(1, 'FedEx', 'fedex', 'courier', 'active', NOW(), NOW()),
(2, 'DHL', 'dhl', 'courier', 'active', NOW(), NOW()),
(3, 'SkydropX', 'skydropx', 'courier', 'active', NOW(), NOW()),
(4, 'Copa Courier', 'copa-courier', 'airline', 'active', NOW(), NOW()),
(5, '123Vuela', '123vuela', 'local', 'active', NOW(), NOW());

INSERT IGNORE INTO `rate_tiers` (`id`, `code`, `name`, `description`, `priority_order`, `requires_authorization`, `created_at`, `updated_at`)
VALUES
(1, 'AAA', 'Tarifa AAA', 'Tarifa preferencial máximo volumen', 1, 1, NOW(), NOW()),
(2, 'AA', 'Tarifa AA', 'Tarifa preferencial alto volumen', 2, 1, NOW(), NOW()),
(3, 'A', 'Tarifa A', 'Tarifa corporativa', 3, 0, NOW(), NOW()),
(4, 'B', 'Tarifa B', 'Tarifa business', 4, 0, NOW(), NOW()),
(5, 'C', 'Tarifa C', 'Tarifa corporativa estándar', 5, 0, NOW(), NOW()),
(6, 'D', 'Tarifa D', 'Precio público', 6, 0, NOW(), NOW());

-- Login inicial: admin@senvios.com / password123

DROP PROCEDURE IF EXISTS add_fk_if_missing;

-- Fin de Senvios Master SQL V2
