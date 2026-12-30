<?php
/**
 * Lurnixe Health Card System - Member Profile Page (Phase 3)
 * Fixed empty-state footer include path so profile.php works cleanly without ?id=.
 */
$page_title = "My Profile";
$use_v2_assets = true;
require_once __DIR__ . '/includes/header.php';

$member_id = null;
if (isset($_GET['id'])) {
    $member_id = trim((string)$_GET['id']);
} elseif (isset($_SESSION['member_id'])) {
    $member_id = trim((string)$_SESSION['member_id']);
}

$member = null;
$family_members = [];
$error = '';

if (!empty($member_id)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM members WHERE member_id = ?");
        $stmt->execute([$member_id]);
        $member = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        if ($member) {
            try {
                $famStmt = $pdo->prepare("SELECT name, relation, blood_group, dob FROM family_members WHERE member_id = ? ORDER BY id ASC");
                $famStmt->execute([$member_id]);
                $family_members = $famStmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable $e) {
                $family_members = [];
            }
        } else {
            $error = "We could not find a health card matching that reference.";
        }
    } catch (Throwable $e) {
        error_log("Failed to fetch member profile: " . $e->getMessage());
        $error = "Unable to load profile details right now. Please try again shortly.";
    }
}

if (!$member):
?>
<main class="lx2-section">
    <div class="lx2-wrap">
        <div class="mx-auto text-center p-4 p-md-5 rounded-4 border bg-white" style="max-width: 480px; border-color: var(--lx2-border) !important; box-shadow: 0 12px 32px rgba(7,59,76,0.06);">
            <div class="mx-auto mb-3 d-grid" style="width: 64px; height: 64px; place-items: center; border-radius: 18px; background: var(--lx2-mint); color: var(--lx2-green-dark); font-size: 1.75rem;">
                <i class="fa-solid fa-id-card" aria-hidden="true"></i>
            </div>
            <h1 class="lx2-h2 mb-2" style="font-size: 1.65rem;">Your Health Card</h1>
            <p class="text-muted mb-4">
                <?php echo htmlspecialchars($error !== '' ? $error : 'Scan your health card to access your membership information.'); ?>
            </p>
            <div class="d-grid gap-2">
                <a class="lx2-btn lx2-btn-green w-100" href="<?php echo BASE_URL; ?>scanner.php">
                    <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                    <span>Scan Health Card</span>
                </a>
                <a class="lx2-btn lx2-btn-outline w-100" href="<?php echo BASE_URL; ?>health-card.php">
                    <span>Get a Health Card</span>
                </a>
            </div>
            <div class="mt-3">
                <a href="<?php echo BASE_URL; ?>contact.php?request=support#inquiry" class="small fw-semibold text-decoration-none" style="color: var(--lx2-blue);">Contact Support</a>
            </div>
        </div>
    </div>
</main>
<?php
    require_once __DIR__ . '/includes/footer.php';
    return;
endif;

$m_status = strtolower((string)($member['status'] ?? 'active'));
$status_map = [
    'active' => ['Active', 'background:#E9F8F1;color:#087C55;border:1px solid #C4E9D7;'],
    'expired' => ['Expired', 'background:#FFF4E5;color:#9A5B04;border:1px solid #F3D9B1;'],
    'suspended' => ['Suspended', 'background:#EFF8FC;color:#0E576E;border:1px solid #C5E0EC;'],
    'deactivated' => ['Deactivated', 'background:#FEF2F2;color:#B42318;border:1px solid #F6CCC8;'],
];
[$status_label, $status_style] = $status_map[$m_status] ?? ['Unknown', 'background:#EEF2F5;color:#475467;'];
$has_photo = !empty($member['photo']) && file_exists(__DIR__ . '/' . $member['photo']);
?>

