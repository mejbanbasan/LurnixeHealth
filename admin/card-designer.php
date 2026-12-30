<?php
/**
 * Lurnixe Health - Card Concepts Comparison & Dynamic Card Designer
 * Allows administrators to compare Concepts A, B, and C side by side (Front + Back)
 * and safely customize the shared card settings used across the ENTIRE platform.
 */
$page_title = "Card Designer";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../includes/card_renderer.php';

$csrf = get_csrf_token();
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'Security token mismatch. Please reload and try again.';
    } else {
        $tpl = $_POST['card_template'] ?? 'concept_a';
        if (!in_array($tpl, ['concept_a', 'concept_b', 'concept_c'], true)) $tpl = 'concept_a';

        $sanitize_hex = function ($val, $fallback) {
            return preg_match('/^#[0-9a-fA-F]{6}$/', (string)$val) ? strtoupper($val) : $fallback;
        };

        try {
            $pairs = [
                'card_template' => $tpl,
                'card_heading' => trim($_POST['card_heading'] ?? 'Family Health Card'),
                'card_sub_label' => trim($_POST['card_sub_label'] ?? 'Digital & Physical Member ID'),
                'card_primary_color' => $sanitize_hex($_POST['card_primary_color'] ?? '#073B4C', '#073B4C'),
                'card_secondary_color' => $sanitize_hex($_POST['card_secondary_color'] ?? '#126C87', '#126C87'),
                'card_accent_color' => $sanitize_hex($_POST['card_accent_color'] ?? '#20AD68', '#20AD68'),
                'card_support_phone' => trim($_POST['card_support_phone'] ?? ''),
                'card_support_email' => trim($_POST['card_support_email'] ?? ''),
                'card_website' => trim($_POST['card_website'] ?? 'www.lurnixehealth.com'),
                'card_back_instructions' => trim($_POST['card_back_instructions'] ?? ''),
                'card_terms' => trim($_POST['card_terms'] ?? ''),
                'card_default_validity_years' => (string)max(1, min(5, intval($_POST['card_default_validity_years'] ?? 1))),
                'card_show_blood_group' => isset($_POST['card_show_blood_group']) ? '1' : '0',
                'card_show_photo' => isset($_POST['card_show_photo']) ? '1' : '0',
                'card_show_qr_front' => isset($_POST['card_show_qr_front']) ? '1' : '0',
                'card_show_family_note' => isset($_POST['card_show_family_note']) ? '1' : '0',
            ];

            foreach ($pairs as $k => $v) {
                lx_save_setting($pdo, $k, $v);
            }
            try {
                $pdo->exec("UPDATE cms_card_templates SET is_selected = 0");
                $upd = $pdo->prepare("UPDATE cms_card_templates SET is_selected = 1 WHERE slug = ?");
                $upd->execute([$tpl]);
            } catch (Throwable $e) {}

            log_activity($pdo, $admin_id, 'update_card_design', null, "Selected card template $tpl and updated card settings");
            $success_msg = 'Card design settings saved! The selected design is now active on the Homepage, Health Card page, Card Management, and Generate Card.';
        } catch (Throwable $e) {
            error_log('card-designer save error: ' . $e->getMessage());
            $error_msg = 'Could not save card settings. Please try again.';
        }
    }
}

$settings = lx_get_settings($pdo);
$card_cfg = lx_get_card_settings($pdo, $settings);
$concepts = lx_card_concepts_meta();

$sample_member = [
    'member_id' => 'LFC000108',
    'name' => 'Aarav Rajesh Sharma',
    'blood_group' => 'B+',
    'validity_date' => date('Y-m-d', strtotime('+' . $card_cfg['validity_years'] . ' year')),
    'status' => 'active',
    'emergency_mobile' => '+91 98765 43210',
];

echo lx_render_card_styles();
?>

<div class="adm-page-head">
    <div>
        <h1>Health Card Designer &amp; Concept Comparison</h1>
        <p>Compare all 3 CR80 ID-1 (85.60 &times; 53.98 mm &bull; 1011&times;638 px @ 300 DPI) concepts and manage shared card settings.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo BASE_URL; ?>health-card.php" target="_blank" class="adm-shortcut"><i class="fa-solid fa-eye"></i> View on Public Page</a>
        <a href="cards.php" class="adm-shortcut"><i class="fa-solid fa-id-card"></i> Member Cards</a>
    </div>
</div>

