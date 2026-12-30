<?php
/**
 * Lurnixe Health - Public Home Page
 */
$page_title = "Home";
$page_description = "Access your Lurnixe Family Health Card, scan cards to view member details, explore available services, and request appointments from one simple digital platform.";
$use_redesign_assets = true;
$page_og_image_rel = 'assets/images/redesign/hero-family.jpg';
require_once __DIR__ . '/includes/header.php';
?>

<main id="mainContent">
    <!-- Hero Section -->
    <section class="lx-hero">
        <div class="lx-container">
            <div class="lx-hero-grid">
                <div>
                    <span class="lx-eyebrow">
                        <i class="fa-solid fa-heart-pulse" aria-hidden="true"></i>
                        Digital Family Health Card
                    </span>
                    <h1 class="lx-heading-xl">
                        Your Family&rsquo;s Health,<br>
                        <span class="lx-text-accent">Always Within Reach.</span>
                    </h1>
                    <p class="lx-lead">
                        Access your family health card, look up member information with a quick QR scan, and request appointments through one simple, mobile-friendly platform.
                    </p>
                    <div class="lx-hero-actions">
                        <a href="<?php echo BASE_URL; ?>health-card.php" class="lx-btn lx-btn-green">
                            <i class="fa-solid fa-address-card" aria-hidden="true"></i>
                            <span>Explore Health Card</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx-btn lx-btn-outline">
                            <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
                            <span>Request Appointment</span>
                        </a>
                    </div>
                    <div class="lx-hero-meta">
                        <a href="<?php echo BASE_URL; ?>scanner.php" class="lx-text-link">
                            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            <span>Scan a health card</span>
                            <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                    <ul class="lx-hero-points">
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Family member linking</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Quick QR lookup</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Mobile-ready access</li>
                    </ul>
                </div>

                <div class="lx-hero-visual">
                    <div class="lx-media-frame">
                        <img
                            src="<?php echo BASE_URL; ?>assets/images/redesign/hero-family.jpg"
                            srcset="<?php echo BASE_URL; ?>assets/images/redesign/hero-family-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/hero-family.jpg 1152w"
                            sizes="(max-width: 991px) 100vw, 540px"
                            width="1152"
                            height="864"
                            alt="Smiling Indian father, mother, and child in a bright modern healthcare clinic lobby"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                        >
                    </div>

                    <!-- Clearly labeled HTML/CSS sample card preview -->
                    <div class="lx-hero-card-float" aria-label="Sample digital health card preview">
                        <div class="lx-hero-card-float-top">
                            <span class="lx-hero-card-float-brand">
                                <img src="<?php echo BASE_URL; ?>assets/images/qr_logo.png" width="22" height="22" alt="Lurnixe Health emblem">
                                <span>Lurnixe Health</span>
                            </span>
                            <span class="lx-sample-pill">Sample</span>
                        </div>
                        <div class="lx-hero-card-float-body">
                            <div>
                                <p class="lx-hero-card-float-name">Aarav Sharma</p>
                                <p class="lx-hero-card-float-id">ID: LFC000000 &bull; Dec 2027</p>
                                <span class="lx-hero-card-float-status">
                                    <i class="fa-solid fa-circle fa-2xs" aria-hidden="true"></i> Sample Active View
                                </span>
                            </div>
                            <div class="lx-hero-card-float-qr" aria-hidden="true">
                                <svg viewBox="0 0 29 29" width="40" height="40" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 0h9v9H0zM2 2v5h5V2zM3 3h3v3H3zM20 0h9v9h-9zM22 2v5h5V2zM23 3h3v3h-3zM0 20h9v9H0zM2 22v5h5v-5zM3 23h3v3H3zM12 1h2v2h-2zM16 1h2v4h-2zM11 4h3v2h-3zM14 7h4v2h-4zM1 12h4v2H1zM7 11h2v4H7zM11 11h5v2h-5zM18 11h3v4h-3zM23 11h5v2h-5zM11 15h3v4h-3zM15 16h3v2h-3zM20 17h4v2h-4zM26 15h3v4h-3zM12 21h4v2h-4zM18 20h2v5h-2zM22 22h3v3h-3zM26 22h3v6h-3zM12 25h5v3h-5zM20 26h4v3h-4z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions (App-style grid on mobile, compact utility bar on desktop) -->
    <section class="lx-quick-section" aria-label="Quick actions">
        <div class="lx-container">
            <div class="lx-quick-head d-lg-none">
                <h2 class="lx-quick-title">Quick Actions</h2>
                <span class="small text-muted">Tap to open</span>
            </div>
            <div class="lx-quick-grid">
                <a href="<?php echo BASE_URL; ?>health-card.php" class="lx-quick-item">
                    <span class="lx-quick-icon lx-ico-blue"><i class="fa-solid fa-id-card" aria-hidden="true"></i></span>
                    <span class="lx-quick-label">Health Card</span>
                </a>
                <a href="<?php echo BASE_URL; ?>scanner.php" class="lx-quick-item">
                    <span class="lx-quick-icon lx-ico-green"><i class="fa-solid fa-qrcode" aria-hidden="true"></i></span>
                    <span class="lx-quick-label">Scan QR</span>
                </a>
                <a href="<?php echo BASE_URL; ?>services.php" class="lx-quick-item">
                    <span class="lx-quick-icon lx-ico-teal"><i class="fa-solid fa-hand-holding-medical" aria-hidden="true"></i></span>
                    <span class="lx-quick-label">Services</span>
                </a>
                <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx-quick-item">
                    <span class="lx-quick-icon lx-ico-amber"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                    <span class="lx-quick-label">Request Visit</span>
                </a>
                <a href="<?php echo BASE_URL; ?>profile.php" class="lx-quick-item">
                    <span class="lx-quick-icon lx-ico-slate"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                    <span class="lx-quick-label">My Profile</span>
                </a>
                <a href="<?php echo BASE_URL; ?>contact.php?request=support#inquiry" class="lx-quick-item">
                    <span class="lx-quick-icon lx-ico-red"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
                    <span class="lx-quick-label">Support</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Digital Health Card Showcase -->
    <section class="lx-section lx-section-mint mt-4">
        <div class="lx-container">
            <div class="lx-split lx-reveal">
                <div class="lx-card-stage">
                    <div class="lx-id-card lx-id-front" role="img" aria-label="Sample Lurnixe Family Health Card mockup showing placeholder member name Aarav Sharma, sample ID LFC000000, and illustrative QR block">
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
                            <span class="lx-id-sample-tag">Sample Preview</span>
                        </div>
                        <div class="lx-id-main">
                            <div class="lx-id-details">
                                <span class="lx-id-label">Member Name</span>
                                <div class="lx-id-holder">Aarav Sharma</div>
                                <div class="lx-id-meta-row">
                                    <div>
                                        <span class="lx-id-label">Member ID</span>
                                        <span class="lx-id-val is-mono">LFC000000</span>
                                    </div>
                                    <div>
                                        <span class="lx-id-label">Valid Thru</span>
                                        <span class="lx-id-val">12/2027</span>
                                    </div>
                                    <div>
                                        <span class="lx-id-label">Blood Group</span>
                                        <span class="lx-id-val">B+</span>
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
                    <p class="lx-card-caption">Illustrative preview using sample information only. Not a real member card or scannable QR code.</p>
                </div>

                <div>
                    <span class="lx-eyebrow lx-eyebrow-blue">
                        <i class="fa-solid fa-address-card" aria-hidden="true"></i>
                        One Card for Your Family
                    </span>
                    <h2 class="lx-heading-lg">Keep Essential Health Card Details Ready Whenever You Need Them</h2>
                    <p class="lx-lead mb-3">
                        The Lurnixe Family Health Card pairs a wallet-sized CR80 card with a convenient online profile. Scanning the card&rsquo;s QR code opens public-safe member identification, current validity status, and emergency contact details.
                    </p>
                    <ul class="lx-checklist">
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Unique Member ID</strong> assigned during registration for straightforward lookup.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>QR-based profile access</strong> from any smartphone browser using our built-in scanner.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Clear validity &amp; status</strong> indicating whether a card is active, expired, suspended, or deactivated.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Family member records</strong> linked cleanly under the primary card holder&rsquo;s account.</span>
                        </li>
                    </ul>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>health-card.php" class="lx-btn lx-btn-primary">
                            <span>Explore Card Benefits</span>
                            <i class="fa-solid fa-arrow-right fa-sm" aria-hidden="true"></i>
                        </a>
                        <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx-btn lx-btn-outline">
                            Request Enrollment
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works (Connected Process Timeline) -->
    <section class="lx-section">
        <div class="lx-container">
            <div class="lx-section-head is-center lx-reveal">
                <span class="lx-eyebrow">
                    <i class="fa-solid fa-route" aria-hidden="true"></i>
                    Simple Process
                </span>
                <h2 class="lx-heading-lg">How Lurnixe Health Works</h2>
                <p class="lx-lead mb-0">Four straightforward steps to enroll your family and start using your digital and physical health card.</p>
            </div>

            <div class="lx-steps lx-reveal">
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">01</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Request Enrollment</h3>
                        <p>Send a health card enrollment inquiry online or reach out directly to our support team by phone or WhatsApp.</p>
                    </div>
                </article>
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">02</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Complete Registration</h3>
                        <p>Our administration desk assists you in registering the primary card holder and linked family member details.</p>
                    </div>
                </article>
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">03</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Receive Your Health Card</h3>
                        <p>Get your assigned LFC Member ID, printed CR80 health card, and unique QR code tied to your member profile.</p>
                    </div>
                </article>
                <article class="lx-step">
                    <div class="lx-step-head">
                        <span class="lx-step-num">04</span>
                        <span class="lx-step-line" aria-hidden="true"></span>
                    </div>
                    <div>
                        <h3>Scan &amp; Access Details</h3>
                        <p>Use the mobile QR scanner anytime to check card status, validity dates, and public-safe emergency contact info.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Healthcare Services Overview -->
    <section class="lx-section lx-section-alt">
        <div class="lx-container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 lx-reveal">
                <div class="lx-section-head mb-0">
                    <span class="lx-eyebrow lx-eyebrow-blue">
                        <i class="fa-solid fa-grip" aria-hidden="true"></i>
                        Available Services
                    </span>
                    <h2 class="lx-heading-lg mb-2">Practical Tools Built for Everyday Access</h2>
                    <p class="lx-lead mb-0">Explore the services currently supported across the Lurnixe Health platform.</p>
                </div>
                <a href="<?php echo BASE_URL; ?>services.php" class="lx-btn lx-btn-outline flex-shrink-0">
                    <span>Explore Services</span>
                    <i class="fa-solid fa-arrow-right fa-sm" aria-hidden="true"></i>
                </a>
            </div>

            <div class="lx-feature-rows lx-reveal">
                <a href="<?php echo BASE_URL; ?>health-card.php" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-blue"><i class="fa-solid fa-id-card" aria-hidden="true"></i></span>
                    <div>
                        <h3>Family Health Card</h3>
                        <p>Compact wallet-sized card carrying your member ID, basic identification, and QR link.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>scanner.php" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-green"><i class="fa-solid fa-qrcode" aria-hidden="true"></i></span>
                    <div>
                        <h3>QR Card Verification</h3>
                        <p>Open the camera or choose a card image to check member status and validity quickly.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>profile.php" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-teal"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span>
                    <div>
                        <h3>Member Information</h3>
                        <p>View organized profile identification, card validity details, and emergency contacts.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-amber"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                    <div>
                        <h3>Appointment Requests</h3>
                        <p>Submit a visit inquiry online. Appointments are confirmed directly by our team.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>health-card.php#family-details" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-slate"><i class="fa-solid fa-people-roof" aria-hidden="true"></i></span>
                    <div>
                        <h3>Family Member Details</h3>
                        <p>Keep spouse, children, and parent details linked under one primary health card record.</p>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>contact.php?request=support#inquiry" class="lx-feature-row">
                    <span class="lx-feature-row-icon lx-ico-red"><i class="fa-solid fa-life-ring" aria-hidden="true"></i></span>
                    <div>
                        <h3>Customer Support</h3>
                        <p>Reach our desk for enrollment guidance, card renewals, replacements, or profile updates.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Why Choose Lurnixe Health -->
    <section class="lx-section">
        <div class="lx-container">
            <div class="lx-split lx-reveal">
                <div>
                    <span class="lx-eyebrow">
                        <i class="fa-solid fa-star" aria-hidden="true"></i>
                        Why Lurnixe Health
                    </span>
                    <h2 class="lx-heading-lg">Designed Around Simplicity, Clarity, and Family Convenience</h2>
                    <p class="lx-lead mb-4">
                        Healthcare paperwork should not slow your family down. We focus on keeping essential card details easy to locate, readable on any phone, and supported by a real team when you need help.
                    </p>
                    <ul class="lx-checklist mb-0">
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Easy access to card information</strong> whenever you scan or check your profile.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Family-focused organization</strong> keeping linked dependent records together.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Convenient QR scanning</strong> via live camera or uploaded card image.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Mobile-friendly experience</strong> with large touch targets and fast navigation.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Simple enrollment process</strong> guided step by step by our administration desk.</span>
                        </li>
                        <li>
                            <span class="lx-checklist-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span><strong>Accessible support</strong> for renewals, replacements, and profile corrections.</span>
                        </li>
                    </ul>
                </div>

                <div class="lx-phone-showcase" aria-label="Overview of mobile platform experience">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-bold small text-uppercase" style="color: var(--lx-blue); letter-spacing: 0.05em;">Mobile-First Experience</span>
                        <span class="badge rounded-pill" style="background: var(--lx-green-soft); color: var(--lx-green-dark); border: 1px solid var(--lx-green-border);">Built for Everyday Use</span>
                    </div>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-green"><i class="fa-solid fa-camera" aria-hidden="true"></i></span>
                        <div>
                            <h4>Live Camera &amp; Gallery QR Scan</h4>
                            <p>Scan a physical card directly or pick a saved QR photo from your phone.</p>
                        </div>
                    </div>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-blue"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>
                        <div>
                            <h4>Public-Safe Profile View</h4>
                            <p>Shows member identification, validity status, and emergency contact while keeping private notes limited.</p>
                        </div>
                    </div>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-amber"><i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i></span>
                        <div>
                            <h4>Guided Inquiry Routing</h4>
                            <p>Direct enrollment, appointment, replacement, and correction requests straight to our desk.</p>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-1">
                        <span class="small text-muted">Works in Chrome, Safari &amp; desktop browsers.</span>
                        <a href="<?php echo BASE_URL; ?>about.php" class="lx-text-link">About us <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="lx-section lx-section-alt" id="faq">
        <div class="lx-container">
            <div class="lx-section-head is-center lx-reveal">
                <span class="lx-eyebrow lx-eyebrow-blue">
                    <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
                    Common Questions
                </span>
                <h2 class="lx-heading-lg">Frequently Asked Questions</h2>
                <p class="lx-lead mb-0">Straightforward answers about the Lurnixe Health Card and how to use this website.</p>
            </div>

            <div class="accordion lx-faq lx-reveal" id="homeFaqAccordion">
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#hFaq1" aria-expanded="true" aria-controls="hFaq1">
                            What is Lurnixe Health?
                        </button>
                    </h3>
                    <div id="hFaq1" class="accordion-collapse collapse show" data-bs-parent="#homeFaqAccordion">
                        <div class="accordion-body">
                            Lurnixe Health is a digital family health card platform that pairs a physical wallet-sized card with a QR-linked member profile, helping families organize basic identification, linked family member records, and inquiry requests in one place.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hFaq2" aria-expanded="false" aria-controls="hFaq2">
                            How do I apply for a health card?
                        </button>
                    </h3>
                    <div id="hFaq2" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                        <div class="accordion-body">
                            Visit our <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry">Health Card Enrollment form</a> and submit your contact details, or reach out directly via phone or WhatsApp. Our administration team will guide you through registration and issuing your LFC Member ID.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hFaq3" aria-expanded="false" aria-controls="hFaq3">
                            How can I scan my health card?
                        </button>
                    </h3>
                    <div id="hFaq3" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                        <div class="accordion-body">
                            Tap the central <strong>Scan</strong> button in the mobile bar or open the <a href="<?php echo BASE_URL; ?>scanner.php">QR Scanner page</a>. You can point your device camera at the card&rsquo;s QR code or upload a saved photo of the QR code to open the member profile.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hFaq4" aria-expanded="false" aria-controls="hFaq4">
                            How can I request an appointment?
                        </button>
                    </h3>
                    <div id="hFaq4" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                        <div class="accordion-body">
                            Use the <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry">Request Appointment form</a> to share your preferred timing and contact information. Submitting the form sends a request only&mdash;your appointment is confirmed once our team contacts you directly.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hFaq5" aria-expanded="false" aria-controls="hFaq5">
                            What should I do if I lose my card?
                        </button>
                    </h3>
                    <div id="hFaq5" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                        <div class="accordion-body">
                            Let our support desk know right away through the <a href="<?php echo BASE_URL; ?>contact.php?request=replacement#inquiry">Card Replacement form</a> or by phone. An administrator can temporarily suspend the old card if needed and assist with issuing a replacement.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hFaq6" aria-expanded="false" aria-controls="hFaq6">
                            How can I update my information?
                        </button>
                    </h3>
                    <div id="hFaq6" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                        <div class="accordion-body">
                            Submit a <a href="<?php echo BASE_URL; ?>contact.php?request=correction#inquiry">Profile Correction request</a> telling us which detail needs updating. For your privacy, please avoid placing sensitive medical information in the public form.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hFaq7" aria-expanded="false" aria-controls="hFaq7">
                            How do I contact customer support?
                        </button>
                    </h3>
                    <div id="hFaq7" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                        <div class="accordion-body">
                            You can reach our team by phone, email, WhatsApp (when listed), or the online inquiry form on our <a href="<?php echo BASE_URL; ?>contact.php">Contact Us page</a>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final Call To Action -->
    <section class="lx-section">
        <div class="lx-container lx-reveal">
            <div class="lx-cta-band">
                <span class="lx-eyebrow lx-eyebrow-light">
                    <i class="fa-solid fa-heart-pulse" aria-hidden="true"></i>
                    Get Started
                </span>
                <h2>Take the Next Step for Your Family&rsquo;s Health.</h2>
                <p>Send an enrollment request or speak with our support team to learn how the Lurnixe Family Health Card can simplify everyday access to your family&rsquo;s details.</p>
                <div class="lx-cta-actions">
                    <a href="<?php echo BASE_URL; ?>contact.php?request=card#inquiry" class="lx-btn lx-btn-white">
                        <i class="fa-solid fa-address-card" aria-hidden="true"></i>
                        <span>Request Enrollment</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="lx-btn lx-btn-ghost-light">
                        <i class="fa-solid fa-headset" aria-hidden="true"></i>
                        <span>Contact Our Team</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
