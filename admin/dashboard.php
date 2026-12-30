<?php
/**
 * Lurnixe Health - Modernized Admin Dashboard (Phase 2)
 * All numbers queried live from database (portable MySQL + SQLite).
 */
$page_title = "Dashboard";
require_once __DIR__ . '/includes/header.php';

$today = date('Y-m-d');
$in30  = date('Y-m-d', strtotime('+30 days'));

// Auto-expire past-due active cards cleanly (portable SQL)
try {
    $expStmt = $pdo->prepare("UPDATE members SET status = 'expired' WHERE validity_date < ? AND status = 'active'");
    $expStmt->execute([$today]);
} catch (Throwable $e) {
    error_log('Dashboard auto-expire error: ' . $e->getMessage());
}

// Date range filter
$range = $_GET['range'] ?? 'all';
$custom_from = trim($_GET['from'] ?? '');
$custom_to = trim($_GET['to'] ?? '');
$date_from = null;
$date_to = null;
if ($range === 'today') {
    $date_from = $today . ' 00:00:00';
    $date_to = $today . ' 23:59:59';
} elseif ($range === '7d') {
    $date_from = date('Y-m-d', strtotime('-6 days')) . ' 00:00:00';
    $date_to = $today . ' 23:59:59';
} elseif ($range === '30d') {
    $date_from = date('Y-m-d', strtotime('-29 days')) . ' 00:00:00';
    $date_to = $today . ' 23:59:59';
} elseif ($range === 'custom' && $custom_from !== '' && $custom_to !== '') {
    $date_from = $custom_from . ' 00:00:00';
    $date_to = $custom_to . ' 23:59:59';
}

$kpis = [
    'total_members' => 0,
    'active_cards' => 0,
    'expired_cards' => 0,
    'suspended_cards' => 0,
    'expiring_30' => 0,
    'family_members' => 0,
    'pending_inquiries' => 0,
    'appointment_requests' => 0,
    'new_in_range' => 0,
    'renewals_in_range' => 0,
];
$growth_data = array_fill(1, 12, 0);
$status_data = ['active' => 0, 'expired' => 0, 'suspended' => 0, 'deactivated' => 0];
$blood_groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
$blood_data = array_fill_keys($blood_groups, 0);
$inq_cat_data = [];
$recent_members = [];
$recent_logs = [];
$cur_year = (int)date('Y');

