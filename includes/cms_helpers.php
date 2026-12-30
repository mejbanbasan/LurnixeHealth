<?php
/**
 * Lurnixe Health - Shared CMS, Settings & Card Helper Layer
 * Portable across MySQL (Hostinger) and SQLite (localhost preview).
 */

if (!function_exists('lx_db_driver')) {
    function lx_db_driver(PDO $pdo): string {
        try {
            return (string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        } catch (Throwable $e) {
            return 'mysql';
        }
    }
}

if (!function_exists('lx_get_settings')) {
    function lx_get_settings(PDO $pdo): array {
        $settings = [];
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
            if ($stmt) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
            }
        } catch (Throwable $e) {
            error_log('lx_get_settings error: ' . $e->getMessage());
        }
        return $settings;
    }
}

if (!function_exists('lx_save_setting')) {
    function lx_save_setting(PDO $pdo, string $key, string $value): bool {
        $driver = lx_db_driver($pdo);
        if ($driver === 'sqlite') {
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value");
            return $stmt->execute([$key, $value]);
        }
        $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        return $stmt->execute([$key, $value, $value]);
    }
}

if (!function_exists('lx_setting')) {
    function lx_setting(array $settings, string $key, string $default = ''): string {
        if (isset($settings[$key]) && trim((string)$settings[$key]) !== '') {
            return (string)$settings[$key];
        }
        return $default;
    }
}

if (!function_exists('lx_safe_url')) {
    function lx_safe_url(string $url, string $fallback = 'index.php'): string {
        $url = trim($url);
        if ($url === '' || stripos($url, 'javascript:') === 0 || stripos($url, 'data:') === 0) {
            return $fallback;
        }
        if (preg_match('#^https?://#i', $url) || stripos($url, 'mailto:') === 0 || stripos($url, 'tel:') === 0) {
            return $url;
        }
        return (defined('BASE_URL') ? BASE_URL : '/') . ltrim($url, '/');
    }
}

if (!function_exists('lx_default_services')) {
    function lx_default_services(): array {
        return [
            [
                'id' => 0,
                'title' => 'Family Health Card',
                'short_desc' => 'A wallet-sized CR80 membership card paired with a unique LFC Member ID and clear validity status.',
                'full_desc' => 'Every registered member receives a physical card and linked online profile so core identification details are easy to carry.',
                'how_it_helps' => 'Keeps member ID, blood group, and QR lookup ready whenever you carry your wallet.',
                'category' => 'Health Card',
                'icon' => 'fa-id-card',
                'cta_label' => 'Explore Health Card',
                'cta_url' => 'health-card.php',
                'sort_order' => 1,
                'show_on_home' => 1,
                'is_active' => 1,
            ],
            [
                'id' => 0,
                'title' => 'QR Card Verification',
                'short_desc' => 'Verify card status quickly from any phone camera or by uploading a saved image of the QR code.',
                'full_desc' => 'Scanning opens a public-safe verification page showing active, expired, suspended, or deactivated status.',
                'how_it_helps' => 'Confirms membership validity in seconds without needing extra apps.',
                'category' => 'Verification',
                'icon' => 'fa-qrcode',
                'cta_label' => 'Open QR Scanner',
                'cta_url' => 'scanner.php',
                'sort_order' => 2,
                'show_on_home' => 1,
                'is_active' => 1,
            ],
            [
                'id' => 0,
                'title' => 'Digital Member Profile',
                'short_desc' => 'Organized online summary displaying core identification, card validity, and emergency contact details.',
                'full_desc' => 'Keep essential member reference details easy to access from any mobile or desktop browser.',
                'how_it_helps' => 'Reduces searching through scattered paper slips or old messages.',
                'category' => 'Health Card',
                'icon' => 'fa-user-check',
                'cta_label' => 'View Profile',
                'cta_url' => 'profile.php',
                'sort_order' => 3,
                'show_on_home' => 1,
                'is_active' => 1,
            ],
            [
                'id' => 0,
                'title' => 'Appointment Requests',
                'short_desc' => 'Send your preferred timing and contact details online so our team can confirm visit availability.',
                'full_desc' => 'Submitting the form registers a request only; final appointment confirmation is provided directly by our staff.',
                'how_it_helps' => 'Organizes visit inquiries cleanly without phone tag.',
                'category' => 'Appointments',
                'icon' => 'fa-calendar-check',
                'cta_label' => 'Request Appointment',
                'cta_url' => 'contact.php?request=appointment#inquiry',
                'sort_order' => 4,
                'show_on_home' => 1,
                'is_active' => 1,
            ],
            [
                'id' => 0,
                'title' => 'Family Member Linking',
                'short_desc' => 'Record spouse, children, and parents under one primary family health card profile.',
                'full_desc' => 'Maintain household member names, relations, dates of birth, and blood groups together.',
                'how_it_helps' => 'Simplifies looking up details for dependents in one place.',
                'category' => 'Health Card',
                'icon' => 'fa-people-roof',
                'cta_label' => 'See Family Card Details',
                'cta_url' => 'health-card.php#family-details',
                'sort_order' => 5,
                'show_on_home' => 0,
                'is_active' => 1,
            ],
            [
                'id' => 0,
                'title' => 'Card Support & Renewals',
                'short_desc' => 'Direct team support for new enrollments, validity renewals, lost cards, and profile updates.',
                'full_desc' => 'Reach our support desk online, by phone, or via WhatsApp whenever your card or details need attention.',
                'how_it_helps' => 'Real human assistance for replacements and corrections.',
                'category' => 'Support',
                'icon' => 'fa-headset',
                'cta_label' => 'Contact Support',
                'cta_url' => 'contact.php?request=support#inquiry',
                'sort_order' => 6,
                'show_on_home' => 1,
                'is_active' => 1,
            ],
        ];
    }
}

