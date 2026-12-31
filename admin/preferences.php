<?php
/**
 * Lurnixe Health — Unified Website & Page Settings (Phase 4)
 * Upgrades image fields to real Choose-File uploads + Media Library Picker + Remove/Reset.
 * NO raw URL/path text inputs for images.
 */
$page_title = "Site & Page Settings";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/media-picker.php';
require_once __DIR__ . '/../includes/card_renderer.php';

$csrf = get_csrf_token();
$success_msg = '';
$error_msg = '';
$active_tab = $_GET['tab'] ?? 'homepage';

$default_images = [
    'home_hero_image' => 'assets/images/redesign/hero-banner-desktop.jpg',
    'home_hero_image_mobile' => 'assets/images/redesign/hero-banner-mobile.jpg',
    'about_image' => 'assets/images/redesign/about-team.jpg',
    'card_sample_photo' => 'assets/images/redesign/ananya-verma-sample.jpg',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $section = $_POST['section'] ?? '';
    $active_tab = $section;
    try {
        $textKeysBySection = [
            'homepage' => ['home_hero_title', 'home_hero_highlight', 'home_hero_desc', 'home_cta1_label', 'home_cta1_url', 'home_cta2_label', 'home_cta2_url', 'home_intro_heading', 'home_intro_desc', 'home_final_cta_heading', 'home_final_cta_desc'],
            'about' => ['about_heading', 'about_intro', 'about_story', 'about_mission', 'about_vision'],
            'healthcard' => ['card_page_heading', 'card_page_desc'],
            'card' => ['card_support_email', 'card_support_phone', 'card_website', 'card_default_validity_years', 'card_terms'],
            'contact' => ['contact_phone', 'contact_email', 'contact_whatsapp', 'contact_address', 'working_hours', 'contact_map_url'],
            'branding' => ['site_name', 'site_tagline'],
            'footer' => ['footer_tagline', 'footer_description', 'footer_copyright'],
            'seo' => ['meta_title', 'meta_description', 'meta_keywords'],
            'social' => ['facebook_url', 'instagram_url', 'twitter_url', 'youtube_url', 'linkedin_url'],
        ];

        $imageKeysBySection = [
            'homepage' => ['home_hero_image' => 'hero_desktop', 'home_hero_image_mobile' => 'hero_mobile'],
            'about' => ['about_image' => 'about'],
            'card' => ['card_sample_photo' => 'sample_card'],
        ];

        if (isset($textKeysBySection[$section])) {
            foreach ($textKeysBySection[$section] as $k) {
                lx_save_setting($pdo, $k, trim((string)($_POST[$k] ?? '')));
            }
            if (isset($imageKeysBySection[$section])) {
                foreach ($imageKeysBySection[$section] as $ik => $usage) {
                    $uploaded = lx_handle_media_upload_field($pdo, $ik . '_file', $usage, (int)$admin_id);
                    if ($uploaded !== null) {
                        lx_save_setting($pdo, $ik, $uploaded);
                    } elseif (($_POST['reset_' . $ik] ?? '0') === '1') {
                        lx_save_setting($pdo, $ik, $default_images[$ik] ?? '');
                    } elseif (isset($_POST[$ik])) {
                        $val = trim((string)$_POST[$ik]);
                        if ($val !== '' && !str_contains($val, '..') && !preg_match('/^https?:/i', $val)) {
                            lx_save_setting($pdo, $ik, $val);
                        }
                    }
                }
            }
            if ($section === 'social') {
                foreach (['show_facebook', 'show_instagram', 'show_twitter', 'show_youtube', 'show_linkedin'] as $tk) {
                    lx_save_setting($pdo, $tk, isset($_POST[$tk]) ? '1' : '0');
                }
            }
            if ($section === 'branding') {
                if (($_POST['reset_logo'] ?? '0') === '1') {
                    lx_save_setting($pdo, 'logo_path', 'assets/images/logo.png');
                } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime = finfo_file($finfo, $_FILES['logo']['tmp_name']);
                    finfo_close($finfo);
                    $ok = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/svg+xml' => 'svg'];
                    if (isset($ok[$mime])) {
                        $dir = __DIR__ . '/../uploads/branding/';
                        if (!is_dir($dir)) mkdir($dir, 0755, true);
                        $fname = 'logo_' . time() . '.' . $ok[$mime];
                        if (move_uploaded_file($_FILES['logo']['tmp_name'], $dir . $fname)) {
                            lx_save_setting($pdo, 'logo_path', 'uploads/branding/' . $fname);
                        }
                    } else {
                        throw new RuntimeException('Logo must be PNG, JPG, or SVG.');
                    }
                }
            }
            log_activity($pdo, $admin_id, 'update_settings_' . $section, null, "Updated $section settings");
            $success_msg = ucfirst($section) . ' settings saved and reflected on the public website.';
        } elseif ($section === 'add_nav') {
            $active_tab = 'nav';
            $lbl = trim($_POST['label'] ?? '');
            $url = trim($_POST['url'] ?? '');
            $ord = intval($_POST['sort_order'] ?? 0);
            if ($lbl !== '' && $url !== '') {
                $pdo->prepare("INSERT INTO nav_items (label, url, parent_id, sort_order, is_active) VALUES (?, ?, NULL, ?, 1)")->execute([$lbl, $url, $ord]);
                $success_msg = 'Navigation link added.';
            }
        } elseif ($section === 'delete_nav') {
            $active_tab = 'nav';
            $nid = intval($_POST['nav_id'] ?? 0);
            if ($nid > 0) {
                $pdo->prepare("DELETE FROM nav_items WHERE id = ?")->execute([$nid]);
                $success_msg = 'Navigation link deleted.';
            }
        }
    } catch (RuntimeException $re) {
        $error_msg = $re->getMessage();
    } catch (Throwable $e) {
        error_log('preferences error: ' . $e->getMessage());
        $error_msg = 'Could not save settings. Please try again.';
    }
}

