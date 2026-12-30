<?php
/**
 * Lurnixe Health - About Us Page
 */
$page_title = "About Us";
$page_description = "Learn how Lurnixe Health helps families organize health card identification, QR-linked profiles, and appointment inquiries in one clear, accessible platform.";
$use_redesign_assets = true;
$page_og_image_rel = 'assets/images/redesign/about-team.jpg';
require_once __DIR__ . '/includes/header.php';
?>

<main id="mainContent">
    <!-- About Hero -->
    <section class="lx-subhero">
        <div class="lx-container">
            <div class="lx-subhero-grid">
                <div>
                    <nav aria-label="Breadcrumb">
                        <ol class="lx-breadcrumb">
                            <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                            <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
                            <li aria-current="page">About Us</li>
                        </ol>
                    </nav>
                    <span class="lx-eyebrow">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        About Lurnixe Health
                    </span>
                    <h1 class="lx-subhero-title">
                        Making Family Health Details <span class="lx-text-accent">Easier to Carry and Access.</span>
                    </h1>
                    <p class="lx-lead mb-4">
                        Lurnixe Health brings together a practical wallet-sized family health card, QR-based member lookup, and straightforward inquiry support in a calm, easy-to-use digital experience.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>health-card.php" class="lx-btn lx-btn-primary">
                            <i class="fa-solid fa-id-card" aria-hidden="true"></i>
                            <span>View Health Card</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>contact.php" class="lx-btn lx-btn-outline">
                            <span>Contact Our Team</span>
                        </a>
                    </div>
                </div>

                <div class="lx-media-frame">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/about-team.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/about-team-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/about-team.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 540px"
                        width="1152"
                        height="864"
                        alt="Approachable Indian doctors and a care coordinator speaking warmly with a family in a bright clinic lounge"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="lx-section">
        <div class="lx-container">
            <div class="lx-split lx-reveal">
                <div>
                    <span class="lx-eyebrow lx-eyebrow-blue">
                        <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                        Our Story
                    </span>
                    <h2 class="lx-heading-lg">Built Around a Real Everyday Need for Families</h2>
                    <p class="lx-lead mb-3">
                        When a family member visits a clinic or needs quick identification, important details&mdash;like a member ID, blood group, validity status, or emergency contact number&mdash;are often scattered across paper slips and old messages.
                    </p>
                    <p class="text-muted mb-3">
                        Lurnixe Health was created to offer a cleaner, more organized alternative. By pairing a standard CR80 physical health card with a QR code linked to a digital profile, families can carry essential identification in their wallet and view key status information from any smartphone browser.
                    </p>
                    <p class="text-muted mb-0">
                        Our focus stays practical and human-centered: keeping enrollment assisted, keeping the public QR view clear and limited, and giving families a simple way to request help or appointments whenever they need them.
                    </p>
                </div>

                <div class="lx-phone-showcase">
                    <h3 class="lx-heading-md mb-1">What the Platform Helps Families Manage</h3>
                    <p class="text-muted small mb-2">Every feature on Lurnixe Health serves a clear, everyday purpose.</p>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-blue"><i class="fa-solid fa-address-card" aria-hidden="true"></i></span>
                        <div>
                            <h4>One Consistent Card Identity</h4>
                            <p>Each registered member receives a unique LFC Member ID paired with a clear card validity status.</p>
                        </div>
                    </div>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-green"><i class="fa-solid fa-people-roof" aria-hidden="true"></i></span>
                        <div>
                            <h4>Linked Family Records</h4>
                            <p>Dependent family member details stay organized alongside the primary card holder&rsquo;s profile.</p>
                        </div>
                    </div>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-teal"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
                        <div>
                            <h4>Human-Assisted Support</h4>
                            <p>Enrollment, renewals, replacements, and appointment inquiries are handled directly by our team.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="lx-section lx-section-alt">
        <div class="lx-container">
            <div class="lx-mv-grid lx-reveal">
                <div class="lx-mv-panel lx-mv-mission">
                    <div class="lx-mv-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></div>
                    <span class="lx-eyebrow mb-2">Our Mission</span>
                    <h2 class="lx-heading-md mb-3">Simplify How Families Access Basic Health Card Information</h2>
                    <p class="mb-0" style="color: var(--lx-ink-soft); line-height: 1.72;">
                        To give families a clear, trustworthy, and mobile-friendly way to carry health card details, verify card status through a simple scan, and reach our support team without unnecessary complexity or confusing paperwork.
                    </p>
                </div>

                <div class="lx-mv-panel lx-mv-vision">
                    <div class="lx-mv-icon"><i class="fa-solid fa-eye" aria-hidden="true"></i></div>
                    <span class="lx-eyebrow lx-eyebrow-light mb-2">Our Vision</span>
                    <h2 class="lx-heading-md mb-3">More Accessible and Convenient Healthcare Organization</h2>
                    <p class="mb-0" style="line-height: 1.72;">
                        To build a thoughtful digital healthcare companion that respects every family&rsquo;s time, privacy, and comfort&mdash;making essential member identification and care coordination requests effortless from any phone or desk.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="lx-section">
        <div class="lx-container">
            <div class="lx-section-head lx-reveal">
                <span class="lx-eyebrow">
                    <i class="fa-solid fa-compass" aria-hidden="true"></i>
                    What Guides Us
                </span>
                <h2 class="lx-heading-lg">Our Core Values</h2>
                <p class="lx-lead mb-0">The principles behind how we design every page, card, and support interaction.</p>
            </div>

            <div class="lx-values-grid lx-reveal">
                <article class="lx-value-col">
                    <div class="lx-value-num">01</div>
                    <h3>Trust</h3>
                    <p>Communicate clearly about what the platform does, without exaggerated promises or hidden details.</p>
                </article>
                <article class="lx-value-col">
                    <div class="lx-value-num">02</div>
                    <h3>Accessibility</h3>
                    <p>Keep text readable, buttons easy to tap, and essential actions simple on both phones and desktops.</p>
                </article>
                <article class="lx-value-col">
                    <div class="lx-value-num">03</div>
                    <h3>Responsibility</h3>
                    <p>Show only limited public-safe information when a QR code is scanned and respect member privacy.</p>
                </article>
                <article class="lx-value-col">
                    <div class="lx-value-num">04</div>
                    <h3>Simplicity</h3>
                    <p>Focus on useful tools families actually need&mdash;card lookup, status checks, and direct inquiries.</p>
                </article>
                <article class="lx-value-col">
                    <div class="lx-value-num">05</div>
                    <h3>Family-Focused Care</h3>
                    <p>Organize records so individuals can help look after children, partners, and older relatives smoothly.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- How Our Platform Helps -->
    <section class="lx-section lx-section-blue">
        <div class="lx-container">
            <div class="lx-section-head is-center lx-reveal">
                <span class="lx-eyebrow lx-eyebrow-blue">
                    <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    Platform Capabilities
                </span>
                <h2 class="lx-heading-lg">How Our Platform Helps</h2>
                <p class="lx-lead mb-0">An honest overview of the working features available on Lurnixe Health today.</p>
            </div>

            <div class="lx-feature-rows lx-reveal">
                <a href="<?php echo BASE_URL; ?>health-card.php" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-blue"><i class="fa-solid fa-id-card-clip" aria-hidden="true"></i></span>
                    <div>
                        <h3>Digital Access to Health Card Details</h3>
                        <p>Pair your physical card with an online view displaying your Member ID, status, and validity date.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>scanner.php" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-green"><i class="fa-solid fa-qrcode" aria-hidden="true"></i></span>
                    <div>
                        <h3>Convenient Member Verification</h3>
                        <p>Scan using a phone camera or saved QR photo to pull up a card&rsquo;s current public status page.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-amber"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                    <div>
                        <h3>Appointment Inquiries</h3>
                        <p>Submit preferred visit details through our structured contact form for follow-up confirmation by our team.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>profile.php" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-teal"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                    <div>
                        <h3>Family Management</h3>
                        <p>View registered family member entries linked alongside the primary Lurnixe Health card holder.</p>
                    </div>
                </a>
            </div>

            <div class="lx-notice-strip mt-4 lx-reveal" role="note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <div>
                    <strong>Important note:</strong> Lurnixe Health helps organize health card identification and inquiry requests. It is not a medical diagnosis service, emergency dispatch service, or substitute for advice from a qualified doctor. Please see our <a href="<?php echo BASE_URL; ?>terms.php" class="fw-semibold" style="color: var(--lx-blue);">Terms &amp; Conditions</a> for full platform details.
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA -->
    <section class="lx-section">
        <div class="lx-container lx-reveal">
            <div class="lx-cta-band">
                <h2>Ready to Enroll or Have a Question?</h2>
                <p>Explore the Lurnixe Family Health Card or send our team a message&mdash;we are glad to help you get started.</p>
                <div class="lx-cta-actions">
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx-btn lx-btn-white">
                        <i class="fa-solid fa-address-card" aria-hidden="true"></i>
                        <span>Request Enrollment</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="lx-btn lx-btn-ghost-light">
                        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        <span>Contact Us</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
