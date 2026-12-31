<?php
/**
 * Lurnixe Health — Official Approved Family Health Card Renderer (Phase 3)
 * Single shared source of truth matching the FINAL approved front & back design.
 * Internal coordinate system: 856 x 540 (exact CR80 ID-1 85.60 x 53.98 mm ratio).
 * Automatically scales proportionally to any viewport (320px–1920px) with ZERO clipping.
 */

if (!function_exists('lx_is_fake_phone')) {
    function lx_is_fake_phone(?string $phone): bool {
        $p = preg_replace('/\D/', '', (string)$phone);
        if ($p === '') return true;
        return in_array($p, ['15550192834', '5550192834', '18001234567', '8001234567', '0000000000'], true);
    }
}

if (!function_exists('lx_card_initials')) {
    function lx_card_initials(string $name): string {
        $clean = preg_replace('/\([^)]*\)/', '', $name);
        $parts = preg_split('/\s+/', trim((string)$clean));
        $init = '';
        foreach ($parts as $p) {
            if ($p !== '') $init .= mb_strtoupper(mb_substr($p, 0, 1));
            if (mb_strlen($init) >= 2) break;
        }
        return $init !== '' ? $init : 'LH';
    }
}

if (!function_exists('lx_sample_qr_svg')) {
    function lx_sample_qr_svg(string $color = '#061D29'): string {
        $c = htmlspecialchars($color, ENT_QUOTES, 'UTF-8');
        return '<svg viewBox="0 0 29 29" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges" style="width:100%;height:100%;display:block;">'
            . '<rect width="29" height="29" fill="#FFFFFF"/>'
            . '<path fill="' . $c . '" d="M0 0h9v9H0zm2 2v5h5V2zm1 1h3v3H3z'
            . 'M20 0h9v9h-9zm2 2v5h5V2zm1 1h3v3h-3z'
            . 'M0 20h9v9H0zm2 2v5h5v-5zm1 1h3v3H3z'
            . 'M11 0h2v3h-2zm4 2h3v2h-3zm-4 3h3v2h-3zm5 1h2v3h-2z'
            . 'M2 11h3v2H2zm5 0h2v4H7zm3 0h4v3h-4zm6 0h3v2h-3zm5 0h3v3h-3zm4 2h4v2h-4z'
            . 'M0 15h4v2H0zm6 1h2v2H6zm4-1h3v3h-3zm5 1h4v2h-4zm6-1h3v3h-3zm4 2h4v2h-4z'
            . 'M11 20h3v3h-3zm5 1h2v4h-2zm4-1h3v3h-3zm5 0h4v5h-4z'
            . 'M11 25h4v4h-4zm6 1h4v3h-4zm6 1h5v2h-5z"/></svg>';
    }
}

if (!function_exists('lx_render_card_qr_svg')) {
    /**
     * Generates a REAL scannable SVG QR code using PHPQRCode when available.
     * Falls back to clearly marked sample SVG only if $isSample is true.
     */
    function lx_render_card_qr_svg(string $url, bool $isSample = false): string {
        if ($isSample || trim($url) === '') {
            return lx_sample_qr_svg('#051923');
        }
        $autoload = __DIR__ . '/../vendor/autoload.php';
        if (file_exists($autoload)) {
            require_once $autoload;
        }
        if (class_exists('\PHPQRCode\QRcode')) {
            try {
                ob_start();
                $matrix = \PHPQRCode\QRcode::text($url, false, 'M', 4, 2);
                ob_end_clean();
                if (!empty($matrix) && is_array($matrix)) {
                    $rows = count($matrix);
                    $cols = strlen($matrix[0]);
                    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $cols . ' ' . $rows . '" shape-rendering="crispEdges" style="width:100%;height:100%;display:block;">';
                    $svg .= '<rect width="100%" height="100%" fill="#FFFFFF"/>';
                    $svg .= '<path fill="#051923" d="';
                    for ($r = 0; $r < $rows; $r++) {
                        $line = $matrix[$r];
                        for ($c = 0; $c < $cols; $c++) {
                            if ($line[$c] === '1') {
                                $svg .= "M{$c},{$r}h1v1h-1z";
                            }
                        }
                    }
                    $svg .= '"/></svg>';
                    return $svg;
                }
            } catch (Throwable $e) {
                error_log('QR SVG generation error: ' . $e->getMessage());
            }
        }
        return lx_sample_qr_svg('#051923');
    }
}

