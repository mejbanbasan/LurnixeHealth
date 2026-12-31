<?php
/**
 * Lurnixe Health - Dynamic FAQ Management (CMS)
 */
$page_title = "FAQ Management";
require_once __DIR__ . '/includes/header.php';

$csrf = get_csrf_token();
$success_msg = '';
$error_msg = '';
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save') {
            $id = intval($_POST['id'] ?? 0);
            $page_key = $_POST['page_key'] ?? 'home';
            if (!in_array($page_key, ['home', 'health-card', 'contact', 'all'], true)) $page_key = 'home';
            $category = trim($_POST['category'] ?? 'General');
            $question = trim($_POST['question'] ?? '');
            $answer = trim($_POST['answer'] ?? '');
            $sort_order = intval($_POST['sort_order'] ?? 0);
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            if ($question === '' || $answer === '') {
                $error_msg = 'Question and answer are required.';
            } elseif ($id > 0) {
                $pdo->prepare("UPDATE cms_faqs SET page_key=?, category=?, question=?, answer=?, sort_order=?, is_active=? WHERE id=?")
                    ->execute([$page_key, $category, $question, $answer, $sort_order, $is_active, $id]);
                log_activity($pdo, $admin_id, 'update_faq', null, "Updated FAQ #$id");
                $success_msg = 'FAQ updated successfully.';
            } else {
                $pdo->prepare("INSERT INTO cms_faqs (page_key, category, question, answer, sort_order, is_active) VALUES (?,?,?,?,?,?)")
                    ->execute([$page_key, $category, $question, $answer, $sort_order, $is_active]);
                log_activity($pdo, $admin_id, 'add_faq', null, "Added FAQ: $question");
                $success_msg = 'FAQ added successfully.';
            }
        } elseif ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            $pdo->prepare("DELETE FROM cms_faqs WHERE id=?")->execute([$id]);
            log_activity($pdo, $admin_id, 'delete_faq', null, "Deleted FAQ #$id");
            $success_msg = 'FAQ removed.';
        } elseif ($action === 'toggle') {
            $id = intval($_POST['id'] ?? 0);
            $pdo->prepare("UPDATE cms_faqs SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id=?")->execute([$id]);
            $success_msg = 'FAQ status toggled.';
        }
    } catch (Throwable $e) {
        error_log('cms-faqs error: ' . $e->getMessage());
        $error_msg = 'Could not update FAQs. Please try again.';
    }
}

if (isset($_GET['edit'])) {
    try {
        $st = $pdo->prepare("SELECT * FROM cms_faqs WHERE id = ?");
        $st->execute([intval($_GET['edit'])]);
        $editing = $st->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (Throwable $e) {}
}

$faqs = [];
try {
    $faqs = $pdo->query("SELECT * FROM cms_faqs ORDER BY page_key ASC, sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {}
?>

<div class="adm-page-head">
    <div>
        <h1>FAQ Management</h1>
        <p>Manage frequently asked questions displayed on Home, Health Card, and Contact pages.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>index.php#faq" target="_blank" class="adm-shortcut"><i class="fa-solid fa-eye"></i> Preview FAQs</a>
</div>

<?php if ($success_msg !== ''): ?><div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($error_msg !== ''): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="table-card">
            <h2 class="fs-6 fw-bold mb-3"><?php echo $editing ? 'Edit FAQ' : 'Add FAQ Item'; ?></h2>
            <form method="POST" action="cms-faqs.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?php echo (int)($editing['id'] ?? 0); ?>">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Assign to Page</label>
                        <select name="page_key" class="form-select">
                            <?php foreach (['home' => 'Homepage', 'health-card' => 'Health Card', 'contact' => 'Contact Us', 'all' => 'All Pages'] as $pk => $pl): ?>
                                <option value="<?php echo $pk; ?>" <?php echo ($editing['page_key'] ?? 'home') === $pk ? 'selected' : ''; ?>><?php echo $pl; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Category</label>
                        <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($editing['category'] ?? 'General'); ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Question *</label>
                    <input type="text" name="question" class="form-control" required value="<?php echo htmlspecialchars($editing['question'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Answer *</label>
                    <textarea name="answer" class="form-control" rows="4" required><?php echo htmlspecialchars($editing['answer'] ?? ''); ?></textarea>
                </div>
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="<?php echo (int)($editing['sort_order'] ?? 0); ?>">
                    </div>
                    <div class="col-6 pt-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="faqAct" name="is_active" <?php echo !isset($editing) || !empty($editing['is_active']) ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="faqAct">Active</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success flex-grow-1 fw-semibold"><?php echo $editing ? 'Update FAQ' : 'Add FAQ'; ?></button>
                    <?php if ($editing): ?><a href="cms-faqs.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <h2 class="fs-6 fw-bold mb-3">Saved FAQs (<?php echo count($faqs); ?>)</h2>
            <?php if (empty($faqs)): ?>
                <p class="text-muted small py-4 text-center mb-0">No custom FAQs added yet. Public pages show default FAQs until saved here.</p>
            <?php else: ?>
                <div class="d-grid gap-2">
                    <?php foreach ($faqs as $f): ?>
                        <div class="p-3 rounded-3 border bg-white d-flex justify-content-between gap-3 align-items-start">
                            <div class="min-w-0">
                                <div class="d-flex gap-2 align-items-center mb-1 flex-wrap">
                                    <span class="badge bg-light text-dark border small"><?php echo htmlspecialchars($f['page_key']); ?></span>
                                    <span class="badge rounded-pill <?php echo $f['is_active'] ? 'badge-active' : 'badge-expired'; ?>"><?php echo $f['is_active'] ? 'Active' : 'Hidden'; ?></span>
                                    <span class="small text-muted">#<?php echo (int)$f['sort_order']; ?> &bull; <?php echo htmlspecialchars($f['category']); ?></span>
                                </div>
                                <div class="fw-bold small" style="color: var(--adm-navy);"><?php echo htmlspecialchars($f['question']); ?></div>
                                <div class="small text-muted mt-1"><?php echo htmlspecialchars(mb_strimwidth($f['answer'], 0, 140, '...')); ?></div>
                            </div>
                            <div class="text-nowrap">
                                <a href="cms-faqs.php?edit=<?php echo (int)$f['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this FAQ?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo (int)$f['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
