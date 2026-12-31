<?php
/**
 * Lurnixe Health Card System - Live QR Scanner Registry
 * June 2026 - Rebuilt from Scratch
 */
$page_title = "QR Scanner Portal";
$body_class = "scanner-page";
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* Custom style overrides for scanner page to make it feel like a premium mobile scanning app */
.scanner-container {
    max-width: 480px;
    margin: 0 auto;
    padding: 24px 16px 80px 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: calc(100vh - 136px);
}
.scanner-viewport-wrapper {
    position: relative;
    width: 100%;
    max-width: 290px !important;
    aspect-ratio: 1;
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 24px;
    background-color: #000000 !important; /* Force black background to prevent white boxes */
    background: #000000 !important;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
}
#reader {
    position: relative !important;
    width: 100% !important;
    height: 100% !important;
    border: none !important;
    background-color: transparent !important;
    background: transparent !important;
    z-index: 1 !important;
}
#reader video {
    position: relative !important;
    z-index: 2 !important;
    object-fit: cover !important;
    width: 100% !important;
    height: 100% !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    background-color: transparent !important;
    background: transparent !important;
    
    /* Hardware acceleration trigger without overriding library scaleX transforms */
    will-change: transform, opacity !important;
    backface-visibility: hidden !important;
    -webkit-backface-visibility: hidden !important;
}
/* Force all direct and nested child elements inside #reader to have transparent backgrounds and no borders/shadows */
#reader, #reader * {
    background: transparent !important;
    background-color: transparent !important;
    border: none !important;
    box-shadow: none !important;
}
.scanner-frame-overlay {
    position: absolute;
    top: 12%;
    left: 12%;
    right: 12%;
    bottom: 12%;
    border: 2px solid rgba(39, 174, 96, 0.3);
    border-radius: 16px;
    box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.65);
    z-index: 5;
    pointer-events: none;
}
.scanner-frame-overlay::before,
.scanner-frame-overlay::after,
.scanner-frame-overlay span::before,
.scanner-frame-overlay span::after {
    content: "";
    position: absolute;
    width: 24px;
    height: 24px;
    border-color: #27ae60 !important; /* glowing neon green corners */
    border-style: solid;
    z-index: 6;
}
/* Top-Left Corner */
.scanner-frame-overlay::before {
    top: -3px;
    left: -3px;
    border-width: 4px 0 0 4px;
    border-top-left-radius: 8px;
}
/* Top-Right Corner */
.scanner-frame-overlay::after {
    top: -3px;
    right: -3px;
    border-width: 4px 4px 0 0;
    border-top-right-radius: 8px;
}
/* Bottom-Left Corner */
.scanner-frame-overlay span::before {
    bottom: -3px;
    left: -3px;
    border-width: 0 0 4px 4px;
    border-bottom-left-radius: 8px;
}
/* Bottom-Right Corner */
.scanner-frame-overlay span::after {
    bottom: -3px;
    right: -3px;
    border-width: 0 4px 4px 0;
    border-bottom-right-radius: 8px;
}
.scanner-laser {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(to right, transparent, #27ae60, transparent);
    box-shadow: 0 0 12px #27ae60, 0 0 4px #27ae60;
    animation: scanning 2.5s linear infinite;
    z-index: 10;
    pointer-events: none;
}
@keyframes scanning {
    0% { top: 12%; }
    50% { top: 88%; }
    100% { top: 12%; }
}
.scanner-controls {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
}
.camera-select-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background-color: rgba(0, 0, 0, 0.05);
    color: var(--primary-blue);
    border: 1px solid rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    transition: all 0.2s ease;
    cursor: pointer;
}
.camera-select-btn:active {
    background-color: rgba(0, 0, 0, 0.1);
}
@media (max-width: 991.98px) {
    .camera-select-btn {
        background-color: rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }
    .camera-select-btn:active {
        background-color: rgba(255, 255, 255, 0.2) !important;
    }
}

/* File Upload Section */
.scanner-upload-section {
    width: 100%;
    max-width: 290px;
    margin-top: 10px;
    display: flex;
    justify-content: center;
}
.scanner-upload-btn {
    width: 100%;
    padding: 12px 24px;
    background: rgba(39, 174, 96, 0.08);
    color: #27ae60;
    border: 1.5px dashed #27ae60;
    border-radius: 16px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}
