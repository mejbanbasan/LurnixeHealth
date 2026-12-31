<?php
/**
 * Lurnixe Health — Reusable File-Upload + Media Library Image Picker (Phase 4)
 * Replaces raw URL/path text boxes with:
 *   - Live thumbnail preview
 *   - Choose File upload (<input type="file">)
 *   - Media Library visual picker modal
 *   - Reset / Remove button
 */

if (!function_exists('lx_handle_media_upload_field')) {
    /**
     * Handles multipart upload for a setting key, storing cleanly in uploads/media/ & cms_media.
     * Returns new relative path on success, or null if no file uploaded. Throws RuntimeException on invalid file.
     */
    function lx_handle_media_upload_field(PDO $pdo, string $fieldName, string $usageType, int $adminId, string $titleHint = ''): ?string {
        if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $file = $_FILES[$fieldName];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload failed. Please try again with a smaller image.');
        }
        $maxBytes = 4 * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            throw new RuntimeException('Image must be 4 MB or smaller.');
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Only JPG, PNG, and WebP images are permitted.');
        }
        $mediaDir = __DIR__ . '/../../uploads/media/';
        if (!is_dir($mediaDir)) {
            mkdir($mediaDir, 0755, true);
        }
        $ext = $allowed[$mime];
        $fname = 'media_' . date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $dest = $mediaDir . $fname;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Could not save the uploaded image.');
        }
        $sz = @getimagesize($dest) ?: [null, null];
        $rel = 'uploads/media/' . $fname;
        $title = $titleHint !== '' ? $titleHint : pathinfo($file['name'], PATHINFO_FILENAME);
        try {
            $pdo->prepare("INSERT INTO cms_media (title, file_path, alt_text, usage_type, width, height, uploaded_by) VALUES (?,?,?,?,?,?,?)")
                ->execute([$title, $rel, $title, $usageType, $sz[0], $sz[1], $adminId]);
        } catch (Throwable $e) {
            // Non-fatal if table schema differs
        }
        if (function_exists('log_activity')) {
            log_activity($pdo, $adminId, 'upload_media', null, "Uploaded {$usageType}: {$rel}");
        }
        return $rel;
    }
}

if (!function_exists('lx_collect_library_images')) {
    function lx_collect_library_images(PDO $pdo): array {
        $items = [];
        try {
            $rows = $pdo->query("SELECT id, title, file_path, usage_type, width, height FROM cms_media ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                $abs = __DIR__ . '/../../' . $r['file_path'];
                if (file_exists($abs)) {
                    $items[] = [
                        'path' => $r['file_path'],
                        'title' => $r['title'] ?: basename($r['file_path']),
                        'group' => 'Uploaded',
                        'w' => (int)($r['width'] ?? 0),
                        'h' => (int)($r['height'] ?? 0),
                    ];
                }
            }
        } catch (Throwable $e) {}

        $redesignDir = __DIR__ . '/../../assets/images/redesign/';
        if (is_dir($redesignDir)) {
            foreach (glob($redesignDir . '*.{jpg,jpeg,png,webp}', GLOB_BRACE) as $fp) {
                $base = basename($fp);
                if (str_contains($base, '-sm.')) continue; // Hide small responsive duplicates from picker
                $sz = @getimagesize($fp) ?: [0, 0];
                $items[] = [
                    'path' => 'assets/images/redesign/' . $base,
                    'title' => ucwords(str_replace(['-', '_'], ' ', pathinfo($base, PATHINFO_FILENAME))),
                    'group' => 'Built-in',
                    'w' => (int)$sz[0],
                    'h' => (int)$sz[1],
                ];
            }
        }
        return $items;
    }
}

if (!function_exists('lx_render_media_picker')) {
    function lx_render_media_picker(string $key, string $label, string $currentPath, string $defaultPath): string {
        $displayPath = trim($currentPath) !== '' ? trim($currentPath) : $defaultPath;
        $baseUrl = defined('BASE_URL') ? BASE_URL : '/';
        $previewSrc = htmlspecialchars($baseUrl . ltrim($displayPath, '/'), ENT_QUOTES, 'UTF-8');
        $safeKey = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
        $safeCur = htmlspecialchars($displayPath, ENT_QUOTES, 'UTF-8');
        $safeDef = htmlspecialchars($defaultPath, ENT_QUOTES, 'UTF-8');
        $safeLbl = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
        $isCustom = ($displayPath !== $defaultPath);

        return <<<HTML
<div class="lx-mp-card" data-mp-key="{$safeKey}" data-mp-default="{$safeDef}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label small fw-bold mb-0">{$safeLbl}</label>
        <span class="badge bg-light text-secondary border" style="font-size:0.68rem;" data-mp-badge>{$safeLbl}</span>
    </div>
    <div class="lx-mp-body">
        <div class="lx-mp-thumb">
            <img src="{$previewSrc}" alt="{$safeLbl}" data-mp-preview>
        </div>
        <div class="lx-mp-controls">
            <input type="hidden" name="{$safeKey}" value="{$safeCur}" data-mp-input>
            <input type="hidden" name="reset_{$safeKey}" value="0" data-mp-reset-flag>
            <div class="d-flex flex-wrap gap-2 mb-2">
                <label class="btn btn-sm btn-primary mb-0">
                    <i class="fa-solid fa-upload me-1"></i> Choose File
                    <input type="file" name="{$safeKey}_file" accept="image/jpeg,image/png,image/webp" class="d-none" data-mp-file>
                </label>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-mp-open-modal="{$safeKey}">
                    <i class="fa-solid fa-images me-1"></i> Media Library
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" data-mp-reset>
                    <i class="fa-solid fa-rotate-left me-1"></i> Remove / Default
                </button>
            </div>
            <div class="small text-muted" data-mp-status>
                JPG, PNG or WebP (max 4 MB). Current: <strong>{$safeCur}</strong>
            </div>
        </div>
    </div>
</div>
HTML;
    }
}

