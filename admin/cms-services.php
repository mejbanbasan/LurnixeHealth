<?php
/**
 * Lurnixe Health - Dynamic Services Management (CMS)
 */
$page_title = "Services Management";
require_once __DIR__ . '/includes/header.php';

$csrf = get_csrf_token();
$success_msg = '';
$error_msg = '';

// Ensure table exists gracefully (no-op if migration already ran)
try {
    $pdo->query("SELECT 1 FROM cms_services LIMIT 1");
} catch (Throwable $e) {
    $error_msg = 'Services table is not initialized yet. Run migrations/001_phase2_cms_and_cards.sql on MySQL.';
}

$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save') {
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $short_desc = trim($_POST['short_desc'] ?? '');
            $how_it_helps = trim($_POST['how_it_helps'] ?? '');
            $category = trim($_POST['category'] ?? 'Health Card');
            $icon = trim($_POST['icon'] ?? 'fa-id-card');
            $cta_label = trim($_POST['cta_label'] ?? 'Learn More');
            $cta_url = trim($_POST['cta_url'] ?? 'health-card.php');
            $sort_order = intval($_POST['sort_order'] ?? 0);
            $show_on_home = isset($_POST['show_on_home']) ? 1 : 0;
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if ($title === '' || $short_desc === '') {
                $error_msg = 'Service title and short description are required.';
            } else {
                if ($id > 0) {
                    $st = $pdo->prepare("UPDATE cms_services SET title=?, short_desc=?, how_it_helps=?, category=?, icon=?, cta_label=?, cta_url=?, sort_order=?, show_on_home=?, is_active=? WHERE id=?");
                    $st->execute([$title, $short_desc, $how_it_helps, $category, $icon, $cta_label, $cta_url, $sort_order, $show_on_home, $is_active, $id]);
                    log_activity($pdo, $admin_id, 'update_service', null, "Updated service: $title");
                    $success_msg = 'Service updated successfully.';
                } else {
                    $st = $pdo->prepare("INSERT INTO cms_services (title, short_desc, how_it_helps, category, icon, cta_label, cta_url, sort_order, show_on_home, is_active) VALUES (?,?,?,?,?,?,?,?,?,?)");
                    $st->execute([$title, $short_desc, $how_it_helps, $category, $icon, $cta_label, $cta_url, $sort_order, $show_on_home, $is_active]);
                    log_activity($pdo, $admin_id, 'add_service', null, "Added service: $title");
                    $success_msg = 'Service added successfully.';
                }
            }
        } elseif ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id > 0) {
                $pdo->prepare("DELETE FROM cms_services WHERE id=?")->execute([$id]);
                log_activity($pdo, $admin_id, 'delete_service', null, "Deleted service ID: $id");
                $success_msg = 'Service removed.';
            }
        } elseif ($action === 'toggle') {
            $id = intval($_POST['id'] ?? 0);
            $pdo->prepare("UPDATE cms_services SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id=?")->execute([$id]);
            $success_msg = 'Service status updated.';
        }
    } catch (Throwable $e) {
        error_log('cms-services error: ' . $e->getMessage());
        $error_msg = 'Could not update services. Please try again.';
    }
}

if (isset($_GET['edit'])) {
    try {
        $es = $pdo->prepare("SELECT * FROM cms_services WHERE id = ?");
        $es->execute([intval($_GET['edit'])]);
        $editing = $es->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (Throwable $e) {}
}

$services = [];
try {
    $services = $pdo->query("SELECT * FROM cms_services ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {}
?>

<div class="adm-page-head">
    <div>
        <h1>Services Management</h1>
        <p>Add, edit, reorder, and control which services appear on the Homepage and Services page.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>services.php" target="_blank" class="adm-shortcut"><i class="fa-solid fa-eye"></i> Preview Services Page</a>
</div>

<?php if ($success_msg !== ''): ?><div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($error_msg !== ''): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="table-card">
            <h2 class="fs-6 fw-bold mb-3"><?php echo $editing ? 'Edit Service' : 'Add New Service'; ?></h2>
            <form method="POST" action="cms-services.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?php echo (int)($editing['id'] ?? 0); ?>">

                <div class="mb-3">
                    <label class="form-label small fw-bold">Title *</label>
                    <input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($editing['title'] ?? ''); ?>" placeholder="e.g. Family Health Card">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-bold">Category</label>
                        <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($editing['category'] ?? 'Health Card'); ?>" placeholder="Health Card">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-bold">FontAwesome Icon</label>
                        <input type="text" name="icon" class="form-control" value="<?php echo htmlspecialchars($editing['icon'] ?? 'fa-id-card'); ?>" placeholder="fa-id-card">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Short Description *</label>
                    <textarea name="short_desc" class="form-control" rows="2" required><?php echo htmlspecialchars($editing['short_desc'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">How It Helps (optional)</label>
                    <input type="text" name="how_it_helps" class="form-control" value="<?php echo htmlspecialchars($editing['how_it_helps'] ?? ''); ?>">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-bold">Button Label</label>
                        <input type="text" name="cta_label" class="form-control" value="<?php echo htmlspecialchars($editing['cta_label'] ?? 'Learn More'); ?>">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-bold">Destination URL</label>
                        <input type="text" name="cta_url" class="form-control" value="<?php echo htmlspecialchars($editing['cta_url'] ?? 'health-card.php'); ?>">
                    </div>
                </div>
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-4">
                        <label class="form-label small fw-bold">Order</label>
                        <input type="number" name="sort_order" class="form-control" value="<?php echo (int)($editing['sort_order'] ?? 0); ?>">
                    </div>
                    <div class="col-4 pt-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="svcHome" name="show_on_home" <?php echo !isset($editing) || !empty($editing['show_on_home']) ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="svcHome">On Home</label>
                        </div>
                    </div>
                    <div class="col-4 pt-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="svcAct" name="is_active" <?php echo !isset($editing) || !empty($editing['is_active']) ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="svcAct">Active</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-grow-1 fw-semibold"><?php echo $editing ? 'Update Service' : 'Add Service'; ?></button>
                    <?php if ($editing): ?><a href="cms-services.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <h2 class="fs-6 fw-bold mb-3">Configured Services (<?php echo count($services); ?>)</h2>
            <?php if (empty($services)): ?>
                <p class="text-muted small py-4 text-center mb-0">No custom services saved yet. Public pages show default verified services until you add items here.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead><tr><th>#</th><th>Service</th><th>Category</th><th>Flags</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($services as $s): ?>
                            <tr>
                                <td><?php echo (int)$s['sort_order']; ?></td>
                                <td>
                                    <div class="fw-bold" style="color: var(--adm-navy);"><i class="fa-solid <?php echo htmlspecialchars($s['icon']); ?> me-2 text-primary"></i><?php echo htmlspecialchars($s['title']); ?></div>
                                    <div class="text-muted text-truncate" style="max-width: 240px;"><?php echo htmlspecialchars($s['short_desc']); ?></div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($s['category']); ?></span></td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $s['is_active'] ? 'badge-active' : 'badge-expired'; ?>"><?php echo $s['is_active'] ? 'Active' : 'Hidden'; ?></span>
                                    <?php if ($s['show_on_home']): ?><span class="badge rounded-pill badge-suspended">Home</span><?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="cms-services.php?edit=<?php echo (int)$s['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Toggle visibility?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Toggle Active"><i class="fa-solid fa-power-off"></i></button>
                                    </form>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this service?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
