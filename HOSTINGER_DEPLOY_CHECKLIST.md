# Lurnixe Health — Hostinger Production Deployment Checklist

> **DO NOT merge or deploy until the local review on `feature/lurnixe-health-premium-redesign` is explicitly approved.**

## 1. Pre-Deployment Backups (Mandatory)
- [ ] Export a full MySQL database backup from Hostinger hPanel → **phpMyAdmin → Export**.
- [ ] Download a full archive backup of `public_html/`, specifically preserving:
  - `config/config.php` (database credentials — **never overwrite from Git**)
  - `uploads/members/` (existing member photographs)
  - `uploads/qrcodes/` (existing issued QR SVGs)
  - `uploads/cards/` (existing generated card files)
  - `uploads/media/` (uploaded marketing images)
  - `uploads/branding/` (custom uploaded logos)
- [ ] Record the current live Git commit hash on `fix/health-mobile-scroll-scanner`.

## 2. PHP & Server Requirements
- **PHP version:** PHP 8.1 or 8.2+
- **Required PHP extensions:** `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `zlib`, `json`, `curl` (`gd` recommended if PNG logo manipulation is needed; TCPDF fallback JPEGs in `assets/images/card/` already work without `gd`).
- **HTTPS:** Enabled via Hostinger SSL (activates `secure` cookie flag automatically in `admin/login.php`).
- **Error display:** Ensure `display_errors = Off` and `log_errors = On` in production `php.ini` / `config/config.php`.
- **Upload protection:** Verify `uploads/.htaccess` is uploaded and active (blocks PHP/script execution and directory listing).

## 3. Composer Dependencies
- [ ] Run `composer install --no-dev --optimize-autoloader` on Hostinger SSH (or upload verified `vendor/` directory matching `composer.json` / `composer.lock`):
  - `tecnickcom/tcpdf` (^6.11) — two-page CR80 PDF generation
  - `aferrandini/phpqrcode` (^1.0) — GD-free SVG QR generation
  - `fpdf/fpdf` (^1.86) — legacy compatibility

## 4. Non-Destructive Database Migration
- [ ] Review and run `database/migrations/2026_12_phase6_production.sql` in phpMyAdmin.
  - Adds `'pending'` to `members.status` ENUM (does not modify existing member statuses).
  - Adds nullable `verification_token` column for future opaque QR tokens (existing `?id=LFC...` printed cards keep working).
  - Creates `cms_services`, `cms_faqs`, `cms_media`, `site_settings` only if missing.

## 5. File Permissions
- `uploads/`, `uploads/members/`, `uploads/qrcodes/`, `uploads/cards/`, `uploads/media/`, `uploads/branding/` → `755` (writable by PHP user).
- `config/config.php` → `640` or `644` (never world-writable).

## 6. Post-Deployment Smoke Test
- [ ] Configure real official **Phone**, **WhatsApp**, **Support Email**, and **Address** in **Admin → Settings → Contact Info** & **Health Card Settings**.
- [ ] Verify public pages load with zero PHP errors: `/`, `/about.php`, `/health-card.php`, `/services.php`, `/contact.php`, `/scanner.php`, `/profile.php`, `/terms.php`.
- [ ] Verify **privacy protection**: open `/member.php?id=<real_id>` in an **incognito window** — confirm ONLY masked name, masked ID, status, validity date, and official support info appear (NO phone, email, address, DOB, photo, family, or medical notes).
- [ ] Test **Admin Login** (including wrong password lockout and show/hide toggle) and confirm sidebar light logo renders transparently.
- [ ] Test **Add Member** (unpaid → `Payment Pending` → card blocked until `Confirm Payment` → card downloadable as 2-page `85.6mm × 53.98mm` PDF).
- [ ] Test **real smartphone camera QR scan** and **physical PVC card print at 100% / actual size**.

## 7. Rollback Procedure
1. Revert deployment branch back to the recorded pre-deploy commit (`14a3dae90306cc1181ace9a9f2cc34c34c398c3c` or latest backup).
2. Restore `config/config.php` and `uploads/` archive if altered.
3. Only if reverting schema: update any `'pending'` rows to `'suspended'`, or restore the pre-deploy MySQL backup.
