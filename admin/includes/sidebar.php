<?php
/**
 * Lurnixe Health — Simplified Admin Sidebar (Phase 3)
 * Clear, uncluttered structure for everyday staff use.
 */
$current_page = basename($_SERVER['PHP_SELF']);
$cur_tab = $_GET['tab'] ?? '';
$admin_role = $_SESSION['admin_role'] ?? 'admin';

function adm_active(array $pages, string $current): string {
    return in_array($current, $pages, true) ? 'active-sidebar' : '';
}
?>
<aside class="sidebar" id="sidebar-wrapper" aria-label="Admin navigation">
    <div class="sidebar-brand-box">
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php" aria-label="Lurnixe Health Admin Home">
            <img src="<?php echo BASE_URL; ?>assets/images/logo-light.png" alt="Lurnixe Health">
        </a>
        <button type="button" class="btn btn-sm btn-link text-white d-lg-none p-1" id="sidebarCloseBtn" aria-label="Close sidebar">
            <i class="fa-solid fa-xmark fs-5" aria-hidden="true"></i>
        </button>
    </div>

    <div class="list-group list-group-flush px-2 pb-4 flex-grow-1">
        <div class="adm-nav-group">Main</div>
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="list-group-item list-group-item-action <?php echo adm_active(['dashboard.php'], $current_page); ?>">
            <i class="fa-solid fa-chart-pie" aria-hidden="true"></i><span>Dashboard</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/members.php" class="list-group-item list-group-item-action <?php echo adm_active(['members.php', 'add-member.php', 'edit-member.php', 'view-member.php'], $current_page); ?>">
            <i class="fa-solid fa-users" aria-hidden="true"></i><span>Members</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/cards.php" class="list-group-item list-group-item-action <?php echo adm_active(['cards.php'], $current_page); ?>">
            <i class="fa-solid fa-id-card" aria-hidden="true"></i><span>Health Cards</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/contact-inquiries.php" class="list-group-item list-group-item-action <?php echo adm_active(['contact-inquiries.php'], $current_page); ?>">
            <i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i><span>Inquiries</span>
            <?php if (!empty($unread_inquiries)): ?>
                <span class="badge bg-danger ms-auto rounded-pill" style="font-size: 0.72rem;"><?php echo (int)$unread_inquiries; ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/reports.php" class="list-group-item list-group-item-action <?php echo adm_active(['reports.php'], $current_page); ?>">
            <i class="fa-solid fa-file-lines" aria-hidden="true"></i><span>Reports</span>
        </a>

        <div class="adm-nav-group">Website Management</div>
        <a href="<?php echo BASE_URL; ?>admin/preferences.php?tab=homepage" class="list-group-item list-group-item-action <?php echo ($current_page === 'preferences.php' && in_array($cur_tab, ['', 'homepage', 'about', 'healthcard'], true)) ? 'active-sidebar' : ''; ?>">
            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span>Page Content</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/cms-services.php" class="list-group-item list-group-item-action <?php echo adm_active(['cms-services.php'], $current_page); ?>">
            <i class="fa-solid fa-hand-holding-medical" aria-hidden="true"></i><span>Services</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/cms-faqs.php" class="list-group-item list-group-item-action <?php echo adm_active(['cms-faqs.php'], $current_page); ?>">
            <i class="fa-solid fa-circle-question" aria-hidden="true"></i><span>FAQs</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/cms-media.php" class="list-group-item list-group-item-action <?php echo adm_active(['cms-media.php'], $current_page); ?>">
            <i class="fa-solid fa-images" aria-hidden="true"></i><span>Media Library</span>
        </a>

        <div class="adm-nav-group">Settings</div>
        <a href="<?php echo BASE_URL; ?>admin/preferences.php?tab=card" class="list-group-item list-group-item-action <?php echo ($current_page === 'preferences.php' && in_array($cur_tab, ['card', 'branding', 'contact', 'nav', 'footer', 'social', 'seo'], true)) ? 'active-sidebar' : ''; ?>">
            <i class="fa-solid fa-sliders" aria-hidden="true"></i><span>Settings</span>
        </a>

        <?php if ($admin_role === 'super_admin'): ?>
            <div class="adm-nav-group">Administration</div>
            <a href="<?php echo BASE_URL; ?>admin/admins.php" class="list-group-item list-group-item-action <?php echo adm_active(['admins.php'], $current_page); ?>">
                <i class="fa-solid fa-user-shield" aria-hidden="true"></i><span>Administrators</span>
            </a>
            <a href="<?php echo BASE_URL; ?>admin/activity-logs.php" class="list-group-item list-group-item-action <?php echo adm_active(['activity-logs.php'], $current_page); ?>">
                <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i><span>Activity Logs</span>
            </a>
        <?php endif; ?>

        <div class="mt-auto pt-3 border-top border-light border-opacity-10">
            <a href="<?php echo BASE_URL; ?>index.php" target="_blank" rel="noopener" class="list-group-item list-group-item-action">
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span>View Public Site</span>
            </a>
            <a href="<?php echo BASE_URL; ?>admin/logout.php" class="list-group-item list-group-item-action is-danger">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span>Sign Out</span>
            </a>
        </div>
    </div>
</aside>
<div class="adm-backdrop" id="sidebarBackdrop"></div>