.scanner-upload-btn:hover {
    background: rgba(39, 174, 96, 0.12);
}
.scanner-upload-btn:active {
    transform: scale(0.98);
}
@media (max-width: 991.98px) {
    .scanner-upload-btn {
        background: rgba(39, 174, 96, 0.15);
        color: #2ecc71;
        border-color: #2ecc71;
    }
}

/* Center Branded Logo Overlay */
.scanner-center-logo {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 8;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}
.scanner-center-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    opacity: 0.85;
}

/* Tap to Activate Overlay Prompt */
.tap-to-scan-prompt {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.85) !important;
    background: rgba(0, 0, 0, 0.85) !important;
    color: #ffffff;
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-family: var(--font-heading);
    font-size: 0.88rem;
    font-weight: 600;
    z-index: 15; /* sits above reader, laser, and overlays */
    cursor: pointer;
    text-align: center;
    padding: 20px;
    border-radius: 20px;
}
.tap-to-scan-prompt i {
    font-size: 2.2rem;
    color: #27ae60;
    margin-bottom: 12px;
    animation: pulseIcon 2s infinite;
}
@keyframes pulseIcon {
    0% { transform: scale(1); opacity: 0.8; }
    50% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(1); opacity: 0.8; }
}
.scanner-container {min-height:calc(100svh - var(--mobile-header-height) - var(--mobile-content-inset));padding-bottom:24px;}
.scanner-controls:has(button[style*="display: none"]) {display:none;}
.scanner-page .scanner-center-logo {display:none;}
.tap-to-scan-prompt {display:flex;}
.scanner-page #laser, .scanner-page #overlay {display:none;}
.scanner-page #scannerError {color:inherit !important;}
.scanner-page #scanStatus {font-size:.92rem;max-width:320px;}
</style>

<div class="scanner-container">
    <h1 class="h4 text-reset">Scan health card</h1>
    <p id="scanStatus" class="text-center" role="status">Choose the camera or upload a QR image from your device.</p>
    <!-- Centered Scanner Viewport -->
    <div class="scanner-viewport-wrapper" id="scannerWrapper">
        <div id="reader"></div>
        <div class="scanner-laser" id="laser"></div>
        <div class="scanner-frame-overlay" id="overlay"><span></span></div>
        <!-- Branded Logo Overlay inside QR scan area -->
        <div class="scanner-center-logo">
            <img src="<?php echo BASE_URL; ?>assets/images/qr_logo.png" alt="Scanner Logo">
        </div>
        <!-- Self-Healing Tap to Activate prompt (for iOS/Safari gesture restrictions) -->
        <button type="button" id="tapToScanPrompt" class="tap-to-scan-prompt border-0 w-100">
            <i class="fa-solid fa-camera"></i>
            <span>Tap to start camera</span>
        </button>
    </div>

    <!-- Error message alert -->
    <div id="scannerError" role="alert" class="alert alert-danger text-center mx-auto" style="display: none; max-width: 290px; font-size: 0.85rem; border-radius: 12px; border: 1px solid rgba(231, 76, 60, 0.2); background-color: rgba(231, 76, 60, 0.05); color: #e74c3c; margin-bottom: 20px;"></div>

    <!-- Camera Controls (minimal switch camera btn) -->
    <div class="scanner-controls">
        <button id="cameraSwitchBtn" class="camera-select-btn" aria-label="Switch camera" title="Switch Camera" style="display: none;">
            <i class="fa-solid fa-camera-rotate"></i>
        </button>
    </div>

    <!-- File/Image Upload Option -->
    <div class="scanner-upload-section">
        <button id="uploadQrBtn" class="scanner-upload-btn">
            <i class="fa-solid fa-file-image"></i>
            <span>Upload QR Image</span>
        </button>
        <input type="file" id="qrFileInput" accept="image/*" style="display: none;">
    </div>
</div>

<!-- Load local jsQR for reliable SVG/PNG/JPG/PDF QR decoding + html5-qrcode for live camera -->
<script src="<?php echo BASE_URL; ?>assets/js/lib/jsQR.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>

