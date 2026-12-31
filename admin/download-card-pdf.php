<?php
/**
 * Lurnixe Health — True 2-Page CR80 Vector PDF Generator (Phase 3)
 * Exact physical ID-1 dimensions: 85.60 mm x 53.98 mm
 * Page 1: Approved Front Side
 * Page 2: Approved Clean White Back Side with REAL Scannable Vector QR Code
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/cms_helpers.php';
require_once __DIR__ . '/../includes/card_renderer.php';

$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['member_id'])) {
    http_response_code(403);
    die('Unauthorized access. Please sign in.');
}

$member_id = sanitize_input($_GET['id'] ?? '');
if ($member_id === '') {
    http_response_code(400);
    die('Member ID is required.');
}

$stmt = $pdo->prepare("SELECT * FROM members WHERE member_id = ?");
$stmt->execute([$member_id]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$member) {
    http_response_code(404);
    die('Member not found.');
}
if (intval($member['payment_status'] ?? 0) !== 1 || strtolower(trim((string)($member['status'] ?? ''))) !== 'active') {
    http_response_code(403);
    die('Official PDF card cannot be issued while payment is pending or membership is not active.');
}

if (!class_exists('TCPDF')) {
    http_response_code(500);
    die('PDF generator library (TCPDF) is not installed.');
}

$settings = lx_get_settings($pdo);
$cardCfg = lx_get_card_settings($pdo, $settings);

$rootDir = realpath(__DIR__ . '/..');
$logoPath = file_exists($rootDir . '/assets/images/card/logo-flat.jpg')
    ? $rootDir . '/assets/images/card/logo-flat.jpg'
    : $rootDir . '/' . ltrim($cardCfg['logo_path'] ?? 'assets/images/logo.png', '/');
$iconPath = file_exists($rootDir . '/assets/images/card/icon-flat.jpg')
    ? $rootDir . '/assets/images/card/icon-flat.jpg'
    : $rootDir . '/assets/images/qr_logo.png';
$photoPath = (!empty($member['photo']) && file_exists($rootDir . '/' . $member['photo']))
    ? $rootDir . '/' . $member['photo']
    : '';

$mName = (string)($member['name'] ?? 'Member');
$mId = (string)($member['member_id'] ?? 'LFC000000');
$mBlood = (string)($member['blood_group'] ?? 'N/A');
$mValid = format_date((string)($member['validity_date'] ?? ''), 'd M Y');
$website = (string)($cardCfg['website'] ?? 'www.lurnixehealth.com');
$supportEmail = trim((string)($cardCfg['support_email'] ?? ''));
$supportPhone = trim((string)($cardCfg['support_phone'] ?? ''));
if (lx_is_fake_phone($supportPhone)) $supportPhone = '';
$lostText = trim((string)($cardCfg['back_lost_text'] ?? 'If found, please contact member support.'));
$verifyUrl = BASE_URL . 'member.php?id=' . rawurlencode($mId);

// Exact CR80 landscape dimensions in mm
$W = 85.60;
$H = 53.98;

$pdf = new TCPDF('L', 'mm', [$W, $H], true, 'UTF-8', false);
$pdf->SetCreator('Lurnixe Health');
$pdf->SetAuthor('Lurnixe Health');
$pdf->SetTitle('Lurnixe Health Card - ' . $mId);
$pdf->SetSubject('Family Health Card (Front & Back)');
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(false, 0);

// ═══════════════════════════════════════════
// PAGE 1 — APPROVED FRONT SIDE
// ═══════════════════════════════════════════
$pdf->AddPage('L', [$W, $H]);
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, $W, $H, 'F');

// Bottom SVG wave artwork + heartbeat ECG line (crisp vector!)
$frontWaveSvg = <<<'SVG'
<svg viewBox="0 0 856 215" xmlns="http://www.w3.org/2000/svg" width="856" height="215">
  <path d="M-10 132 C120 96, 260 156, 430 120 C590 86, 705 56, 866 8" stroke="#68C8DC" stroke-opacity="0.4" stroke-width="1.4" fill="none"/>
  <path d="M-10 144 C130 110, 270 168, 444 130 C600 96, 715 66, 866 20" stroke="#53C1A6" stroke-opacity="0.32" stroke-width="1.3" fill="none"/>
  <path d="M-10 156 C140 124, 280 180, 458 140 C610 106, 725 76, 866 32" stroke="#48C23B" stroke-opacity="0.25" stroke-width="1.2" fill="none"/>
  <path d="M266 122 L386 122 L396 112 L404 128 L414 122 L423 122 L431 94 L441 146 L450 114 L457 122 L538 122" stroke="#4FBBC7" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
  <path d="M0 215 L0 200 C180 160, 440 194, 690 96 C755 70, 812 36, 856 0 L856 215 Z" fill="#42BC42"/>
  <path d="M0 215 L0 206 C170 158, 360 180, 620 116 C735 88, 804 58, 856 32 L856 215 Z" fill="#00A6D6"/>
  <path d="M190 215 C380 168, 560 140, 735 88 C795 70, 830 56, 856 46 L856 215 Z" fill="#05384B"/>
  <path d="M360 215 C540 180, 695 148, 856 104 L856 215 Z" fill="#042433"/>
</svg>
SVG;
$pdf->ImageSVG('@' . $frontWaveSvg, 0, 32.5, 85.6, 21.5, '', '', '', 0, false);

// Subtle medical cross watermark (right background)
if (file_exists($iconPath)) {
    $pdf->SetAlpha(0.09);
    $pdf->Image($iconPath, 55, 11.5, 26.5, 26.5, '', '', '', false, 300);
    $pdf->SetAlpha(1.0);
}

// Top-left official logo
if (file_exists($logoPath)) {
    $pdf->Image($logoPath, 4.2, 3.2, 33, 0, '', '', '', false, 300);
}

// Green vertical header separator + title
$pdf->SetFillColor(91, 190, 91);
$pdf->Rect(49.2, 4.1, 0.35, 4.8, 'F');
$pdf->SetTextColor(11, 44, 61);
$pdf->SetFont('helvetica', 'B', 7.6);
$pdf->SetXY(50.8, 4.6);
$pdf->Cell(31, 4, 'FAMILY HEALTH CARD', 0, 0, 'R');

// Member Photo Box (rounded rect with teal border)
$px = 4.2; $py = 15.0; $pw = 19.2; $ph = 22.2;
$pdf->StartTransform();
$pdf->RoundedRect($px, $py, $pw, $ph, 2.0, '1111', 'CNZ');
if ($photoPath !== '') {
    $pdf->Image($photoPath, $px, $py, $pw, $ph, '', '', '', true, 300, '', false, false, 0, 'CM');
} else {
    $pdf->SetFillColor(239, 248, 252);
    $pdf->Rect($px, $py, $pw, $ph, 'F');
    $pdf->SetTextColor(7, 59, 76);
    $pdf->SetFont('helvetica', 'B', 15);
    $pdf->SetXY($px, $py + 7.5);
    $pdf->Cell($pw, 7, lx_card_initials($mName), 0, 0, 'C');
}
$pdf->StopTransform();
$pdf->SetLineStyle(['width' => 0.42, 'color' => [28, 142, 166]]);
$pdf->RoundedRect($px, $py, $pw, $ph, 2.0, '1111', 'D');

// Center member info
$pdf->SetTextColor(22, 55, 71);
$pdf->SetFont('helvetica', 'B', 4.6);
$pdf->SetXY(26.6, 16.0);
$pdf->Cell(54, 2.6, 'MEMBER NAME', 0, 1, 'L');

$nameFontSize = mb_strlen($mName) > 22 ? 9.5 : (mb_strlen($mName) > 16 ? 11.2 : 12.6);
$pdf->SetTextColor(7, 41, 59);
$pdf->SetFont('helvetica', 'B', $nameFontSize);
$pdf->SetXY(26.6, 18.6);
$pdf->MultiCell(54.5, 5.2, $mName, 0, 'L', false, 1, '', '', true, 0, false, true, 10.4, 'T');

// Meta columns: MEMBER ID | VALID THRU | BLOOD GROUP
$my = 28.4;
$pdf->SetTextColor(22, 55, 71);
$pdf->SetFont('helvetica', 'B', 4.1);
$pdf->SetXY(26.6, $my);
$pdf->Cell(16.5, 2.2, 'MEMBER ID', 0, 0, 'L');
$pdf->SetTextColor(7, 41, 59);
$pdf->SetFont('helvetica', 'B', 6.8);
$pdf->SetXY(26.6, $my + 2.3);
$pdf->Cell(16.5, 3.6, $mId, 0, 0, 'L');

$pdf->SetFillColor(83, 186, 93);
$pdf->Rect(43.8, $my + 0.3, 0.3, 5.2, 'F');

$pdf->SetTextColor(22, 55, 71);
$pdf->SetFont('helvetica', 'B', 4.1);
$pdf->SetXY(45.3, $my);
$pdf->Cell(17.5, 2.2, 'VALID THRU', 0, 0, 'L');
$pdf->SetTextColor(7, 41, 59);
$pdf->SetFont('helvetica', 'B', 6.8);
$pdf->SetXY(45.3, $my + 2.3);
$pdf->Cell(17.5, 3.6, $mValid, 0, 0, 'L');

$pdf->SetFillColor(83, 186, 93);
$pdf->Rect(63.4, $my + 0.3, 0.3, 5.2, 'F');

$pdf->SetTextColor(22, 55, 71);
$pdf->SetFont('helvetica', 'B', 4.1);
$pdf->SetXY(64.9, $my);
$pdf->Cell(17, 2.2, 'BLOOD GROUP', 0, 0, 'L');
$pdf->SetTextColor(7, 41, 59);
$pdf->SetFont('helvetica', 'B', 7.2);
$pdf->SetXY(64.9, $my + 2.3);
$pdf->Cell(8, 3.6, $mBlood, 0, 0, 'L');

// Crisp red blood drop SVG
$dropSvg = '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill="#C91D2A" d="M12 2.2C12 2.2 5 10.1 5 15a7 7 0 0 0 14 0c0-4.9-7-12.8-7-12.8z"/></svg>';
$bw = $pdf->GetStringWidth($mBlood);
$pdf->ImageSVG('@' . $dropSvg, 66.4 + $bw, $my + 2.7, 2.7, 2.7, '', '', '', 0, false);

// Bottom-right white website URL
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', '', 5.4);
$pdf->SetXY(40, 49.4);
$pdf->Cell(42, 3.2, $website, 0, 0, 'R');

// ═══════════════════════════════════════════
// PAGE 2 — APPROVED CLEAN WHITE BACK SIDE
// ═══════════════════════════════════════════
$pdf->AddPage('L', [$W, $H]);
$pdf->SetFillColor(255, 255, 255);
$pdf->Rect(0, 0, $W, $H, 'F');

// Top-right small official Lurnixe Health icon
if (file_exists($iconPath)) {
    $pdf->Image($iconPath, 74.8, 3.2, 6.8, 6.8, '', '', '', false, 300);
}

// Left: Large REAL SCANNABLE VECTOR QR CODE (quiet zone built in!)
$qrStyle = [
    'border' => 0,
    'vpadding' => 1,
    'hpadding' => 1,
    'fgcolor' => [5, 25, 35],
    'bgcolor' => [255, 255, 255],
    'module_width' => 1,
    'module_height' => 1,
];
$pdf->write2DBarcode($verifyUrl, 'QRCODE,M', 5.8, 13.0, 24.4, 24.4, $qrStyle, 'N');

// Vertical mint divider
$pdf->SetFillColor(184, 223, 210);
$pdf->Rect(33.6, 12.0, 0.3, 32.4, 'F');

// Right: Clean typography & dynamic contact info
$pdf->SetTextColor(7, 41, 59);
$pdf->SetFont('helvetica', 'B', 11.8);
$pdf->SetXY(36.8, 12.8);
$pdf->Cell(44, 5.2, 'Scan to verify', 0, 1, 'L');

$pdf->SetTextColor(22, 55, 71);
$pdf->SetFont('helvetica', '', 6.2);
$pdf->SetXY(36.8, 18.2);
$pdf->Cell(44, 3.4, 'Check card status and validity.', 0, 1, 'L');

// Thin horizontal mint divider
$pdf->SetFillColor(197, 229, 218);
$pdf->Rect(36.8, 22.8, 43.0, 0.3, 'F');

// Member ID row
$pdf->SetTextColor(7, 41, 59);
$pdf->SetFont('helvetica', 'B', 6.8);
$pdf->SetXY(36.8, 24.8);
$pdf->Cell(14, 3.4, 'Member ID', 0, 0, 'L');
$pdf->SetFont('helvetica', '', 6.8);
$pdf->Cell(30, 3.4, $mId, 0, 1, 'L');

$cy = 29.6;
$mailSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="#147E87" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m2 7 10 6 10-6"/></svg>';
$globeSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="#147E87" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>';
$phoneSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="#147E87" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';

$pdf->SetTextColor(22, 55, 71);
$pdf->SetFont('helvetica', '', 5.9);
$pdf->SetDrawColor(20, 126, 135);
$pdf->SetLineWidth(0.24);

if ($supportEmail !== '') {
    // Native crisp vector envelope outline
    $pdf->RoundedRect(36.9, $cy + 0.45, 2.8, 2.0, 0.35, '1111', 'D');
    $pdf->Line(37.0, $cy + 0.65, 38.3, $cy + 1.55);
    $pdf->Line(39.6, $cy + 0.65, 38.3, $cy + 1.55);
    $pdf->SetXY(40.8, $cy - 0.1);
    $pdf->Cell(40, 3.2, $supportEmail, 0, 1, 'L');
    $cy += 4.2;
}

// Native crisp vector globe outline
$gx = 38.3; $gy = $cy + 1.45; $gr = 1.3;
$pdf->Circle($gx, $gy, $gr, 0, 360, 'D');
$pdf->Ellipse($gx, $gy, 0.62, $gr, 0, 0, 360, 'D');
$pdf->Line($gx - $gr, $gy, $gx + $gr, $gy);
$pdf->SetXY(40.8, $cy - 0.1);
$pdf->Cell(40, 3.2, $website, 0, 1, 'L');
$cy += 4.2;

if ($supportPhone !== '') {
    // Native crisp vector phone icon outline
    $pdf->RoundedRect(37.35, $cy + 0.2, 1.9, 2.55, 0.35, '1111', 'D');
    $pdf->Line(37.9, $cy + 2.35, 38.7, $cy + 2.35);
    $pdf->SetXY(40.8, $cy - 0.1);
    $pdf->Cell(40, 3.2, $supportPhone, 0, 1, 'L');
    $cy += 4.2;
}

// Lost card instructions
$pdf->SetTextColor(42, 69, 82);
$pdf->SetFont('helvetica', '', 5.1);
$pdf->SetXY(36.8, max($cy + 1.2, 40.5));
$pdf->MultiCell(44, 2.8, $lostText, 0, 'L');

// Subtle bottom waves (back side)
$backWaveSvg = <<<'SVG'
<svg viewBox="0 0 856 68" xmlns="http://www.w3.org/2000/svg" width="856" height="68">
  <path d="M-10 38 C170 6, 360 64, 580 42 C705 30, 790 12, 866 0 L866 68 L-10 68 Z" fill="#87E0F4" fill-opacity="0.72"/>
  <path d="M-10 52 C210 26, 420 66, 650 48 C745 40, 815 24, 866 10 L866 68 L-10 68 Z" fill="#FFFFFF" fill-opacity="0.55"/>
  <path d="M-10 62 C200 44, 420 74, 650 56 C755 48, 820 34, 866 20 L866 68 L-10 68 Z" fill="#77DC92" fill-opacity="0.7"/>
  <path d="M-10 64 C220 56, 480 68, 866 36 L866 68 L-10 68 Z" fill="#FFFFFF"/>
</svg>
SVG;
$pdf->ImageSVG('@' . $backWaveSvg, 0, 47.18, 85.6, 6.8, '', '', '', 0, false);

$safeId = preg_replace('/[^A-Za-z0-9_-]/', '', $mId);
$disposition = (isset($_GET['inline']) && $_GET['inline'] === '1') ? 'I' : 'D';
$pdf->Output('LurnixeHealth-' . $safeId . '.pdf', $disposition);
exit;