$settings = lx_get_settings($pdo);
$card_cfg = lx_get_card_settings($pdo, $settings);
$library_items = lx_collect_library_images($pdo);
$nav_items = [];
try {
    $nav_items = $pdo->query("SELECT * FROM nav_items ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {}

$tabs = [
    'homepage' => ['Homepage', 'fa-house'],
    'about' => ['About Page', 'fa-circle-info'],
    'healthcard' => ['Health Card Page', 'fa-id-card'],
    'contact' => ['Contact Info', 'fa-phone'],
    'card' => ['Health Card Settings', 'fa-id-card'],
    'branding' => ['Branding', 'fa-palette'],
    'nav' => ['Navigation', 'fa-bars'],
    'footer' => ['Footer', 'fa-window-minimize'],
    'social' => ['Social Links', 'fa-share-nodes'],
    'seo' => ['SEO', 'fa-magnifying-glass'],
];
?>

<div class="adm-page-head">
    <div>
        <h1>Website &amp; Page Settings</h1>
        <p>Edit public headings, upload images directly with Choose File or Media Library, and manage site details.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="cms-services.php" class="adm-shortcut"><i class="fa-solid fa-hand-holding-medical"></i> Services</a>
        <a href="cms-faqs.php" class="adm-shortcut"><i class="fa-solid fa-circle-question"></i> FAQs</a>
        <a href="cms-media.php" class="adm-shortcut"><i class="fa-solid fa-images"></i> Media Library</a>
    </div>
</div>

<?php if ($success_msg !== ''): ?><div class="alert alert-success alert-dismissible fade show"><i class="fa-solid fa-circle-check me-2"></i><?php echo htmlspecialchars($success_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($error_msg !== ''): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<ul class="nav nav-pills flex-wrap gap-1 mb-4">
    <?php foreach ($tabs as $tk => [$tl, $ti]): ?>
        <li class="nav-item">
            <a class="nav-link rounded-pill px-3 small fw-semibold <?php echo $active_tab === $tk ? 'active' : 'bg-white border text-dark'; ?>" href="preferences.php?tab=<?php echo $tk; ?>">
                <i class="fa-solid <?php echo $ti; ?> me-1"></i><?php echo $tl; ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>

<div class="table-card">
<?php if ($active_tab === 'homepage'): ?>
    <form method="POST" action="preferences.php?tab=homepage" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
        <input type="hidden" name="section" value="homepage">
        <div class="col-md-6"><label class="form-label small fw-bold">Hero Headline Line 1</label><input type="text" name="home_hero_title" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_hero_title', 'Better Care.')); ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Hero Highlighted Line</label><input type="text" name="home_hero_highlight" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_hero_highlight', 'Closer to Your Family.')); ?>"></div>
        <div class="col-12"><label class="form-label small fw-bold">Hero Description</label><textarea name="home_hero_desc" class="form-control" rows="2"><?php echo htmlspecialchars(lx_setting($settings, 'home_hero_desc', "Keep your family's health card information within easy reach. Scan your card, check membership details and request appointments from one place.")); ?></textarea></div>
        <div class="col-lg-6"><?php echo lx_render_media_picker('home_hero_image', 'Desktop Hero Image', lx_setting($settings, 'home_hero_image', $default_images['home_hero_image']), $default_images['home_hero_image']); ?></div>
        <div class="col-lg-6"><?php echo lx_render_media_picker('home_hero_image_mobile', 'Mobile Hero Image', lx_setting($settings, 'home_hero_image_mobile', $default_images['home_hero_image_mobile']), $default_images['home_hero_image_mobile']); ?></div>
        <div class="col-md-3"><label class="form-label small fw-bold">Primary Button Label</label><input type="text" name="home_cta1_label" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_cta1_label', 'Explore Health Card')); ?>"></div>
        <div class="col-md-3"><label class="form-label small fw-bold">Primary Button Destination</label><input type="text" name="home_cta1_url" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_cta1_url', 'health-card.php')); ?>"></div>
        <div class="col-md-3"><label class="form-label small fw-bold">Secondary Button Label</label><input type="text" name="home_cta2_label" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_cta2_label', 'Request Appointment')); ?>"></div>
        <div class="col-md-3"><label class="form-label small fw-bold">Secondary Button Destination</label><input type="text" name="home_cta2_url" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_cta2_url', 'contact.php?request=appointment#inquiry')); ?>"></div>
        <div class="col-12"><label class="form-label small fw-bold">Intro Heading</label><input type="text" name="home_intro_heading" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_intro_heading', 'One place for your family health card.')); ?>"></div>
        <div class="col-12"><label class="form-label small fw-bold">Intro Paragraph</label><textarea name="home_intro_desc" class="form-control" rows="2"><?php echo htmlspecialchars(lx_setting($settings, 'home_intro_desc', 'Lurnixe Health keeps your member ID, validity status, family details and emergency contact information easy to access from any phone.')); ?></textarea></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Final CTA Heading</label><input type="text" name="home_final_cta_heading" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_final_cta_heading', "Take the Next Step for Your Family's Health.")); ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Final CTA Description</label><input type="text" name="home_final_cta_desc" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'home_final_cta_desc', 'Send an enrollment request or speak with our support team to get started with the Lurnixe Family Health Card.')); ?>"></div>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save Homepage Settings</button></div>
    </form>

<?php elseif ($active_tab === 'about'): ?>
    <form method="POST" action="preferences.php?tab=about" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="about">
        <div class="col-12"><label class="form-label small fw-bold">About Heading</label><input type="text" name="about_heading" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'about_heading', 'Making Family Health Details Easier to Carry and Access.')); ?>"></div>
        <div class="col-12"><?php echo lx_render_media_picker('about_image', 'About Page Photo', lx_setting($settings, 'about_image', $default_images['about_image']), $default_images['about_image']); ?></div>
        <div class="col-12"><label class="form-label small fw-bold">Introduction</label><textarea name="about_intro" class="form-control" rows="2"><?php echo htmlspecialchars(lx_setting($settings, 'about_intro')); ?></textarea></div>
        <div class="col-12"><label class="form-label small fw-bold">Our Story</label><textarea name="about_story" class="form-control" rows="3"><?php echo htmlspecialchars(lx_setting($settings, 'about_story')); ?></textarea></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Mission</label><textarea name="about_mission" class="form-control" rows="3"><?php echo htmlspecialchars(lx_setting($settings, 'about_mission')); ?></textarea></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Vision</label><textarea name="about_vision" class="form-control" rows="3"><?php echo htmlspecialchars(lx_setting($settings, 'about_vision')); ?></textarea></div>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save About Page</button></div>
    </form>

