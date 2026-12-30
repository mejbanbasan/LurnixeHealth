<?php
/**
 * Lurnixe Health - Upgraded Contact Inquiries & Appointment Requests Management
 */
$page_title = "Inquiries";
require_once __DIR__ . '/includes/header.php';

$csrf = get_csrf_token();
$success_msg = '';
$error_msg = '';

$allowed_statuses = ['new', 'read', 'in_progress', 'replied', 'resolved', 'closed'];
$categories = ['All Categories', 'Appointment Request', 'Card Enrollment', 'Card Replacement', 'Profile Correction', 'Customer Support', 'General Inquiry'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    $inq_id = intval($_POST['inquiry_id'] ?? 0);
    try {
        if ($action === 'update_status' && $inq_id > 0) {
            $new_st = $_POST['status'] ?? 'read';
            if (in_array($new_st, $allowed_statuses, true)) {
                $pdo->prepare("UPDATE contact_inquiries SET status = ? WHERE id = ?")->execute([$new_st, $inq_id]);
                log_activity($pdo, $admin_id, 'inquiry_status_update', null, "Updated inquiry #$inq_id to " . strtoupper($new_st));
                $success_msg = 'Inquiry status updated to ' . strtoupper(str_replace('_', ' ', $new_st)) . '.';
            }
        } elseif ($action === 'add_note' && $inq_id > 0) {
            $note = trim($_POST['note'] ?? '');
            if ($note !== '') {
                $pdo->prepare("INSERT INTO inquiry_notes (inquiry_id, admin_id, note) VALUES (?, ?, ?)")->execute([$inq_id, $admin_id, $note]);
                log_activity($pdo, $admin_id, 'inquiry_note_added', null, "Added internal note to inquiry #$inq_id");
                $success_msg = 'Internal note saved.';
            }
        }
    } catch (Throwable $e) {
        error_log('contact-inquiries action error: ' . $e->getMessage());
        $error_msg = 'Could not update inquiry. Please try again.';
    }
}

$filter_status = trim($_GET['status'] ?? 'all');
$filter_cat = trim($_GET['category'] ?? 'All Categories');
$search = trim($_GET['q'] ?? '');

