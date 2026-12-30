<?php
/**
 * Lurnixe Health - Contact & Inquiry Page
 */
$page_title = "Contact Us";
$page_description = "Contact Lurnixe Health for health card enrollment, appointment requests, card replacements, profile corrections, or customer support.";
$use_redesign_assets = true;
$page_og_image_rel = 'assets/images/redesign/contact-support.jpg';
require_once __DIR__ . '/includes/header.php';

// Supported inquiry categories (keeps existing URL query parameters working)
$inquiry_types = [
    'general' => [
        'label' => 'General Inquiry',
        'heading' => 'Send a Message',
        'subject' => 'General Inquiry',
        'helper' => 'Share how our team can help you. Please avoid including private medical records or card numbers.'
    ],
    'card' => [
        'label' => 'Card Enrollment',
        'heading' => 'Health Card Enrollment',
        'subject' => 'Health Card Enrollment Request',
        'helper' => 'Let us know you would like to enroll for a Lurnixe Family Health Card. Our team will follow up with registration steps.'
    ],
    'appointment' => [
        'label' => 'Appointment Request',
        'heading' => 'Request an Appointment',
        'subject' => 'Appointment Request',
        'helper' => 'Tell us your preferred clinic, date, and time window. Your appointment is a request until confirmed directly by our team.'
    ],
    'replacement' => [
        'label' => 'Card Replacement',
        'heading' => 'Card Replacement Request',
        'subject' => 'Health Card Replacement Request',
        'helper' => 'Lost or damaged your card? Share your contact details and our team will help verify and arrange a replacement.'
    ],
    'correction' => [
        'label' => 'Profile Correction',
        'heading' => 'Profile Correction Request',
        'subject' => 'Profile Information Correction',
        'helper' => 'Need to update your name, contact number, or family details? Tell us what needs review without sharing sensitive medical notes.'
    ],
    'support' => [
        'label' => 'Customer Support',
        'heading' => 'Customer Support',
        'subject' => 'Customer Support Request',
        'helper' => 'Describe the issue you are experiencing with the website, QR scanner, or card access and we will gladly assist.'
    ]
];

$requested_key = strtolower(trim($_POST['request_type'] ?? ($_GET['request'] ?? 'general')));
if (!array_key_exists($requested_key, $inquiry_types)) {
    $requested_key = 'general';
}
$active_type = $inquiry_types[$requested_key];

$form_name = '';
$form_email = '';
$form_phone = '';
$form_subject = $active_type['subject'];
$form_message = '';
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    $honeypot = trim($_POST['website_url'] ?? '');

    $form_name = trim($_POST['name'] ?? '');
    $form_email = trim($_POST['email'] ?? '');
    $raw_phone = trim($_POST['phone'] ?? '');
    $form_phone = preg_replace('/\D/', '', $raw_phone);
    $form_subject = trim($_POST['subject'] ?? '');
    $form_message = trim($_POST['message'] ?? '');

    if ($honeypot !== '') {
        // Silently ignore automated spam submissions
        $error_msg = 'We could not process your request right now. Please try again or call our support desk.';
    } elseif (!verify_csrf_token($csrf_token)) {
        $error_msg = 'Your session expired. Please refresh the page and submit the form again.';
    } elseif ($form_name === '' || $form_email === '' || $form_phone === '' || $form_message === '') {
        $error_msg = 'Please complete all required fields before submitting.';
    } elseif (!filter_var($form_email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{10}$/', $form_phone)) {
        $error_msg = 'Please enter a valid 10-digit phone number.';
    } elseif (strlen($form_message) < 8) {
        $error_msg = 'Please share a brief message (at least 8 characters) so our team can assist you.';
    } else {
        try {
            require_once __DIR__ . '/includes/db.php';
            $label = $active_type['label'];
            $final_subject = $form_subject !== '' ? $form_subject : $active_type['subject'];
            // Preserve inquiry type & subject inside existing `message` column without schema changes
            $stored_message = '[' . $label . '] ' . $final_subject . "\n\n" . $form_message;

            $stmt = $pdo->prepare("INSERT INTO contact_inquiries (full_name, email, phone, message, status) VALUES (?, ?, ?, ?, 'new')");
            $saved = $stmt->execute([
                sanitize_input($form_name),
                sanitize_input($form_email),
                sanitize_input($form_phone),
                sanitize_input($stored_message)
            ]);

            if ($saved) {
                $success_msg = 'Thank you, ' . htmlspecialchars($form_name, ENT_QUOTES, 'UTF-8') . '. Your ' . htmlspecialchars(strtolower($label), ENT_QUOTES, 'UTF-8') . ' has been received. Our team will contact you shortly.';
                // Clear form fields on confirmed save
                $form_name = '';
                $form_email = '';
                $form_phone = '';
                $form_message = '';
                $form_subject = $active_type['subject'];
            } else {
                $error_msg = 'We could not save your inquiry right now. Please try again later or reach us by phone.';
            }
        } catch (PDOException $e) {
            error_log("Failed to save contact inquiry: " . $e->getMessage());
            $error_msg = 'We could not save your inquiry right now. Please try again later or reach us by phone.';
        }
    }
}