<?php elseif ($active_tab === 'healthcard'): ?>
    <form method="POST" action="preferences.php?tab=healthcard" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="healthcard">
        <div class="col-12"><label class="form-label small fw-bold">Health Card Page Heading</label><input type="text" name="card_page_heading" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'card_page_heading', 'Lurnixe Family Health Card')); ?>"></div>
        <div class="col-12"><label class="form-label small fw-bold">Health Card Page Intro</label><textarea name="card_page_desc" class="form-control" rows="3"><?php echo htmlspecialchars(lx_setting($settings, 'card_page_desc')); ?></textarea></div>
        <div class="col-12 d-flex gap-2"><button type="submit" class="btn btn-success px-4 fw-semibold">Save Page Text</button><a href="preferences.php?tab=card" class="btn btn-outline-primary">Health Card Settings</a></div>
    </form>

<?php elseif ($active_tab === 'card'): ?>
    <?php
        echo lx_render_card_styles();
        $sample_photo = lx_setting($settings, 'card_sample_photo', $default_images['card_sample_photo']);
        $sample_member = [
            'member_id' => 'LFC000000',
            'name' => 'Ananya Verma',
            'blood_group' => 'AB+',
            'validity_date' => '2027-09-30',
            'status' => 'active',
            'photo' => $sample_photo,
        ];
    ?>
    <form method="POST" action="preferences.php?tab=card" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="card">
        <div class="col-12"><p class="small text-muted mb-1">These details appear on the official approved Lurnixe Family Health Card (preview, PDF download, and print).</p></div>
        <div class="col-md-4"><label class="form-label small fw-bold">Support Email</label><input type="email" name="card_support_email" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'card_support_email', $settings['contact_email'] ?? 'support@lurnixehealth.com')); ?>"></div>
        <div class="col-md-4"><label class="form-label small fw-bold">Support Phone (optional — blank hides on card)</label><input type="text" name="card_support_phone" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'card_support_phone', '')); ?>" placeholder="Leave blank if not configured"></div>
        <div class="col-md-4"><label class="form-label small fw-bold">Website Address</label><input type="text" name="card_website" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'card_website', 'www.lurnixehealth.com')); ?>"></div>
        <div class="col-md-4"><label class="form-label small fw-bold">Default Validity Duration</label>
            <select name="card_default_validity_years" class="form-select">
                <?php $vy = max(1, min(5, intval($settings['card_default_validity_years'] ?? 1))); for ($y = 1; $y <= 5; $y++): ?>
                    <option value="<?php echo $y; ?>" <?php echo $vy === $y ? 'selected' : ''; ?>><?php echo $y; ?> Year<?php echo $y > 1 ? 's' : ''; ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-8"><label class="form-label small fw-bold">Lost Card Instructions (Back Side)</label><input type="text" name="card_terms" class="form-control" value="<?php echo htmlspecialchars(lx_setting($settings, 'card_terms', 'If found, please contact member support.')); ?>"></div>
        <div class="col-12"><?php echo lx_render_media_picker('card_sample_photo', 'Public Sample Card Portrait (Demo Only)', $sample_photo, $default_images['card_sample_photo']); ?></div>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save Health Card Settings</button> <a href="cards.php" class="btn btn-outline-primary">View Member Cards</a></div>
    </form>

    <hr class="my-4">
    <h2 class="fs-6 fw-bold mb-3">Sample Card Preview (Demo Only)</h2>
    <div class="row g-4">
        <div class="col-lg-6"><?php echo lx_render_card_face('front', $sample_member, $card_cfg, ['is_sample' => true]); ?></div>
        <div class="col-lg-6"><?php echo lx_render_card_face('back', $sample_member, $card_cfg, ['is_sample' => true]); ?></div>
    </div>

