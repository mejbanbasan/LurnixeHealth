<?php
/**
 * Lurnixe Health - Unified CR80 Print, PDF & PNG Card Generator
 * Powered by the single shared includes/card_renderer.php template.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cms_helpers.php';
require_once __DIR__ . '/../includes/card_renderer.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['member_id'])) {
    http_response_code(403);
    die('Unauthorized access. Please sign in.');
}

$member_id = sanitize_input($_GET['id'] ?? '');
$side_filter = $_GET['side'] ?? 'both';
if (!in_array($side_filter, ['both', 'front', 'back'], true)) $side_filter = 'both';
$concept_override = $_GET['concept'] ?? '';

if ($member_id === '') die('Error: No member ID provided.');

$settings = lx_get_settings($pdo);
$card_cfg = lx_get_card_settings($pdo, $settings);
if (in_array($concept_override, ['concept_a', 'concept_b', 'concept_c'], true)) {
    $card_cfg['template'] = $concept_override;
}

$stmt = $pdo->prepare("SELECT * FROM members WHERE member_id = ?");
$stmt->execute([$member_id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$member) die('Error: Member not found.');

$is_sample_qr = empty($member['qr_code']) || !file_exists(__DIR__ . '/../' . $member['qr_code']);
if (!empty($member['photo']) && !file_exists(__DIR__ . '/../' . $member['photo'])) {
    $member['photo'] = '';
}
$concepts = lx_card_concepts_meta();
$active_meta = $concepts[$card_cfg['template']] ?? $concepts['concept_a'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Card - <?php echo htmlspecialchars($member['member_id']); ?> | Lurnixe Health</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php echo lx_render_card_styles(); ?>
    <style>
        body {
            margin: 0;
            padding: 28px 16px 60px;
            background: #EFF4F7;
            font-family: 'Inter', sans-serif;
            color: #102F3A;
        }
        .toolbar {
            max-width: 900px;
            margin: 0 auto 24px;
            background: #FFFFFF;
            border: 1px solid #DCE6EB;
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 16px rgba(7, 59, 76, 0.06);
        }
        .tb-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 9px;
            border: 1px solid #C9DAE2;
            background: #FFFFFF;
            color: #073B4C;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .tb-btn.is-primary { background: #073B4C; color: #FFFFFF; border-color: #073B4C; }
        .tb-btn.is-green { background: #087C55; color: #FFFFFF; border-color: #087C55; }
        .stage {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 28px;
            overflow-x: auto;
        }
        .side-label {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #506873;
            margin-bottom: 8px;
            text-align: center;
        }
        @page { size: 85.6mm 53.98mm; margin: 0; }
        @media print {
            body { background: #FFFFFF !important; padding: 0 !important; margin: 0 !important; }
            .toolbar, .side-label { display: none !important; }
            .stage { gap: 0 !important; }
            .print-sheet {
                width: 85.6mm !important;
                height: 53.98mm !important;
                page-break-after: always;
                break-after: page;
                overflow: hidden;
            }
            .print-sheet:last-child { page-break-after: auto; }
            .lx-cr80.is-print-fixed {
                width: 85.6mm !important;
                height: 53.98mm !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                border: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <div>
            <div style="font-weight: 800; color: #073B4C;"><?php echo htmlspecialchars($member['name']); ?> &bull; <code><?php echo htmlspecialchars($member['member_id']); ?></code></div>
            <div style="font-size: 12px; color: #506873;">Template: <?php echo htmlspecialchars($active_meta['name']); ?> &bull; CR80 (85.60 &times; 53.98 mm)</div>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
            <a href="?id=<?php echo urlencode($member_id); ?>&side=both" class="tb-btn">Both Sides</a>
            <a href="?id=<?php echo urlencode($member_id); ?>&side=front" class="tb-btn">Front Only</a>
            <a href="?id=<?php echo urlencode($member_id); ?>&side=back" class="tb-btn">Back Only</a>
            <button type="button" class="tb-btn is-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> Print / Save PDF</button>
            <button type="button" class="tb-btn is-green" id="dlPngBtn"><i class="fa-solid fa-download"></i> Download PNG</button>
            <a href="cards.php" class="tb-btn"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </div>
    </div>

    <div class="stage">
        <?php if ($side_filter === 'both' || $side_filter === 'front'): ?>
            <div class="print-sheet" id="cardFrontSheet">
                <div class="side-label">Front Side (85.60 &times; 53.98 mm)</div>
                <?php echo lx_render_card_face('front', $member, $card_cfg, ['is_sample' => $is_sample_qr, 'print_fixed' => true]); ?>
            </div>
        <?php endif; ?>

        <?php if ($side_filter === 'both' || $side_filter === 'back'): ?>
            <div class="print-sheet" id="cardBackSheet">
                <div class="side-label">Back Side (85.60 &times; 53.98 mm)</div>
                <?php echo lx_render_card_face('back', $member, $card_cfg, ['is_sample' => $is_sample_qr, 'print_fixed' => true]); ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
    document.getElementById('dlPngBtn').addEventListener('click', async function () {
        if (!window.html2canvas) {
            alert('PNG export library could not load. Please use Print / Save PDF instead.');
            return;
        }
        const btn = this;
        const orig = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Rendering...';
        try {
            const target = document.querySelector('.lx-cr80');
            const canvas = await html2canvas(target, { scale: 2, useCORS: true, backgroundColor: '#FFFFFF' });
            const link = document.createElement('a');
            link.download = 'LurnixeCard-<?php echo preg_replace('/[^A-Za-z0-9_-]/', '', $member['member_id']); ?>-<?php echo $side_filter; ?>.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        } catch (err) {
            alert('Could not render PNG automatically. Use Print / Save PDF.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = orig;
        }
    });
    </script>
</body>
</html>
