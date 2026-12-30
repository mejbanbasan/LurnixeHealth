<?php
/**
 * Lurnixe Health — Public Marketing Media Library (Phase 4)
 * Real Choose-File Upload, Change/Replace, Edit Details, and Delete.
 * Zero ugly raw path boxes. Private member photos (uploads/members/) stay strictly separate.
 */
$page_title = "Media Library";
require_once __DIR__ . '/includes/header.php';

$csrf = get_csrf_token();
$success_msg = '';
$error_msg = '';
$mediaDir = __DIR__ . '/../uploads/media/';
if (!is_dir($mediaDir)) mkdir($mediaDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf_token($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $maxBytes = 4 * 1024 * 1024;

    if ($action === 'upload' && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if ($file['size'] > $maxBytes) {
            $error_msg = 'Image must be 4 MB or smaller.';
        } elseif (!isset($allowed[$mime])) {
            $error_msg = 'Only JPG, PNG, and WebP images are permitted.';
        } else {
            $fname = 'media_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $allowed[$mime];
            $dest = $mediaDir . $fname;
            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $sz = @getimagesize($dest) ?: [null, null];
                $rel = 'uploads/media/' . $fname;
                $title = trim($_POST['title'] ?? '') ?: pathinfo($file['name'], PATHINFO_FILENAME);
                $alt = trim($_POST['alt_text'] ?? $title);
                $usage = trim($_POST['usage_type'] ?? 'general');
                try {
                    $pdo->prepare("INSERT INTO cms_media (title, file_path, alt_text, usage_type, width, height, uploaded_by) VALUES (?,?,?,?,?,?,?)")
                        ->execute([$title, $rel, $alt, $usage, $sz[0], $sz[1], $admin_id]);
                    log_activity($pdo, $admin_id, 'upload_media', null, "Uploaded media: $rel");
                    $success_msg = 'Image uploaded and added to the Media Library.';
                } catch (Throwable $e) {
                    $error_msg = 'File saved, but could not add record to database.';
                }
            } else {
                $error_msg = 'Failed to save uploaded image.';
            }
        }
    } elseif ($action === 'replace') {
        $id = intval($_POST['id'] ?? 0);
        try {
            $st = $pdo->prepare("SELECT * FROM cms_media WHERE id = ?");
            $st->execute([$id]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row && isset($_FILES['replacement_image']) && $_FILES['replacement_image']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['replacement_image'];
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if ($file['size'] > $maxBytes) {
                    $error_msg = 'Replacement image must be 4 MB or smaller.';
                } elseif (!isset($allowed[$mime])) {
                    $error_msg = 'Only JPG, PNG, and WebP images are permitted.';
                } else {
                    $fname = 'media_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $allowed[$mime];
                    $dest = $mediaDir . $fname;
                    if (move_uploaded_file($file['tmp_name'], $dest)) {
                        $sz = @getimagesize($dest) ?: [null, null];
                        $newRel = 'uploads/media/' . $fname;
                        $oldAbs = __DIR__ . '/../' . $row['file_path'];
                        $pdo->prepare("UPDATE cms_media SET file_path = ?, width = ?, height = ? WHERE id = ?")
                            ->execute([$newRel, $sz[0], $sz[1], $id]);
                        // Also update any site_settings referencing the old path so live pages reflect the replacement immediately!
                        $pdo->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_value = ?")
                            ->execute([$newRel, $row['file_path']]);
                        if (strpos($row['file_path'], 'uploads/media/') === 0 && file_exists($oldAbs)) {
                            @unlink($oldAbs);
                        }
                        log_activity($pdo, $admin_id, 'replace_media', null, "Replaced media #{$id}: {$newRel}");
                        $success_msg = 'Image replaced successfully across the library and any page using it.';
                    }
                }
            }
        } catch (Throwable $e) {
            $error_msg = 'Could not replace image.';
        }
    } elseif ($action === 'update_meta') {
        $id = intval($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $alt = trim($_POST['alt_text'] ?? '');
        $usage = trim($_POST['usage_type'] ?? 'general');
        if ($id > 0 && $title !== '') {
            $pdo->prepare("UPDATE cms_media SET title = ?, alt_text = ?, usage_type = ? WHERE id = ?")
                ->execute([$title, $alt, $usage, $id]);
            $success_msg = 'Image details updated.';
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        try {
            $st = $pdo->prepare("SELECT file_path FROM cms_media WHERE id = ?");
            $st->execute([$id]);
            $row = $st->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $pdo->prepare("DELETE FROM cms_media WHERE id = ?")->execute([$id]);
                $abs = __DIR__ . '/../' . $row['file_path'];
                if (strpos($row['file_path'], 'uploads/media/') === 0 && file_exists($abs)) {
                    @unlink($abs);
                }
                log_activity($pdo, $admin_id, 'delete_media', null, "Deleted media: {$row['file_path']}");
                $success_msg = 'Media item deleted.';
            }
        } catch (Throwable $e) {
            $error_msg = 'Could not delete media item.';
        }
    }
}

$items = [];
try {
    $items = $pdo->query("SELECT * FROM cms_media ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {}

$builtin = [];
$redesignDir = __DIR__ . '/../assets/images/redesign/';
if (is_dir($redesignDir)) {
    foreach (glob($redesignDir . '*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $fp) {
        $base = basename($fp);
        if (str_contains($base, '-sm.')) continue;
        $sz = @getimagesize($fp) ?: [0, 0];
        $builtin[] = [
            'name' => ucwords(str_replace(['-', '_'], ' ', pathinfo($base, PATHINFO_FILENAME))),
            'path' => 'assets/images/redesign/' . $base,
            'w' => $sz[0],
            'h' => $sz[1],
        ];
    }
}
?>

<div class="adm-page-head">
    <div>
        <h1>Media Library</h1>
        <p>Upload, replace, edit, and delete website images with Choose File controls (private member photos stay strictly separate).</p>
    </div>
    <a href="preferences.php?tab=homepage" class="adm-shortcut"><i class="fa-solid fa-pen-to-square"></i> Assign in Page Settings</a>
</div>

<?php if ($success_msg !== ''): ?><div class="alert alert-success alert-dismissible fade show"><i class="fa-solid fa-circle-check me-2"></i><?php echo htmlspecialchars($success_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($error_msg !== ''): ?><div class="alert alert-danger alert-dismissible fade show"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="table-card mb-4">
    <h2 class="fs-6 fw-bold mb-3"><i class="fa-solid fa-cloud-arrow-up me-2 text-success"></i>Upload New Image</h2>
    <form method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
        <input type="hidden" name="action" value="upload">
        <div class="col-md-4">
            <label class="form-label small fw-bold">Choose Image File (JPG / PNG / WebP, max 4 MB)</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Clinic Banner">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Usage</label>
            <select name="usage_type" class="form-select">
                <option value="general">General</option>
                <option value="hero_desktop">Hero Desktop</option>
                <option value="hero_mobile">Hero Mobile</option>
                <option value="about">About Page</option>
                <option value="sample_card">Sample Card Portrait</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100 fw-semibold"><i class="fa-solid fa-upload me-1"></i> Upload</button>
        </div>
    </form>
</div>

<div class="table-card mb-4">
    <h2 class="fs-6 fw-bold mb-3">Uploaded Assets (<?php echo count($items); ?>)</h2>
    <?php if (empty($items)): ?>
        <div class="text-center py-4 text-muted small">
            <i class="fa-regular fa-images fa-2x mb-2 opacity-50"></i>
            <div>No custom uploads yet. Use <strong>Upload New Image</strong> above to add photos directly from your device.</div>
        </div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($items as $it): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column bg-white">
                    <img src="<?php echo BASE_URL . htmlspecialchars($it['file_path']); ?>" alt="<?php echo htmlspecialchars($it['alt_text'] ?? ''); ?>" style="width:100%;height:145px;object-fit:cover;">
                    <div class="p-2 small d-flex flex-column flex-grow-1">
                        <div class="fw-bold text-truncate"><?php echo htmlspecialchars($it['title']); ?></div>
                        <div class="text-muted mb-2" style="font-size:0.74rem;"><?php echo (int)$it['width']; ?>&times;<?php echo (int)$it['height']; ?> &bull; <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $it['usage_type']))); ?></div>
                        <div class="d-flex flex-wrap gap-1 mt-auto">
                            <form method="POST" enctype="multipart/form-data" class="flex-grow-1">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                                <input type="hidden" name="action" value="replace">
                                <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                                <label class="btn btn-sm btn-outline-primary w-100 mb-0">
                                    <i class="fa-solid fa-arrows-rotate me-1"></i> Change
                                    <input type="file" name="replacement_image" accept="image/jpeg,image/png,image/webp" class="d-none" onchange="this.form.submit();">
                                </label>
                            </form>
                            <form method="POST" onsubmit="return confirm('Delete this uploaded image?');">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<div class="table-card">
    <h2 class="fs-6 fw-bold mb-3">Built-in Website Images (Selectable in Page Settings)</h2>
    <div class="row g-3">
        <?php foreach ($builtin as $b): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="border rounded-3 overflow-hidden h-100 bg-white">
                    <img src="<?php echo BASE_URL . htmlspecialchars($b['path']); ?>" alt="<?php echo htmlspecialchars($b['name']); ?>" style="width:100%;height:135px;object-fit:cover;object-position:center 20%;">
                    <div class="p-2 small">
                        <div class="fw-bold text-truncate"><?php echo htmlspecialchars($b['name']); ?></div>
                        <div class="text-muted" style="font-size:0.74rem;"><?php echo (int)$b['w']; ?>&times;<?php echo (int)$b['h']; ?> &bull; Built-in</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
