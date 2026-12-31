<?php
/**
 * Lurnixe Health — Simplified Health Cards Directory (Phase 3)
 * Uses the single official approved card design.
 */
$page_title = "Health Cards";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/card_renderer.php';

$settings = lx_get_settings($pdo);
$card_cfg = lx_get_card_settings($pdo, $settings);

$status = trim($_GET['status'] ?? '');
$q = trim($_GET['q'] ?? '');

$conditions = [];
$params = [];
if ($status !== '' && in_array($status, ['active', 'expired', 'suspended', 'deactivated'], true)) {
    $conditions[] = 'status = ?';
    $params[] = $status;
}
if ($q !== '') {
    $conditions[] = '(name LIKE ? OR member_id LIKE ? OR mobile LIKE ?)';
    $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%";
}
$sql = 'SELECT * FROM members' . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '') . ' ORDER BY id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo lx_render_card_styles();
?>

<div class="adm-page-head">
    <div>
        <h1>Health Cards</h1>
        <p>Preview, download two-sided PDF cards, and print member health cards.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="preferences.php?tab=card" class="adm-shortcut"><i class="fa-solid fa-gear"></i> Health Card Settings</a>
        <a href="add-member.php" class="btn btn-success btn-sm rounded-3 px-3 fw-semibold"><i class="fa-solid fa-user-plus me-1"></i> Add Member</a>
    </div>
</div>

<div class="adm-card p-3 mb-4">
    <form method="GET" action="cards.php" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="cardQ" class="form-label small fw-bold mb-1">Search Member</label>
            <input type="search" id="cardQ" name="q" class="form-control" value="<?php echo htmlspecialchars($q); ?>" placeholder="Name, Member ID, or mobile...">
        </div>
        <div class="col-md-3">
            <label for="cardStatus" class="form-label small fw-bold mb-1">Status</label>
            <select id="cardStatus" name="status" class="form-select">
                <option value="">All Statuses</option>
                <?php foreach (['active' => 'Active', 'pending' => 'Pending Payment', 'expired' => 'Expired', 'suspended' => 'Suspended', 'deactivated' => 'Deactivated'] as $sk => $sl): ?>
                    <option value="<?php echo $sk; ?>" <?php echo $status === $sk ? 'selected' : ''; ?>><?php echo $sl; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">Filter</button>
            <a href="cards.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<?php if (empty($members)): ?>
    <div class="table-card text-center py-5">
        <i class="fa-solid fa-id-card fs-1 text-muted mb-3"></i>
        <h2 class="fs-5">No matching health cards found</h2>
        <p class="text-muted small mb-3">Clear your filters or register a new member.</p>
        <a href="add-member.php" class="btn btn-success rounded-pill px-4">Add Member</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($members as $m):
            $st = strtolower($m['status']);
            $is_paid = intval($m['payment_status'] ?? 0) === 1;
            $can_issue = $is_paid && $st === 'active';
            $m_copy = $m;
            if (!empty($m['photo']) && !file_exists(__DIR__ . '/../' . $m['photo'])) $m_copy['photo'] = '';
        ?>
            <div class="col-md-6 col-xl-4">
                <div class="adm-card p-3 h-100 d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0">
                            <div class="fw-bold text-truncate" style="color: var(--adm-navy);"><?php echo htmlspecialchars($m['name']); ?></div>
                            <code class="small"><?php echo htmlspecialchars($m['member_id']); ?></code>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1 flex-shrink-0">
                            <span class="badge badge-<?php echo $st; ?> rounded-pill"><?php echo strtoupper($st); ?></span>
                            <?php if (!$is_paid): ?>
                                <span class="badge bg-warning-subtle text-dark border border-warning rounded-pill" style="font-size:0.65rem;">PAYMENT PENDING</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php echo lx_render_card_face('front', $m_copy, $card_cfg, ['is_sample' => false]); ?>

                    <?php if ($can_issue): ?>
                    <div class="d-grid gap-2 mt-auto" style="grid-template-columns: 1fr 1fr;">
                        <a href="generate-card.php?id=<?php echo urlencode($m['member_id']); ?>" class="btn btn-sm btn-primary"><i class="fa-solid fa-eye me-1"></i> Preview / Print</a>
                        <a href="download-card-pdf.php?id=<?php echo urlencode($m['member_id']); ?>" class="btn btn-sm btn-success"><i class="fa-solid fa-file-arrow-down me-1"></i> Download PDF</a>
                    </div>
                    <?php else: ?>
                    <div class="mt-auto">
                        <a href="view-member.php?id=<?php echo urlencode($m['member_id']); ?>" class="btn btn-sm btn-outline-warning w-100 fw-semibold">
                            <i class="fa-solid fa-lock me-1"></i> <?php echo !$is_paid ? 'Confirm Payment to Issue Card' : 'Manage Status in Profile'; ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