<main class="lx2-section" style="background: var(--lx2-bg); min-height: 70vh;">
    <div class="lx2-wrap" style="max-width: 680px;">
        <div class="rounded-4 overflow-hidden bg-white border mb-4" style="border-color: var(--lx2-border) !important; box-shadow: 0 12px 32px rgba(7,59,76,0.06);">
            <div class="p-4 text-center" style="background: linear-gradient(135deg, #073B4C 0%, #126C87 100%); color: #FFFFFF;">
                <div class="mx-auto mb-3 rounded-4 overflow-hidden d-grid" style="width: 96px; height: 108px; place-items: center; background: #EFF8FC; border: 3px solid #FFFFFF; color: #073B4C; font-size: 2rem; font-weight: 800;">
                    <?php if ($has_photo): ?>
                        <img src="<?php echo BASE_URL . htmlspecialchars($member['photo']); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;">
                    <?php else: ?>
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    <?php endif; ?>
                </div>
                <h1 class="h3 fw-bold mb-2" style="color: #FFFFFF !important;"><?php echo htmlspecialchars($member['name']); ?></h1>
                <span class="d-inline-block px-3 py-1 rounded-pill small fw-bold" style="<?php echo $status_style; ?>">
                    Card Status: <?php echo htmlspecialchars($status_label); ?>
                </span>
            </div>

            <div class="p-4">
                <div class="row g-3 mb-4">
                    <div class="col-4 text-center p-2 rounded-3" style="background: var(--lx2-sky);">
                        <div class="small text-uppercase fw-bold text-muted" style="font-size: 0.68rem;">Member ID</div>
                        <div class="fw-bold font-monospace small mt-1" style="color: var(--lx2-navy);"><?php echo htmlspecialchars($member['member_id']); ?></div>
                    </div>
                    <div class="col-4 text-center p-2 rounded-3" style="background: var(--lx2-mint);">
                        <div class="small text-uppercase fw-bold text-muted" style="font-size: 0.68rem;">Blood Group</div>
                        <div class="fw-bold mt-1" style="color: var(--lx2-green-dark);"><?php echo htmlspecialchars($member['blood_group'] ?: 'N/A'); ?></div>
                    </div>
                    <div class="col-4 text-center p-2 rounded-3" style="background: var(--lx2-bg);">
                        <div class="small text-uppercase fw-bold text-muted" style="font-size: 0.68rem;">Valid Thru</div>
                        <div class="fw-bold small mt-1" style="color: var(--lx2-navy);"><?php echo htmlspecialchars(format_date($member['validity_date'] ?? '')); ?></div>
                    </div>
                </div>

                <h2 class="h6 fw-bold mb-3" style="color: var(--lx2-navy);">Member Summary</h2>
                <div class="list-group list-group-flush small mb-3">
                    <div class="list-group-item px-0 d-flex justify-content-between gap-3">
                        <span class="text-muted fw-semibold">Emergency Contact</span>
                        <span class="fw-bold text-end"><?php echo htmlspecialchars(($member['emergency_name'] ?? 'Not listed') . (!empty($member['emergency_mobile']) ? ' (' . $member['emergency_mobile'] . ')' : '')); ?></span>
                    </div>
                    <div class="list-group-item px-0 d-flex justify-content-between gap-3">
                        <span class="text-muted fw-semibold">Gender</span>
                        <span class="fw-bold"><?php echo htmlspecialchars($member['gender'] ?? 'N/A'); ?></span>
                    </div>
                    <?php if (!empty($member['city'])): ?>
                    <div class="list-group-item px-0 d-flex justify-content-between gap-3">
                        <span class="text-muted fw-semibold">Location</span>
                        <span class="fw-bold"><?php echo htmlspecialchars(trim(($member['city'] ?? '') . (!empty($member['state']) ? ', ' . $member['state'] : ''))); ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($family_members)): ?>
                    <h2 class="h6 fw-bold mt-4 mb-2" style="color: var(--lx2-navy);">Linked Family Members</h2>
                    <div class="d-grid gap-2">
                        <?php foreach ($family_members as $fm): ?>
                            <div class="p-2 px-3 rounded-3 d-flex justify-content-between align-items-center small" style="background: var(--lx2-bg); border: 1px solid var(--lx2-border);">
                                <div><strong><?php echo htmlspecialchars($fm['name']); ?></strong> <span class="text-muted">&bull; <?php echo htmlspecialchars($fm['relation']); ?></span></div>
                                <span class="badge bg-white text-dark border"><?php echo htmlspecialchars($fm['blood_group'] ?? ''); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="d-grid gap-2 mt-4">
                    <a class="lx2-btn lx2-btn-green w-100" href="<?php echo BASE_URL; ?>scanner.php">
                        <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                        <span>Scan Another Card</span>
                    </a>
                    <a class="lx2-btn lx2-btn-outline w-100" href="<?php echo BASE_URL; ?>contact.php?request=correction#inquiry">
                        <span>Request Update or Support</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
