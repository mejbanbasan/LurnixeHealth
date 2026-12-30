<?php
/**
 * Lurnixe Health - Services Page
 */
$page_title = "Services";
$page_description = "Explore available Lurnixe Health services including family health cards, QR verification, digital member profiles, appointment requests, and dedicated support.";
$use_redesign_assets = true;
$page_og_image_rel = 'assets/images/redesign/services-consultation.jpg';
require_once __DIR__ . '/includes/header.php';
$svc_phone = trim($settings['contact_phone'] ?? '');
$svc_tel = preg_replace('/[^0-9+]/', '', $svc_phone);
$svc_whatsapp = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
?>

<main id="mainContent">
    <!-- Services Hero -->
    <section class="lx-subhero">
        <div class="lx-container">
            <div class="lx-subhero-grid">
                <div>
                    <nav aria-label="Breadcrumb">
                        <ol class="lx-breadcrumb">
                            <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                            <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
                            <li aria-current="page">Services</li>
                        </ol>
                    </nav>
                    <span class="lx-eyebrow">
                        <i class="fa-solid fa-hand-holding-medical" aria-hidden="true"></i>
                        Available Services
                    </span>
                    <h1 class="lx-subhero-title">
                        Practical Healthcare Services, <span class="lx-text-accent">Organized Simply.</span>
                    </h1>
                    <p class="lx-lead mb-4">
                        Discover the real, working tools available through Lurnixe Health&mdash;from family health cards and instant QR status lookup to guided appointment requests and ongoing member support.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx-btn lx-btn-green">
                            <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
                            <span>Request Appointment</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>scanner.php" class="lx-btn lx-btn-outline">
                            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            <span>Scan Health Card</span>
                        </a>
                    </div>
                </div>

                <div class="lx-media-frame">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/services-consultation.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/services-consultation-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/services-consultation.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 540px"
                        width="1152"
                        height="864"
                        alt="Friendly Indian doctor speaking attentively with an adult patient inside a bright modern consultation room"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Searchable & Filterable Available Services -->
    <section class="lx-section">
        <div class="lx-container">
            <div class="lx-section-head mb-4 lx-reveal">
                <span class="lx-eyebrow lx-eyebrow-blue">
                    <i class="fa-solid fa-compass" aria-hidden="true"></i>
                    Browse Services
                </span>
                <h2 class="lx-heading-lg mb-2">What You Can Do With Lurnixe Health</h2>
                <p class="lx-lead mb-0">Filter by category or search by keyword to jump straight to the right page or request form.</p>
            </div>

            <div class="lx-filter-bar lx-reveal" role="region" aria-label="Filter services">
                <div class="lx-search-wrap">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <label for="lxServiceSearch" class="visually-hidden">Search services</label>
                    <input type="search" id="lxServiceSearch" class="lx-search-input" placeholder="Search services (e.g. QR, family, card)...">
                </div>
                <div class="lx-chips" role="group" aria-label="Service categories">
                    <button type="button" class="lx-chip" data-lx-filter="all" aria-pressed="true">All Services</button>
                    <button type="button" class="lx-chip" data-lx-filter="card" aria-pressed="false">Health Card</button>
                    <button type="button" class="lx-chip" data-lx-filter="verify" aria-pressed="false">Verification</button>
                    <button type="button" class="lx-chip" data-lx-filter="appointments" aria-pressed="false">Appointments</button>
                    <button type="button" class="lx-chip" data-lx-filter="support" aria-pressed="false">Support</button>
                </div>
            </div>

            <p id="lxServiceCount" class="small text-muted mb-3 fw-semibold" aria-live="polite">Showing all 6 services</p>

            <div class="lx-services-grid" id="lxServicesGrid">
                <!-- Service 1 -->
                <article class="lx-service-item lx-reveal" data-lx-service-cat="card" data-lx-keywords="health card pvc cr80 membership enrollment id wallet">
                    <div class="lx-service-top">
                        <span class="lx-service-icon lx-ico-blue"><i class="fa-solid fa-address-card" aria-hidden="true"></i></span>
                        <span class="lx-service-cat">Health Card</span>
                    </div>
                    <h3>Family Health Card</h3>
                    <p>A physical wallet-sized CR80 health card linked to your unique LFC Member ID and online verification profile.</p>
                    <div class="lx-service-help"><strong>How it helps:</strong> Keeps basic member identification, blood group, and QR access ready whenever you carry your wallet.</div>
                    <a href="<?php echo BASE_URL; ?>health-card.php" class="lx-text-link">
                        <span>Explore Health Card</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </article>

                <!-- Service 2 -->
                <article class="lx-service-item lx-reveal" data-lx-service-cat="card" data-lx-keywords="digital member profile account view status validity blood group">
                    <div class="lx-service-top">
                        <span class="lx-service-icon lx-ico-teal"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span>
                        <span class="lx-service-cat">Health Card</span>
                    </div>
                    <h3>Digital Member Profile</h3>
                    <p>View an organized member summary displaying identification details, current validity status, and emergency contact information.</p>
                    <div class="lx-service-help"><strong>How it helps:</strong> Reduces the hassle of searching through scattered paperwork or old messages on your phone.</div>
                    <a href="<?php echo BASE_URL; ?>profile.php" class="lx-text-link">
                        <span>Open Profile View</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </article>

                <!-- Service 3 -->
                <article class="lx-service-item lx-reveal" data-lx-service-cat="verify" data-lx-keywords="qr scanner verify scan camera upload image lookup status">
                    <div class="lx-service-top">
                        <span class="lx-service-icon lx-ico-green"><i class="fa-solid fa-qrcode" aria-hidden="true"></i></span>
                        <span class="lx-service-cat">Verification</span>
                    </div>
                    <h3>QR Card Verification</h3>
                    <p>Built-in browser QR scanner that works with your live phone camera or a saved image of a card&rsquo;s QR code.</p>
                    <div class="lx-service-help"><strong>How it helps:</strong> Quickly checks whether a Lurnixe Health Card is active, expired, suspended, or deactivated.</div>
                    <a href="<?php echo BASE_URL; ?>scanner.php" class="lx-text-link">
                        <span>Open QR Scanner</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </article>

                <!-- Service 4 -->
                <article class="lx-service-item lx-reveal" data-lx-service-cat="appointments" data-lx-keywords="appointment request visit booking schedule clinic doctor inquiry">
                    <div class="lx-service-top">
                        <span class="lx-service-icon lx-ico-amber"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                        <span class="lx-service-cat">Appointments</span>
                    </div>
                    <h3>Appointment Requests</h3>
                    <p>Submit your preferred timing and contact details through our structured appointment inquiry form.</p>
                    <div class="lx-service-help"><strong>How it helps:</strong> Sends your request directly to our team so they can follow up and confirm availability with you.</div>
                    <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx-text-link">
                        <span>Request Appointment</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </article>

                <!-- Service 5 -->
                <article class="lx-service-item lx-reveal" data-lx-service-cat="card" data-lx-keywords="family members dependent spouse child parents linked records">
                    <div class="lx-service-top">
                        <span class="lx-service-icon lx-ico-slate"><i class="fa-solid fa-people-roof" aria-hidden="true"></i></span>
                        <span class="lx-service-cat">Health Card</span>
                    </div>
                    <h3>Family Member Details</h3>
                    <p>Keep dependent family members&mdash;such as a spouse, children, or parents&mdash;recorded alongside the primary card holder.</p>
                    <div class="lx-service-help"><strong>How it helps:</strong> Brings basic household details together so managing family card information feels simpler.</div>
                    <a href="<?php echo BASE_URL; ?>health-card.php#family-details" class="lx-text-link">
                        <span>Learn About Family Cards</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </article>

                <!-- Service 6 -->
                <article class="lx-service-item lx-reveal" data-lx-service-cat="support" data-lx-keywords="support help renewal replacement lost card correction update contact">
                    <div class="lx-service-top">
                        <span class="lx-service-icon lx-ico-red"><i class="fa-solid fa-life-ring" aria-hidden="true"></i></span>
                        <span class="lx-service-cat">Support</span>
                    </div>
                    <h3>Card Support &amp; Updates</h3>
                    <p>Get direct help with new enrollments, card renewals, lost card replacements, and member profile corrections.</p>
                    <div class="lx-service-help"><strong>How it helps:</strong> Connects you directly with our administration desk whenever your details or card status need attention.</div>
                    <a href="<?php echo BASE_URL; ?>contact.php?request=support#inquiry" class="lx-text-link">
                        <span>Contact Support</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </article>

                <!-- Empty State -->
                <div class="lx-empty-state" id="lxServicesEmpty" hidden>
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <h3 class="lx-heading-md mb-2">No matching services found</h3>
                    <p class="text-muted mb-3">Try a different keyword or clear the category filter to see everything available.</p>
                    <button type="button" class="lx-btn lx-btn-outline lx-btn-sm" id="lxClearFilters">
                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                        <span>Clear Filters</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Appointment Request Clarity Section -->
    <section class="lx-section lx-section-mint">
        <div class="lx-container">
            <div class="lx-split lx-reveal">
                <div>
                    <span class="lx-eyebrow">
                        <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
                        Appointment Inquiries
                    </span>
                    <h2 class="lx-heading-lg">Need to Request a Visit?</h2>
                    <p class="lx-lead mb-3">
                        Use our online form to share your contact information and preferred date or time window.
                    </p>
                    <div class="lx-notice-strip mb-4" role="note">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        <div>
                            <strong>Please note:</strong> Submitting the online form sends an <strong>appointment request</strong>&mdash;it does not automatically confirm a slot. Our team reviews every inquiry and confirms appointment availability directly with you.
                        </div>
                    </div>
                    <a href="<?php echo BASE_URL; ?>contact.php?request=appointment#inquiry" class="lx-btn lx-btn-green">
                        <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                        <span>Go to Appointment Request Form</span>
                    </a>
                </div>

                <div class="lx-phone-showcase">
                    <h3 class="lx-heading-md mb-1">Looking for Something Else?</h3>
                    <p class="text-muted small mb-2">Reach our support team directly if you did not find what you need above.</p>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-blue"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                        <div>
                            <h4>Send an Online Inquiry</h4>
                            <p>Choose General Inquiry, Enrollment, Replacement, or Profile Correction.</p>
                        </div>
                    </div>
                    <?php if (!empty($svc_tel)): ?>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-green"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                        <div>
                            <h4>Call Support</h4>
                            <p><a href="tel:<?php echo htmlspecialchars($svc_tel); ?>" class="fw-bold text-decoration-none" style="color: var(--lx-blue);"><?php echo htmlspecialchars($svc_phone); ?></a></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($svc_whatsapp)): ?>
                    <div class="lx-phone-card">
                        <span class="lx-phone-card-icon lx-ico-teal"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                        <div>
                            <h4>WhatsApp Support</h4>
                            <p><a href="https://wa.me/<?php echo htmlspecialchars($svc_whatsapp); ?>" target="_blank" rel="noopener noreferrer" class="fw-bold text-decoration-none" style="color: var(--lx-green-dark);">Start a WhatsApp chat</a></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="lx-btn lx-btn-outline lx-btn-sm align-self-start">
                        <span>Visit Contact Page</span>
                        <i class="fa-solid fa-arrow-right fa-xs" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