<?php if ($success_msg !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show"><i class="fa-solid fa-circle-check me-2"></i><?php echo htmlspecialchars($success_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($error_msg !== ''): ?>
    <div class="alert alert-danger alert-dismissible fade show"><i class="fa-solid fa-circle-exclamation me-2"></i><?php echo htmlspecialchars($error_msg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<form method="POST" action="card-designer.php" id="cardDesignerForm">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">

    <!-- 3-Concept Comparison Grid -->
    <div class="row g-4 mb-4">
        <?php foreach ($concepts as $slug => $meta):
            $isSel = ($card_cfg['template'] === $slug);
        ?>
            <div class="col-xl-4 col-lg-6">
                <div class="adm-concept-card<?php echo $isSel ? ' is-selected' : ''; ?>" data-concept-box="<?php echo $slug; ?>">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="badge bg-light text-dark border small"><?php echo htmlspecialchars($meta['tag']); ?></span>
                            <h2 class="fs-6 fw-bold mt-1 mb-0"><?php echo htmlspecialchars($meta['name']); ?></h2>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="card_template" id="tpl_<?php echo $slug; ?>" value="<?php echo $slug; ?>" <?php echo $isSel ? 'checked' : ''; ?>>
                            <label class="form-check-label small fw-bold" for="tpl_<?php echo $slug; ?>"><?php echo $isSel ? 'Active' : 'Select'; ?></label>
                        </div>
                    </div>
                    <p class="small text-muted mb-3"><?php echo htmlspecialchars($meta['description']); ?></p>

                    <div class="mb-2">
                        <span class="small fw-bold text-uppercase text-muted d-block mb-1" style="font-size: 0.7rem;">Front Side</span>
                        <?php echo lx_render_card_face('front', $sample_member, $card_cfg, ['concept' => $slug, 'is_sample' => true]); ?>
                    </div>
                    <div class="mt-2">
                        <span class="small fw-bold text-uppercase text-muted d-block mb-1" style="font-size: 0.7rem;">Back Side</span>
                        <?php echo lx_render_card_face('back', $sample_member, $card_cfg, ['concept' => $slug, 'is_sample' => true]); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Safe Dynamic Card Settings -->
    <div class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h2 class="fs-5 fw-bold mb-0">Shared Card Settings</h2>
                <p class="small text-muted mb-0">Applies safely across Homepage, Health Card page, Card Management, Print, PDF, and PNG.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="card-designer.php" class="btn btn-outline-secondary btn-sm">Reset Unsaved</a>
                <button type="submit" class="btn btn-success px-4 fw-semibold"><i class="fa-solid fa-floppy-disk me-1"></i> Save Active Design &amp; Settings</button>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Card Heading</label>
                <input type="text" name="card_heading" class="form-control" maxlength="60" value="<?php echo htmlspecialchars($card_cfg['heading']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Subtitle</label>
                <input type="text" name="card_sub_label" class="form-control" maxlength="60" value="<?php echo htmlspecialchars($card_cfg['sub_label']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Default Validity (Years)</label>
                <select name="card_default_validity_years" class="form-select">
                    <?php for ($y = 1; $y <= 5; $y++): ?>
                        <option value="<?php echo $y; ?>" <?php echo $card_cfg['validity_years'] === $y ? 'selected' : ''; ?>><?php echo $y; ?> Year<?php echo $y > 1 ? 's' : ''; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold">Primary Navy/Brand Color</label>
                <input type="color" name="card_primary_color" class="form-control form-control-color w-100" value="<?php echo htmlspecialchars($card_cfg['primary_color']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Secondary Blue Color</label>
                <input type="color" name="card_secondary_color" class="form-control form-control-color w-100" value="<?php echo htmlspecialchars($card_cfg['secondary_color']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Medical Green Accent</label>
                <input type="color" name="card_accent_color" class="form-control form-control-color w-100" value="<?php echo htmlspecialchars($card_cfg['accent_color']); ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold">Support Phone (on card back)</label>
                <input type="text" name="card_support_phone" class="form-control" value="<?php echo htmlspecialchars($card_cfg['support_phone']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Support Email (on card back)</label>
                <input type="email" name="card_support_email" class="form-control" value="<?php echo htmlspecialchars($card_cfg['support_email']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Website Address</label>
                <input type="text" name="card_website" class="form-control" value="<?php echo htmlspecialchars($card_cfg['website']); ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-bold">Back Scanning Instructions</label>
                <textarea name="card_back_instructions" class="form-control" rows="2"><?php echo htmlspecialchars($card_cfg['back_instructions']); ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Card Terms / Lost Card Notice</label>
                <textarea name="card_terms" class="form-control" rows="2"><?php echo htmlspecialchars($card_cfg['card_terms']); ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label small fw-bold d-block">Optional Front Fields (Safe Layout Controls)</label>
                <div class="d-flex flex-wrap gap-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="optPhoto" name="card_show_photo" <?php echo $card_cfg['show_photo'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small" for="optPhoto">Show Member Photo Slot</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="optBlood" name="card_show_blood_group" <?php echo $card_cfg['show_blood_group'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small" for="optBlood">Show Blood Group</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="optQrFront" name="card_show_qr_front" <?php echo $card_cfg['show_qr_front'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small" for="optQrFront">Also Show Mini QR on Front</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="optWebFoot" name="card_show_family_note" <?php echo $card_cfg['show_family_note'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small" for="optWebFoot">Show Website on Front Footer</label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.querySelectorAll('input[name="card_template"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        document.querySelectorAll('[data-concept-box]').forEach(function (box) {
            box.classList.toggle('is-selected', box.getAttribute('data-concept-box') === radio.value);
        });
    });
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