<?php elseif ($active_tab === 'contact'): ?>
    <form method="POST" action="preferences.php?tab=contact" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="contact">
        <div class="col-md-4"><label class="form-label small fw-bold">Phone Number</label><input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>"></div>
        <div class="col-md-4"><label class="form-label small fw-bold">Email Address</label><input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>"></div>
        <div class="col-md-4"><label class="form-label small fw-bold">WhatsApp Number (digits only)</label><input type="text" name="contact_whatsapp" class="form-control" value="<?php echo htmlspecialchars($settings['contact_whatsapp'] ?? ''); ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Office Address (leave blank to hide)</label><textarea name="contact_address" class="form-control" rows="2"><?php echo htmlspecialchars($settings['contact_address'] ?? ''); ?></textarea></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Working Hours (optional)</label><input type="text" name="working_hours" class="form-control" value="<?php echo htmlspecialchars($settings['working_hours'] ?? ''); ?>" placeholder="e.g. Mon–Sat, 9:00 AM – 6:00 PM"></div>
        <div class="col-12"><label class="form-label small fw-bold">Google Maps / Directions Link (optional)</label><input type="url" name="contact_map_url" class="form-control" value="<?php echo htmlspecialchars($settings['contact_map_url'] ?? ''); ?>" placeholder="https://maps.google.com/..."></div>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save Contact Info</button></div>
    </form>

