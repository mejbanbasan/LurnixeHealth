<?php
/**
 * Lurnixe Health - Single Shared CR80 Health Card Renderer
 * Standard ID-1 proportions: 85.60mm x 53.98mm (~1011 x 638 px @ 300 DPI)
 *
 * Concepts:
 *  - concept_a: Premium Medical White
 *  - concept_b: Premium Blue & Green
 *  - concept_c: Modern Minimal Health ID
 *
 * Used identically across Homepage, Health Card page, Card Designer,
 * Card Management, and admin/generate-card.php (Print / PNG / PDF).
 */

if (!function_exists('lx_card_concepts_meta')) {
    function lx_card_concepts_meta(): array {
        return [
            'concept_a' => [
                'name' => 'Premium Medical White',
                'short' => 'Medical White',
                'tag' => 'Concept A',
                'description' => 'Clean porcelain white face with deep medical navy typography, subtle green-blue bar, crisp photo slot, and high print clarity.',
            ],
            'concept_b' => [
                'name' => 'Premium Blue & Green',
                'short' => 'Blue & Green',
                'tag' => 'Concept B',
                'description' => 'Strong healthcare blue & teal geometric frame with controlled green accent and a crisp white member details panel.',
            ],
            'concept_c' => [
                'name' => 'Modern Minimal Health ID',
                'short' => 'Minimal ID',
                'tag' => 'Concept C',
                'description' => 'Understated corporate ID styling with fine architectural lines, vertical brand edge stripe, and maximum readability.',
            ],
        ];
    }
}

