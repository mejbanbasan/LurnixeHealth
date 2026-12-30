<?php
/**
 * Lurnixe Health - Public Marketing Media Library (CMS)
 * Keeps public marketing assets separate from private member photos (uploads/members/).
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
    if ($action === 'upload' && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['image'];
        $maxBytes = 4 * 1024 * 1024;
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if ($file['size'] > $maxBytes) {
            $error_msg = 'Image must be 4 MB or smaller.';
        } elseif (!isset($allowed[$mime])) {
            $error_msg = 'Only JPG, PNG, and WebP images are permitted.';
        } else {
            $ext = $allowed[$mime];
            $fname = 'media_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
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
                    $success_msg = 'Image uploaded successfully.';
                } catch (Throwable $e) {
                    $error_msg = 'Uploaded file saved, but database record failed.';
                }
            } else {
                $error_msg = 'Failed to save uploaded image.';
            }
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

// Also list built-in redesign images so admins can copy paths easily
$builtin = [];
$redesignDir = __DIR__ . '/../assets/images/redesign/';
if (is_dir($redesignDir)) {
    foreach (glob($redesignDir . '*.jpg') as $fp) {
        $base = basename($fp);
        $sz = @getimagesize($fp) ?: [0, 0];
        $builtin[] = ['name' => $base, 'path' => 'assets/images/redesign/' . $base, 'w' => $sz[0], 'h' => $sz[1]];
    }
}
?>

<div class="adm-page-head">
    <div>
        <h1>Media Library</h1>
        <p>Manage public marketing images (kept strictly separate from private member photographs).</p>
    </div>
</div>

<?php if ($success_msg !== ''): ?><div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($success_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if ($error_msg !== ''): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($error_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="table-card mb-4">
    <h2 class="fs-6 fw-bold mb-3">Upload New Image</h2>
    <form method="POST" enctype="multipart/form-data" class="row g-3 align-items-end">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
        <input type="hidden" name="action" value="upload">
        <div class="col-md-3">
            <label class="form-label small fw-bold">Image File (JPG/PNG/WebP, max 4MB)</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Clinic Banner">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Alt Text</label>
            <input type="text" name="alt_text" class="form-control" placeholder="Describe image for accessibility">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-bold">Usage</label>
            <select name="usage_type" class="form-select">
                <option value="general">General</option>
                <option value="hero_desktop">Hero Desktop</option>
                <option value="hero_mobile">Hero Mobile</option>
                <option value="about">About Page</option>
            </select>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-success w-100"><i class="fa-solid fa-upload"></i></button>
        </div>
    </form>
</div>

<?php if (!empty($items)): ?>
<div class="table-card mb-4">
    <h2 class="fs-6 fw-bold mb-3">Uploaded Assets (<?php echo count($items); ?>)</h2>
    <div class="row g-3">
        <?php foreach ($items as $it): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column bg-white">
                    <img src="<?php echo BASE_URL . htmlspecialchars($it['file_path']); ?>" alt="<?php echo htmlspecialchars($it['alt_text'] ?? ''); ?>" style="width:100%;height:140px;object-fit:cover;">
                    <div class="p-2 small d-flex flex-column flex-grow-1">
                        <div class="fw-bold text-truncate"><?php echo htmlspecialchars($it['title']); ?></div>
                        <div class="text-muted" style="font-size:0.75rem;"><?php echo (int)$it['width']; ?>&times;<?php echo (int)$it['height']; ?> &bull; <?php echo htmlspecialchars($it['usage_type']); ?></div>
                        <input type="text" class="form-control form-control-sm mt-2" readonly value="<?php echo htmlspecialchars($it['file_path']); ?>" onclick="this.select();">
                        <div class="d-flex gap-1 mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary flex-grow-1" onclick="navigator.clipboard&&navigator.clipboard.writeText('<?php echo htmlspecialchars($it['file_path']); ?>')">Copy Path</button>
                            <form method="POST" onsubmit="return confirm('Delete this uploaded image?');">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="table-card">
    <h2 class="fs-6 fw-bold mb-3">Built-in Platform Assets (Read-only)</h2>
    <div class="row g-3">
        <?php foreach ($builtin as $b): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="border rounded-3 overflow-hidden h-100 bg-white">
                    <img src="<?php echo BASE_URL . htmlspecialchars($b['path']); ?>" alt="<?php echo htmlspecialchars($b['name']); ?>" style="width:100%;height:130px;object-fit:cover;">
                    <div class="p-2 small">
                        <div class="fw-bold text-truncate"><?php echo htmlspecialchars($b['name']); ?></div>
                        <div class="text-muted" style="font-size:0.74rem;"><?php echo (int)$b['w']; ?>&times;<?php echo (int)$b['h']; ?></div>
                        <input type="text" class="form-control form-control-sm mt-1" readonly value="<?php echo htmlspecialchars($b['path']); ?>" onclick="this.select();">
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