<?php elseif ($active_tab === 'branding'): ?>
    <form method="POST" action="preferences.php?tab=branding" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="branding">
        <div class="col-md-6"><label class="form-label small fw-bold">Site Name</label><input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'LurnixeHealth'); ?>"></div>
        <div class="col-md-6"><label class="form-label small fw-bold">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?php echo htmlspecialchars($settings['site_tagline'] ?? ''); ?>"></div>
        <div class="col-md-6">
            <label class="form-label small fw-bold">Upload New Logo (PNG / JPG / SVG)</label>
            <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg,image/svg+xml">
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="reset_logo" value="1" id="resetLogo">
                <label class="form-check-label small text-muted" for="resetLogo">Reset logo back to official default</label>
            </div>
        </div>
        <div class="col-md-6 d-flex align-items-center gap-3">
            <div class="border rounded-3 p-3 bg-white"><img src="<?php echo BASE_URL . htmlspecialchars(lx_setting($settings, 'logo_path', 'assets/images/logo.png')); ?>" alt="Current Logo" style="max-height:48px;"></div>
            <div class="rounded-3 p-3" style="background:#073B4C;"><img src="<?php echo BASE_URL; ?>assets/images/logo-light.png" alt="Dark Sidebar Logo" style="max-height:40px;"></div>
        </div>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save Branding</button></div>
    </form>