if (!function_exists('lx_get_services')) {
    function lx_get_services(PDO $pdo, bool $onlyActive = true, bool $homeOnly = false): array {
        try {
            $where = [];
            if ($onlyActive) $where[] = 'is_active = 1';
            if ($homeOnly) $where[] = 'show_on_home = 1';
            $sql = 'SELECT * FROM cms_services' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY sort_order ASC, id ASC';
            $stmt = $pdo->query($sql);
            $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
            if (!empty($rows)) return $rows;
        } catch (Throwable $e) {
            error_log('lx_get_services fallback: ' . $e->getMessage());
        }
        $defaults = lx_default_services();
        if ($homeOnly) {
            $defaults = array_values(array_filter($defaults, fn($s) => !empty($s['show_on_home'])));
        }
        return $defaults;
    }
}

if (!function_exists('lx_default_faqs')) {
    function lx_default_faqs(string $pageKey = 'home'): array {
        $all = [
            ['page_key' => 'home', 'category' => 'General', 'question' => 'What is Lurnixe Health?', 'answer' => 'Lurnixe Health is a family health card platform that combines a physical CR80 card with a QR-linked profile, helping families organize basic identification, linked family details, and support inquiries in one place.'],
            ['page_key' => 'home', 'category' => 'Enrollment', 'question' => 'How do I apply for a health card?', 'answer' => 'Submit a Health Card Enrollment request on our Contact page or reach our support team by phone or WhatsApp. Our administration desk will assist with registration and issuing your LFC Member ID.'],
            ['page_key' => 'home', 'category' => 'QR & Card', 'question' => 'How can I scan my health card?', 'answer' => 'Open the QR Scanner page using the navigation menu or the central Scan button on mobile. Point your camera at the QR code or upload a saved card image to open the member verification view.'],
            ['page_key' => 'home', 'category' => 'Appointments', 'question' => 'Does submitting an appointment form book my slot immediately?', 'answer' => 'No. The form creates an appointment request only. Our team reviews your preferred timing and confirms availability directly with you.'],
            ['page_key' => 'home', 'category' => 'Support', 'question' => 'What should I do if I lose my card or need updates?', 'answer' => 'Contact our support desk using the Card Replacement or Profile Correction option on the Contact page so an administrator can secure the old card or update your details.'],
            ['page_key' => 'health-card', 'category' => 'QR Privacy', 'question' => 'What information is visible when someone scans my QR code?', 'answer' => 'The public verification view shows limited identification details such as name, Member ID, card status, validity date, and emergency contact information. Sensitive clinical notes remain restricted.'],
            ['page_key' => 'health-card', 'category' => 'Family', 'question' => 'Can I link dependent family members under one card?', 'answer' => 'Yes. Dependent family member names, relationships, dates of birth, and blood groups can be recorded under the primary member profile.'],
            ['page_key' => 'health-card', 'category' => 'Validity', 'question' => 'What happens when a health card expires?', 'answer' => 'When the validity date passes, the card status updates to Expired. Contact our team to request renewal and extend your validity period.'],
            ['page_key' => 'contact', 'category' => 'Privacy', 'question' => 'What should I avoid sharing in the public inquiry form?', 'answer' => 'Please leave private medical reports, diagnoses, prescriptions, and account passwords out of the public inquiry form. Share only basic contact info and a short summary of your request.'],
        ];
        if ($pageKey === 'all') return $all;
        return array_values(array_filter($all, fn($f) => $f['page_key'] === $pageKey));
    }
}

