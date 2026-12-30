<?php
/**
 * Lurnixe Health - Dedicated Card Management Module
 * Replaces the old redundant members.php?action=generate sidebar link.
 */
$page_title = "Card Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/card_renderer.php';

$settings = lx_get_settings($pdo);
$card_cfg = lx_get_card_settings($pdo, $settings);
$concepts = lx_card_concepts_meta();
$active_meta = $concepts[$card_cfg['template']] ?? $concepts['concept_a'];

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
    $params[] = "%$q%";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
$sql = 'SELECT * FROM members' . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '') . ' ORDER BY id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo lx_render_card_styles();
?>

<div class="adm-page-head">
    <div>
        <h1>Card Management</h1>
        <p>Active template: <strong><?php echo htmlspecialchars($active_meta['name']); ?></strong> &bull; CR80 (85.60 &times; 53.98 mm)</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="card-designer.php" class="btn btn-primary rounded-3 px-3 btn-sm fw-semibold"><i class="fa-solid fa-palette me-1"></i> Customize / Compare Designs</a>
        <a href="add-member.php" class="btn btn-success rounded-3 px-3 btn-sm fw-semibold"><i class="fa-solid fa-user-plus me-1"></i> Add Member</a>
    </div>
</div>

<!-- Search & Filter -->
<div class="adm-card p-3 mb-4">
    <form method="GET" action="cards.php" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="cardQ" class="form-label small fw-bold mb-1">Search Member</label>
            <input type="search" id="cardQ" name="q" class="form-control" value="<?php echo htmlspecialchars($q); ?>" placeholder="Name, Member ID, or mobile...">
        </div>
        <div class="col-md-3">
            <label for="cardStatus" class="form-label small fw-bold mb-1">Card Status</label>
            <select id="cardStatus" name="status" class="form-select">
                <option value="">All Statuses</option>
                <?php foreach (['active' => 'Active', 'expired' => 'Expired', 'suspended' => 'Suspended', 'deactivated' => 'Deactivated'] as $sk => $sl): ?>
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

<!-- Card Grid -->
<?php if (empty($members)): ?>
    <div class="table-card text-center py-5">
        <i class="fa-solid fa-id-card fs-1 text-muted mb-3"></i>
        <h3 class="fs-5">No matching member cards found</h3>
        <p class="text-muted small mb-3">Try clearing your filters or register a new member.</p>
        <a href="add-member.php" class="btn btn-success rounded-pill px-4">Add New Member</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($members as $m):
            $st = strtolower($m['status']);
            $m_copy = $m;
            if (!empty($m['photo']) && !file_exists(__DIR__ . '/../' . $m['photo'])) $m_copy['photo'] = '';
            $is_sample_qr = empty($m['qr_code']) || !file_exists(__DIR__ . '/../' . $m['qr_code']);
        ?>
            <div class="col-md-6 col-xl-4">
                <div class="adm-card p-3 h-100 d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold" style="color: var(--adm-navy);"><?php echo htmlspecialchars($m['name']); ?></div>
                            <code class="small"><?php echo htmlspecialchars($m['member_id']); ?></code>
                        </div>
                        <span class="badge badge-<?php echo $st; ?> rounded-pill"><?php echo strtoupper($st); ?></span>
                    </div>

                    <div>
                        <?php echo lx_render_card_face('front', $m_copy, $card_cfg, ['is_sample' => $is_sample_qr]); ?>
                    </div>

                    <div class="small text-muted d-flex justify-content-between">
                        <span>Valid Till: <strong style="color: var(--adm-navy);"><?php echo htmlspecialchars(format_date($m['validity_date'])); ?></strong></span>
                        <span>Blood: <strong><?php echo htmlspecialchars($m['blood_group']); ?></strong></span>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        <a href="generate-card.php?id=<?php echo urlencode($m['member_id']); ?>" target="_blank" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-print me-1"></i> Preview / Print / PDF</a>
                        <a href="generate-card.php?id=<?php echo urlencode($m['member_id']); ?>&side=front" target="_blank" class="btn btn-sm btn-outline-secondary" title="Front only">Front</a>
                        <a href="generate-card.php?id=<?php echo urlencode($m['member_id']); ?>&side=back" target="_blank" class="btn btn-sm btn-outline-secondary" title="Back only">Back</a>
                        <a href="view-member.php?id=<?php echo urlencode($m['member_id']); ?>" class="btn btn-sm btn-outline-success" title="View & Renew"><i class="fa-solid fa-eye"></i></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