<script>
(() => {
    const byId = id => document.getElementById(id);
    const tap = byId('tapToScanPrompt');
    const flip = byId('cameraSwitchBtn');
    const upload = byId('uploadQrBtn');
    const input = byId('qrFileInput');
    const status = byId('scanStatus');
    const alert = byId('scannerError');
    const reader = byId('reader');
    let busy = false, live = false, leaving = false, generation = 0;
    let cameraId;
    let cameras = [];

    function message(text, error = '') {
        status.textContent = text;
        alert.textContent = error;
        alert.style.display = error ? 'block' : 'none';
    }

    function paint() {
        tap.style.display = busy || live ? 'none' : 'flex';
        flip.style.display = live && cameras.length > 1 ? 'flex' : 'none';
        upload.disabled = flip.disabled = busy;
        for (const id of ['laser','overlay']) byId(id).style.display = live ? 'block' : 'none';
    }

    const hasHtml5 = !!window.Html5Qrcode;
    const hasJsQR = typeof window.jsQR === 'function';
    if (!hasHtml5 && !hasJsQR) {
        message('Scanner unavailable.', 'Check your internet connection and reload this page.');
        tap.querySelector('span').textContent = 'Reload scanner';
        tap.onclick = () => location.reload();
        upload.disabled = true;
        return;
    }
    const scanner = hasHtml5 ? new Html5Qrcode('reader', {
        formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE],
        useBarCodeDetectorIfSupported: false
    }) : null;

    function release() {
        reader.querySelectorAll('video').forEach(video => {
            video.srcObject?.getTracks().forEach(track => track.stop());
        });
    }

    async function stop() {
        live = false;
        try {
            if (scanner && scanner.isScanning) await scanner.stop();
        } finally {
            release();
        }
    }

    // Only carry a valid member ID to our own site (production domain or current same-origin preview/localhost).
    function openCard(raw) {
        if (typeof raw !== 'string') throw Error('Invalid QR payload');
        let id = raw.trim();
        if (/^(https?:\/\/|\/?member\.php\?)/i.test(id)) {
            const url = new URL(id, location.href);
            const allowedProd = ['lurnixehealth.com', 'www.lurnixehealth.com'].includes(url.hostname) && !url.port;
            const sameOrigin = url.origin === location.origin;
            const pathOk = url.pathname === '/member.php' || url.pathname.endsWith('/member.php');
            if ((!allowedProd && !sameOrigin)
                || !pathOk || url.username || url.password
                || url.searchParams.getAll('id').length !== 1) throw Error('Unrecognized QR destination');
            id = url.searchParams.get('id');
        }
        if (!/^[a-z0-9_-]{1,58}[0-9]{6}$/i.test(id)) throw Error('Invalid member ID format');
        leaving = true;
        location.assign('member.php?id=' + encodeURIComponent(id));
    }

    function loadImageElement(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = () => reject(new Error('Could not load image'));
            img.src = src;
        });
    }

    async function loadFileAsImage(file) {
        const isSvg = file.type === 'image/svg+xml' || /\.svg$/i.test(file.name || '');
        if (isSvg) {
            const svgText = await file.text();
            // Ensure SVG has explicit dimensions so browser rasterizes it cleanly onto canvas
            let normalized = svgText;
            const vb = svgText.match(/viewBox\s*=\s*["']\s*[-\d.]+\s+[-\d.]+\s+([\d.]+)\s+([\d.]+)\s*["']/i);
            if (!/\bwidth\s*=/i.test(svgText)) {
                const w = vb ? Math.max(512, Math.ceil(parseFloat(vb[1]) * 16)) : 512;
                const h = vb ? Math.max(512, Math.ceil(parseFloat(vb[2]) * 16)) : 512;
                normalized = svgText.replace(/<svg\b/i, `<svg width="${w}" height="${h}"`);
            }
            const blob = new Blob([normalized], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            try { return await loadImageElement(url); } finally { URL.revokeObjectURL(url); }
        }
        const url = URL.createObjectURL(file);
        try { return await loadImageElement(url); } finally { URL.revokeObjectURL(url); }
    }

    function decodeCanvasWithJsQR(img, targetSize, padRatio, binarize) {
        const natW = img.naturalWidth || img.width || 512;
        const natH = img.naturalHeight || img.height || 512;
        const scale = targetSize ? (targetSize / Math.max(natW, natH)) : 1;
        const drawW = Math.max(120, Math.round(natW * scale));
        const drawH = Math.max(120, Math.round(natH * scale));
        const pad = Math.round(Math.max(drawW, drawH) * padRatio);

        const canvas = document.createElement('canvas');
        canvas.width = drawW + pad * 2;
        canvas.height = drawH + pad * 2;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(img, pad, pad, drawW, drawH);

        const imgData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        if (binarize) {
            const d = imgData.data;
            for (let i = 0; i < d.length; i += 4) {
                const lum = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
                const v = lum < 150 ? 0 : 255;
                d[i] = d[i + 1] = d[i + 2] = v;
                d[i + 3] = 255;
            }
        }
        const res = window.jsQR(imgData.data, imgData.width, imgData.height, { inversionAttempts: 'attemptBoth' });
        return res && res.data ? res.data : null;
    }

    async function decodeQrFile(file) {
        // 1. Primary multi-pass decoder with white background + quiet zone (works on SVG, PNG, JPG, WebP, PDF exports)
        if (hasJsQR) {
            try {
                const img = await loadFileAsImage(file);
                const passes = [
                    [null, 0.12, false],
                    [800, 0.14, false],
                    [1200, 0.14, false],
                    [600, 0.16, true],
                    [1400, 0.10, true],
                    [null, 0.0, false],
                ];
                for (const [size, pad, bin] of passes) {
                    const found = decodeCanvasWithJsQR(img, size, pad, bin);
                    if (found) return found;
                }
            } catch (e) {
                // Fall through to html5-qrcode fallback
            }
        }
        // 2. Fallback to html5-qrcode for edge cases
        if (scanner) {
            return await scanner.scanFile(file, false);
        }
        throw new Error('Could not decode QR code');
    }

    async function readCard(decode) {
        if (busy || leaving) return;
        const token = ++generation;
        busy = true;
        paint();
        message('Reading QR code…');
        try {
            await stop();
            const value = await decode();
            if (token === generation) openCard(value);
        } catch {
            message('Try again with a health card.', 'No valid Lurnixe Health QR found. Use a clear, uncropped image.');
        } finally {
            busy = false;
            paint();
        }
    }

    async function start(device) {
        if (busy || leaving || !scanner) return;
        const token = ++generation;
        busy = true;
        paint();
        message('Waiting for camera access…');
        try {
            await stop();
            if (token !== generation) return;
            await scanner.start(device || {facingMode:'environment'}, {fps:10},
                text => {
                    if (live && token === generation) readCard(() => text);
                }, () => {});
            if (token !== generation || document.hidden) return await stop();
            live = true;
            message('Center the QR code inside the frame.');
            cameraId = reader.querySelector('video')?.srcObject?.getVideoTracks()[0]?.getSettings()?.deviceId || device;
            navigator.mediaDevices?.enumerateDevices?.().then(devices => {
                if (token !== generation) return;
                cameras = devices.filter(d => d.kind === 'videoinput' && d.deviceId);
                paint();
            }).catch(() => {});
        } catch {
            release();
            message('Camera unavailable.', 'Allow camera access in browser settings, then retry or upload an image.');
        } finally {
            busy = false;
            paint();
        }
    }

    tap.onclick = () => start();
    flip.onclick = () => {
        const current = Math.max(0, cameras.findIndex(d => d.deviceId === cameraId));
        const next = (current + 1) % cameras.length;
        if (cameras[next]) start(cameras[next].deviceId);
    };
    upload.onclick = () => input.click();
    input.onchange = () => {
        const file = input.files[0];
        input.value = '';
        if (file) readCard(() => decodeQrFile(file));
    };

    function suspend() {
        // A native file picker can temporarily hide the page.
        if (!live && !busy) return;
        generation++;
        if (live) stop().catch(release).finally(paint);
        message('Tap to resume or upload a QR image.');
    }
    document.addEventListener('visibilitychange', () => { if (document.hidden) suspend(); });
    byId('mobileMenu')?.addEventListener('show.bs.offcanvas', suspend);
    window.addEventListener('pagehide', suspend);
    window.addEventListener('pageshow', event => {
        if (event.persisted) {
            leaving = false;
            message('Scan another card or choose a QR image.');
            paint();
        }
    });
    paint();
})();
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