$rows = [];
$notes_by_inq = [];
try {
    $where = [];
    $params = [];
    if ($filter_status !== 'all' && in_array($filter_status, $allowed_statuses, true)) {
        $where[] = 'status = ?';
        $params[] = $filter_status;
    }
    if ($search !== '') {
        $where[] = '(full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR message LIKE ?)';
        $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
    }
    $sql = 'SELECT * FROM contact_inquiries' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC';
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $all = $st->fetchAll(PDO::FETCH_ASSOC);

    foreach ($all as $r) {
        $cat = lx_inquiry_category_from_message((string)$r['message']);
        $r['_category'] = $cat;
        if ($filter_cat !== 'All Categories' && strcasecmp($cat, $filter_cat) !== 0) continue;
        $rows[] = $r;
    }

    try {
        $nRows = $pdo->query("SELECT * FROM inquiry_notes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($nRows as $nr) $notes_by_inq[(int)$nr['inquiry_id']][] = $nr;
    } catch (Throwable $e) {}
} catch (Throwable $e) {
    error_log('contact-inquiries fetch error: ' . $e->getMessage());
}
?>

<div class="adm-page-head">
    <div>
        <h1>Inquiries &amp; Appointment Requests</h1>
        <p>Review, categorize, track status, and add internal notes. Appointments are never auto-confirmed.</p>
    </div>
</div>

<?php if ($success_msg !== ''): ?><div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($error_msg !== ''): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="adm-card p-3 mb-4">
    <form method="GET" action="contact-inquiries.php" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-bold mb-1">Search</label>
            <input type="search" name="q" class="form-control" value="<?php echo htmlspecialchars($search); ?>" placeholder="Name, email, phone, or message...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold mb-1">Category</label>
            <select name="category" class="form-select">
                <?php foreach ($categories as $c): ?>
                    <option value="<?php echo htmlspecialchars($c); ?>" <?php echo $filter_cat === $c ? 'selected' : ''; ?>><?php echo htmlspecialchars($c); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                <?php foreach ($allowed_statuses as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo $filter_status === $s ? 'selected' : ''; ?>><?php echo strtoupper(str_replace('_', ' ', $s)); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Apply</button>
            <a href="contact-inquiries.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<?php if (empty($rows)): ?>
    <div class="table-card text-center py-5">
        <i class="fa-solid fa-inbox fs-1 text-muted mb-2"></i>
        <p class="text-muted mb-0">No inquiries match the current filters.</p>
    </div>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($rows as $r):
            $st = strtolower((string)($r['status'] ?? 'new'));
            $tel = preg_replace('/[^0-9+]/', '', (string)($r['phone'] ?? ''));
            $wa = preg_replace('/[^0-9]/', '', (string)($r['phone'] ?? ''));
            $notes = $notes_by_inq[(int)$r['id']] ?? [];
            $bCls = $st === 'new' ? 'badge-deactivated' : ($st === 'resolved' || $st === 'replied' ? 'badge-active' : ($st === 'in_progress' || $st === 'read' ? 'badge-suspended' : 'badge-expired'));
        ?>
            <article class="table-card mb-0">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-2">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge <?php echo $bCls; ?> rounded-pill"><?php echo strtoupper(str_replace('_', ' ', $st)); ?></span>
                            <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($r['_category']); ?></span>
                            <span class="small text-muted">#<?php echo (int)$r['id']; ?> &bull; <?php echo htmlspecialchars(format_date($r['created_at'] ?? '', 'd M Y H:i')); ?></span>
                        </div>
                        <h2 class="fs-6 fw-bold mb-1" style="color: var(--adm-navy);"><?php echo htmlspecialchars($r['full_name']); ?></h2>
                        <div class="small text-muted d-flex flex-wrap gap-3">
                            <?php if (!empty($r['email'])): ?><a href="mailto:<?php echo htmlspecialchars($r['email']); ?>" class="text-decoration-none"><i class="fa-solid fa-envelope me-1"></i><?php echo htmlspecialchars($r['email']); ?></a><?php endif; ?>
                            <?php if ($tel !== ''): ?><a href="tel:<?php echo htmlspecialchars($tel); ?>" class="text-decoration-none"><i class="fa-solid fa-phone me-1"></i><?php echo htmlspecialchars($r['phone']); ?></a><?php endif; ?>
                            <?php if ($wa !== ''): ?><a href="https://wa.me/<?php echo htmlspecialchars($wa); ?>" target="_blank" rel="noopener" class="text-success text-decoration-none fw-semibold"><i class="fa-brands fa-whatsapp me-1"></i>WhatsApp</a><?php endif; ?>
                        </div>
                    </div>

                    <form method="POST" class="d-flex gap-2 align-items-center">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="inquiry_id" value="<?php echo (int)$r['id']; ?>">
                        <select name="status" class="form-select form-select-sm" style="width: auto;" aria-label="Change status">
                            <?php foreach ($allowed_statuses as $opt): ?>
                                <option value="<?php echo $opt; ?>" <?php echo $st === $opt ? 'selected' : ''; ?>><?php echo strtoupper(str_replace('_', ' ', $opt)); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                    </form>
                </div>

                <div class="p-3 rounded-3 small mb-3" style="background: var(--adm-bg); white-space: pre-line;"><?php echo htmlspecialchars($r['message']); ?></div>

                <?php if (!empty($notes)): ?>
                    <div class="mb-2">
                        <div class="small fw-bold text-muted mb-1">Internal Notes:</div>
                        <?php foreach ($notes as $nt): ?>
                            <div class="small p-2 rounded-2 mb-1" style="background: #FFFDF2; border: 1px solid #F0E3AE;">
                                <?php echo htmlspecialchars($nt['note']); ?>
                                <span class="text-muted ms-2" style="font-size: 0.72rem;"><?php echo htmlspecialchars(format_date($nt['created_at'], 'd M H:i')); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="d-flex gap-2">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                    <input type="hidden" name="action" value="add_note">
                    <input type="hidden" name="inquiry_id" value="<?php echo (int)$r['id']; ?>">
                    <input type="text" name="note" class="form-control form-control-sm" placeholder="Add internal admin note (not shown publicly)..." required>
                    <button type="submit" class="btn btn-sm btn-outline-secondary text-nowrap">Save Note</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
