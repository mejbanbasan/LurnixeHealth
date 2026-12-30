<?php
/**
 * Lurnixe Health - Modernized Admin Sidebar (Phase 2)
 * Removed duplicate "Add Member" menu entry (kept inside Members page).
 * Replaced non-functional "members.php?action=generate" with real Card Management & Card Designer.
 */
$current_page = basename($_SERVER['PHP_SELF']);
$admin_role = $_SESSION['admin_role'] ?? 'admin';

function adm_active(array $pages, string $current): string {
    return in_array($current, $pages, true) ? 'active-sidebar' : '';
}
?>
<aside class="sidebar" id="sidebar-wrapper" aria-label="Admin navigation">
    <div class="sidebar-brand-box">
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php" aria-label="Lurnixe Health Admin Home">
            <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Lurnixe Health">
        </a>
        <button type="button" class="btn btn-sm btn-link text-white d-lg-none p-1" id="sidebarCloseBtn" aria-label="Close sidebar">
            <i class="fa-solid fa-xmark fs-5" aria-hidden="true"></i>
        </button>
    </div>

    <div class="list-group list-group-flush px-2 pb-4 flex-grow-1">
        <div class="adm-nav-group">Overview</div>
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="list-group-item list-group-item-action <?php echo adm_active(['dashboard.php'], $current_page); ?>">
            <i class="fa-solid fa-chart-pie" aria-hidden="true"></i><span>Dashboard</span>
        </a>

        <div class="adm-nav-group">Members &amp; Cards</div>
        <a href="<?php echo BASE_URL; ?>admin/members.php" class="list-group-item list-group-item-action <?php echo adm_active(['members.php', 'add-member.php', 'edit-member.php', 'view-member.php'], $current_page); ?>">
            <i class="fa-solid fa-users" aria-hidden="true"></i><span>Members</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/cards.php" class="list-group-item list-group-item-action <?php echo adm_active(['cards.php'], $current_page); ?>">
            <i class="fa-solid fa-id-card" aria-hidden="true"></i><span>Card Management</span>
        </a>
        <a href="<?php echo BASE_URL; ?>admin/card-designer.php" class="list-group-item list-group-item-action <?php echo adm_active(['card-designer.php'], $current_page); ?>">
            <i class="fa-solid fa-palette" aria-hidden="true"></i><span>Card Designer</span>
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
        <a href="<?php echo BASE_URL; ?>admin/preferences.php" class="list-group-item list-group-item-action <?php echo adm_active(['preferences.php'], $current_page); ?>">
            <i class="fa-solid fa-sliders" aria-hidden="true"></i><span>Site &amp; Page Settings</span>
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

        <?php if ($admin_role === 'super_admin'): ?>
            <div class="adm-nav-group">System Admin</div>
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
