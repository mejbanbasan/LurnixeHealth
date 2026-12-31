<?php
/**
 * Lurnixe Health — Simplified Official Card Preview, Download & Print (Phase 3)
 * Only TWO primary actions: DOWNLOAD CARD (2-page CR80 PDF) and PRINT CARD.
 * Scales proportionally on ALL mobile viewports (320px–1920px) with zero clipping.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cms_helpers.php';
require_once __DIR__ . '/../includes/security_headers.php';
require_once __DIR__ . '/../includes/card_renderer.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['member_id'])) {
    http_response_code(403);
    die('Unauthorized access. Please sign in.');
}

$member_id = sanitize_input($_GET['id'] ?? '');
if ($member_id === '') die('Error: No member ID provided.');

$settings = lx_get_settings($pdo);
$card_cfg = lx_get_card_settings($pdo, $settings);

$stmt = $pdo->prepare("SELECT * FROM members WHERE member_id = ?");
$stmt->execute([$member_id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$member) die('Error: Member not found.');

$m_paid = intval($member['payment_status'] ?? 0) === 1;
$m_status = strtolower(trim((string)($member['status'] ?? 'active')));
$card_blocked_reason = '';
if (!$m_paid) {
    $card_blocked_reason = 'Payment is still pending for this member. Confirm payment in Member Profile before issuing an official active health card.';
} elseif ($m_status !== 'active') {
    $card_blocked_reason = 'Official card issuance is restricted while membership status is ' . strtoupper($m_status) . '.';
}

if (!empty($member['photo']) && !file_exists(__DIR__ . '/../' . $member['photo'])) {
    $member['photo'] = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Card - <?php echo htmlspecialchars($member['member_id']); ?> | Lurnixe Health</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php echo lx_render_card_styles(); ?>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 24px 16px 56px;
            background: #F1F6F8;
            font-family: 'Inter', sans-serif;
            color: #0B2C3D;
            overflow-x: clip;
        }
        .lx-cp-wrap {
            max-width: 900px;
            margin: 0 auto;
        }
        .lx-cp-bar {
            background: #FFFFFF;
            border: 1px solid #DCE6EB;
            border-radius: 16px;
            padding: 18px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 28px;
            box-shadow: 0 4px 18px rgba(7, 59, 76, 0.05);
        }
        .lx-cp-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.15rem;
            font-weight: 800;
            color: #073B4C;
            margin: 0;
        }
        .lx-cp-id {
            font-size: 0.85rem;
            color: #506873;
            font-weight: 600;
            margin-top: 2px;
        }
        .lx-cp-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .lx-cp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 18px;
            border-radius: 10px;
            border: 1.5px solid #C8D9E1;
            background: #FFFFFF;
            color: #073B4C;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.15s ease, background-color 0.15s ease;
        }
        .lx-cp-btn:active { transform: scale(0.98); }
        .lx-cp-btn.is-download {
            background: #087C55;
            border-color: #087C55;
            color: #FFFFFF;
        }
        .lx-cp-btn.is-download:hover { background: #066344; }
        .lx-cp-btn.is-print {
            background: #073B4C;
            border-color: #073B4C;
            color: #FFFFFF;
        }
        .lx-cp-btn.is-print:hover { background: #126C87; }
        .lx-cp-grid {
            display: grid;
            gap: 28px;
        }
        .lx-cp-label {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #506873;
            text-align: center;
            margin-bottom: 10px;
        }
        .lx-cp-backlink {
            text-align: center;
            margin-top: 24px;
        }
        .lx-cp-backlink a {
            color: #126C87;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
        }
        @media (max-width: 600px) {
            body { padding: 14px 12px 44px; }
            .lx-cp-bar {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 16px 14px;
            }
            .lx-cp-actions {
                width: 100%;
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 8px;
            }
            .lx-cp-btn {
                width: 100%;
                min-width: 0;
                padding: 10px 10px;
                font-size: 0.82rem;
                white-space: nowrap;
            }
        }
        @media (max-width: 360px) {
            .lx-cp-actions {
                grid-template-columns: 1fr;
            }
        }

        /* Exact physical CR80 2-page print CSS (independent of mobile scale!) */
        @page {
            size: 85.6mm 53.98mm;
            margin: 0;
        }
        @media print {
            html, body {
                width: 85.6mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
            }
            .lx-cp-wrap { max-width: none !important; margin: 0 !important; }
            .lx-cp-bar, .lx-cp-label, .lx-cp-backlink { display: none !important; }
            .lx-cp-grid { display: block !important; }
            .lx-print-page {
                width: 85.6mm !important;
                height: 53.98mm !important;
                overflow: hidden !important;
                position: relative !important;
                page-break-after: always !important;
                break-after: page !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .lx-print-page:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
            }
            .lx-card-scale-box {
                width: 85.6mm !important;
                height: 53.98mm !important;
                max-width: none !important;
                aspect-ratio: auto !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                margin: 0 !important;
            }
            /* Scale internal 856px x 540px coordinate space cleanly to 85.6mm x 53.98mm (exact 0.1mm/px!) */
            .lx-card-canvas {
                width: 856px !important;
                height: 540px !important;
                transform: scale(0.37795) !important;
                transform-origin: top left !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .lx-card-canvas * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>
    <div class="lx-cp-wrap">
        <div class="lx-cp-bar">
            <div>
                <h1 class="lx-cp-name"><?php echo htmlspecialchars($member['name']); ?></h1>
                <div class="lx-cp-id">Member ID: <strong><?php echo htmlspecialchars($member['member_id']); ?></strong></div>
            </div>
            <?php if ($card_blocked_reason === ''): ?>
            <div class="lx-cp-actions">
                <a href="download-card-pdf.php?id=<?php echo urlencode($member['member_id']); ?>" class="lx-cp-btn is-download">
                    <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
                    <span>Download Card</span>
                </a>
                <button type="button" class="lx-cp-btn is-print" onclick="window.print()">
                    <i class="fa-solid fa-print" aria-hidden="true"></i>
                    <span>Print Card</span>
                </button>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($card_blocked_reason !== ''): ?>
            <div style="background:#FFF8E6;border:1.5px solid #F3D9A4;color:#7C4A03;border-radius:14px;padding:24px;text-align:center;margin-bottom:24px;">
                <i class="fa-solid fa-lock" style="font-size:1.75rem;margin-bottom:10px;display:block;color:#B45309;"></i>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:1.15rem;margin:0 0 6px;color:#073B4C;">Official Card Issuance Held</h2>
                <p style="margin:0 0 16px;font-size:0.92rem;"><?php echo htmlspecialchars($card_blocked_reason, ENT_QUOTES, 'UTF-8'); ?></p>
                <a href="view-member.php?id=<?php echo urlencode($member['member_id']); ?>" class="lx-cp-btn is-print" style="display:inline-flex;">Open Member Profile</a>
            </div>
        <?php else: ?>
        <div class="lx-cp-grid">
            <div class="lx-print-page">
                <div class="lx-cp-label">Front Side</div>
                <?php echo lx_render_card_face('front', $member, $card_cfg, ['is_sample' => false]); ?>
            </div>
            <div class="lx-print-page">
                <div class="lx-cp-label">Back Side</div>
                <?php echo lx_render_card_face('back', $member, $card_cfg, ['is_sample' => false]); ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="lx-cp-backlink">
            <a href="members.php"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Members</a>
        </div>
    </div>
</body>
</html>