if (!function_exists('lx_get_faqs')) {
    function lx_get_faqs(PDO $pdo, string $pageKey = 'home', bool $onlyActive = true): array {
        try {
            $where = [];
            $params = [];
            if ($onlyActive) $where[] = 'is_active = 1';
            if ($pageKey !== 'all') {
                $where[] = "(page_key = ? OR page_key = 'all')";
                $params[] = $pageKey;
            }
            $sql = 'SELECT * FROM cms_faqs' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY sort_order ASC, id ASC';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) return $rows;
        } catch (Throwable $e) {
            error_log('lx_get_faqs fallback: ' . $e->getMessage());
        }
        return lx_default_faqs($pageKey);
    }
}

if (!function_exists('lx_get_card_settings')) {
    function lx_get_card_settings(PDO $pdo, ?array $settings = null): array {
        if ($settings === null) $settings = lx_get_settings($pdo);
        $template = $settings['card_template'] ?? 'concept_a';
        if (!in_array($template, ['concept_a', 'concept_b', 'concept_c'], true)) {
            $template = 'concept_a';
        }
        return [
            'template' => $template,
            'heading' => lx_setting($settings, 'card_heading', 'Family Health Card'),
            'sub_label' => lx_setting($settings, 'card_sub_label', 'Digital & Physical Member ID'),
            'primary_color' => lx_setting($settings, 'card_primary_color', '#073B4C'),
            'accent_color' => lx_setting($settings, 'card_accent_color', '#20AD68'),
            'secondary_color' => lx_setting($settings, 'card_secondary_color', '#126C87'),
            'support_phone' => lx_setting($settings, 'card_support_phone', lx_setting($settings, 'contact_phone', '')),
            'support_email' => lx_setting($settings, 'card_support_email', lx_setting($settings, 'contact_email', '')),
            'website' => lx_setting($settings, 'card_website', 'www.lurnixehealth.com'),
            'back_instructions' => lx_setting($settings, 'card_back_instructions', 'Scan the QR code to verify current card status, validity date, and emergency contact details.'),
            'card_terms' => lx_setting($settings, 'card_terms', 'This card is for member identification and profile lookup only. Public scan view hides sensitive medical notes. If found, please contact the support desk.'),
            'validity_years' => max(1, min(5, intval($settings['card_default_validity_years'] ?? 1))),
            'show_blood_group' => ($settings['card_show_blood_group'] ?? '1') === '1',
            'show_photo' => ($settings['card_show_photo'] ?? '1') === '1',
            'show_qr_front' => ($settings['card_show_qr_front'] ?? '0') === '1',
            'show_family_note' => ($settings['card_show_family_note'] ?? '1') === '1',
            'logo_path' => lx_setting($settings, 'logo_path', 'assets/images/logo.png'),
        ];
    }
}

if (!function_exists('lx_inquiry_category_from_message')) {
    function lx_inquiry_category_from_message(string $msg): string {
        if (preg_match('/^\[([^\]]+)\]/', trim($msg), $m)) {
            return trim($m[1]);
        }
        if (stripos($msg, 'appointment') !== false) return 'Appointment Request';
        if (stripos($msg, 'enrollment') !== false || stripos($msg, 'health card') !== false) return 'Card Enrollment';
        if (stripos($msg, 'replace') !== false || stripos($msg, 'lost') !== false) return 'Card Replacement';
        if (stripos($msg, 'correct') !== false || stripos($msg, 'update') !== false) return 'Profile Correction';
        if (stripos($msg, 'support') !== false || stripos($msg, 'help') !== false) return 'Customer Support';
        return 'General Inquiry';
    }
}
