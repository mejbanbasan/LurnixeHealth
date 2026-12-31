<?php
/**
 * Lurnixe Health — Contact & Support Center (Phase 2)
 * Pulls all contact channels dynamically from Admin → Settings / Preferences.
 */
$page_title = "Contact Us";
$page_description = "Contact Lurnixe Health for health card enrollment, appointment requests, card replacements, profile corrections, and support.";
$use_v2_assets = true;
$page_og_image_rel = 'assets/images/redesign/contact-support.jpg';
require_once __DIR__ . '/includes/header.php';

$inquiry_types = [
    'general' => ['label' => 'General Inquiry', 'heading' => 'Send a Message', 'subject' => 'General Inquiry', 'helper' => 'Share how our team can help you. Please avoid including private medical records or card numbers.'],
    'card' => ['label' => 'Card Enrollment', 'heading' => 'Health Card Enrollment', 'subject' => 'Health Card Enrollment Request', 'helper' => 'Let us know you would like to enroll for a Lurnixe Family Health Card. Our team will follow up with registration steps.'],
    'appointment' => ['label' => 'Appointment Request', 'heading' => 'Request an Appointment', 'subject' => 'Appointment Request', 'helper' => 'Tell us your preferred clinic, date, and time window. Appointments are confirmed directly by our team.'],
    'replacement' => ['label' => 'Card Replacement', 'heading' => 'Card Replacement Request', 'subject' => 'Health Card Replacement Request', 'helper' => 'Lost or damaged your card? Share your contact details and our team will assist with securing and replacing it.'],
    'correction' => ['label' => 'Profile Correction', 'heading' => 'Profile Correction Request', 'subject' => 'Profile Information Correction', 'helper' => 'Let us know which member or family detail needs review without sharing sensitive medical notes.'],
    'support' => ['label' => 'Customer Support', 'heading' => 'Customer Support', 'subject' => 'Customer Support Request', 'helper' => 'Describe the issue you are experiencing with the website, QR scanner, or card access and we will assist you.'],
];

$requested_key = strtolower(trim($_POST['request_type'] ?? ($_GET['request'] ?? 'general')));
if (!array_key_exists($requested_key, $inquiry_types)) $requested_key = 'general';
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
    $form_phone = preg_replace('/\D/', '', trim($_POST['phone'] ?? ''));
    $form_subject = trim($_POST['subject'] ?? '');
    $form_message = trim($_POST['message'] ?? '');

    if ($honeypot !== '') {
        $error_msg = 'We could not process your request right now. Please try again.';
    } elseif (!verify_csrf_token($csrf_token)) {
        $error_msg = 'Your session expired. Please refresh and submit again.';
    } elseif ($form_name === '' || $form_email === '' || $form_phone === '' || $form_message === '') {
        $error_msg = 'Please complete all required fields before submitting.';
    } elseif (!filter_var($form_email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9]{10}$/', $form_phone)) {
        $error_msg = 'Please enter a valid 10-digit phone number.';
    } elseif (strlen($form_message) < 8) {
        $error_msg = 'Please share a brief message (at least 8 characters).';
    } else {
        try {
            require_once __DIR__ . '/includes/db.php';
            $label = $active_type['label'];
            $final_subject = $form_subject !== '' ? $form_subject : $active_type['subject'];
            $stored_message = '[' . $label . '] ' . $final_subject . "\n\n" . $form_message;

            $stmt = $pdo->prepare("INSERT INTO contact_inquiries (full_name, email, phone, message, status) VALUES (?, ?, ?, ?, 'new')");
            if ($stmt->execute([sanitize_input($form_name), sanitize_input($form_email), sanitize_input($form_phone), sanitize_input($stored_message)])) {
                $success_msg = 'Thank you, ' . htmlspecialchars($form_name, ENT_QUOTES, 'UTF-8') . '. Your ' . htmlspecialchars(strtolower($label), ENT_QUOTES, 'UTF-8') . ' has been received. Our team will follow up shortly.';
                $form_name = $form_email = $form_phone = $form_message = '';
                $form_subject = $active_type['subject'];
            } else {
                $error_msg = 'We could not save your inquiry right now. Please try again later.';
            }
        } catch (PDOException $e) {
            error_log('contact.php insert error: ' . $e->getMessage());
            $error_msg = 'We could not save your inquiry right now. Please try again later.';
        }
    }
}