if (!function_exists('lx_render_media_picker_assets')) {
    function lx_render_media_picker_assets(array $libraryItems): string {
        $baseUrl = defined('BASE_URL') ? BASE_URL : '/';
        $gridHtml = '';
        foreach ($libraryItems as $it) {
            $p = htmlspecialchars($it['path'], ENT_QUOTES, 'UTF-8');
            $url = htmlspecialchars($baseUrl . ltrim($it['path'], '/'), ENT_QUOTES, 'UTF-8');
            $t = htmlspecialchars($it['title'], ENT_QUOTES, 'UTF-8');
            $g = htmlspecialchars($it['group'], ENT_QUOTES, 'UTF-8');
            $dims = ($it['w'] > 0 && $it['h'] > 0) ? "{$it['w']}&times;{$it['h']}" : '';
            $gridHtml .= <<<HTML
<div class="col-6 col-sm-4 col-md-3">
    <button type="button" class="lx-mp-tile" data-mp-pick-path="{$p}" data-mp-pick-url="{$url}">
        <span class="lx-mp-tile-img"><img src="{$url}" alt="{$t}" loading="lazy"></span>
        <span class="lx-mp-tile-meta">
            <strong class="d-block text-truncate">{$t}</strong>
            <small class="text-muted">{$g} {$dims}</small>
        </span>
    </button>
</div>
HTML;
        }
        return <<<HTML
<style>
.lx-mp-card { border: 1px solid #DCE6EB; border-radius: 12px; padding: 12px 14px; background: #FAFDFE; }
.lx-mp-body { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; }
.lx-mp-thumb { width: 132px; height: 84px; border-radius: 9px; overflow: hidden; border: 1px solid #DCE6EB; background: #EFF5F8; flex-shrink: 0; }
.lx-mp-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.lx-mp-controls { flex: 1 1 220px; min-width: 0; }
.lx-mp-tile { width: 100%; text-align: left; padding: 0; border: 1.5px solid #DCE6EB; border-radius: 10px; overflow: hidden; background: #fff; cursor: pointer; transition: border-color .15s ease, transform .15s ease; }
.lx-mp-tile:hover { border-color: #126C87; transform: translateY(-2px); }
.lx-mp-tile-img { display: block; width: 100%; height: 106px; background: #EFF5F8; overflow: hidden; }
.lx-mp-tile-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.lx-mp-tile-meta { display: block; padding: 7px 9px; font-size: 0.78rem; color: #073B4C; }
</style>

<div class="modal fade" id="lxMediaPickerModal" tabindex="-1" aria-labelledby="lxMediaPickerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="lxMediaPickerModalLabel"><i class="fa-solid fa-images me-2 text-primary"></i>Choose Image from Media Library</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">{$gridHtml}</div>
            </div>
            <div class="modal-footer justify-content-between">
                <a href="cms-media.php" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Manage Media Library</a>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(function(){
    var activeKey = null;
    var baseUrl = '{$baseUrl}';
    var modalEl = document.getElementById('lxMediaPickerModal');

    document.addEventListener('click', function(e){
        var openBtn = e.target.closest('[data-mp-open-modal]');
        if (openBtn && modalEl) {
            activeKey = openBtn.getAttribute('data-mp-open-modal');
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
            return;
        }
        var tile = e.target.closest('[data-mp-pick-path]');
        if (tile && activeKey) {
            var card = document.querySelector('[data-mp-key="' + activeKey + '"]');
            if (card) {
                var p = tile.getAttribute('data-mp-pick-path');
                var u = tile.getAttribute('data-mp-pick-url');
                card.querySelector('[data-mp-input]').value = p;
                card.querySelector('[data-mp-reset-flag]').value = '0';
                card.querySelector('[data-mp-preview]').src = u;
                card.querySelector('[data-mp-file]').value = '';
                card.querySelector('[data-mp-status]').innerHTML = 'Selected from Media Library: <strong>' + p.split('/').pop() + '</strong> — click Save to apply.';
            }
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            return;
        }
        var resetBtn = e.target.closest('[data-mp-reset]');
        if (resetBtn) {
            var card = resetBtn.closest('[data-mp-key]');
            if (card) {
                var def = card.getAttribute('data-mp-default');
                card.querySelector('[data-mp-input]').value = def;
                card.querySelector('[data-mp-reset-flag]').value = '1';
                card.querySelector('[data-mp-file]').value = '';
                card.querySelector('[data-mp-preview]').src = baseUrl + def.replace(/^\/+/, '');
                card.querySelector('[data-mp-status]').innerHTML = 'Reset to default image — click Save to apply.';
            }
        }
    });

    document.addEventListener('change', function(e){
        var input = e.target.closest('[data-mp-file]');
        if (!input || !input.files || !input.files[0]) return;
        var file = input.files[0];
        var card = input.closest('[data-mp-key]');
        if (!card) return;
        if (file.size > 4 * 1024 * 1024) {
            card.querySelector('[data-mp-status]').innerHTML = '<span class="text-danger fw-semibold">File must be 4 MB or smaller.</span>';
            input.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function(ev){
            card.querySelector('[data-mp-preview]').src = ev.target.result;
            card.querySelector('[data-mp-reset-flag]').value = '0';
            card.querySelector('[data-mp-status]').innerHTML = 'Ready to upload: <strong>' + file.name + '</strong> — click Save to apply.';
        };
        reader.readAsDataURL(file);
    });
})();
</script>
HTML;
    }
}
