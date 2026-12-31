-- ============================================================================
-- Lurnixe Health — Phase 6 Non-Destructive MySQL Migration Package
-- Safe for existing production databases (NO DROP TABLE, NO data overwrites)
-- Run ONLY after taking a full Hostinger MySQL backup!
-- ============================================================================

-- 1. Allow explicit 'pending' membership status alongside existing values
--    (keeps payment_status and membership status separate for new registrations)
ALTER TABLE members
  MODIFY COLUMN status ENUM('active','pending','expired','suspended','deactivated') NOT NULL DEFAULT 'pending';

-- 2. Optional opaque verification token column for future non-guessable QR codes
--    Existing printed cards using ?id=LFCXXXXXX remain 100% compatible.
ALTER TABLE members
  ADD COLUMN IF NOT EXISTS verification_token VARCHAR(64) NULL DEFAULT NULL,
  ADD UNIQUE INDEX IF NOT EXISTS idx_members_verification_token (verification_token);

-- 3. CMS tables used by dynamic website management (created only if missing)
CREATE TABLE IF NOT EXISTS cms_services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  category VARCHAR(80) NOT NULL DEFAULT 'General',
  icon VARCHAR(80) NOT NULL DEFAULT 'fa-id-card',
  short_desc TEXT,
  cta_label VARCHAR(80) DEFAULT 'Learn more',
  cta_url VARCHAR(255) DEFAULT 'contact.php',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  show_on_home TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_faqs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  page_key VARCHAR(60) NOT NULL DEFAULT 'home',
  category VARCHAR(80) NOT NULL DEFAULT 'General',
  question TEXT NOT NULL,
  answer TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_media (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  alt_text VARCHAR(255) DEFAULT '',
  usage_type VARCHAR(60) NOT NULL DEFAULT 'general',
  width INT NULL,
  height INT NULL,
  uploaded_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Ensure core site_settings table supports utf8mb4
CREATE TABLE IF NOT EXISTS site_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- ROLLBACK NOTES (only if reverting code; NEVER run blindly on live data!)
--   1. Move any 'pending' rows to 'suspended' before narrowing ENUM:
--        UPDATE members SET status = 'suspended' WHERE status = 'pending';
--        ALTER TABLE members MODIFY COLUMN status ENUM('active','expired','suspended','deactivated') NOT NULL DEFAULT 'active';
--   2. Restore full database backup taken prior to deployment.
-- ============================================================================