$csrf = get_csrf_token();
$c_phone = trim($settings['contact_phone'] ?? '');
$c_tel = preg_replace('/[^0-9+]/', '', $c_phone);
$c_email = trim($settings['contact_email'] ?? '');
$c_address = trim($settings['contact_address'] ?? '');
$c_whatsapp = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
$c_hours = trim($settings['working_hours'] ?? ($settings['contact_hours'] ?? ''));
$c_map = trim($settings['contact_map_url'] ?? '');
$wa_text = rawurlencode('Hello Lurnixe Health, I would like assistance with: ' . $active_type['label']);
$contact_faqs = lx_get_faqs($pdo, 'contact', true);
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
                            <li aria-current="page">Contact Us</li>
                        </ol>
                    </nav>
                    <span class="lx2-kicker">Support Center</span>
                    <h1 class="lx2-h1" style="font-size: clamp(2rem, 3.6vw, 3rem);">How can our team <span class="lx2-accent">help you?</span></h1>
                    <p class="lx2-lead">Reach us directly for enrollment, appointment requests, card replacements, profile corrections, or general assistance.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($c_tel !== ''): ?>
                            <a href="tel:<?php echo htmlspecialchars($c_tel); ?>" class="lx2-btn lx2-btn-primary lx2-btn-sm"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>contact.php?request=support#inquiry" class="lx2-btn lx2-btn-primary lx2-btn-sm" title="Request a phone callback"><i class="fa-solid fa-phone" aria-hidden="true"></i> Call / Callback</a>
                        <?php endif; ?>
                        <?php if ($c_whatsapp !== ''): ?>
                            <a href="https://wa.me/<?php echo htmlspecialchars($c_whatsapp); ?>?text=<?php echo $wa_text; ?>" target="_blank" rel="noopener noreferrer" class="lx2-btn lx2-btn-green lx2-btn-sm"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
                        <?php endif; ?>
                        <?php if ($c_email !== ''): ?>
                            <a href="mailto:<?php echo htmlspecialchars($c_email); ?>" class="lx2-btn lx2-btn-outline lx2-btn-sm"><i class="fa-solid fa-envelope" aria-hidden="true"></i> Email</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="lx2-photo">
                    <img
                        src="<?php echo BASE_URL; ?>assets/images/redesign/contact-support.jpg"
                        srcset="<?php echo BASE_URL; ?>assets/images/redesign/contact-support-sm.jpg 640w, <?php echo BASE_URL; ?>assets/images/redesign/contact-support.jpg 1152w"
                        sizes="(max-width: 991px) 100vw, 560px"
                        width="1152"
                        height="864"
                        alt="Approachable Indian customer support representative working at a bright healthcare reception desk"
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
            <div class="lx2-contact-grid">
                <aside class="lx2-contact-info lx2-reveal" aria-label="Official contact details">
                    <h2 class="lx2-h3 mb-2">Direct Contact</h2>
                    <p class="small text-muted mb-3">Reach our team directly through any of the official support channels below.</p>

                    <div class="d-grid gap-2">
                        <?php if ($c_phone !== ''): ?>
                            <div class="lx2-citem">
                                <span class="lx2-citem-ico"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                <div class="flex-grow-1 min-w-0">
                                    <p class="lx2-citem-lbl">Phone</p>
                                    <a href="tel:<?php echo htmlspecialchars($c_tel); ?>" class="lx2-citem-val"><?php echo htmlspecialchars($c_phone); ?></a>
                                </div>
                                <button type="button" class="lx2-copy" data-lx2-copy="<?php echo htmlspecialchars($c_phone); ?>">Copy</button>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_email !== ''): ?>
                            <div class="lx2-citem">
                                <span class="lx2-citem-ico"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                <div class="flex-grow-1 min-w-0">
                                    <p class="lx2-citem-lbl">Email</p>
                                    <a href="mailto:<?php echo htmlspecialchars($c_email); ?>" class="lx2-citem-val"><?php echo htmlspecialchars($c_email); ?></a>
                                </div>
                                <button type="button" class="lx2-copy" data-lx2-copy="<?php echo htmlspecialchars($c_email); ?>">Copy</button>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_whatsapp !== ''): ?>
                            <div class="lx2-citem">
                                <span class="lx2-citem-ico is-green"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                                <div class="flex-grow-1 min-w-0">
                                    <p class="lx2-citem-lbl">WhatsApp</p>
                                    <a href="https://wa.me/<?php echo htmlspecialchars($c_whatsapp); ?>?text=<?php echo $wa_text; ?>" target="_blank" rel="noopener noreferrer" class="lx2-citem-val">Start WhatsApp chat &rarr;</a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_address !== ''): ?>
                            <div class="lx2-citem">
                                <span class="lx2-citem-ico"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                                <div class="flex-grow-1 min-w-0">
                                    <p class="lx2-citem-lbl">Office Address</p>
                                    <span class="lx2-citem-val" style="font-weight: 600;"><?php echo nl2br(htmlspecialchars($c_address)); ?></span>
                                    <?php if ($c_map !== '' && preg_match('#^https?://#i', $c_map)): ?>
                                        <div class="mt-1"><a href="<?php echo htmlspecialchars($c_map); ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold" style="color: var(--lx2-blue);">Open directions &rarr;</a></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_hours !== ''): ?>
                            <div class="lx2-citem">
                                <span class="lx2-citem-ico"><i class="fa-solid fa-clock" aria-hidden="true"></i></span>
                                <div class="flex-grow-1 min-w-0">
                                    <p class="lx2-citem-lbl">Working Hours</p>
                                    <span class="lx2-citem-val" style="font-weight: 600;"><?php echo htmlspecialchars($c_hours); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($c_phone === '' && $c_email === '' && $c_whatsapp === '' && $c_address === ''): ?>
                            <div class="lx2-notice">Contact details are being updated. Please use the inquiry form beside this notice.</div>
                        <?php endif; ?>
                    </div>
                </aside>

                <div class="lx2-form-box lx2-reveal" id="inquiry">
                    <h2 class="lx2-h3 mb-1" id="lx2FormHeading"><?php echo htmlspecialchars($active_type['heading']); ?></h2>
                    <p class="small text-muted mb-3">Choose a request type so our team receives the right context.</p>

                    <?php if ($success_msg !== ''): ?>
                        <div class="lx2-alert lx2-alert-ok" role="status"><i class="fa-solid fa-circle-check mt-1 flex-shrink-0" aria-hidden="true"></i><div><?php echo $success_msg; ?></div></div>
                    <?php endif; ?>
                    <?php if ($error_msg !== ''): ?>
                        <div class="lx2-alert lx2-alert-err" role="alert"><i class="fa-solid fa-circle-exclamation mt-1 flex-shrink-0" aria-hidden="true"></i><div><?php echo htmlspecialchars($error_msg); ?></div></div>
                    <?php endif; ?>

                    <div class="lx2-types" role="group" aria-label="Inquiry type">
                        <?php foreach ($inquiry_types as $k => $info): $sel = ($k === $requested_key); ?>
                            <button type="button" class="lx2-type-btn<?php echo $sel ? ' is-selected' : ''; ?>" data-lx2-type="<?php echo htmlspecialchars($k); ?>" aria-pressed="<?php echo $sel ? 'true' : 'false'; ?>"><?php echo htmlspecialchars($info['label']); ?></button>
                        <?php endforeach; ?>
                    </div>

                    <div class="lx2-helper" id="lx2FormHelper" aria-live="polite">
                        <i class="fa-solid fa-circle-info mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($active_type['helper']); ?></span>
                    </div>

                    <form action="<?php echo BASE_URL; ?>contact.php?request=<?php echo htmlspecialchars($requested_key); ?>#inquiry" method="POST" id="lx2ContactForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                        <input type="hidden" name="request_type" id="request_type" value="<?php echo htmlspecialchars($requested_key); ?>">
                        <div class="lx2-hp" aria-hidden="true"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control lx2-input" id="name" name="name" autocomplete="name" required maxlength="100" value="<?php echo htmlspecialchars($form_name); ?>" placeholder="Your full name">
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold small">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control lx2-input" id="phone" name="phone" inputmode="numeric" autocomplete="tel-national" pattern="[0-9]{10}" maxlength="10" required value="<?php echo htmlspecialchars($form_phone); ?>" placeholder="10-digit mobile number">
                                <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold small">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control lx2-input" id="email" name="email" autocomplete="email" required maxlength="100" value="<?php echo htmlspecialchars($form_email); ?>" placeholder="you@example.com">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="subject" class="form-label fw-bold small">Subject</label>
                                <input type="text" class="form-control lx2-input" id="subject" name="subject" maxlength="120" value="<?php echo htmlspecialchars($form_subject); ?>" placeholder="Subject line">
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label fw-bold small">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control lx2-input" id="message" name="message" rows="5" minlength="8" required placeholder="Share your request summary..."><?php echo htmlspecialchars($form_message); ?></textarea>
                                <div class="invalid-feedback">Please enter at least 8 characters.</div>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="lx2-btn lx2-btn-primary w-100">Submit Inquiry</button>
                                <p class="small text-muted mt-2 mb-0"><i class="fa-solid fa-lock me-1" aria-hidden="true"></i> Do not share sensitive medical reports, diagnoses, or passwords in this form.</p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($contact_faqs)): ?>
    <section class="lx2-section lx2-section-soft">
        <div class="lx2-wrap">
            <div class="text-center mx-auto mb-4 lx2-reveal" style="max-width: 600px;">
                <span class="lx2-kicker">Quick Answers</span>
                <h2 class="lx2-h2">Before you submit</h2>
            </div>
            <div class="accordion lx2-faq lx2-reveal" id="lx2ContactFaq">
                <?php foreach ($contact_faqs as $idx => $faq): $fid = 'lx2ctf_' . $idx; ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button<?php echo $idx === 0 ? '' : ' collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $fid; ?>" aria-expanded="<?php echo $idx === 0 ? 'true' : 'false'; ?>" aria-controls="<?php echo $fid; ?>">
                                <?php echo htmlspecialchars($faq['question']); ?>
                            </button>
                        </h3>
                        <div id="<?php echo $fid; ?>" class="accordion-collapse collapse<?php echo $idx === 0 ? ' show' : ''; ?>" data-bs-parent="#lx2ContactFaq">
                            <div class="accordion-body"><?php echo nl2br(htmlspecialchars($faq['answer'])); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