try {
    $kpis['total_members'] = (int)$pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
    $kpis['active_cards'] = (int)$pdo->query("SELECT COUNT(*) FROM members WHERE status = 'active'")->fetchColumn();
    $kpis['expired_cards'] = (int)$pdo->query("SELECT COUNT(*) FROM members WHERE status = 'expired'")->fetchColumn();
    $kpis['suspended_cards'] = (int)$pdo->query("SELECT COUNT(*) FROM members WHERE status = 'suspended'")->fetchColumn();

    $exStmt = $pdo->prepare("SELECT COUNT(*) FROM members WHERE status = 'active' AND validity_date >= ? AND validity_date <= ?");
    $exStmt->execute([$today, $in30]);
    $kpis['expiring_30'] = (int)$exStmt->fetchColumn();

    $kpis['family_members'] = (int)$pdo->query("SELECT COUNT(*) FROM family_members")->fetchColumn();
    $kpis['pending_inquiries'] = (int)$pdo->query("SELECT COUNT(*) FROM contact_inquiries WHERE status = 'new'")->fetchColumn();

    if ($date_from && $date_to) {
        $nStmt = $pdo->prepare("SELECT COUNT(*) FROM members WHERE created_at >= ? AND created_at <= ?");
        $nStmt->execute([$date_from, $date_to]);
        $kpis['new_in_range'] = (int)$nStmt->fetchColumn();
        try {
            $rStmt = $pdo->prepare("SELECT COUNT(*) FROM renewals WHERE created_at >= ? AND created_at <= ?");
            $rStmt->execute([$date_from, $date_to]);
            $kpis['renewals_in_range'] = (int)$rStmt->fetchColumn();
        } catch (Throwable $e) {}
    } else {
        $kpis['new_in_range'] = $kpis['total_members'];
        try {
            $kpis['renewals_in_range'] = (int)$pdo->query("SELECT COUNT(*) FROM renewals")->fetchColumn();
        } catch (Throwable $e) {}
    }

    // Aggregate inquiry categories & monthly member growth in PHP (100% DB-driver portable!)
    $inqRows = $pdo->query("SELECT message, status FROM contact_inquiries")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($inqRows as $ir) {
        $cat = lx_inquiry_category_from_message((string)$ir['message']);
        $inq_cat_data[$cat] = ($inq_cat_data[$cat] ?? 0) + 1;
        if (stripos($cat, 'Appointment') !== false && ($ir['status'] ?? '') !== 'closed') {
            $kpis['appointment_requests']++;
        }
    }

    $memDates = $pdo->query("SELECT created_at, status, blood_group FROM members")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($memDates as $md) {
        $st = strtolower((string)($md['status'] ?? 'active'));
        if (isset($status_data[$st])) $status_data[$st]++;
        $bg = $md['blood_group'] ?? '';
        if (isset($blood_data[$bg])) $blood_data[$bg]++;
        $ts = strtotime((string)($md['created_at'] ?? ''));
        if ($ts && (int)date('Y', $ts) === $cur_year) {
            $growth_data[(int)date('n', $ts)]++;
        }
    }

    $recent_members = $pdo->query("SELECT member_id, name, photo, blood_group, status, validity_date FROM members ORDER BY id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
    try {
        $recent_logs = $pdo->query("SELECT action, target_member_id, details, created_at FROM activity_logs ORDER BY id DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {}
} catch (Throwable $e) {
    error_log('Dashboard query error: ' . $e->getMessage());
}
?>

<div class="adm-page-head">
    <div>
        <h1>Welcome back, <?php echo htmlspecialchars($admin_name); ?></h1>
        <p>Live metrics from your database &bull; Updated <?php echo date('d M Y, H:i'); ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="add-member.php" class="btn btn-success btn-sm rounded-3 px-3 fw-semibold"><i class="fa-solid fa-user-plus me-1"></i> Add Member</a>
        <a href="cards.php" class="adm-shortcut"><i class="fa-solid fa-id-card"></i> Cards</a>
        <a href="card-designer.php" class="adm-shortcut"><i class="fa-solid fa-palette"></i> Card Designer</a>
        <a href="contact-inquiries.php" class="adm-shortcut"><i class="fa-solid fa-envelope-open-text"></i> Inquiries</a>
        <a href="reports.php" class="adm-shortcut"><i class="fa-solid fa-file-lines"></i> Reports</a>
    </div>
</div>

<!-- Date Range Filter -->
<div class="adm-card p-3 mb-4">
    <form method="GET" action="dashboard.php" class="d-flex flex-wrap align-items-center gap-2">
        <span class="small fw-bold text-uppercase me-1" style="color: var(--adm-muted); letter-spacing: 0.05em;">Range:</span>
        <?php foreach (['all' => 'All Time', 'today' => 'Today', '7d' => 'Last 7 Days', '30d' => 'Last 30 Days'] as $rk => $rl): ?>
            <a href="dashboard.php?range=<?php echo $rk; ?>" class="btn btn-sm rounded-pill <?php echo $range === $rk ? 'btn-primary' : 'btn-outline-secondary'; ?>"><?php echo $rl; ?></a>
        <?php endforeach; ?>
        <input type="hidden" name="range" value="custom">
        <div class="d-flex align-items-center gap-2 ms-md-auto flex-wrap">
            <input type="date" name="from" class="form-control form-control-sm" style="width: auto;" value="<?php echo htmlspecialchars($custom_from); ?>" aria-label="From date">
            <span class="small text-muted">to</span>
            <input type="date" name="to" class="form-control form-control-sm" style="width: auto;" value="<?php echo htmlspecialchars($custom_to); ?>" aria-label="To date">
            <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3">Apply</button>
        </div>
    </form>
</div>

<!-- KPI Grid -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-3">
        <a href="members.php" class="kpi-card">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <span class="small fw-bold text-uppercase text-muted">Total Members</span>
                    <div class="fs-2 fw-bold mt-1" style="color: var(--adm-navy);"><?php echo $kpis['total_members']; ?></div>
                </div>
                <div class="kpi-icon-box" style="background: var(--adm-sky); color: var(--adm-blue);"><i class="fa-solid fa-users"></i></div>
            </div>
            <span class="small mt-2 fw-semibold" style="color: var(--adm-blue);">Open directory &rarr;</span>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="members.php?status=active" class="kpi-card is-green">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <span class="small fw-bold text-uppercase text-muted">Active Cards</span>
                    <div class="fs-2 fw-bold mt-1" style="color: var(--adm-green-dark);"><?php echo $kpis['active_cards']; ?></div>
                </div>
                <div class="kpi-icon-box" style="background: var(--adm-mint); color: var(--adm-green-dark);"><i class="fa-solid fa-circle-check"></i></div>
            </div>
            <span class="small mt-2 fw-semibold" style="color: var(--adm-green-dark);">View active &rarr;</span>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="reports.php?expiry_days=30" class="kpi-card is-amber">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <span class="small fw-bold text-uppercase text-muted">Expiring (30d)</span>
                    <div class="fs-2 fw-bold mt-1" style="color: #9A5B04;"><?php echo $kpis['expiring_30']; ?></div>
                </div>
                <div class="kpi-icon-box" style="background: #FFF4E5; color: #9A5B04;"><i class="fa-solid fa-hourglass-half"></i></div>
            </div>
            <span class="small mt-2 fw-semibold" style="color: #9A5B04;">Review renewals &rarr;</span>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-3">
        <a href="contact-inquiries.php?status=new" class="kpi-card is-red">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <span class="small fw-bold text-uppercase text-muted">New Inquiries</span>
                    <div class="fs-2 fw-bold mt-1" style="color: #B42318;"><?php echo $kpis['pending_inquiries']; ?></div>
                </div>
                <div class="kpi-icon-box" style="background: #FEF2F2; color: #B42318;"><i class="fa-solid fa-envelope"></i></div>
            </div>
            <span class="small mt-2 fw-semibold" style="color: #B42318;">Open inbox &rarr;</span>
        </a>
    </div>

    <div class="col-6 col-md-3">
        <a href="members.php?status=expired" class="kpi-card is-amber">
            <span class="small fw-bold text-uppercase text-muted">Expired Cards</span>
            <div class="fs-3 fw-bold mt-1" style="color: #9A5B04;"><?php echo $kpis['expired_cards']; ?></div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="members.php?status=suspended" class="kpi-card">
            <span class="small fw-bold text-uppercase text-muted">Suspended</span>
            <div class="fs-3 fw-bold mt-1" style="color: var(--adm-blue);"><?php echo $kpis['suspended_cards']; ?></div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="members.php" class="kpi-card is-teal">
            <span class="small fw-bold text-uppercase text-muted">Family Members</span>
            <div class="fs-3 fw-bold mt-1" style="color: var(--adm-teal);"><?php echo $kpis['family_members']; ?></div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="contact-inquiries.php?category=Appointment+Request" class="kpi-card is-green">
            <span class="small fw-bold text-uppercase text-muted">Appointment Req.</span>
            <div class="fs-3 fw-bold mt-1" style="color: var(--adm-green-dark);"><?php echo $kpis['appointment_requests']; ?></div>
        </a>
    </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="table-card h-100">
            <h3 class="fs-6 fw-bold mb-3"><i class="fa-solid fa-chart-line me-2" style="color: var(--adm-blue);"></i>Monthly Registrations (<?php echo $cur_year; ?>)</h3>
            <div style="height: 270px; position: relative;"><canvas id="admGrowthChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="table-card h-100">
            <h3 class="fs-6 fw-bold mb-3"><i class="fa-solid fa-id-card me-2" style="color: var(--adm-green);"></i>Card Status Distribution</h3>
            <div style="height: 270px; position: relative;"><canvas id="admStatusChart"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="table-card h-100">
            <h3 class="fs-6 fw-bold mb-3"><i class="fa-solid fa-droplet text-danger me-2"></i>Blood Group Overview</h3>
            <div style="height: 230px; position: relative;"><canvas id="admBloodChart"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="table-card h-100">
            <h3 class="fs-6 fw-bold mb-3"><i class="fa-solid fa-envelope-open-text me-2" style="color: var(--adm-teal);"></i>Inquiries by Category</h3>
            <?php if (empty($inq_cat_data)): ?>
                <p class="text-muted small py-5 text-center mb-0">No inquiries recorded yet.</p>
            <?php else: ?>
                <div style="height: 230px; position: relative;"><canvas id="admInqChart"></canvas></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Tables -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="table-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fs-6 fw-bold mb-0">Recent Registrations</h3>
                <a href="members.php" class="small fw-semibold text-decoration-none" style="color: var(--adm-blue);">View all &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead><tr><th>Member</th><th>ID</th><th>Valid Till</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($recent_members)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">No members registered yet.</td></tr>
                    <?php else: foreach ($recent_members as $m):
                        $st = strtolower($m['status']); ?>
                        <tr>
                            <td><a href="view-member.php?id=<?php echo htmlspecialchars($m['member_id']); ?>" class="fw-semibold text-decoration-none" style="color: var(--adm-navy);"><?php echo htmlspecialchars($m['name']); ?></a></td>
                            <td><code><?php echo htmlspecialchars($m['member_id']); ?></code></td>
                            <td class="text-muted"><?php echo htmlspecialchars(format_date($m['validity_date'])); ?></td>
                            <td><span class="badge badge-<?php echo $st; ?> rounded-pill"><?php echo strtoupper($st); ?></span></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="table-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fs-6 fw-bold mb-0">Recent Activity</h3>
                <?php if ($admin_role === 'super_admin'): ?>
                    <a href="activity-logs.php" class="small fw-semibold text-decoration-none" style="color: var(--adm-blue);">All logs &rarr;</a>
                <?php endif; ?>
            </div>
            <?php if (empty($recent_logs)): ?>
                <p class="text-muted small py-4 text-center mb-0">No administrative activity logged yet.</p>
            <?php else: ?>
                <div class="d-grid gap-2">
                    <?php foreach ($recent_logs as $lg): ?>
                        <div class="p-2 rounded-3 small" style="background: var(--adm-bg); border: 1px solid var(--adm-border);">
                            <div class="d-flex justify-content-between gap-2">
                                <strong style="color: var(--adm-navy);"><?php echo htmlspecialchars(str_replace('_', ' ', ucfirst($lg['action']))); ?></strong>
                                <span class="text-muted" style="font-size: 0.72rem;"><?php echo htmlspecialchars(format_date($lg['created_at'], 'd M H:i')); ?></span>
                            </div>
                            <div class="text-muted text-truncate"><?php echo htmlspecialchars($lg['details'] ?? ''); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Chart) return;
    new Chart(document.getElementById('admGrowthChart'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Members Registered',
                data: <?php echo json_encode(array_values($growth_data)); ?>,
                borderColor: '#126C87',
                backgroundColor: 'rgba(18, 108, 135, 0.12)',
                fill: true, tension: 0.35, pointRadius: 4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('admStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active','Expired','Suspended','Deactivated'],
            datasets: [{ data: <?php echo json_encode(array_values($status_data)); ?>, backgroundColor: ['#20AD68','#D97706','#126C87','#DC2626'], borderWidth: 2, borderColor: '#fff' }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('admBloodChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_keys($blood_data)); ?>,
            datasets: [{ label: 'Members', data: <?php echo json_encode(array_values($blood_data)); ?>, backgroundColor: '#073B4C', borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    const inqEl = document.getElementById('admInqChart');
    if (inqEl) {
        new Chart(inqEl, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($inq_cat_data)); ?>,
                datasets: [{ label: 'Inquiries', data: <?php echo json_encode(array_values($inq_cat_data)); ?>, backgroundColor: '#008F83', borderRadius: 6 }]
            },
            options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }
});
</script>
