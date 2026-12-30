<?php
/**
 * Lurnixe Health - Family Health Card Showcase Page
 */
$page_title = "Family Health Card";
$page_description = "Preview the front and back of the Lurnixe Family Health Card, learn how QR scanning works, understand card statuses, and request enrollment online.";
$use_redesign_assets = true;
$page_og_image_rel = 'assets/images/redesign/health-card-lifestyle.jpg';
require_once __DIR__ . '/includes/header.php';
$card_phone = !empty($settings['contact_phone']) ? $settings['contact_phone'] : 'Contact Desk';
$card_email = !empty($settings['contact_email']) ? $settings['contact_email'] : 'support@lurnixehealth.com';
?>

<main id="mainContent">
    <!-- Product Hero with Interactive Front/Back Card Flip -->
    <section class="lx-subhero">
        <div class="lx-container">
            <div class="lx-subhero-grid">
                <div>
                    <nav aria-label="Breadcrumb">
                        <ol class="lx-breadcrumb">
                            <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                            <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
                            <li aria-current="page">Health Card</li>
                        </ol>
                    </nav>
                    <span class="lx-eyebrow">
                        <i class="fa-solid fa-id-card" aria-hidden="true"></i>
                        Product Showcase
                    </span>
                    <h1 class="lx-subhero-title">
                        Lurnixe Family <span class="lx-text-accent">Health Card</span>
                    </h1>
                    <p class="lx-lead mb-4">
                        A wallet-sized CR80 membership card paired with a QR-linked digital profile. Built to keep member identification, card validity, family links, and emergency contact details easy to check whenever needed.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx-btn lx-btn-green">
                            <i class="fa-solid fa-file-signature" aria-hidden="true"></i>
                            <span>Request Enrollment</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>scanner.php" class="lx-btn lx-btn-outline">
                            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            <span>Scan Existing Card</span>
                        </a>
                    </div>
                    <ul class="lx-hero-points">
                        <li><i class="fa-solid fa-ruler-combined" aria-hidden="true"></i> 85.6 &times; 53.98 mm (CR80)</li>
                        <li><i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i> Double-sided layout</li>
                        <li><i class="fa-solid fa-qrcode" aria-hidden="true"></i> QR profile access</li>
                    </ul>
                </div>

                <!-- Interactive Front/Back Card Preview -->
                <div class="lx-card-stage">
                    <div class="text-center">
                        <div class="lx-card-controls" role="group" aria-label="Health card preview side">
                            <button type="button" class="lx-card-toggle" data-lx-card-view="front" aria-pressed="true">
                                <i class="fa-solid fa-id-card" aria-hidden="true"></i>
                                <span>Front View</span>
                            </button>
                            <button type="button" class="lx-card-toggle" data-lx-card-view="back" aria-pressed="false">
                                <i class="fa-solid fa-rotate" aria-hidden="true"></i>
                                <span>Back View</span>
                            </button>
                        </div>
                    </div>

                    <div class="lx-flip-viewport" data-lx-card-viewport data-view="front">
                        <div class="lx-flip-inner">
                            <!-- FRONT FACE -->
                            <div class="lx-flip-face lx-flip-front" aria-hidden="false">
                                <div class="lx-id-card lx-id-front" role="region" aria-label="Front view of sample Lurnixe Family Health Card">
                                    <div class="lx-id-top">
                                        <div class="lx-id-brand">
                                            <div class="lx-id-brand-mark">
                                                <img src="<?php echo BASE_URL; ?>assets/images/qr_logo.png" width="48" height="48" alt="Lurnixe Health emblem">
                                            </div>
                                            <div>
                                                <div class="lx-id-brand-name">Lurnixe Health</div>
                                                <div class="lx-id-brand-sub">Family Health Card</div>
                                            </div>
                                        </div>
                                        <span class="lx-id-sample-tag">Sample Only</span>
                                    </div>
                                    <div class="lx-id-main">
                                        <div class="lx-id-details">
                                            <span class="lx-id-label">Member Name</span>
                                            <div class="lx-id-holder">Priya Nair (Sample)</div>
                                            <div class="lx-id-meta-row">
                                                <div>
                                                    <span class="lx-id-label">Member ID</span>
                                                    <span class="lx-id-val is-mono">LFC000000</span>
                                                </div>
                                                <div>
                                                    <span class="lx-id-label">Valid Thru</span>
                                                    <span class="lx-id-val">Dec 2027</span>
                                                </div>
                                                <div>
                                                    <span class="lx-id-label">Blood Group</span>
                                                    <span class="lx-id-val">O+</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="lx-id-qr-box" aria-hidden="true">
                                            <svg viewBox="0 0 29 29" fill="#103A4E" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0 0h9v9H0zM2 2v5h5V2zM3 3h3v3H3zM20 0h9v9h-9zM22 2v5h5V2zM23 3h3v3h-3zM0 20h9v9H0zM2 22v5h5v-5zM3 23h3v3H3zM12 1h2v2h-2zM16 1h2v4h-2zM11 4h3v2h-3zM14 7h4v2h-4zM1 12h4v2H1zM7 11h2v4H7zM11 11h5v2h-5zM18 11h3v4h-3zM23 11h5v2h-5zM11 15h3v4h-3zM15 16h3v2h-3zM20 17h4v2h-4zM26 15h3v4h-3zM12 21h4v2h-4zM18 20h2v5h-2zM22 22h3v3h-3zM26 22h3v6h-3zM12 25h5v3h-5zM20 26h4v3h-4z"/>
                                            </svg>
                                            <span class="lx-id-qr-caption">Sample QR</span>
                                        </div>
                                    </div>
                                    <div class="lx-id-bottom">
                                        <span class="lx-id-status"><span class="lx-id-status-dot"></span> Active (Sample)</span>
                                        <span>www.lurnixehealth.com</span>
                                    </div>
                                </div>
                            </div>

                            <!-- BACK FACE -->
                            <div class="lx-flip-face lx-flip-back" aria-hidden="true">
                                <div class="lx-id-card lx-id-back" role="region" aria-label="Back view of sample Lurnixe Family Health Card">
                                    <div class="lx-id-stripe">
                                        <span>Member Information Card</span>
                                        <span>Sample Preview</span>
                                    </div>
                                    <div class="lx-id-back-body">
                                        <div class="lx-id-back-note">
                                            <strong>Card Usage &amp; Privacy</strong>
                                            Scan the QR code on the front to view current card status, validity date, and emergency contact details. Public scan view hides sensitive notes and address records.
                                            <br><br>
                                            <strong>If Found:</strong> Please contact the support desk listed beside this notice.
                                        </div>
                                        <div class="lx-id-back-support">
                                            <h5>Support Desk</h5>
                                            <p><i class="fa-solid fa-phone" aria-hidden="true"></i><span><?php echo htmlspecialchars($card_phone); ?></span></p>
                                            <p><i class="fa-solid fa-envelope" aria-hidden="true"></i><span><?php echo htmlspecialchars($card_email); ?></span></p>
                                            <p><i class="fa-solid fa-globe" aria-hidden="true"></i><span>lurnixehealth.com</span></p>
                                        </div>
                                    </div>
                                    <div class="lx-id-back-foot">
                                        <span>Emergency Contact (Sample): +91 00000 00000</span>
                                        <span>CR80 Standard</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="lx-card-caption">Select Front View or Back View above. Public preview uses illustrative sample data only.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Card Benefits & Everyday Use -->
    <section class="lx-section" id="family-details">
        <div class="lx-container">
            <div class="lx-split lx-reveal">
                <div class="lx-media-frame">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/health-card-lifestyle.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/health-card-lifestyle-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/health-card-lifestyle.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 540px"
                        width="1152"
                        height="864"
                        alt="Smiling Indian adult holding a smartphone and a clean white and teal membership card inside a bright clinic"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

                <div>
                    <span class="lx-eyebrow lx-eyebrow-blue">
                        <i class="fa-solid fa-check-double" aria-hidden="true"></i>
                        Card Benefits
                    </span>
                    <h2 class="lx-heading-lg">Designed for Practical Everyday Use</h2>
                    <p class="lx-lead mb-3">
                        Keep the physical card in your wallet and pull up its profile on any phone whenever you need to confirm your member ID, card status, or emergency contact details.
                    </p>
                    <ul class="lx-checklist">
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Quick member identification:</strong> Clear name, unique LFC Member ID, and blood group display.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Public-safe QR lookup:</strong> Scanning shows basic identification, validity status, and emergency contact details while limiting sensitive notes.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Linked family entries:</strong> Dependent family member names, relations, and blood groups can be recorded under the primary member profile.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Renewal &amp; replacement support:</strong> Easy inquiry paths when your validity date approaches or a card needs replacing.</span>
                        </li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx-btn lx-btn-primary">
                        <span>Request Card Enrollment</span>
                        <i class="fa-solid fa-arrow-right fa-sm" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Apply & Use the Card -->
    <section class="lx-section lx-section-alt">
        <div class="lx-container">
            <div class="lx-section-head is-center lx-reveal">
                <span class="lx-eyebrow">
                    <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                    Enrollment &amp; Usage
                </span>
                <h2 class="lx-heading-lg">How to Apply and Use Your Card</h2>
                <p class="lx-lead mb-0">From submitting your initial enrollment request to scanning your QR code on the go.</p>
            </div>

            <div class="lx-steps lx-reveal">
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">01</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Submit an Inquiry</h3>
                        <p>Complete the enrollment form on our Contact page or reach out directly to our support team.</p>
                    </div>
                </article>
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">02</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Complete Registration</h3>
                        <p>Provide accurate primary and family member details to the administration desk during assisted onboarding.</p>
                    </div>
                </article>
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">03</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Receive Card &amp; QR Code</h3>
                        <p>Your unique LFC Member ID and generated card with QR code are issued with your validity period.</p>
                    </div>
                </article>
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">04</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Scan Anytime</h3>
                        <p>Open the QR Scanner page using your camera or upload a saved card image to check profile details live.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Card Status & Validity -->
    <section class="lx-section">
        <div class="lx-container">
            <div class="lx-section-head is-center lx-reveal">
                <span class="lx-eyebrow lx-eyebrow-blue">
                    <i class="fa-solid fa-shield" aria-hidden="true"></i>
                    Status &amp; Validity
                </span>
                <h2 class="lx-heading-lg">Understanding Card Statuses</h2>
                <p class="lx-lead mb-0">Every health card carries a clear status maintained by our administration team so anyone scanning knows whether it is current.</p>
            </div>

            <div class="lx-status-grid lx-reveal">
                <article class="lx-status-card is-active">
                    <span class="lx-status-badge is-active"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Active</span>
                    <h3>Active Card</h3>
                    <p>The card is currently valid and within its validity date. Scanning opens the member&rsquo;s public-safe profile details.</p>
                </article>
                <article class="lx-status-card is-expired">
                    <span class="lx-status-badge is-expired"><i class="fa-solid fa-clock" aria-hidden="true"></i> Expired</span>
                    <h3>Expired Card</h3>
                    <p>The validity date has passed. Contact our support desk to request renewal and extend your card&rsquo;s validity.</p>
                </article>
                <article class="lx-status-card is-suspended">
                    <span class="lx-status-badge is-suspended"><i class="fa-solid fa-pause-circle" aria-hidden="true"></i> Suspended</span>
                    <h3>Suspended Card</h3>
                    <p>Temporarily paused by an administrator upon request or pending review. Reach out to support for reactivation guidance.</p>
                </article>
                <article class="lx-status-card is-deactivated">
                    <span class="lx-status-badge is-deactivated"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> Deactivated</span>
                    <h3>Deactivated Card</h3>
                    <p>Disabled by administration (for example, after a lost card replacement). A new registration or replacement is required.</p>
                </article>
            </div>

            <div class="lx-notice-strip mt-4 lx-reveal">
                <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
                <div>
                    Need to <strong>renew</strong> an expired card, <strong>report a lost card</strong>, or <strong>correct member details</strong>? Submit a quick request on our <a href="<?php echo BASE_URL; ?>contact.php?request=replacement#inquiry" class="fw-semibold" style="color: var(--lx-blue);">Contact &amp; Support page</a> and our team will respond directly.
                </div>
            </div>
        </div>
    </section>

    <!-- Health Card FAQ -->
    <section class="lx-section lx-section-alt">
        <div class="lx-container">
            <div class="lx-section-head is-center lx-reveal">
                <h2 class="lx-heading-lg">Health Card Questions</h2>
                <p class="lx-lead mb-0">Quick answers about enrollment, QR privacy, renewals, and replacements.</p>
            </div>

            <div class="accordion lx-faq lx-reveal" id="cardFaqAccordion">
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#cFaq1" aria-expanded="true" aria-controls="cFaq1">
                            What information appears when someone scans my QR code?
                        </button>
                    </h3>
                    <div id="cFaq1" class="accordion-collapse collapse show" data-bs-parent="#cardFaqAccordion">
                        <div class="accordion-body">
                            To help protect privacy, the public scan view displays basic identification details such as name, photo (if uploaded), Member ID, card status, validity date, and emergency contact information. Sensitive clinical notes and full address details remain limited.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cFaq2" aria-expanded="false" aria-controls="cFaq2">
                            Can I include my family members on the health card record?
                        </button>
                    </h3>
                    <div id="cFaq2" class="accordion-collapse collapse" data-bs-parent="#cardFaqAccordion">
                        <div class="accordion-body">
                            Yes. Dependent family members can be linked under a primary member&rsquo;s profile during registration or through an update request with our administration desk.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cFaq3" aria-expanded="false" aria-controls="cFaq3">
                            What if my health card expires?
                        </button>
                    </h3>
                    <div id="cFaq3" class="accordion-collapse collapse" data-bs-parent="#cardFaqAccordion">
                        <div class="accordion-body">
                            If your card reaches its validity date, its status changes to Expired. Contact our team through the support form or by phone to request renewal.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cFaq4" aria-expanded="false" aria-controls="cFaq4">
                            How do I request a replacement for a lost or damaged card?
                        </button>
                    </h3>
                    <div id="cFaq4" class="accordion-collapse collapse" data-bs-parent="#cardFaqAccordion">
                        <div class="accordion-body">
                            Use the <a href="<?php echo BASE_URL; ?>contact.php?request=replacement#inquiry">Card Replacement inquiry form</a> or call our support number so our team can assist with securing the old card and issuing a replacement.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enrollment CTA -->
    <section class="lx-section">
        <div class="lx-container lx-reveal">
            <div class="lx-cta-band">
                <h2>Ready to Request Your Family Health Card?</h2>
                <p>Submit an enrollment inquiry today and our team will contact you with the next steps.</p>
                <div class="lx-cta-actions">
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx-btn lx-btn-white">
                        <i class="fa-solid fa-file-signature" aria-hidden="true"></i>
                        <span>Request Card Enrollment</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>services.php" class="lx-btn lx-btn-ghost-light">
                        <span>Explore Services</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
