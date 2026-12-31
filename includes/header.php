<?php
/**
 * Lurnixe Health Card System - Public Header Template
 * June 2026
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/security_headers.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/cms_helpers.php';

// Fetch site settings from DB
$settings = lx_get_settings($pdo);

$site_name = !empty($settings['site_name']) ? $settings['site_name'] : 'LurnixeHealth';
$site_tagline = $settings['site_tagline'] ?? 'Caring for Your Health';
$logo_path = $settings['logo_path'] ?? '';
$favicon_path = $settings['favicon_path'] ?? '';
$meta_title = $settings['meta_title'] ?? ($site_name . ' - ' . $site_tagline);
$meta_description = isset($page_description) ? $page_description : ($settings['meta_description'] ?? 'Lurnixe Health Family Health Card Management System - Smart. Simple. Secure.');
$meta_keywords = $settings['meta_keywords'] ?? 'health card, medical card';
$contact_phone = $settings['contact_phone'] ?? '';
$contact_email = $settings['contact_email'] ?? 'support@lurnixehealth.com';
$canonical_url = isset($page_canonical) ? $page_canonical : (BASE_URL . ltrim(basename($_SERVER['PHP_SELF'] ?? 'index.php'), '/'));
$og_image = isset($page_og_image) ? $page_og_image : (isset($page_og_image_rel) ? BASE_URL . ltrim($page_og_image_rel, '/') : (BASE_URL . 'assets/images/logo.png'));
$use_redesign_assets = !empty($use_redesign_assets);
$use_v2_assets = !empty($use_v2_assets);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " | " . htmlspecialchars($site_name) : htmlspecialchars($meta_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="og:title" content="<?php echo isset($page_title) ? htmlspecialchars($page_title . ' | ' . $site_name) : htmlspecialchars($meta_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>assets/images/qr_logo.png?v=3.0">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if ($use_v2_assets || $use_redesign_assets): ?>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <?php endif; ?>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    
    <!-- FontAwesome 6 (for rich iconography) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <?php if (!$use_redesign_assets && !$use_v2_assets): ?>
        <!-- AOS (Animate on Scroll) CSS -->
        <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <?php endif; ?>
    
    <!-- Custom Style CSS -->
    <link href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>" rel="stylesheet">
    <?php if ($use_v2_assets && file_exists(__DIR__ . '/../assets/css/public-v2.css')): ?>
        <link href="<?php echo BASE_URL; ?>assets/css/public-v2.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/public-v2.css'); ?>" rel="stylesheet">
    <?php elseif ($use_redesign_assets && file_exists(__DIR__ . '/../assets/css/public-redesign.css')): ?>
        <link href="<?php echo BASE_URL; ?>assets/css/public-redesign.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/public-redesign.css'); ?>" rel="stylesheet">
    <?php endif; ?>
</head>
<body class="public-page <?php echo $use_v2_assets ? 'lx2-page ' : ($use_redesign_assets ? 'lx-redesign ' : ''); ?><?php echo isset($body_class) ? htmlspecialchars($body_class) : ''; ?>">



    <!-- Mobile Top Header -->
    <header class="mobile-header d-lg-none d-flex justify-content-between align-items-center gap-2 px-3 bg-white border-bottom sticky-top">
        <div class="d-flex align-items-center gap-2" style="flex: 1; min-width: 0;">
            <?php if (basename($_SERVER['PHP_SELF']) !== 'index.php'): ?>
                <a href="<?php echo BASE_URL; ?>index.php" class="mobile-header-icon text-decoration-none" aria-label="Home">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <span class="fw-bold text-dark font-heading" style="font-size: 0.95rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Lurnixe Health'; ?>
                </span>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>index.php" class="text-decoration-none d-flex align-items-center gap-2" style="flex: 1; min-width: 0;">
                    <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Lurnixe Health" class="mobile-header-brand">
                </a>
            <?php endif; ?>
        </div>
        <button type="button" class="mobile-header-icon" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open menu">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
    </header>

    <!-- Mobile Offcanvas Menu -->
    <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold font-heading text-primary d-flex align-items-center" id="mobileMenuLabel">
                <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Lurnixe Health" style="width: 160px; max-width: 100%; height: auto; object-fit: contain; background: transparent;">
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="list-group list-group-flush">
                <a href="<?php echo BASE_URL; ?>index.php" class="list-group-item list-group-item-action py-3 border-0 <?php echo (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active bg-light text-primary fw-bold' : ''; ?>">
                    <i class="fa-solid fa-house me-3 text-muted"></i>Home
                </a>
                <a href="<?php echo BASE_URL; ?>about.php" class="list-group-item list-group-item-action py-3 border-0 <?php echo (basename($_SERVER['PHP_SELF']) === 'about.php') ? 'active bg-light text-primary fw-bold' : ''; ?>">
                    <i class="fa-solid fa-circle-info me-3 text-muted"></i>About Us
                </a>
                <a href="<?php echo BASE_URL; ?>health-card.php" class="list-group-item list-group-item-action py-3 border-0 <?php echo (basename($_SERVER['PHP_SELF']) === 'health-card.php') ? 'active bg-light text-primary fw-bold' : ''; ?>">
                    <i class="fa-solid fa-address-card me-3 text-muted"></i>Health Card
                </a>
                <a href="<?php echo BASE_URL; ?>services.php" class="list-group-item list-group-item-action py-3 border-0 <?php echo (basename($_SERVER['PHP_SELF']) === 'services.php') ? 'active bg-light text-primary fw-bold' : ''; ?>">
                    <i class="fa-solid fa-user-doctor me-3 text-muted"></i>Services & Doctors
                </a>
                <a href="<?php echo BASE_URL; ?>contact.php" class="list-group-item list-group-item-action py-3 border-0 <?php echo (basename($_SERVER['PHP_SELF']) === 'contact.php') ? 'active bg-light text-primary fw-bold' : ''; ?>">
                    <i class="fa-solid fa-calendar-check me-3 text-muted"></i>Book Appointment
                </a>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <hr class="my-2 text-muted opacity-25">
                    <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="list-group-item list-group-item-action py-3 border-0">
                        <i class="fa-solid fa-chart-line me-3 text-primary"></i>Admin Dashboard
                    </a>
                    <a href="<?php echo BASE_URL; ?>admin/logout.php" class="list-group-item list-group-item-action py-3 border-0">
                        <i class="fa-solid fa-right-from-bracket me-3 text-danger"></i>Logout
                    </a>
                <?php else: ?>
                    <hr class="my-2 text-muted opacity-25">
                    <a href="<?php echo BASE_URL; ?>admin/login.php" class="list-group-item list-group-item-action py-3 border-0">
                        <i class="fa-solid fa-lock me-3 text-muted"></i>Admin Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg sticky-top navbar-light bg-white shadow-sm d-none d-lg-flex">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>index.php">
                <!-- Branding Icon/Logo representation -->
                <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Lurnixe Health" style="width: 260px; max-width: 100%; height: auto; object-fit: contain; background: transparent;">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <?php
                    // Fetch dynamic navigation links from database
                    $header_navs = [];
                    try {
                        $nav_stmt = $pdo->query("SELECT * FROM nav_items WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
                        $header_navs = $nav_stmt->fetchAll();
                    } catch (Exception $e) {
                        error_log("Failed to load nav_items: " . $e->getMessage());
                    }
                    
                    $top_navs = [];
                    $sub_navs = [];
                    foreach ($header_navs as $nav) {
                        if (is_null($nav['parent_id']) || $nav['parent_id'] === '') {
                            $top_navs[] = $nav;
                        } else {
                            $sub_navs[$nav['parent_id']][] = $nav;
                        }
                    }
                    
                    foreach ($top_navs as $nav) {
                        $has_children = isset($sub_navs[$nav['id']]);
                        if ($has_children) {
                            echo '<li class="nav-item dropdown">';
                            echo '<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown' . $nav['id'] . '" role="button" data-bs-toggle="dropdown" aria-expanded="false">' . htmlspecialchars($nav['label']) . '</a>';
                            echo '<ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="navbarDropdown' . $nav['id'] . '">';
                            foreach ($sub_navs[$nav['id']] as $child) {
                                $child_url = (strpos($child['url'], 'http') === 0 || strpos($child['url'], 'https') === 0) ? $child['url'] : BASE_URL . $child['url'];
                                echo '<li><a class="dropdown-item" href="' . $child_url . '">' . htmlspecialchars($child['label']) . '</a></li>';
                            }
                            echo '</ul>';
                            echo '</li>';
                        } else {
                            $nav_url = (strpos($nav['url'], 'http') === 0 || strpos($nav['url'], 'https') === 0) ? $nav['url'] : BASE_URL . $nav['url'];
                            $is_active = (basename($_SERVER['PHP_SELF']) === $nav['url']) ? 'active' : '';
                            $aria_current = $is_active ? ' aria-current="page"' : '';
                            echo '<li class="nav-item">';
                            echo '<a class="nav-link ' . $is_active . '" href="' . $nav_url . '"' . $aria_current . '>' . htmlspecialchars($nav['label']) . '</a>';
                            echo '</li>';
                        }
                    }
                    ?>
                    <?php
                    // Auth buttons removed as per user request
                    ?>
                </ul>
            </div>
        </div>
    </nav>

