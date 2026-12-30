<?php
/**
 * Lurnixe Health - Portable Reports & CSV Export Module (Phase 2)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cms_helpers.php';

check_auth();

$status_filter = trim($_GET['status'] ?? '');
$blood_filter = trim($_GET['blood_group'] ?? '');
$date_from = trim($_GET['date_from'] ?? '');
$date_to = trim($_GET['date_to'] ?? '');
$expiry_days = intval($_GET['expiry_days'] ?? 0);
$report_type = $_GET['type'] ?? 'members';

$today = date('Y-m-d');
$conditions = [];
$params = [];

if ($report_type === 'members') {
    if ($expiry_days > 0) {
        $end = date('Y-m-d', strtotime("+$expiry_days days"));
        $conditions[] = "validity_date >= ? AND validity_date <= ?";
        $params[] = $today;
        $params[] = $end;
    } else {
        if ($status_filter !== '') { $conditions[] = 'status = ?'; $params[] = $status_filter; }
        if ($blood_filter !== '') { $conditions[] = 'blood_group = ?'; $params[] = $blood_filter; }
        if ($date_from !== '') { $conditions[] = 'created_at >= ?'; $params[] = $date_from . ' 00:00:00'; }
        if ($date_to !== '') { $conditions[] = 'created_at <= ?'; $params[] = $date_to . ' 23:59:59'; }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'export_csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="LurnixeHealth_' . $report_type . '_' . date('Ymd_His') . '.csv"');
    $out = fopen('php://output', 'w');

    if ($report_type === 'inquiries') {
        fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Category', 'Status', 'Created At', 'Message']);
        $rows = $pdo->query("SELECT * FROM contact_inquiries ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id'], $r['full_name'], $r['email'], $r['phone'], lx_inquiry_category_from_message((string)$r['message']), strtoupper($r['status']), $r['created_at'], $r['message']]);
        }
    } else {
        // Privacy-safe member export (omits private clinical notes unless super_admin)
        $cols = ['Member ID', 'Full Name', 'Gender', 'Mobile', 'Email', 'City', 'State', 'Blood Group', 'Valid Till', 'Status', 'Registered'];
        fputcsv($out, $cols);
        $sql = 'SELECT * FROM members' . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '') . ' ORDER BY name ASC';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $r) {
            fputcsv($out, [$r['member_id'], $r['name'], $r['gender'], $r['mobile'], $r['email'] ?? '', $r['city'], $r['state'], $r['blood_group'], $r['validity_date'], strtoupper($r['status']), $r['created_at']]);
        }
    }
    fclose($out);
    exit;
}

$page_title = "Reports";
require_once __DIR__ . '/includes/header.php';

$members = [];
$inquiries = [];
try {
    if ($report_type === 'inquiries') {
        $inquiries = $pdo->query("SELECT * FROM contact_inquiries ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $sql = 'SELECT * FROM members' . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '') . ' ORDER BY name ASC';
        $st = $pdo->prepare($sql);
        $st->execute($params);
        $members = $st->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
    error_log('reports error: ' . $e->getMessage());
}
?>

<div class="adm-page-head">
    <div>
        <h1>Reports &amp; Exports</h1>
        <p>Live database reports with CSV export and print-ready summaries.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="reports.php?action=export_csv&type=<?php echo urlencode($report_type); ?>&status=<?php echo urlencode($status_filter); ?>&blood_group=<?php echo urlencode($blood_filter); ?>&date_from=<?php echo urlencode($date_from); ?>&date_to=<?php echo urlencode($date_to); ?>&expiry_days=<?php echo (int)$expiry_days; ?>" class="btn btn-success btn-sm px-3 fw-semibold"><i class="fa-solid fa-file-csv me-1"></i> Export CSV</a>
        <button type="button" class="btn btn-outline-primary btn-sm px-3" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button>
    </div>
</div>

<ul class="nav nav-pills flex-wrap gap-1 mb-4">
    <li class="nav-item"><a class="nav-link rounded-pill px-3 <?php echo ($report_type === 'members' && $expiry_days === 0) ? 'active' : 'bg-white border text-dark'; ?>" href="reports.php?type=members">Member Directory Report</a></li>
    <li class="nav-item"><a class="nav-link rounded-pill px-3 <?php echo $expiry_days === 30 ? 'active' : 'bg-white border text-dark'; ?>" href="reports.php?type=members&expiry_days=30">Expiring in 30 Days</a></li>
    <li class="nav-item"><a class="nav-link rounded-pill px-3 <?php echo $expiry_days === 60 ? 'active' : 'bg-white border text-dark'; ?>" href="reports.php?type=members&expiry_days=60">Expiring in 60 Days</a></li>
    <li class="nav-item"><a class="nav-link rounded-pill px-3 <?php echo $expiry_days === 90 ? 'active' : 'bg-white border text-dark'; ?>" href="reports.php?type=members&expiry_days=90">Expiring in 90 Days</a></li>
    <li class="nav-item"><a class="nav-link rounded-pill px-3 <?php echo $report_type === 'inquiries' ? 'active' : 'bg-white border text-dark'; ?>" href="reports.php?type=inquiries">Contact Inquiries</a></li>
</ul>

<?php if ($report_type === 'members' && $expiry_days === 0): ?>
<div class="adm-card p-3 mb-4">
    <form method="GET" action="reports.php" class="row g-2 align-items-end">
        <input type="hidden" name="type" value="members">
        <div class="col-md-2"><label class="form-label small fw-bold mb-1">Status</label><select name="status" class="form-select"><option value="">All</option><?php foreach (['active','expired','suspended','deactivated'] as $s): ?><option value="<?php echo $s; ?>" <?php echo $status_filter===$s?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><label class="form-label small fw-bold mb-1">Blood Group</label><select name="blood_group" class="form-select"><option value="">All</option><?php foreach (['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $b): ?><option value="<?php echo $b; ?>" <?php echo $blood_filter===$b?'selected':''; ?>><?php echo $b; ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label small fw-bold mb-1">From Date</label><input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($date_from); ?>"></div>
        <div class="col-md-3"><label class="form-label small fw-bold mb-1">To Date</label><input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($date_to); ?>"></div>
        <div class="col-md-2 d-flex gap-2"><button type="submit" class="btn btn-primary flex-grow-1">Run</button><a href="reports.php" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div>
<?php endif; ?>

<div class="table-card">
<?php if ($report_type === 'inquiries'): ?>
    <div class="small text-muted fw-semibold mb-2">Total inquiries: <?php echo count($inquiries); ?></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Phone</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php if (empty($inquiries)): ?><tr><td colspan="6" class="text-center text-muted py-4">No inquiries recorded.</td></tr>
            <?php else: foreach ($inquiries as $inq): ?>
                <tr>
                    <td>#<?php echo (int)$inq['id']; ?></td>
                    <td class="fw-semibold"><?php echo htmlspecialchars($inq['full_name']); ?></td>
                    <td><?php echo htmlspecialchars(lx_inquiry_category_from_message((string)$inq['message'])); ?></td>
                    <td><?php echo htmlspecialchars($inq['phone'] ?? ''); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo strtoupper($inq['status']); ?></span></td>
                    <td><?php echo htmlspecialchars(format_date($inq['created_at'] ?? '')); ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="small text-muted fw-semibold mb-2">Total matching members: <?php echo count($members); ?></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead><tr><th>Member ID</th><th>Name</th><th>Mobile</th><th>City</th><th>Blood</th><th>Valid Till</th><th>Status</th></tr></thead>
            <tbody>
            <?php if (empty($members)): ?><tr><td colspan="7" class="text-center text-muted py-4">No matching records found.</td></tr>
            <?php else: foreach ($members as $m): $st = strtolower($m['status']); ?>
                <tr>
                    <td><code><?php echo htmlspecialchars($m['member_id']); ?></code></td>
                    <td class="fw-semibold"><a href="view-member.php?id=<?php echo urlencode($m['member_id']); ?>" class="text-decoration-none" style="color: var(--adm-navy);"><?php echo htmlspecialchars($m['name']); ?></a></td>
                    <td><?php echo htmlspecialchars($m['mobile']); ?></td>
                    <td><?php echo htmlspecialchars($m['city']); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($m['blood_group']); ?></span></td>
                    <td><?php echo htmlspecialchars(format_date($m['validity_date'])); ?></td>
                    <td><span class="badge badge-<?php echo $st; ?> rounded-pill"><?php echo strtoupper($st); ?></span></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
