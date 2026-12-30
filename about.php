<?php
/**
 * Lurnixe Health — About Us (Phase 2 Editorial Brand Story)
 */
$page_title = "About Us";
$page_description = "Learn how Lurnixe Health helps families organize health card details, QR-based verification, and support inquiries simply and responsibly.";
$use_v2_assets = true;
$page_og_image_rel = 'assets/images/redesign/about-team.jpg';
require_once __DIR__ . '/includes/header.php';

$about_heading = lx_setting($settings, 'about_heading', 'Making Family Health Details Easier to Carry and Access.');
$about_intro = lx_setting($settings, 'about_intro', 'Lurnixe Health pairs a wallet-sized family health card with a clear QR-linked digital profile—built to feel calm, trustworthy, and practical for everyday family use.');
$about_story = lx_setting($settings, 'about_story', 'Important family identification details—member IDs, blood groups, card validity, and emergency contacts—too often end up scattered across paper slips and old messages. Lurnixe Health brings them together into one physical card and online verification flow managed by a real support team.');
$about_mission = lx_setting($settings, 'about_mission', 'To give families a clear, trustworthy, mobile-friendly way to carry health card identification, check status with a simple scan, and submit inquiries without unnecessary paperwork.');
$about_vision = lx_setting($settings, 'about_vision', 'To make everyday healthcare organization more accessible and comfortable for families across every generation—balancing simplicity with respectful privacy.');
$about_img = lx_safe_url(lx_setting($settings, 'about_image', 'assets/images/redesign/about-team.jpg'));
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
                            <li aria-current="page">About Us</li>
                        </ol>
                    </nav>
                    <span class="lx2-kicker">About Lurnixe Health</span>
                    <h1 class="lx2-h1" style="font-size: clamp(2rem, 3.6vw, 3rem);"><?php echo htmlspecialchars($about_heading); ?></h1>
                    <p class="lx2-lead"><?php echo htmlspecialchars($about_intro); ?></p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>health-card.php" class="lx2-btn lx2-btn-primary">View Health Card</a>
                        <a href="<?php echo BASE_URL; ?>contact.php" class="lx2-btn lx2-btn-outline">Contact Support</a>
                    </div>
                </div>
                <div class="lx2-photo">
                    <img src="<?php echo htmlspecialchars($about_img); ?>" width="1152" height="864" alt="Indian doctors and a care coordinator welcoming a smiling family inside a bright modern clinic" loading="eager" fetchpriority="high" decoding="async">
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-section">
        <div class="lx2-wrap">
            <div class="lx2-intro-grid lx2-reveal">
                <div>
                    <span class="lx2-kicker">Our Story</span>
                    <h2 class="lx2-h2">Built for practical everyday clarity</h2>
                    <p class="lx2-lead mb-0"><?php echo nl2br(htmlspecialchars($about_story)); ?></p>
                </div>
                <div class="lx2-intro-points">
                    <div class="lx2-intro-point">
                        <h3>Assisted enrollment</h3>
                        <p>Real staff review and issue member IDs and linked family records accurately.</p>
                    </div>
                    <div class="lx2-intro-point">
                        <h3>Privacy-aware QR view</h3>
                        <p>Public scanning shows limited identification and status, keeping sensitive notes restricted.</p>
                    </div>
                    <div class="lx2-intro-point">
                        <h3>Clear expectations</h3>
                        <p>Online inquiries are handled as requests confirmed directly by our team—no guesswork.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-section lx2-section-soft">
        <div class="lx2-wrap">
            <div class="lx2-mv lx2-reveal">
                <div class="lx2-mv-box is-mint">
                    <span class="lx2-kicker">Our Mission</span>
                    <h2 class="lx2-h3 mb-3">Simple, dependable access to health card details</h2>
                    <p class="mb-0" style="color: var(--lx2-ink); line-height: 1.72;"><?php echo htmlspecialchars($about_mission); ?></p>
                </div>
                <div class="lx2-mv-box is-navy lx2-dark">
                    <span class="lx2-kicker">Our Vision</span>
                    <h2 class="lx2-h3 mb-3">Accessible healthcare organization for families</h2>
                    <p class="mb-0" style="line-height: 1.72;"><?php echo htmlspecialchars($about_vision); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-section">
        <div class="lx2-wrap">
            <div style="max-width: 600px;" class="mb-5 lx2-reveal">
                <span class="lx2-kicker">Core Values</span>
                <h2 class="lx2-h2 mb-0">What guides every page and interaction</h2>
            </div>
            <div class="lx2-values lx2-reveal">
                <article class="lx2-value">
                    <div class="lx2-step-idx">01</div>
                    <h3>Trust</h3>
                    <p>Be clear and honest about what the platform supports without inflated claims.</p>
                </article>
                <article class="lx2-value">
                    <div class="lx2-step-idx">02</div>
                    <h3>Accessibility</h3>
                    <p>Maintain readable typography and easy touch controls on every device.</p>
                </article>
                <article class="lx2-value">
                    <div class="lx2-step-idx">03</div>
                    <h3>Responsibility</h3>
                    <p>Limit public QR visibility and protect sensitive member information.</p>
                </article>
                <article class="lx2-value">
                    <div class="lx2-step-idx">04</div>
                    <h3>Simplicity</h3>
                    <p>Keep core flows fast: find your card, scan a code, or send a request.</p>
                </article>
                <article class="lx2-value">
                    <div class="lx2-step-idx">05</div>
                    <h3>Family-First</h3>
                    <p>Help households keep dependent details organized beside the primary card.</p>
                </article>
            </div>

            <div class="lx2-notice mt-5 lx2-reveal" role="note">
                <i class="fa-solid fa-circle-info mt-1 flex-shrink-0" style="color: var(--lx2-blue);" aria-hidden="true"></i>
                <div>
                    <strong>Platform notice:</strong> Lurnixe Health organizes health card identification and support requests. It is not a medical diagnosis service, emergency dispatch service, or substitute for professional medical advice. Read our <a href="<?php echo BASE_URL; ?>terms.php" style="color: var(--lx2-blue); font-weight: 700;">Terms &amp; Conditions</a>.
                </div>
            </div>
        </div>
    </section>

    <section class="lx2-cta">
        <div class="lx2-wrap">
            <div class="lx2-cta-grid lx2-reveal">
                <div class="lx2-cta-copy">
                    <span class="lx2-kicker">Enroll or Ask</span>
                    <h2 class="lx2-h2 mb-3">Ready to learn more about our family health card?</h2>
                    <p class="mb-0">Send an enrollment request or contact our team directly with your questions.</p>
                </div>
                <div class="lx2-cta-actions">
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx2-btn lx2-btn-white">Request Enrollment</a>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="lx2-btn lx2-btn-outline-light">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
