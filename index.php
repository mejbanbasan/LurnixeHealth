<?php
/**
 * Lurnixe Health — Homepage (Phase 2 Editorial Rebuild)
 * Dynamic content managed via Admin → Website Management & Card Designer.
 */
$page_title = "Home";
$page_description = "Better care, closer to your family. Manage your Lurnixe Family Health Card, verify cards with a quick QR scan, and request appointments simply.";
$use_v2_assets = true;
$page_og_image_rel = 'assets/images/redesign/hero-banner-desktop.jpg';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/card_renderer.php';

$hero_title = lx_setting($settings, 'home_hero_title', 'Better Care.');
$hero_highlight = lx_setting($settings, 'home_hero_highlight', 'Closer to Your Family.');
$hero_desc = lx_setting($settings, 'home_hero_desc', 'Carry one calm, reliable digital family health card. Verify membership status with a quick QR scan and request appointments without the paperwork.');
$hero_btn1_lbl = lx_setting($settings, 'home_cta1_label', 'Explore Health Card');
$hero_btn1_url = lx_safe_url(lx_setting($settings, 'home_cta1_url', 'health-card.php'));
$hero_btn2_lbl = lx_setting($settings, 'home_cta2_label', 'Request Appointment');
$hero_btn2_url = lx_safe_url(lx_setting($settings, 'home_cta2_url', 'contact.php?request=appointment#inquiry'));
$hero_img_desk = lx_safe_url(lx_setting($settings, 'home_hero_image', 'assets/images/redesign/hero-banner-desktop.jpg'));
$hero_img_mob = lx_safe_url(lx_setting($settings, 'home_hero_image_mobile', 'assets/images/redesign/hero-banner-mobile.jpg'));

$intro_heading = lx_setting($settings, 'home_intro_heading', 'Thoughtfully built around how families actually carry health details.');
$intro_desc = lx_setting($settings, 'home_intro_desc', 'Paper slips get misplaced and phone screenshots get buried. Lurnixe Health organizes your member ID, validity status, linked family members, and emergency contact details in one clean place.');

$final_cta_heading = lx_setting($settings, 'home_final_cta_heading', "Take the Next Step for Your Family's Health.");
$final_cta_desc = lx_setting($settings, 'home_final_cta_desc', 'Send an enrollment request or speak with our support team to get started with the Lurnixe Family Health Card.');

$home_services = lx_get_services($pdo, true, true);
$home_faqs = lx_get_faqs($pdo, 'home', true);
$card_cfg = lx_get_card_settings($pdo, $settings);
$sample_member = [
    'member_id' => 'LFC000000',
    'name' => 'Aarav Sharma (Sample)',
    'blood_group' => 'B+',
    'validity_date' => date('Y-m-d', strtotime('+' . $card_cfg['validity_years'] . ' year')),
    'status' => 'active',
    'emergency_mobile' => '+91 00000 00000',
];
echo lx_render_card_styles();
?>