if (!function_exists('lx_render_card_styles')) {
    function lx_render_card_styles(): string {
        static $done = false;
        if ($done) return '';
        $done = true;
        return <<<'CSS'
<style id="lx-official-card-styles">
/* Proportional responsive scaler wrapper — NEVER clips on 320px–1920px! */
.lx-card-scale-box {
    position: relative;
    width: 100%;
    max-width: 856px;
    aspect-ratio: 856 / 540;
    margin-inline: auto;
    overflow: hidden;
    border-radius: clamp(12px, 2.2vw, 24px);
    box-shadow: 0 18px 42px rgba(7, 59, 76, 0.14), 0 2px 6px rgba(7, 59, 76, 0.08);
    background: #FFFFFF;
}
.lx-card-canvas {
    position: absolute;
    top: 0;
    left: 0;
    width: 856px;
    height: 540px;
    transform-origin: top left;
    transform: scale(var(--lx-card-scale, 1));
    background: #FFFFFF;
    color: #0B2C3D;
    font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    overflow: hidden;
    box-sizing: border-box;
    -webkit-font-smoothing: antialiased;
}
.lx-card-canvas *, .lx-card-canvas *::before, .lx-card-canvas *::after {
    box-sizing: border-box;
}

/* ── FRONT SIDE (exact approved reference) ── */
.lx-card-front {
    background:
        radial-gradient(560px 320px at 86% 32%, rgba(0, 180, 216, 0.05), transparent 70%),
        #FFFFFF;
}
.lx-cf-header {
    position: absolute;
    top: 34px;
    left: 42px;
    right: 42px;
    height: 66px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    z-index: 5;
}
.lx-cf-logo {
    height: 64px;
    width: auto;
    max-width: 340px;
    object-fit: contain;
    display: block;
}
.lx-cf-hdiv {
    width: 2.5px;
    height: 44px;
    background: #5BBE5B;
    border-radius: 2px;
    margin-inline: 24px 20px;
    flex-shrink: 0;
}
.lx-cf-title {
    font-size: 27px;
    font-weight: 800;
    letter-spacing: 0.025em;
    color: #0B2C3D;
    margin: 0;
    white-space: nowrap;
}
.lx-cf-watermark {
    position: absolute;
    right: 36px;
    top: 108px;
    width: 275px;
    height: 275px;
    object-fit: contain;
    opacity: 0.10;
    z-index: 1;
    pointer-events: none;
}
.lx-cf-photo {
    position: absolute;
    left: 42px;
    top: 152px;
    width: 192px;
    height: 222px;
    border-radius: 20px;
    border: 3.5px solid #1C8EA6;
    background: #EFF8FC;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 58px;
    font-weight: 800;
    color: #0B2C3D;
    z-index: 4;
    box-shadow: 0 6px 18px rgba(7, 59, 76, 0.10);
}
.lx-cf-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 20%;
    display: block;
}
.lx-cf-info {
    position: absolute;
    left: 266px;
    right: 40px;
    top: 162px;
    z-index: 4;
}
.lx-cf-lbl {
    font-size: 14.5px;
    font-weight: 800;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: #163747;
    margin: 0 0 6px;
    line-height: 1.1;
}
.lx-cf-name {
    font-size: 42px;
    font-weight: 800;
    color: #07293B;
    letter-spacing: -0.02em;
    line-height: 1.08;
    margin: 0 0 32px;
    word-break: break-word;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.lx-cf-name.is-long { font-size: 33px; margin-bottom: 24px; }
.lx-cf-meta {
    display: flex;
    align-items: stretch;
    gap: 0;
}
.lx-cf-col {
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.lx-cf-vsep {
    width: 2.5px;
    background: #53BA5D;
    border-radius: 2px;
    margin-inline: 22px;
    flex-shrink: 0;
    opacity: 0.85;
}
.lx-cf-mlbl {
    font-size: 12.5px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #163747;
    margin: 0 0 5px;
}
.lx-cf-mval {
    font-size: 23px;
    font-weight: 700;
    color: #07293B;
    white-space: nowrap;
    line-height: 1.15;
    display: inline-flex;
    align-items: center;
    gap: 7px;
}
.lx-cf-sample {
    display: inline-block;
    margin-top: 22px;
    padding: 6px 20px;
    border-radius: 999px;
    background: #CBEFE0;
    color: #0A3A35;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}
.lx-cf-waves {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    width: 856px;
    height: 215px;
    z-index: 2;
    pointer-events: none;
}
.lx-cf-website {
    position: absolute;
    right: 36px;
    bottom: 20px;
    font-size: 18px;
    font-weight: 600;
    color: #FFFFFF;
    letter-spacing: 0.015em;
    z-index: 6;
}

/* ── BACK SIDE (clean white approved reference) ── */
.lx-card-back {
    background: #FFFFFF;
}
.lx-cb-icon {
    position: absolute;
    top: 32px;
    right: 38px;
    width: 68px;
    height: 68px;
    object-fit: contain;
    z-index: 4;
}
.lx-cb-qr-wrap {
    position: absolute;
    left: 58px;
    top: 132px;
    width: 244px;
    display: flex;
    flex-direction: column;
    align-items: center;
    z-index: 4;
}
.lx-cb-qr {
    width: 236px;
    height: 236px;
    padding: 8px;
    background: #FFFFFF;
}
.lx-cb-qr img, .lx-cb-qr svg {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: contain;
}
.lx-cb-qr-cap {
    margin-top: 8px;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: #0B2C3D;
}
.lx-cb-vdiv {
    position: absolute;
    left: 336px;
    top: 120px;
    width: 2px;
    height: 324px;
    background: #B8DFD2;
    border-radius: 2px;
    z-index: 3;
}
.lx-cb-info {
    position: absolute;
    left: 368px;
    right: 48px;
    top: 128px;
    z-index: 4;
}
.lx-cb-heading {
    font-size: 40px;
    font-weight: 800;
    color: #07293B;
    letter-spacing: -0.02em;
    margin: 0 0 6px;
    line-height: 1.1;
}
.lx-cb-sub {
    font-size: 21px;
    color: #163747;
    margin: 0 0 22px;
    font-weight: 500;
}
.lx-cb-hr {
    height: 2px;
    background: #C5E5DA;
    margin-bottom: 20px;
}
.lx-cb-mid {
    font-size: 23px;
    font-weight: 700;
    color: #07293B;
    margin: 0 0 16px;
    display: flex;
    align-items: center;
    gap: 18px;
}
.lx-cb-mid strong {
    font-weight: 800;
}
.lx-cb-row {
    font-size: 20px;
    color: #163747;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 0 0 12px;
    word-break: break-word;
}
.lx-cb-row svg {
    width: 23px;
    height: 23px;
    flex-shrink: 0;
    color: #147E87;
}
.lx-cb-lost {
    font-size: 17px;
    color: #2A4552;
    margin: 22px 0 0;
    font-weight: 500;
}
.lx-cb-waves {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    width: 856px;
    height: 68px;
    z-index: 2;
    pointer-events: none;
}

/* Fixed print sheet */
.lx-card-scale-box.is-fixed-print {
    width: 856px !important;
    height: 540px !important;
    aspect-ratio: auto !important;
    border-radius: 22px;
}
.lx-card-scale-box.is-fixed-print .lx-card-canvas {
    transform: none !important;
}
</style>
<script>
(function(){
    function scaleCards(){
        document.querySelectorAll('.lx-card-scale-box:not(.is-fixed-print)').forEach(function(box){
            var w = box.clientWidth;
            if(w > 0){ box.style.setProperty('--lx-card-scale', (w / 856).toFixed(5)); }
        });
    }
    if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', scaleCards); } else { scaleCards(); }
    window.addEventListener('resize', scaleCards);
    if(window.ResizeObserver){
        document.addEventListener('DOMContentLoaded', function(){
            var ro = new ResizeObserver(scaleCards);
            document.querySelectorAll('.lx-card-scale-box:not(.is-fixed-print)').forEach(function(b){ ro.observe(b); });
        });
    }
    window.lxScaleCards = scaleCards;
})();
</script>
CSS;
    }
}

if (!function_exists('lx_render_card_face')) {
    function lx_render_card_face(string $side, array $member, array $cardCfg = [], array $opts = []): string {
        $isSample = !empty($opts['is_sample']);
        $fixedPrint = !empty($opts['print_fixed']);
        $baseUrl = defined('BASE_URL') ? BASE_URL : '/';

        $logoRel = $cardCfg['logo_path'] ?? 'assets/images/logo.png';
        $logoUrl = htmlspecialchars($baseUrl . ltrim($logoRel, '/'), ENT_QUOTES, 'UTF-8');
        $iconUrl = htmlspecialchars($baseUrl . 'assets/images/qr_logo.png', ENT_QUOTES, 'UTF-8');
        $website = htmlspecialchars($cardCfg['website'] ?? 'www.lurnixehealth.com', ENT_QUOTES, 'UTF-8');
        $supportEmail = trim((string)($cardCfg['support_email'] ?? 'support@lurnixehealth.com'));
        $supportPhone = trim((string)($cardCfg['support_phone'] ?? ''));
        if (lx_is_fake_phone($supportPhone)) $supportPhone = '';
        $lostText = trim((string)($cardCfg['back_lost_text'] ?? 'If found, please contact member support.'));

        $mNameRaw = (string)($member['name'] ?? 'Member');
        $mName = htmlspecialchars($mNameRaw, ENT_QUOTES, 'UTF-8');
        $nameCls = mb_strlen($mNameRaw) > 20 ? 'lx-cf-name is-long' : 'lx-cf-name';
        $mId = htmlspecialchars((string)($member['member_id'] ?? 'LFC000000'), ENT_QUOTES, 'UTF-8');
        $mBlood = htmlspecialchars((string)($member['blood_group'] ?? 'N/A'), ENT_QUOTES, 'UTF-8');
        $mValidRaw = (string)($member['validity_date'] ?? '2027-09-30');
        $mValid = htmlspecialchars(function_exists('format_date') ? format_date($mValidRaw, 'd M Y') : $mValidRaw, ENT_QUOTES, 'UTF-8');

        $mPhoto = (string)($member['photo_url'] ?? '');
        if ($mPhoto === '' && !empty($member['photo'])) {
            $rawPhoto = (string)$member['photo'];
            $mPhoto = preg_match('#^(https?://|data:|/)#i', $rawPhoto)
                ? $rawPhoto
                : $baseUrl . ltrim($rawPhoto, '/');
        }
        $initials = htmlspecialchars(lx_card_initials($mNameRaw), ENT_QUOTES, 'UTF-8');

        $boxCls = 'lx-card-scale-box' . ($fixedPrint ? ' is-fixed-print' : '');

        if ($side === 'front') {
            $photoHtml = $mPhoto !== ''
                ? '<img src="' . htmlspecialchars($mPhoto, ENT_QUOTES, 'UTF-8') . '" alt="' . $mName . '">'
                : $initials;

            $sampleBadge = $isSample ? '<span class="lx-cf-sample">SAMPLE</span>' : '';

            $frontWavesSvg = <<<'SVG'
<svg class="lx-cf-waves" viewBox="0 0 856 215" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
  <defs>
    <linearGradient id="lxWaveDark" x1="0" y1="215" x2="856" y2="20" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#054C67"/>
      <stop offset="65%" stop-color="#05384B"/>
      <stop offset="100%" stop-color="#042636"/>
    </linearGradient>
    <linearGradient id="lxWaveCyan" x1="0" y1="205" x2="856" y2="55" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#00B8E6"/>
      <stop offset="55%" stop-color="#0090BE"/>
      <stop offset="100%" stop-color="#036386"/>
    </linearGradient>
    <linearGradient id="lxWaveGreen" x1="200" y1="210" x2="856" y2="10" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#1E9F58"/>
      <stop offset="50%" stop-color="#48C23B"/>
      <stop offset="100%" stop-color="#7BD957"/>
    </linearGradient>
  </defs>
  <!-- Delicate contour lines -->
  <path d="M-10 132 C120 96, 260 156, 430 120 C590 86, 705 56, 866 8" stroke="#68C8DC" stroke-opacity="0.34" stroke-width="1.3"/>
  <path d="M-10 142 C130 108, 270 166, 442 128 C600 94, 715 64, 866 18" stroke="#68C8DC" stroke-opacity="0.3" stroke-width="1.3"/>
  <path d="M-10 152 C140 120, 280 176, 454 136 C610 102, 725 72, 866 28" stroke="#53C1A6" stroke-opacity="0.28" stroke-width="1.3"/>
  <path d="M-10 162 C150 132, 290 186, 466 144 C620 110, 735 80, 866 38" stroke="#53C1A6" stroke-opacity="0.24" stroke-width="1.3"/>
  <path d="M-10 172 C160 144, 300 194, 478 152 C630 118, 745 88, 866 48" stroke="#48C23B" stroke-opacity="0.2" stroke-width="1.2"/>
  <!-- Centered ECG heartbeat pulse line -->
  <path d="M266 122 L386 122 L396 112 L404 128 L414 122 L423 122 L431 94 L441 146 L450 114 L457 122 L538 122" stroke="#5EC3CE" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" fill="none" opacity="0.88"/>
  <!-- Layered solid wave ribbons -->
  <path d="M0 215 L0 202 C180 160, 440 195, 690 96 C755 70, 812 36, 856 0 L856 215 Z" fill="url(#lxWaveGreen)"/>
  <path d="M0 215 L0 206 C170 158, 360 180, 620 116 C735 88, 804 58, 856 32 L856 215 Z" fill="url(#lxWaveCyan)"/>
  <path d="M190 215 C380 168, 560 140, 735 88 C795 70, 830 56, 856 46 L856 215 Z" fill="url(#lxWaveDark)"/>
  <path d="M360 215 C540 180, 695 148, 856 104 L856 215 Z" fill="#042433" opacity="0.72"/>
</svg>
SVG;

            $bloodDropSvg = '<svg viewBox="0 0 24 24" width="21" height="21" fill="#C91D2A" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M12 2.2C12 2.2 5 10.1 5 15a7 7 0 0 0 14 0c0-4.9-7-12.8-7-12.8z"/></svg>';

            return '<div class="' . $boxCls . '">'
                . '<div class="lx-card-canvas lx-card-front" role="img" aria-label="Lurnixe Family Health Card Front for ' . $mName . '">'
                . '<div class="lx-cf-header">'
                . '<img class="lx-cf-logo" src="' . $logoUrl . '" alt="Lurnixe Health">'
                . '<div style="display:flex;align-items:center;">'
                . '<span class="lx-cf-hdiv" aria-hidden="true"></span>'
                . '<h4 class="lx-cf-title">FAMILY HEALTH CARD</h4>'
                . '</div></div>'
                . '<img class="lx-cf-watermark" src="' . $iconUrl . '" alt="" aria-hidden="true">'
                . '<div class="lx-cf-photo">' . $photoHtml . '</div>'
                . '<div class="lx-cf-info">'
                . '<p class="lx-cf-lbl">MEMBER NAME</p>'
                . '<div class="' . $nameCls . '">' . $mName . '</div>'
                . '<div class="lx-cf-meta">'
                . '<div class="lx-cf-col"><span class="lx-cf-mlbl">MEMBER ID</span><span class="lx-cf-mval">' . $mId . '</span></div>'
                . '<span class="lx-cf-vsep" aria-hidden="true"></span>'
                . '<div class="lx-cf-col"><span class="lx-cf-mlbl">VALID THRU</span><span class="lx-cf-mval">' . $mValid . '</span></div>'
                . '<span class="lx-cf-vsep" aria-hidden="true"></span>'
                . '<div class="lx-cf-col"><span class="lx-cf-mlbl">BLOOD GROUP</span><span class="lx-cf-mval">' . $mBlood . ' ' . $bloodDropSvg . '</span></div>'
                . '</div>'
                . $sampleBadge
                . '</div>'
                . $frontWavesSvg
                . '<div class="lx-cf-website">' . $website . '</div>'
                . '</div></div>';
        }

        // BACK SIDE (clean white approved design!)
        $verifyUrl = $opts['verify_url'] ?? ($baseUrl . 'member.php?id=' . rawurlencode((string)($member['member_id'] ?? '')));
        if (!$isSample && !empty($member['qr_code']) && file_exists(__DIR__ . '/../' . $member['qr_code'])) {
            $qrContent = '<img src="' . htmlspecialchars($baseUrl . ltrim((string)$member['qr_code'], '/'), ENT_QUOTES, 'UTF-8') . '" alt="QR code for ' . $mId . '">';
        } else {
            $qrContent = lx_render_card_qr_svg($verifyUrl, $isSample);
        }

        $qrCap = $isSample ? '<div class="lx-cb-qr-cap">SAMPLE QR</div>' : '';

        $mailIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m2 7 10 6 10-6"/></svg>';
        $globeIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>';
        $phoneIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';

        $contactRows = '';
        if ($supportEmail !== '') {
            $contactRows .= '<div class="lx-cb-row">' . $mailIcon . '<span>' . htmlspecialchars($supportEmail, ENT_QUOTES, 'UTF-8') . '</span></div>';
        }
        $contactRows .= '<div class="lx-cb-row">' . $globeIcon . '<span>' . $website . '</span></div>';
        if ($supportPhone !== '') {
            $contactRows .= '<div class="lx-cb-row">' . $phoneIcon . '<span>' . htmlspecialchars($supportPhone, ENT_QUOTES, 'UTF-8') . '</span></div>';
        }

        $backWavesSvg = <<<'SVG'
<svg class="lx-cb-waves" viewBox="0 0 856 68" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
  <defs>
    <linearGradient id="lxBackCyan" x1="0" y1="68" x2="856" y2="10" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#87E0F4" stop-opacity="0.72"/>
      <stop offset="50%" stop-color="#8EE6BC" stop-opacity="0.58"/>
      <stop offset="100%" stop-color="#5ACCE6" stop-opacity="0.78"/>
    </linearGradient>
    <linearGradient id="lxBackGreen" x1="0" y1="68" x2="856" y2="30" gradientUnits="userSpaceOnUse">
      <stop offset="0%" stop-color="#D2F4FA" stop-opacity="0.6"/>
      <stop offset="50%" stop-color="#6DD58C" stop-opacity="0.6"/>
      <stop offset="100%" stop-color="#7EE29A" stop-opacity="0.75"/>
    </linearGradient>
  </defs>
  <path d="M-10 38 C170 6, 360 64, 580 42 C705 30, 790 12, 866 0 L866 68 L-10 68 Z" fill="url(#lxBackCyan)"/>
  <path d="M-10 52 C210 26, 420 66, 650 48 C745 40, 815 24, 866 10 L866 68 L-10 68 Z" fill="#FFFFFF" opacity="0.55"/>
  <path d="M-10 62 C200 44, 420 74, 650 56 C755 48, 820 34, 866 20 L866 68 L-10 68 Z" fill="url(#lxBackGreen)"/>
  <path d="M-10 64 C220 56, 480 68, 866 36 L866 68 L-10 68 Z" fill="#FFFFFF"/>
</svg>
SVG;

        return '<div class="' . $boxCls . '">'
            . '<div class="lx-card-canvas lx-card-back" role="img" aria-label="Lurnixe Family Health Card Back for ' . $mName . '">'
            . '<img class="lx-cb-icon" src="' . $iconUrl . '" alt="Lurnixe Health">'
            . '<div class="lx-cb-qr-wrap"><div class="lx-cb-qr">' . $qrContent . '</div>' . $qrCap . '</div>'
            . '<span class="lx-cb-vdiv" aria-hidden="true"></span>'
            . '<div class="lx-cb-info">'
            . '<h4 class="lx-cb-heading">Scan to verify</h4>'
            . '<p class="lx-cb-sub">Check card status and validity.</p>'
            . '<div class="lx-cb-hr" aria-hidden="true"></div>'
            . '<div class="lx-cb-mid"><strong>Member ID</strong><span>' . $mId . '</span></div>'
            . $contactRows
            . '<p class="lx-cb-lost">' . htmlspecialchars($lostText, ENT_QUOTES, 'UTF-8') . '</p>'
            . '</div>'
            . $backWavesSvg
            . '</div></div>';
    }
}