if (!function_exists('lx_sample_qr_svg')) {
    function lx_sample_qr_svg(string $color = '#073B4C'): string {
        $c = htmlspecialchars($color, ENT_QUOTES, 'UTF-8');
        // Clearly illustrative, non-scannable decorative grid for public/designer samples
        return '<svg viewBox="0 0 29 29" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="width:100%;height:100%;display:block;">'
            . '<rect width="29" height="29" fill="#FFFFFF"/>'
            . '<path fill="' . $c . '" d="M1 1h8v8H1zm2 2v4h4V3zm1 1h2v2H4z'
            . 'M20 1h8v8h-8zm2 2v4h4V3zm1 1h2v2h-2z'
            . 'M1 20h8v8H1zm2 2v4h4v-4zm1 1h2v2H4z'
            . 'M11 2h2v2h-2zm4 1h2v3h-2zm-3 3h3v2h-3zm5 1h2v2h-2z'
            . 'M2 11h3v2H2zm5 0h2v4H7zm3 1h4v2h-4zm6 0h3v3h-3zm5 0h6v2h-6z'
            . 'M1 15h4v2H1zm6 2h2v2H7zm4-1h3v3h-3zm5 1h3v2h-3zm6-1h4v3h-4z'
            . 'M11 21h3v2h-3zm5 0h2v4h-2zm4 1h3v3h-3zm5 0h3v5h-3z'
            . 'M11 25h4v3h-4zm7 1h4v2h-4z"/></svg>';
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

if (!function_exists('lx_render_card_styles')) {
    function lx_render_card_styles(): string {
        static $printed = false;
        if ($printed) return '';
        $printed = true;
        return <<<'CSS'
<style id="lx-cr80-shared-styles">
.lx-cr80 {
    --c-primary: #073B4C;
    --c-secondary: #126C87;
    --c-accent: #20AD68;
    --c-teal: #008F83;
    --c-ink: #102F3A;
    --c-muted: #506873;
    position: relative;
    width: 100%;
    aspect-ratio: 85.6 / 53.98;
    border-radius: 14px;
    overflow: hidden;
    font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    box-sizing: border-box;
    box-shadow: 0 18px 42px rgba(7, 59, 76, 0.16), 0 2px 6px rgba(7, 59, 76, 0.08);
    border: 1px solid rgba(7, 59, 76, 0.12);
    background: #FFFFFF;
    color: var(--c-ink);
    line-height: 1.25;
}
.lx-cr80 *, .lx-cr80 *::before, .lx-cr80 *::after { box-sizing: border-box; }
.lx-cr80-inner {
    position: relative;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 4.5% 5.2%;
    z-index: 2;
}
.lx-cr80-logo {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 0;
    flex: 0 1 46%;
}
.lx-cr80-logo img {
    height: auto;
    max-height: 28px;
    width: 100%;
    max-width: 128px;
    object-fit: contain;
    object-position: left center;
    display: block;
}
.lx-cr80-title-wrap {
    text-align: right;
    flex: 0 1 52%;
    min-width: 0;
}
.lx-cr80-title {
    font-size: clamp(7.5px, 0.78vw, 12px);
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin: 0;
    line-height: 1.12;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.lx-cr80-sub {
    font-size: clamp(5.5px, 0.58vw, 8.5px);
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin: 2px 0 0;
    opacity: 0.78;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.lx-cr80-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.lx-cr80-body {
    display: flex;
    align-items: center;
    gap: 4%;
    margin-block: auto;
    padding-block: 2%;
}
.lx-cr80-photo {
    width: 21%;
    aspect-ratio: 4 / 4.6;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
    background: #EFF8FC;
    border: 2px solid #D7E7ED;
    display: grid;
    place-items: center;
    color: var(--c-primary);
    font-weight: 800;
    font-size: clamp(14px, 3vw, 24px);
    letter-spacing: 0.02em;
}
.lx-cr80-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 20%;
    display: block;
}
.lx-cr80-fields {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: clamp(5px, 1.2vw, 10px);
}
.lx-cr80-lbl {
    display: block;
    font-size: clamp(6.5px, 1vw, 8.5px);
    font-weight: 700;
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--c-muted);
    margin-bottom: 1px;
}
.lx-cr80-name {
    font-size: clamp(10.5px, 1.1vw, 18px);
    font-weight: 800;
    color: var(--c-primary);
    letter-spacing: -0.02em;
    line-height: 1.15;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.lx-cr80-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 4px clamp(8px, 1.2vw, 20px);
}
.lx-cr80-val {
    font-size: clamp(8px, 0.8vw, 12px);
    font-weight: 700;
    color: var(--c-ink);
    display: block;
    white-space: nowrap;
}
.lx-cr80-val.is-mono {
    font-family: ui-monospace, 'Cascadia Mono', Consolas, monospace;
    letter-spacing: 0.03em;
}
.lx-cr80-qr-mini {
    width: 18%;
    max-width: 78px;
    flex-shrink: 0;
    background: #FFFFFF;
    border: 1px solid #D8E5EA;
    border-radius: 8px;
    padding: 4px;
    text-align: center;
}
.lx-cr80-qr-mini span {
    display: block;
    font-size: 6px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--c-muted);
    margin-top: 2px;
}
.lx-cr80-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-top: 2.2%;
    border-top: 1px solid rgba(7, 59, 76, 0.12);
    font-size: clamp(7px, 1.15vw, 9.5px);
    font-weight: 600;
    color: var(--c-muted);
}
.lx-cr80-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: clamp(6.5px, 1vw, 8.5px);
}
.lx-cr80-status.is-active { background: #E9F8F1; color: #087C55; }
.lx-cr80-status.is-expired { background: #FFF4E5; color: #9A5B04; }
.lx-cr80-status.is-suspended { background: #EFF8FC; color: #126C87; }
.lx-cr80-status.is-deactivated { background: #FEF2F2; color: #B42318; }
.lx-cr80-sample-mark {
    position: absolute;
    top: 10px;
    right: 12px;
    font-size: 6.5px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 2px 6px;
    border-radius: 999px;
    background: rgba(7, 59, 76, 0.08);
    color: var(--c-primary);
    z-index: 4;
}

/* ── CONCEPT A: PREMIUM MEDICAL WHITE ── */
.lx-cr80-concept_a.lx-cr80-front {
    background: linear-gradient(155deg, #FFFFFF 0%, #F7FAFB 100%);
}
.lx-cr80-concept_a.lx-cr80-front::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 6px;
    background: linear-gradient(90deg, var(--c-primary) 0%, var(--c-secondary) 55%, var(--c-accent) 100%);
    z-index: 3;
}
.lx-cr80-concept_a.lx-cr80-front::after {
    content: '';
    position: absolute;
    right: -14%;
    bottom: -36%;
    width: 56%;
    height: 88%;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(32, 173, 104, 0.08) 0%, transparent 70%);
    pointer-events: none;
}
.lx-cr80-concept_a .lx-cr80-title { color: var(--c-primary); }

/* ── CONCEPT B: PREMIUM BLUE & GREEN ── */
.lx-cr80-concept_b.lx-cr80-front {
    background: linear-gradient(135deg, var(--c-primary) 0%, var(--c-secondary) 68%, var(--c-teal) 100%);
    color: #FFFFFF;
    border-color: rgba(255, 255, 255, 0.14);
}
.lx-cr80-concept_b.lx-cr80-front::before {
    content: '';
    position: absolute;
    top: 0; right: 0; bottom: 0;
    width: 6px;
    background: var(--c-accent);
    z-index: 3;
}
.lx-cr80-concept_b .lx-cr80-logo-chip {
    background: #FFFFFF;
    padding: 3px 7px;
    border-radius: 6px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
    max-width: 44%;
}
.lx-cr80-concept_b .lx-cr80-logo-chip img {
    max-height: 22px;
}
.lx-cr80-concept_b .lx-cr80-title { color: #FFFFFF; }
.lx-cr80-concept_b .lx-cr80-sub { color: #C9F2DE; opacity: 1; }
.lx-cr80-concept_b .lx-cr80-body-panel {
    background: rgba(255, 255, 255, 0.96);
    border-radius: 10px;
    padding: 3.2% 3.8%;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.16);
}
.lx-cr80-concept_b .lx-cr80-foot {
    border-top-color: rgba(255, 255, 255, 0.2);
    color: rgba(255, 255, 255, 0.9);
}
.lx-cr80-concept_b .lx-cr80-sample-mark {
    background: rgba(255, 255, 255, 0.2);
    color: #FFFFFF;
}

/* ── CONCEPT C: MODERN MINIMAL HEALTH ID ── */
.lx-cr80-concept_c.lx-cr80-front {
    background:
        linear-gradient(to right, rgba(7, 59, 76, 0.03) 1px, transparent 1px) 0 0 / 22px 22px,
        linear-gradient(to bottom, rgba(7, 59, 76, 0.03) 1px, transparent 1px) 0 0 / 22px 22px,
        #F7FAFB;
}
.lx-cr80-concept_c.lx-cr80-front::before {
    content: '';
    position: absolute;
    top: 0; bottom: 0; left: 0;
    width: 11px;
    background: linear-gradient(180deg, var(--c-primary) 0%, var(--c-teal) 55%, var(--c-accent) 100%);
    z-index: 3;
}
.lx-cr80-concept_c.lx-cr80-front .lx-cr80-inner { padding-left: 7%; }
.lx-cr80-concept_c .lx-cr80-title { color: var(--c-secondary); }
.lx-cr80-concept_c .lx-cr80-photo {
    border-radius: 50%;
    aspect-ratio: 1 / 1;
    width: 19%;
    border: 3px solid #FFFFFF;
    box-shadow: 0 4px 14px rgba(7, 59, 76, 0.14);
}
.lx-cr80-concept_c .lx-cr80-foot {
    border-top: 2px solid var(--c-primary);
}

/* ── BACK SIDE (SHARED CLEAN STRUCTURE, CONCEPT ACCENTS) ── */
.lx-cr80-back {
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.lx-cr80-back-bar {
    width: 100%;
    padding: 2.6% 5.2%;
    background: var(--c-primary);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: clamp(7.5px, 1.3vw, 10px);
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.lx-cr80-concept_b .lx-cr80-back-bar {
    background: linear-gradient(90deg, var(--c-primary) 0%, var(--c-secondary) 70%, var(--c-accent) 100%);
}
.lx-cr80-concept_c .lx-cr80-back-bar {
    background: #F0F6F8;
    color: var(--c-primary);
    border-bottom: 2px solid var(--c-accent);
}
.lx-cr80-back-grid {
    flex: 1;
    display: grid;
    grid-template-columns: 34% 1fr;
    gap: 5%;
    padding: 4% 5.2%;
    align-items: center;
}
.lx-cr80-back-qr-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 8px;
    border: 1.5px solid #D8E5EA;
    border-radius: 10px;
    background: #FFFFFF;
}
.lx-cr80-back-qr-img {
    width: 100%;
    max-width: 112px;
    aspect-ratio: 1 / 1;
}
.lx-cr80-back-qr-img img, .lx-cr80-back-qr-img svg {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}
.lx-cr80-back-qr-lbl {
    font-size: clamp(6.5px, 1vw, 8px);
    font-weight: 800;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--c-primary);
    margin-top: 5px;
}
.lx-cr80-back-info {
    display: flex;
    flex-direction: column;
    gap: clamp(5px, 1.1vw, 9px);
    min-width: 0;
}
.lx-cr80-back-info h5 {
    font-size: clamp(8.5px, 1.45vw, 11.5px);
    font-weight: 800;
    color: var(--c-primary);
    margin: 0;
}
.lx-cr80-back-info p {
    font-size: clamp(6.8px, 1.05vw, 9px);
    color: var(--c-muted);
    margin: 0;
    line-height: 1.42;
}
.lx-cr80-back-support {
    background: #F7FAFB;
    border: 1px solid #DCE8EC;
    border-radius: 8px;
    padding: 7px 9px;
    display: grid;
    gap: 3px;
    font-size: clamp(6.8px, 1.05vw, 9px);
    color: var(--c-ink);
    font-weight: 600;
}
.lx-cr80-back-support div {
    display: flex;
    align-items: center;
    gap: 6px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.lx-cr80-back-foot {
    padding: 2.2% 5.2% 3.2%;
    border-top: 1px solid #E2ECEF;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: clamp(6.5px, 1vw, 8.5px);
    color: var(--c-muted);
    font-weight: 600;
}

/* Fixed 300-DPI-ratio print canvas override inside generate-card.php */
.lx-cr80.is-print-fixed {
    width: 856px !important;
    height: 540px !important;
    aspect-ratio: auto !important;
    border-radius: 20px;
}
.lx-cr80.is-print-fixed .lx-cr80-title { font-size: 16px; }
.lx-cr80.is-print-fixed .lx-cr80-sub { font-size: 10px; }
.lx-cr80.is-print-fixed .lx-cr80-logo img { height: 46px; max-height: 46px; max-width: 210px; width: auto; }
.lx-cr80.is-print-fixed .lx-cr80-photo { font-size: 38px; border-radius: 14px; }
.lx-cr80.is-print-fixed .lx-cr80-lbl { font-size: 10.5px; }
.lx-cr80.is-print-fixed .lx-cr80-name { font-size: 27px; }
.lx-cr80.is-print-fixed .lx-cr80-val { font-size: 18px; }
.lx-cr80.is-print-fixed .lx-cr80-fields { gap: 14px; }
.lx-cr80.is-print-fixed .lx-cr80-foot { font-size: 12px; }
.lx-cr80.is-print-fixed .lx-cr80-status { font-size: 11px; padding: 4px 12px; }
.lx-cr80.is-print-fixed .lx-cr80-back-bar { font-size: 13px; }
.lx-cr80.is-print-fixed .lx-cr80-back-qr-img { max-width: 190px; }
.lx-cr80.is-print-fixed .lx-cr80-back-qr-lbl { font-size: 11px; }
.lx-cr80.is-print-fixed .lx-cr80-back-info { gap: 14px; }
.lx-cr80.is-print-fixed .lx-cr80-back-info h5 { font-size: 16px; }
.lx-cr80.is-print-fixed .lx-cr80-back-info p { font-size: 12.5px; }
.lx-cr80.is-print-fixed .lx-cr80-back-support { font-size: 12.5px; padding: 12px 14px; gap: 6px; }
.lx-cr80.is-print-fixed .lx-cr80-back-foot { font-size: 11px; }
</style>
CSS;
    }
}

if (!function_exists('lx_render_card_face')) {
    function lx_render_card_face(string $side, array $member, array $cardCfg, array $opts = []): string {
        $concept = $opts['concept'] ?? ($cardCfg['template'] ?? 'concept_a');
        if (!in_array($concept, ['concept_a', 'concept_b', 'concept_c'], true)) {
            $concept = 'concept_a';
        }
        $isSample = !empty($opts['is_sample']);
        $isPrintFixed = !empty($opts['print_fixed']);
        $baseUrl = defined('BASE_URL') ? BASE_URL : '/';

        $primary = htmlspecialchars($cardCfg['primary_color'] ?? '#073B4C', ENT_QUOTES, 'UTF-8');
        $secondary = htmlspecialchars($cardCfg['secondary_color'] ?? '#126C87', ENT_QUOTES, 'UTF-8');
        $accent = htmlspecialchars($cardCfg['accent_color'] ?? '#20AD68', ENT_QUOTES, 'UTF-8');
        $styleVars = "--c-primary:{$primary};--c-secondary:{$secondary};--c-accent:{$accent};";

        $logoRel = $cardCfg['logo_path'] ?? 'assets/images/logo.png';
        $logoUrl = $baseUrl . ltrim($logoRel, '/');
        $heading = htmlspecialchars($cardCfg['heading'] ?? 'Family Health Card', ENT_QUOTES, 'UTF-8');
        $subLabel = htmlspecialchars($cardCfg['sub_label'] ?? 'Member ID Card', ENT_QUOTES, 'UTF-8');
        $website = htmlspecialchars($cardCfg['website'] ?? 'www.lurnixehealth.com', ENT_QUOTES, 'UTF-8');

        $mName = htmlspecialchars($member['name'] ?? 'Sample Member', ENT_QUOTES, 'UTF-8');
        $mId = htmlspecialchars($member['member_id'] ?? 'LFC000000', ENT_QUOTES, 'UTF-8');
        $mBlood = htmlspecialchars($member['blood_group'] ?? 'N/A', ENT_QUOTES, 'UTF-8');
        $mStatus = strtolower((string)($member['status'] ?? 'active'));
        if (!in_array($mStatus, ['active', 'expired', 'suspended', 'deactivated'], true)) {
            $mStatus = 'active';
        }
        $mValidRaw = $member['validity_date'] ?? '2027-12-31';
        $mValid = htmlspecialchars(function_exists('format_date') ? format_date($mValidRaw, 'd M Y') : $mValidRaw, ENT_QUOTES, 'UTF-8');
        $mEmerg = htmlspecialchars($member['emergency_mobile'] ?? '', ENT_QUOTES, 'UTF-8');
        $mPhoto = $member['photo_url'] ?? '';
        if ($mPhoto === '' && !empty($member['photo'])) {
            $mPhoto = $baseUrl . ltrim($member['photo'], '/');
        }
        $initials = htmlspecialchars(lx_card_initials($member['name'] ?? 'LH'), ENT_QUOTES, 'UTF-8');

        $qrImgUrl = $member['qr_url'] ?? '';
        if ($qrImgUrl === '' && !empty($member['qr_code']) && !$isSample) {
            $qrImgUrl = $baseUrl . ltrim($member['qr_code'], '/');
        }
        $qrHtml = $isSample || $qrImgUrl === ''
            ? lx_sample_qr_svg($cardCfg['primary_color'] ?? '#073B4C')
            : '<img src="' . htmlspecialchars($qrImgUrl, ENT_QUOTES, 'UTF-8') . '" alt="QR Code for ' . $mId . '">';

        $cls = "lx-cr80 lx-cr80-{$concept} lx-cr80-{$side}" . ($isPrintFixed ? ' is-print-fixed' : '');

        if ($side === 'front') {
            $logoInner = '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') . '" alt="Lurnixe Health">';
            $logoBlock = $concept === 'concept_b'
                ? '<div class="lx-cr80-logo lx-cr80-logo-chip">' . $logoInner . '</div>'
                : '<div class="lx-cr80-logo">' . $logoInner . '</div>';
            $headerInnerStyle = $isSample ? ' style="padding-top: 10px;"' : '';

            $photoHtml = '';
            if (!empty($cardCfg['show_photo'])) {
                $photoInner = $mPhoto !== ''
                    ? '<img src="' . htmlspecialchars($mPhoto, ENT_QUOTES, 'UTF-8') . '" alt="' . $mName . '">'
                    : $initials;
                $photoHtml = '<div class="lx-cr80-photo">' . $photoInner . '</div>';
            }

            $bloodHtml = !empty($cardCfg['show_blood_group'])
                ? '<div><span class="lx-cr80-lbl">Blood Group</span><span class="lx-cr80-val">' . $mBlood . '</span></div>'
                : '';

            $qrFrontHtml = !empty($cardCfg['show_qr_front'])
                ? '<div class="lx-cr80-qr-mini">' . $qrHtml . '<span>' . ($isSample ? 'Sample QR' : 'Verify') . '</span></div>'
                : '';

            $bodyContent = $photoHtml
                . '<div class="lx-cr80-fields">'
                . '<div><span class="lx-cr80-lbl">Member Name</span><div class="lx-cr80-name">' . $mName . '</div></div>'
                . '<div class="lx-cr80-meta">'
                . '<div><span class="lx-cr80-lbl">Member ID</span><span class="lx-cr80-val is-mono">' . $mId . '</span></div>'
                . '<div><span class="lx-cr80-lbl">Valid Thru</span><span class="lx-cr80-val">' . $mValid . '</span></div>'
                . $bloodHtml
                . '</div></div>'
                . $qrFrontHtml;

            $wrappedBody = $concept === 'concept_b'
                ? '<div class="lx-cr80-body lx-cr80-body-panel">' . $bodyContent . '</div>'
                : '<div class="lx-cr80-body">' . $bodyContent . '</div>';

            $sampleTag = $isSample ? '<span class="lx-cr80-sample-mark">Sample Preview</span>' : '';
            $famNote = !empty($cardCfg['show_family_note']) ? '<span>' . $website . '</span>' : '<span>CR80 Health ID</span>';

            return '<div class="' . $cls . '" style="' . $styleVars . '">'
                . $sampleTag
                . '<div class="lx-cr80-inner">'
                . '<div class="lx-cr80-top"' . $headerInnerStyle . '>' . $logoBlock
                . '<div class="lx-cr80-title-wrap"><p class="lx-cr80-title">' . $heading . '</p><p class="lx-cr80-sub">' . $subLabel . '</p></div>'
                . '</div>'
                . $wrappedBody
                . '<div class="lx-cr80-foot">'
                . '<span class="lx-cr80-status is-' . $mStatus . '">&#9679; ' . strtoupper($mStatus) . ($isSample ? ' (SAMPLE)' : '') . '</span>'
                . $famNote
                . '</div></div></div>';
        }

        // BACK FACE
        $sPhone = htmlspecialchars($cardCfg['support_phone'] ?? '', ENT_QUOTES, 'UTF-8');
        $sEmail = htmlspecialchars($cardCfg['support_email'] ?? '', ENT_QUOTES, 'UTF-8');
        $bInstr = htmlspecialchars($cardCfg['back_instructions'] ?? '', ENT_QUOTES, 'UTF-8');
        $bTerms = htmlspecialchars($cardCfg['card_terms'] ?? '', ENT_QUOTES, 'UTF-8');

        $supportRows = '';
        if ($sPhone !== '') $supportRows .= '<div>&#9742; ' . $sPhone . '</div>';
        if ($sEmail !== '') $supportRows .= '<div>&#9993; ' . $sEmail . '</div>';
        $supportRows .= '<div>&#127760; ' . $website . '</div>';

        return '<div class="' . $cls . '" style="' . $styleVars . '">'
            . '<div class="lx-cr80-back-bar"><span>' . $heading . '</span><span>ID: ' . $mId . ($isSample ? ' &bull; SAMPLE' : '') . '</span></div>'
            . '<div class="lx-cr80-back-grid">'
            . '<div class="lx-cr80-back-qr-box"><div class="lx-cr80-back-qr-img">' . $qrHtml . '</div>'
            . '<span class="lx-cr80-back-qr-lbl">' . ($isSample ? 'Sample QR Only' : 'Scan to Verify') . '</span></div>'
            . '<div class="lx-cr80-back-info">'
            . '<div><h5>Verification &amp; Use</h5><p>' . $bInstr . '</p></div>'
            . '<div class="lx-cr80-back-support">' . $supportRows . '</div>'
            . '<p>' . $bTerms . '</p>'
            . '</div></div>'
            . '<div class="lx-cr80-back-foot">'
            . '<span>' . ($mEmerg !== '' ? 'Emergency: ' . $mEmerg : 'Authorized Member ID Card') . '</span>'
            . '<span>' . ($isSample ? 'Illustrative Preview Only' : 'CR80 Standard &bull; 85.6 &times; 53.98 mm') . '</span>'
            . '</div></div>';
    }
}
