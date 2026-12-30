<?php
/**
 * Lurnixe Health — Family Health Card Showcase (Phase 2)
 * Uses the active CR80 card template configured in Admin → Card Designer.
 */
$page_title = "Family Health Card";
$page_description = "Preview the official Lurnixe Family Health Card design, understand QR verification and card statuses, and request enrollment online.";
$use_v2_assets = true;
$page_og_image_rel = 'assets/images/redesign/health-card-lifestyle.jpg';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/card_renderer.php';

$card_cfg = lx_get_card_settings($pdo, $settings);
$hc_heading = lx_setting($settings, 'card_page_heading', 'Lurnixe Family Health Card');
$hc_desc = lx_setting($settings, 'card_page_desc', 'A standard CR80 wallet-sized card paired with a QR-linked verification view. Preview both sides of our active design below.');
$card_faqs = lx_get_faqs($pdo, 'health-card', true);
$sample_member = [
    'member_id' => 'LFC000000',
    'name' => 'Priya Nair (Sample)',
    'blood_group' => 'O+',
    'validity_date' => date('Y-m-d', strtotime('+' . $card_cfg['validity_years'] . ' year')),
    'status' => 'active',
    'emergency_mobile' => '+91 00000 00000',
];
$concepts = lx_card_concepts_meta();
$active_meta = $concepts[$card_cfg['template']] ?? $concepts['concept_a'];
echo lx_render_card_styles();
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
                            <li aria-current="page">Health Card</li>
                        </ol>
                    </nav>
                    <span class="lx2-kicker">Active Design &bull; <?php echo htmlspecialchars($active_meta['short']); ?></span>
                    <h1 class="lx2-h1" style="font-size: clamp(2rem, 3.6vw, 3rem);"><?php echo htmlspecialchars($hc_heading); ?></h1>
                    <p class="lx2-lead"><?php echo htmlspecialchars($hc_desc); ?></p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx2-btn lx2-btn-green">Request Enrollment</a>
                        <a href="<?php echo BASE_URL; ?>scanner.php" class="lx2-btn lx2-btn-outline">
                            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            <span>Scan Existing Card</span>
                        </a>
                    </div>
                    <p class="small text-muted mb-0">
                        <strong>Physical spec:</strong> CR80 ID-1 (85.60 &times; 53.98 mm &bull; 300 DPI print-ready ratio) &bull; Double-sided PVC layout
                    </p>
                </div>

                <!-- Interactive Front/Back Card Preview (Active Shared Template) -->
                <div class="lx2-card-showcase" data-lx2-flip-group>
                    <div class="text-center">
                        <div class="lx2-segmented" role="group" aria-label="Health card side">
                            <button type="button" class="lx2-seg-btn" data-lx2-flip-btn="front" aria-pressed="true">Front View</button>
                            <button type="button" class="lx2-seg-btn" data-lx2-flip-btn="back" aria-pressed="false">Back View</button>
                        </div>
                    </div>
                    <div class="lx2-card-flip-wrap" data-lx2-flip-wrap>
                        <div class="lx2-card-flip-inner">
                            <div class="lx2-card-face is-front" aria-hidden="false">
                                <?php echo lx_render_card_face('front', $sample_member, $card_cfg, ['is_sample' => true]); ?>
                            </div>
                            <div class="lx2-card-face is-back" aria-hidden="true">
                                <?php echo lx_render_card_face('back', $sample_member, $card_cfg, ['is_sample' => true]); ?>
                            </div>
                        </div>
                    </div>
                    <p class="lx2-card-note">Public demonstration uses fictional sample details and a non-scannable sample QR graphic.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-section" id="family-details">
        <div class="lx2-wrap">
            <div class="lx2-split lx2-reveal">
                <div class="lx2-photo">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/health-card-lifestyle.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/health-card-lifestyle-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/health-card-lifestyle.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 560px"
                        width="1152"
                        height="864"
                        alt="Indian adult holding a smartphone and a minimalist white and teal membership card"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <div>
                    <span class="lx2-kicker">Everyday Use</span>
                    <h2 class="lx2-h2">Carry it in your wallet. Check status in seconds.</h2>
                    <p class="lx2-lead">
                        The physical card provides immediate identification while its linked QR code opens a public-safe profile view on any smartphone browser.
                    </p>
                    <ul class="lx2-checklist">
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span><strong>Unique Member ID</strong> generated cleanly during assisted enrollment.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span><strong>Linked family members</strong> including relations, dates of birth, and blood groups.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span><strong>Privacy-limited public scan</strong> hiding sensitive clinical notes and full address details.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span><strong>Dynamic support details</strong> updated automatically from official site settings.</span></li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx2-btn lx2-btn-primary">Apply for a Health Card</a>
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-section lx2-section-soft">
        <div class="lx2-wrap">
            <div style="max-width: 600px;" class="mb-5 lx2-reveal">
                <span class="lx2-kicker">How to Apply</span>
                <h2 class="lx2-h2 mb-0">Enrollment and card issuance steps</h2>
            </div>
            <div class="lx2-process lx2-reveal">
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">01</div>
                    <h3>Send enrollment request</h3>
                    <p>Choose Card Enrollment on our Contact page or reach us by phone or WhatsApp.</p>
                </article>
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">02</div>
                    <h3>Share member details</h3>
                    <p>Our administration desk records primary and dependent family details accurately.</p>
                </article>
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">03</div>
                    <h3>Card &amp; QR generated</h3>
                    <p>Your CR80 card and unique QR code are created with your configured validity period.</p>
                </article>
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">04</div>
                    <h3>Ready to scan</h3>
                    <p>Use the QR scanner page anytime via live camera or uploaded card image.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="lx2-section">
        <div class="lx2-wrap">
            <div style="max-width: 640px;" class="mb-4 lx2-reveal">
                <span class="lx2-kicker">Card Validity &amp; Status</span>
                <h2 class="lx2-h2 mb-2">Understanding supported card statuses</h2>
                <p class="lx2-lead mb-0">Every card clearly displays its live administrative status when scanned.</p>
            </div>
            <div class="lx2-statuses lx2-reveal">
                <article class="lx2-status-box is-active">
                    <span class="lx2-status-tag is-active">Active</span>
                    <h3 class="lx2-h3 fs-5 mb-2">Active Card</h3>
                    <p class="small text-muted mb-0">Valid and within its expiry date. QR lookup shows current member status.</p>
                </article>
                <article class="lx2-status-box is-expired">
                    <span class="lx2-status-tag is-expired">Expired</span>
                    <h3 class="lx2-h3 fs-5 mb-2">Expired Card</h3>
                    <p class="small text-muted mb-0">Validity date has passed. Contact support to request membership renewal.</p>
                </article>
                <article class="lx2-status-box is-suspended">
                    <span class="lx2-status-tag is-suspended">Suspended</span>
                    <h3 class="lx2-h3 fs-5 mb-2">Suspended Card</h3>
                    <p class="small text-muted mb-0">Temporarily paused upon request or pending administrative review.</p>
                </article>
                <article class="lx2-status-box is-deactivated">
                    <span class="lx2-status-tag is-deactivated">Deactivated</span>
                    <h3 class="lx2-h3 fs-5 mb-2">Deactivated Card</h3>
                    <p class="small text-muted mb-0">Permanently disabled (e.g., lost card replacement). Requires new issuance.</p>
                </article>
            </div>
            <div class="lx2-notice mt-4 lx2-reveal">
                <i class="fa-solid fa-rotate-right mt-1 flex-shrink-0" style="color: var(--lx2-blue);" aria-hidden="true"></i>
                <div>Need a <strong>renewal</strong> or <strong>lost card replacement</strong>? Submit a request at <a href="<?php echo BASE_URL; ?>contact.php?request=replacement#inquiry" style="color: var(--lx2-blue); font-weight: 700;">Contact &amp; Support</a>.</div>
            </div>
        </div>
    </section>

    <?php if (!empty($card_faqs)): ?>
    <section class="lx2-section lx2-section-soft">
        <div class="lx2-wrap">
            <div class="text-center mx-auto mb-4 lx2-reveal" style="max-width: 600px;">
                <span class="lx2-kicker">Card FAQ</span>
                <h2 class="lx2-h2">Common Health Card Questions</h2>
            </div>
            <div class="accordion lx2-faq lx2-reveal" id="lx2CardFaq">
                <?php foreach ($card_faqs as $idx => $faq):
                    $fid = 'lx2cf_' . $idx;
                    $open = ($idx === 0);
                ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button<?php echo $open ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $fid; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo $fid; ?>">
                                <?php echo htmlspecialchars($faq['question']); ?>
                            </button>
                        </h3>
                        <div id="<?php echo $fid; ?>" class="accordion-collapse collapse<?php echo $open ? ' show' : ''; ?>" data-bs-parent="#lx2CardFaq">
                            <div class="accordion-body"><?php echo nl2br(htmlspecialchars($faq['answer'])); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="lx2-cta">
        <div class="lx2-wrap">
            <div class="lx2-cta-grid lx2-reveal">
                <div class="lx2-cta-copy">
                    <span class="lx2-kicker">Enrollment</span>
                    <h2 class="lx2-h2 mb-3">Ready to request your Lurnixe Family Health Card?</h2>
                    <p class="mb-0">Reach out online and our team will guide you through registration step by step.</p>
                </div>
                <div class="lx2-cta-actions">
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx2-btn lx2-btn-white">Request Enrollment</a>
                    <a href="<?php echo BASE_URL; ?>services.php" class="lx2-btn lx2-btn-outline-light">Explore Services</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
