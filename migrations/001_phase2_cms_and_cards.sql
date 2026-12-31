-- ============================================================
-- Lurnixe Health - Phase 2 Non-Destructive Migration
-- Adds dynamic CMS (Services, FAQs, Media), Card Templates,
-- and Inquiry Internal Notes without touching existing data.
-- Safe to run multiple times (CREATE TABLE IF NOT EXISTS).
-- ============================================================

CREATE TABLE IF NOT EXISTS `cms_services` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(140) NOT NULL,
  `short_desc` VARCHAR(320) NOT NULL,
  `full_desc` TEXT DEFAULT NULL,
  `how_it_helps` VARCHAR(300) DEFAULT NULL,
  `category` VARCHAR(60) NOT NULL DEFAULT 'Health Card',
  `icon` VARCHAR(80) NOT NULL DEFAULT 'fa-id-card',
  `image_path` VARCHAR(255) DEFAULT NULL,
  `cta_label` VARCHAR(80) NOT NULL DEFAULT 'Learn More',
  `cta_url` VARCHAR(255) NOT NULL DEFAULT 'health-card.php',
  `sort_order` INT NOT NULL DEFAULT 0,
  `show_on_home` TINYINT(1) NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cms_faqs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `page_key` VARCHAR(40) NOT NULL DEFAULT 'home',
  `category` VARCHAR(60) NOT NULL DEFAULT 'General',
  `question` VARCHAR(280) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cms_media` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(160) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `alt_text` VARCHAR(255) DEFAULT NULL,
  `usage_type` VARCHAR(40) NOT NULL DEFAULT 'general',
  `width` INT DEFAULT NULL,
  `height` INT DEFAULT NULL,
  `uploaded_by` INT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cms_card_templates` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(40) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(320) DEFAULT NULL,
  `is_selected` TINYINT(1) NOT NULL DEFAULT 0,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_card_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inquiry_notes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `inquiry_id` INT NOT NULL,
  `admin_id` INT DEFAULT NULL,
  `note` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_inquiry_id` (`inquiry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default card concepts (non-destructive)
INSERT IGNORE INTO `cms_card_templates` (`slug`, `name`, `description`, `is_selected`) VALUES
('concept_a', 'Concept A — Premium Medical White', 'Clean porcelain white CR80 card with deep medical navy typography, subtle teal-green edge accent, and clear photo placement.', 1),
('concept_b', 'Concept B — Premium Blue & Green', 'Distinctive healthcare blue & teal geometric shell with a crisp high-contrast white member information zone.', 0),
('concept_c', 'Concept C — Modern Minimal Health ID', 'Understated corporate ID layout with subtle grid texture, vertical brand stripe, and maximum print legibility.', 0);

-- Rollback instructions (manual, run only if reverting Phase 2):
-- DROP TABLE IF EXISTS `inquiry_notes`;
-- DROP TABLE IF EXISTS `cms_card_templates`;
-- DROP TABLE IF EXISTS `cms_media`;
-- DROP TABLE IF EXISTS `cms_faqs`;
-- DROP TABLE IF EXISTS `cms_services`;