<?php elseif ($active_tab === 'nav'): ?>
    <div class="row g-4">
        <div class="col-md-5">
            <h2 class="fs-6 fw-bold mb-3">Add Navigation Item</h2>
            <form method="POST" action="preferences.php?tab=nav">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="add_nav">
                <div class="mb-2"><label class="form-label small fw-bold">Label</label><input type="text" name="label" class="form-control" required></div>
                <div class="mb-2"><label class="form-label small fw-bold">Page File</label><input type="text" name="url" class="form-control" required placeholder="services.php"></div>
                <div class="mb-3"><label class="form-label small fw-bold">Sort Order</label><input type="number" name="sort_order" class="form-control" value="5"></div>
                <button type="submit" class="btn btn-success w-100">Add Link</button>
            </form>
        </div>
        <div class="col-md-7">
            <h2 class="fs-6 fw-bold mb-3">Current Menu Items</h2>
            <table class="table table-sm align-middle">
                <thead><tr><th>Order</th><th>Label</th><th>Page</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($nav_items as $nv): ?>
                    <tr>
                        <td><?php echo (int)$nv['sort_order']; ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($nv['label']); ?></td>
                        <td><code><?php echo htmlspecialchars($nv['url']); ?></code></td>
                        <td class="text-end">
                            <form method="POST" onsubmit="return confirm('Remove this menu link?');">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="delete_nav">
                                <input type="hidden" name="nav_id" value="<?php echo (int)$nv['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($active_tab === 'footer'): ?>
    <form method="POST" action="preferences.php?tab=footer" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="footer">
        <div class="col-12"><label class="form-label small fw-bold">Footer Tagline</label><input type="text" name="footer_tagline" class="form-control" value="<?php echo htmlspecialchars($settings['footer_tagline'] ?? ''); ?>"></div>
        <div class="col-12"><label class="form-label small fw-bold">Footer Description</label><textarea name="footer_description" class="form-control" rows="3"><?php echo htmlspecialchars($settings['footer_description'] ?? ''); ?></textarea></div>
        <div class="col-12"><label class="form-label small fw-bold">Copyright Text</label><input type="text" name="footer_copyright" class="form-control" value="<?php echo htmlspecialchars($settings['footer_copyright'] ?? ''); ?>"></div>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save Footer</button></div>
    </form>

<?php elseif ($active_tab === 'social'): ?>
    <form method="POST" action="preferences.php?tab=social" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="social">
        <?php foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'twitter' => 'X / Twitter', 'youtube' => 'YouTube', 'linkedin' => 'LinkedIn'] as $sk => $sl): ?>
            <div class="col-md-8"><label class="form-label small fw-bold"><?php echo $sl; ?> URL</label><input type="url" name="<?php echo $sk; ?>_url" class="form-control" value="<?php echo htmlspecialchars($settings[$sk . '_url'] ?? ''); ?>"></div>
            <div class="col-md-4 d-flex align-items-end pb-2"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="show_<?php echo $sk; ?>" <?php echo ($settings['show_' . $sk] ?? '0') === '1' ? 'checked' : ''; ?>><label class="form-check-label small">Show in footer</label></div></div>
        <?php endforeach; ?>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save Social Links</button></div>
    </form>

<?php elseif ($active_tab === 'seo'): ?>
    <form method="POST" action="preferences.php?tab=seo" class="row g-3">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>"><input type="hidden" name="section" value="seo">
        <div class="col-12"><label class="form-label small fw-bold">Default Meta Title</label><input type="text" name="meta_title" class="form-control" value="<?php echo htmlspecialchars($settings['meta_title'] ?? ''); ?>"></div>
        <div class="col-12"><label class="form-label small fw-bold">Default Meta Description</label><textarea name="meta_description" class="form-control" rows="2"><?php echo htmlspecialchars($settings['meta_description'] ?? ''); ?></textarea></div>
        <div class="col-12"><label class="form-label small fw-bold">Meta Keywords</label><input type="text" name="meta_keywords" class="form-control" value="<?php echo htmlspecialchars($settings['meta_keywords'] ?? ''); ?>"></div>
        <div class="col-12"><button type="submit" class="btn btn-success px-4 fw-semibold">Save SEO Settings</button></div>
    </form>
<?php endif; ?>
</div>

<?php echo lx_render_media_picker_assets($library_items); ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