<main id="mainContent">
    <!-- 1. Immersive Full-Bleed Panoramic Hero (Zero floating card, zero badge clutter) -->
    <section class="lx2-hero-banner" aria-label="Introduction">
        <div class="lx2-hero-bg" aria-hidden="true">
            <img src="<?php echo htmlspecialchars($hero_img_desk); ?>" width="1600" height="760" alt="" loading="eager" fetchpriority="high" decoding="async">
        </div>
        <div class="lx2-hero-scrim" aria-hidden="true"></div>

        <!-- Dedicated Mobile Hero Visual -->
        <div class="lx2-hero-mobile-media">
            <img src="<?php echo htmlspecialchars($hero_img_mob); ?>" width="800" height="600" alt="Indian doctors warmly speaking with a smiling family in a bright modern clinic" loading="eager" fetchpriority="high" decoding="async">
        </div>

        <div class="lx2-hero-content">
            <div class="lx2-wrap">
                <div class="lx2-hero-copy">
                    <div class="lx2-hero-rule" aria-hidden="true"></div>
                    <h1 class="lx2-h1">
                        <?php echo htmlspecialchars($hero_title); ?><br>
                        <span class="lx2-accent"><?php echo htmlspecialchars($hero_highlight); ?></span>
                    </h1>
                    <p class="lx2-lead"><?php echo htmlspecialchars($hero_desc); ?></p>
                    <div class="lx2-hero-actions">
                        <a href="<?php echo htmlspecialchars($hero_btn1_url); ?>" class="lx2-btn lx2-btn-primary">
                            <span><?php echo htmlspecialchars($hero_btn1_lbl); ?></span>
                            <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                        </a>
                        <a href="<?php echo htmlspecialchars($hero_btn2_url); ?>" class="lx2-btn lx2-btn-outline">
                            <span><?php echo htmlspecialchars($hero_btn2_lbl); ?></span>
                        </a>
                    </div>
                    <div class="lx2-hero-scan">
                        <a href="<?php echo BASE_URL; ?>scanner.php" class="lx2-link">
                            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            <span>Scan an existing health card</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Short Editorial Introduction -->
    <section class="lx2-section">
        <div class="lx2-wrap">
            <div class="lx2-intro-grid lx2-reveal">
                <div>
                    <span class="lx2-kicker">Lurnixe Health</span>
                    <h2 class="lx2-h2"><?php echo htmlspecialchars($intro_heading); ?></h2>
                    <p class="lx2-lead mb-0"><?php echo htmlspecialchars($intro_desc); ?></p>
                </div>
                <div class="lx2-intro-points">
                    <div class="lx2-intro-point">
                        <h3>One consistent member ID</h3>
                        <p>Wallet-sized CR80 card paired with a clear validity status maintained by our team.</p>
                    </div>
                    <div class="lx2-intro-point">
                        <h3>Public-safe QR lookup</h3>
                        <p>Quickly verify status and emergency contact details from any smartphone browser.</p>
                    </div>
                    <div class="lx2-intro-point">
                        <h3>Human-assisted support</h3>
                        <p>Enrollment, renewals, replacements, and visit requests handled directly by staff.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Shared CR80 Health Card Product Showcase -->
    <section class="lx2-section lx2-section-soft">
        <div class="lx2-wrap">
            <div class="lx2-split lx2-reveal">
                <div class="lx2-card-showcase" data-lx2-flip-group>
                    <div class="text-center">
                        <div class="lx2-segmented" role="group" aria-label="Preview health card side">
                            <button type="button" class="lx2-seg-btn" data-lx2-flip-btn="front" aria-pressed="true">Front</button>
                            <button type="button" class="lx2-seg-btn" data-lx2-flip-btn="back" aria-pressed="false">Back</button>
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
                    <p class="lx2-card-note">Standard CR80 (85.6 &times; 53.98 mm) preview using sample information only. Not a scannable member card.</p>
                </div>

                <div>
                    <span class="lx2-kicker">Health Card System</span>
                    <h2 class="lx2-h2">Physical durability meets effortless digital verification.</h2>
                    <p class="lx2-lead">
                        Designed directly from our active card system so what you preview online matches the card issued to your family.
                    </p>
                    <ul class="lx2-checklist">
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Clear member name, unique LFC Member ID, and live validity date.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>High-contrast QR code linking straight to the member&rsquo;s public status view.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Support contact details pulled directly from official site settings.</span></li>
                    </ul>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>health-card.php" class="lx2-btn lx2-btn-primary">View Card Details</a>
                        <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx2-btn lx2-btn-outline">Request Enrollment</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Practical Services (Clean Editorial Hairline Rows) -->
    <section class="lx2-section">
        <div class="lx2-wrap">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 lx2-reveal">
                <div style="max-width: 620px;">
                    <span class="lx2-kicker">Services</span>
                    <h2 class="lx2-h2 mb-2">Practical capabilities built for everyday use</h2>
                    <p class="lx2-lead mb-0">Managed directly from the Lurnixe Health admin panel so offerings always stay accurate.</p>
                </div>
                <a href="<?php echo BASE_URL; ?>services.php" class="lx2-link flex-shrink-0">
                    <span>All services</span>
                    <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                </a>
            </div>

            <div class="lx2-service-list lx2-reveal">
                <?php foreach ($home_services as $svc): ?>
                    <a href="<?php echo htmlspecialchars(lx_safe_url($svc['cta_url'] ?? 'services.php')); ?>" class="lx2-service-row">
                        <span class="lx2-service-row-ico"><i class="fa-solid <?php echo htmlspecialchars($svc['icon'] ?? 'fa-id-card'); ?>" aria-hidden="true"></i></span>
                        <div>
                            <span class="lx2-service-row-cat"><?php echo htmlspecialchars($svc['category'] ?? 'Service'); ?></span>
                            <h3><?php echo htmlspecialchars($svc['title']); ?></h3>
                            <p><?php echo htmlspecialchars($svc['short_desc']); ?></p>
                        </div>
                        <span class="lx2-service-row-arrow">
                            <span><?php echo htmlspecialchars($svc['cta_label'] ?? 'Open'); ?></span>
                            <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. How Enrollment & Verification Work -->
    <section class="lx2-section lx2-section-soft">
        <div class="lx2-wrap">
            <div style="max-width: 600px;" class="mb-5 lx2-reveal">
                <span class="lx2-kicker">How It Works</span>
                <h2 class="lx2-h2 mb-0">Four clear steps from request to everyday use</h2>
            </div>

            <div class="lx2-process lx2-reveal">
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">01</div>
                    <h3>Request enrollment</h3>
                    <p>Send a health card request online or contact our support desk by phone or WhatsApp.</p>
                </article>
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">02</div>
                    <h3>Complete registration</h3>
                    <p>Our team verifies and records the primary member alongside linked family details.</p>
                </article>
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">03</div>
                    <h3>Receive your card</h3>
                    <p>Your unique LFC Member ID, validity date, and CR80 card with QR code are issued.</p>
                </article>
                <article class="lx2-process-step">
                    <div class="lx2-step-idx">04</div>
                    <h3>Scan when needed</h3>
                    <p>Check card status, validity, and emergency contact details from any smartphone camera.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- 6. Family-Focused Experience -->
    <section class="lx2-section">
        <div class="lx2-wrap">
            <div class="lx2-split is-reverse lx2-reveal">
                <div class="lx2-photo">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/hero-family.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/hero-family-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/hero-family.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 560px"
                        width="1152"
                        height="864"
                        alt="Smiling Indian family standing together in a bright contemporary healthcare clinic"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
                <div>
                    <span class="lx2-kicker">Family-First Approach</span>
                    <h2 class="lx2-h2">Calm, clear healthcare organization for every generation.</h2>
                    <p class="lx2-lead">
                        Whether you are managing cards for young children, a spouse, or elderly parents, keeping information readable and accessible matters more than complex dashboards.
                    </p>
                    <ul class="lx2-checklist">
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Simple, legible layout tailored for both mobile browsers and desktop screens.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Sensitive notes remain limited on public QR scans for better privacy.</span></li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Dedicated support routes for renewals, replacements, and profile corrections.</span></li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>about.php" class="lx2-link">
                        <span>Read our story</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Frequently Asked Questions (Dynamic from CMS) -->
    <?php if (!empty($home_faqs)): ?>
    <section class="lx2-section lx2-section-soft" id="faq">
        <div class="lx2-wrap">
            <div class="text-center mx-auto mb-4 lx2-reveal" style="max-width: 620px;">
                <span class="lx2-kicker">Questions</span>
                <h2 class="lx2-h2">Frequently Asked Questions</h2>
                <p class="lx2-lead mb-0">Clear answers about enrollment, scanning, requests, and updates.</p>
            </div>

            <div class="accordion lx2-faq lx2-reveal" id="lx2HomeFaq">
                <?php foreach ($home_faqs as $idx => $faq):
                    $fid = 'lx2hf_' . $idx;
                    $open = ($idx === 0);
                ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button<?php echo $open ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $fid; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo $fid; ?>">
                                <?php echo htmlspecialchars($faq['question']); ?>
                            </button>
                        </h3>
                        <div id="<?php echo $fid; ?>" class="accordion-collapse collapse<?php echo $open ? ' show' : ''; ?>" data-bs-parent="#lx2HomeFaq">
                            <div class="accordion-body">
                                <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- 8. High-Contrast Closing Call to Action -->
    <section class="lx2-cta">
        <div class="lx2-wrap">
            <div class="lx2-cta-grid lx2-reveal">
                <div class="lx2-cta-copy">
                    <span class="lx2-kicker">Get Started</span>
                    <h2 class="lx2-h2 mb-3"><?php echo htmlspecialchars($final_cta_heading); ?></h2>
                    <p class="mb-0"><?php echo htmlspecialchars($final_cta_desc); ?></p>
                </div>
                <div class="lx2-cta-actions">
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx2-btn lx2-btn-white">
                        <span>Request Enrollment</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="lx2-btn lx2-btn-outline-light">
                        <span>Contact Our Team</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
