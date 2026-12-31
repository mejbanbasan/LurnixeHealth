<?php
/**
 * Lurnixe Health — Dynamic Services Discovery Page (Phase 2)
 * Services are managed from Admin → Website Management → Services.
 */
$page_title = "Services";
$page_description = "Explore verified Lurnixe Health services including family health cards, QR verification, member profiles, appointment requests, and support.";
$use_v2_assets = true;
$page_og_image_rel = 'assets/images/redesign/services-consultation.jpg';
require_once __DIR__ . '/includes/header.php';

$all_services = lx_get_services($pdo, true, false);
$categories = [];
foreach ($all_services as $s) {
    $cat = trim((string)($s['category'] ?? 'General'));
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}
$svc_phone = trim($settings['contact_phone'] ?? '');
$svc_tel = preg_replace('/[^0-9+]/', '', $svc_phone);
$svc_whatsapp = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
?>

<main id="mainContent">
    <section class="lx2-subhero">
        <div class="lx2-wrap">
            <div class="lx2-split">
                <div>
                    <nav aria-label="Breadcrumb">
                        <ol class="lx2-crumb">
                            <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                            <li aria-hidden="true">/</li>
                            <li aria-current="page">Services</li>
                        </ol>
                    </nav>
                    <span class="lx2-kicker">Available Services</span>
                    <h1 class="lx2-h1" style="font-size: clamp(2rem, 3.6vw, 3rem);">Practical healthcare tools, <span class="lx2-accent">simply organized.</span></h1>
                    <p class="lx2-lead">Explore our active services below, designed to help you manage your family health card, verification, and support requests easily.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx2-btn lx2-btn-green">Request Appointment</a>
                        <a href="<?php echo BASE_URL; ?>scanner.php" class="lx2-btn lx2-btn-outline">
                            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            <span>Scan Health Card</span>
                        </a>
                    </div>
                </div>
                <div class="lx2-photo">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/services-consultation.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/services-consultation-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/services-consultation.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 560px"
                        width="1152"
                        height="864"
                        alt="Friendly Indian doctor speaking with an adult patient inside a bright consultation room"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-section">
        <div class="lx2-wrap">
            <div class="lx2-filter lx2-reveal" role="region" aria-label="Filter services">
                <div class="lx2-search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <label for="lx2SvcSearch" class="visually-hidden">Search services</label>
                    <input type="search" id="lx2SvcSearch" placeholder="Search services...">
                </div>
                <div class="lx2-chips" role="group" aria-label="Categories">
                    <button type="button" class="lx2-chip" data-lx2-cat="all" aria-pressed="true">All</button>
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" class="lx2-chip" data-lx2-cat="<?php echo htmlspecialchars(strtolower($cat)); ?>" aria-pressed="false"><?php echo htmlspecialchars($cat); ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <p id="lx2SvcCount" class="small text-muted fw-semibold mb-3" aria-live="polite">Showing all <?php echo count($all_services); ?> services</p>

            <div class="lx2-svc-grid">
                <?php foreach ($all_services as $svc): ?>
                    <article class="lx2-svc-card lx2-reveal" data-lx2-svc-cat="<?php echo htmlspecialchars(strtolower($svc['category'] ?? 'general')); ?>">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <span class="lx2-svc-ico"><i class="fa-solid <?php echo htmlspecialchars($svc['icon'] ?? 'fa-id-card'); ?>" aria-hidden="true"></i></span>
                            <span class="small fw-bold text-uppercase" style="color: var(--lx2-teal); letter-spacing: 0.05em; font-size: 0.72rem;"><?php echo htmlspecialchars($svc['category'] ?? 'Service'); ?></span>
                        </div>
                        <h3><?php echo htmlspecialchars($svc['title']); ?></h3>
                        <p><?php echo htmlspecialchars($svc['short_desc']); ?></p>
                        <?php if (!empty($svc['how_it_helps'])): ?>
                            <div class="lx2-svc-help"><strong>How it helps:</strong> <?php echo htmlspecialchars($svc['how_it_helps']); ?></div>
                        <?php endif; ?>
                        <a href="<?php echo htmlspecialchars(lx_safe_url($svc['cta_url'] ?? 'contact.php')); ?>" class="lx2-link">
                            <span><?php echo htmlspecialchars($svc['cta_label'] ?? 'Learn More'); ?></span>
                            <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                        </a>
                    </article>
                <?php endforeach; ?>

                <div id="lx2SvcEmpty" hidden class="text-center p-5 rounded-4" style="grid-column: 1 / -1; background: var(--lx2-bg); border: 1.5px dashed var(--lx2-border);">
                    <i class="fa-solid fa-magnifying-glass fs-3 mb-2" style="color: var(--lx2-blue);" aria-hidden="true"></i>
                    <h3 class="lx2-h3 mb-2">No matching services found</h3>
                    <p class="text-muted mb-3">Try a different keyword or reset the category filter.</p>
                    <button type="button" class="lx2-btn lx2-btn-outline lx2-btn-sm" id="lx2SvcReset">Clear Filters</button>
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-section lx2-section-soft">
        <div class="lx2-wrap">
            <div class="lx2-split lx2-reveal">
                <div>
                    <span class="lx2-kicker">Appointment Requests</span>
                    <h2 class="lx2-h2">Request a visit with our team</h2>
                    <div class="lx2-notice mb-4" role="note">
                        <i class="fa-solid fa-circle-info mt-1 flex-shrink-0" style="color: var(--lx2-blue);" aria-hidden="true"></i>
                        <div>Submitting the online form creates an <strong>appointment request only</strong>. Our team confirms availability directly with you before any visit is scheduled.</div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx2-btn lx2-btn-green">Open Appointment Request Form</a>
                </div>
                <div class="lx2-contact-info">
                    <h3 class="lx2-h3 mb-2">Need help finding something?</h3>
                    <p class="text-muted small mb-3">Speak directly with our support team through any available channel.</p>
                    <div class="d-grid gap-2">
                        <?php if ($svc_tel !== ''): ?>
                            <a href="tel:<?php echo htmlspecialchars($svc_tel); ?>" class="lx2-btn lx2-btn-primary w-100"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call <?php echo htmlspecialchars($svc_phone); ?></a>
                        <?php endif; ?>
                        <?php if ($svc_whatsapp !== ''): ?>
                            <a href="https://wa.me/<?php echo htmlspecialchars($svc_whatsapp); ?>" target="_blank" rel="noopener noreferrer" class="lx2-btn lx2-btn-green w-100"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Chat on WhatsApp</a>
                        <?php endif; ?>
                        <a href="<?php echo BASE_URL; ?>contact.php" class="lx2-btn lx2-btn-outline w-100">Go to Contact Page</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
