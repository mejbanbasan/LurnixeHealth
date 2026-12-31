<?php
/**
 * Lurnixe Health - Modernized Admin Header (Phase 2)
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/security_headers.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/cms_helpers.php';

check_auth();

$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];
$admin_role = $_SESSION['admin_role'];
$admin_email = $_SESSION['admin_email'];

$unread_inquiries = 0;
try {
    $unread_inquiries = (int)$pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE status = 'new'")->fetchColumn();
} catch (Throwable $e) {
    error_log("Failed to count unread contact inquiries: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>assets/images/qr_logo.png?v=3.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . " | " . SITE_NAME . " Admin" : SITE_NAME . " Admin Portal"; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link href="<?php echo BASE_URL; ?>assets/css/admin-v2.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/admin-v2.css'); ?>" rel="stylesheet">
</head>
<body>
<div class="adm-shell">
    <?php require_once __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <header class="adm-topbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="menu-toggle" type="button" aria-label="Toggle menu">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
                <div class="min-w-0">
                    <nav aria-label="breadcrumb" class="d-none d-sm-block">
                        <ol class="breadcrumb mb-0 small" style="font-size: 0.76rem;">
                            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="text-decoration-none" style="color: var(--adm-blue);">Admin</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($page_title ?? 'Dashboard'); ?></li>
                        </ol>
                    </nav>
                    <div class="fw-bold font-heading text-truncate" style="font-size: 0.96rem; color: var(--adm-navy);">
                        <?php echo htmlspecialchars($page_title ?? 'Control Panel'); ?>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo BASE_URL; ?>index.php" target="_blank" rel="noopener" class="adm-shortcut d-none d-md-inline-flex">
                    <i class="fa-solid fa-globe" aria-hidden="true"></i><span>Open Website</span>
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div class="text-end d-none d-sm-block">
                        <span class="d-block fw-bold small" style="color: var(--adm-navy); line-height: 1.15;"><?php echo htmlspecialchars($admin_name); ?></span>
                        <span class="badge badge-active rounded-pill" style="font-size: 0.65rem;"><?php echo htmlspecialchars(strtoupper(str_replace('_', ' ', $admin_role))); ?></span>
                    </div>
                    <div class="adm-avatar" aria-hidden="true"><?php echo htmlspecialchars(strtoupper(substr($admin_name, 0, 1))); ?></div>
                </div>
            </div>
        </header>

        <main class="adm-body">
            <?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> Action completed successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error']) && in_array($_GET['error'], ['unauthorized', 'self_status', 'self_delete'], true)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    <?php
                    if ($_GET['error'] === 'unauthorized') echo 'Access Denied: You do not have permission for that module.';
                    elseif ($_GET['error'] === 'self_status') echo 'You cannot deactivate your own account.';
                    else echo 'You cannot delete your own account.';
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