$csrf = get_csrf_token();

// Dynamic database-backed contact details
$c_phone = trim($settings['contact_phone'] ?? '');
$c_phone_href = preg_replace('/[^0-9+]/', '', $c_phone);
$c_email = trim($settings['contact_email'] ?? '');
$c_address = trim($settings['contact_address'] ?? '');
$c_whatsapp = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
$c_hours = trim($settings['working_hours'] ?? ($settings['contact_hours'] ?? ''));
$whatsapp_msg = rawurlencode('Hello Lurnixe Health, I would like assistance with: ' . $active_type['label']);
?>

<main id="mainContent">
    <!-- Contact Hero -->
    <section class="lx-subhero">
        <div class="lx-container">
            <div class="lx-subhero-grid">
                <div>
                    <nav aria-label="Breadcrumb">
                        <ol class="lx-breadcrumb">
                            <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                            <li class="sep" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></li>
                            <li aria-current="page">Contact Us</li>
                        </ol>
                    </nav>
                    <span class="lx-eyebrow">
                        <i class="fa-solid fa-headset" aria-hidden="true"></i>
                        We&rsquo;re Here to Help
                    </span>
                    <h1 class="lx-subhero-title">
                        Get in Touch With <span class="lx-text-accent">Lurnixe Health</span>
                    </h1>
                    <p class="lx-lead mb-3">
                        Reach out for health card enrollment, appointment requests, card replacements, profile corrections, or general questions.
                    </p>
                    <div class="lx-mobile-contact-strip">
                        <?php if ($c_phone_href !== ''): ?>
                            <a href="tel:<?php echo htmlspecialchars($c_phone_href); ?>" class="lx-btn lx-btn-primary lx-btn-sm">
                                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                                <span>Call Support</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($c_whatsapp !== ''): ?>
                            <a href="https://wa.me/<?php echo htmlspecialchars($c_whatsapp); ?>?text=<?php echo $whatsapp_msg; ?>" target="_blank" rel="noopener noreferrer" class="lx-btn lx-btn-green lx-btn-sm">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                                <span>WhatsApp</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($c_email !== ''): ?>
                            <a href="mailto:<?php echo htmlspecialchars($c_email); ?>" class="lx-btn lx-btn-outline lx-btn-sm">
                                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                                <span>Email Us</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="lx-media-frame">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/contact-support.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/contact-support-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/contact-support.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 540px"
                        width="1152"
                        height="864"
                        alt="Friendly Indian customer support representative smiling at a modern healthcare reception desk"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Details & Inquiry Form -->
    <section class="lx-section">
        <div class="lx-container">
            <div class="lx-contact-grid">
                <!-- Left Column: Official DB-Driven Contact Information -->
                <aside class="lx-contact-panel lx-reveal" aria-label="Contact information">
                    <h2 class="lx-heading-md mb-2">Direct Contact Channels</h2>
                    <p class="text-muted small mb-0">Use any of our official support details below or send a request through the form.</p>

                    <div class="lx-contact-list">
                        <?php if ($c_phone !== ''): ?>
                            <div class="lx-contact-item">
                                <span class="lx-contact-item-icon lx-ico-blue"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                <div class="lx-contact-item-body">
                                    <p class="lx-contact-item-label">Phone Support</p>
                                    <a href="tel:<?php echo htmlspecialchars($c_phone_href); ?>" class="lx-contact-item-value"><?php echo htmlspecialchars($c_phone); ?></a>
                                </div>
                                <button type="button" class="lx-copy-btn" data-lx-copy="<?php echo htmlspecialchars($c_phone); ?>" aria-label="Copy phone number">
                                    <i class="fa-regular fa-copy" aria-hidden="true"></i>
                                    <span>Copy</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_email !== ''): ?>
                            <div class="lx-contact-item">
                                <span class="lx-contact-item-icon lx-ico-teal"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                <div class="lx-contact-item-body">
                                    <p class="lx-contact-item-label">Email Support</p>
                                    <a href="mailto:<?php echo htmlspecialchars($c_email); ?>" class="lx-contact-item-value"><?php echo htmlspecialchars($c_email); ?></a>
                                </div>
                                <button type="button" class="lx-copy-btn" data-lx-copy="<?php echo htmlspecialchars($c_email); ?>" aria-label="Copy email address">
                                    <i class="fa-regular fa-copy" aria-hidden="true"></i>
                                    <span>Copy</span>
                                </button>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_whatsapp !== ''): ?>
                            <div class="lx-contact-item">
                                <span class="lx-contact-item-icon lx-ico-green"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                                <div class="lx-contact-item-body">
                                    <p class="lx-contact-item-label">WhatsApp Chat</p>
                                    <a href="https://wa.me/<?php echo htmlspecialchars($c_whatsapp); ?>?text=<?php echo $whatsapp_msg; ?>" target="_blank" rel="noopener noreferrer" class="lx-contact-item-value">
                                        Chat with our team
                                        <i class="fa-solid fa-arrow-up-right-from-square fa-2xs ms-1" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_address !== ''): ?>
                            <div class="lx-contact-item">
                                <span class="lx-contact-item-icon lx-ico-slate"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                                <div class="lx-contact-item-body">
                                    <p class="lx-contact-item-label">Office Address</p>
                                    <span class="lx-contact-item-value" style="font-weight: 600;"><?php echo nl2br(htmlspecialchars($c_address)); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_hours !== ''): ?>
                            <div class="lx-contact-item">
                                <span class="lx-contact-item-icon lx-ico-amber"><i class="fa-solid fa-clock" aria-hidden="true"></i></span>
                                <div class="lx-contact-item-body">
                                    <p class="lx-contact-item-label">Working Hours</p>
                                    <span class="lx-contact-item-value" style="font-weight: 600;"><?php echo htmlspecialchars($c_hours); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="lx-notice-strip mt-3" role="note" style="background: #FFFFFF;">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                        <div class="small">
                            <strong>Your privacy matters:</strong> Please share only basic contact details and your request summary. Do not submit private medical files or sensitive card numbers through this public form.
                        </div>
                    </div>
                </aside>

                <!-- Right Column: Interactive Inquiry Form -->
                <div class="lx-form-card lx-reveal" id="inquiry">
                    <h2 class="lx-heading-md mb-1" id="lxFormHeading"><?php echo htmlspecialchars($active_type['heading']); ?></h2>
                    <p class="text-muted small mb-3">Select your inquiry type so our team can respond accurately.</p>

                    <?php if ($success_msg !== ''): ?>
                        <div class="lx-alert lx-alert-success" role="status" aria-live="polite">
                            <i class="fa-solid fa-circle-check mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <div><?php echo $success_msg; ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_msg !== ''): ?>
                        <div class="lx-alert lx-alert-error" role="alert" aria-live="assertive">
                            <i class="fa-solid fa-circle-exclamation mt-1 flex-shrink-0" aria-hidden="true"></i>
                            <div><?php echo htmlspecialchars($error_msg); ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Inquiry Type Selector -->
                    <div class="lx-type-grid" role="group" aria-label="Choose inquiry type">
                        <?php foreach ($inquiry_types as $key => $info):
                            $is_sel = ($key === $requested_key);
                        ?>
                            <button
                                type="button"
                                class="lx-type-btn<?php echo $is_sel ? ' is-selected' : ''; ?>"
                                data-lx-inquiry-type="<?php echo htmlspecialchars($key); ?>"
                                aria-pressed="<?php echo $is_sel ? 'true' : 'false'; ?>"
                            >
                                <?php echo htmlspecialchars($info['label']); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="lx-form-helper" id="lxFormHelper" aria-live="polite">
                        <i class="fa-solid fa-circle-info mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($active_type['helper']); ?></span>
                    </div>

                    <form action="<?php echo BASE_URL; ?>contact.php?request=<?php echo htmlspecialchars($requested_key); ?>#inquiry" method="POST" id="lxContactForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                        <input type="hidden" name="request_type" id="request_type" value="<?php echo htmlspecialchars($requested_key); ?>">
                        <div class="lx-hp" aria-hidden="true">
                            <label for="website_url">Leave this field empty</label>
                            <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label lx-form-label">Full Name <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control lx-input"
                                    id="name"
                                    name="name"
                                    autocomplete="name"
                                    required
                                    maxlength="100"
                                    value="<?php echo htmlspecialchars($form_name); ?>"
                                    placeholder="Enter your full name"
                                >
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label lx-form-label">Phone Number <span class="text-danger">*</span></label>
                                <input
                                    type="tel"
                                    class="form-control lx-input"
                                    id="phone"
                                    name="phone"
                                    inputmode="numeric"
                                    autocomplete="tel-national"
                                    pattern="[0-9]{10}"
                                    maxlength="10"
                                    required
                                    value="<?php echo htmlspecialchars($form_phone); ?>"
                                    placeholder="10-digit mobile number"
                                >
                                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label lx-form-label">Email Address <span class="text-danger">*</span></label>
                                <input
                                    type="email"
                                    class="form-control lx-input"
                                    id="email"
                                    name="email"
                                    autocomplete="email"
                                    required
                                    maxlength="100"
                                    value="<?php echo htmlspecialchars($form_email); ?>"
                                    placeholder="you@example.com"
                                >
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label lx-form-label">Subject</label>
                                <input
                                    type="text"
                                    class="form-control lx-input"
                                    id="subject"
                                    name="subject"
                                    maxlength="120"
                                    value="<?php echo htmlspecialchars($form_subject); ?>"
                                    placeholder="Brief subject line"
                                >
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label lx-form-label">Message <span class="text-danger">*</span></label>
                                <textarea
                                    class="form-control lx-input"
                                    id="message"
                                    name="message"
                                    rows="5"
                                    minlength="8"
                                    required
                                    placeholder="Share how we can help you (preferred timing, card inquiry, or question)..."
                                ><?php echo htmlspecialchars($form_message); ?></textarea>
                                <div class="invalid-feedback">Please enter a message (at least 8 characters).</div>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="lx-btn lx-btn-primary w-100">
                                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                                    <span>Submit Inquiry</span>
                                </button>
                                <p class="lx-privacy-note">
                                    <i class="fa-solid fa-lock mt-1 flex-shrink-0" aria-hidden="true"></i>
                                    <span>Please leave sensitive medical details, diagnoses, and private account passwords out of this form.</span>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Support FAQ -->
    <section class="lx-section lx-section-alt">
        <div class="lx-container">
            <div class="lx-section-head is-center lx-reveal">
                <h2 class="lx-heading-lg">Support Quick Answers</h2>
                <p class="lx-lead mb-0">Helpful guidance before sending your message.</p>
            </div>

            <div class="accordion lx-faq lx-reveal" id="contactFaqAccordion">
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#ctFaq1" aria-expanded="true" aria-controls="ctFaq1">
                            Does submitting an appointment request immediately book my visit?
                        </button>
                    </h3>
                    <div id="ctFaq1" class="accordion-collapse collapse show" data-bs-parent="#contactFaqAccordion">
                        <div class="accordion-body">
                            No. The form submits an appointment request only. Our team reviews your preferred timing and confirms availability with you directly by phone, email, or WhatsApp.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ctFaq2" aria-expanded="false" aria-controls="ctFaq2">
                            What information should I avoid putting in the contact form?
                        </button>
                    </h3>
                    <div id="ctFaq2" class="accordion-collapse collapse" data-bs-parent="#contactFaqAccordion">
                        <div class="accordion-body">
                            Please do not include sensitive medical reports, diagnoses, prescriptions, or passwords. Share only your basic contact info and a short description of how we can help.
                        </div>
                    </div>
                </div>
                <div class="accordion-item lx-faq-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ctFaq3" aria-expanded="false" aria-controls="ctFaq3">
                            How do I ask for a card renewal or replacement?
                        </button>
                    </h3>
                    <div id="ctFaq3" class="accordion-collapse collapse" data-bs-parent="#contactFaqAccordion">
                        <div class="accordion-body">
                            Choose the <strong>Card Replacement</strong> or <strong>Customer Support</strong> option above and submit your name, phone number, and email so our team can assist you.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
