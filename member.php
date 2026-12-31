<?php
/**
 * Lurnixe Health — Privacy-Protected QR Verification Page (Phase 6)
 *
 * PUBLIC / UNAUTHENTICATED visitors receive ONLY non-sensitive verification data:
 *   - Masked name (e.g. "Ananya V.")
 *   - Masked Member ID (e.g. "LFC•••007")
 *   - Membership verification status
 *   - Validity date
 *   - Official support details
 *
 * NO mobile, email, address, DOB, medical history, allergies, health notes,
 * photo, family records, or emergency contacts are ever queried or emitted
 * in unauthorized HTML responses.
 *
 * AUTHENTICATED admins (or the matching authorized member session) see the
 * complete profile.
 */
$page_title = "Card Verification";
$use_v2_assets = true;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

$member_id = trim((string)($_GET['id'] ?? ''));
$token = trim((string)($_GET['t'] ?? ''));

$is_admin = !empty($_SESSION['admin_id']);
$is_owner = !empty($_SESSION['member_id']) && $member_id !== '' && hash_equals((string)$_SESSION['member_id'], $member_id);
$is_authorized = $is_admin || $is_owner;

$member = null;
$family_members = [];
$error = '';

if ($member_id === '' && $token === '') {
    $error = 'Invalid request. No Health Card reference was provided.';
} else {
    try {
        // Resolve opaque verification token if provided (future-proof QR compatibility)
        $cols = $is_authorized
            ? '*'
            : 'member_id, name, status, payment_status, validity_date';

        if ($token !== '' && preg_match('/^[a-f0-9]{16,64}$/i', $token)) {
            $stmt = $pdo->prepare("SELECT {$cols} FROM members WHERE verification_token = ?");
            $stmt->execute([$token]);
            $member = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }
        if (!$member && $member_id !== '' && preg_match('/^[a-z0-9_-]{1,58}[0-9]{6}$/i', $member_id)) {
            $stmt = $pdo->prepare("SELECT {$cols} FROM members WHERE member_id = ?");
            $stmt->execute([$member_id]);
            $member = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        if (!$member) {
            $error = 'Health Card not found. Please check the QR code or contact Lurnixe Health support.';
        } elseif ($is_authorized) {
            // Double-check ownership if matched by token
            if (!$is_admin && !hash_equals((string)($_SESSION['member_id'] ?? ''), (string)$member['member_id'])) {
                $is_authorized = false;
                $member = [
                    'member_id' => $member['member_id'],
                    'name' => $member['name'],
                    'status' => $member['status'],
                    'payment_status' => $member['payment_status'] ?? 0,
                    'validity_date' => $member['validity_date'],
                ];
            } else {
                $fam_stmt = $pdo->prepare("SELECT name, relation, dob, blood_group FROM family_members WHERE member_id = ? ORDER BY id ASC");
                $fam_stmt->execute([$member['member_id']]);
                $family_members = $fam_stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        }
    } catch (Throwable $e) {
        error_log("QR verification lookup failed: " . $e->getMessage());
        $error = 'Unable to verify this card right now. Please try again later.';
    }
}

$support_email = trim((string)($settings['contact_email'] ?? 'support@lurnixehealth.com'));
$support_phone = trim((string)($settings['contact_phone'] ?? ''));
if (function_exists('lx_is_fake_phone') && lx_is_fake_phone($support_phone)) $support_phone = '';
?>

<main class="lx2-section" style="background: var(--lx2-bg); min-height: 75vh;">
    <div class="lx2-wrap" style="max-width: 620px;">
        <?php if ($error !== '' || !$member): ?>
            <div class="bg-white rounded-4 border p-4 p-md-5 text-center" style="border-color: var(--lx2-border) !important; box-shadow: 0 12px 32px rgba(7,59,76,0.06);">
                <div class="mx-auto mb-3 d-grid" style="width: 64px; height: 64px; place-items: center; border-radius: 18px; background: #FEF2F2; color: #B42318; font-size: 1.7rem;">
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                </div>
                <h1 class="lx2-h2 mb-2" style="font-size: 1.5rem;">Card Not Verified</h1>
                <p class="text-muted mb-4"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>scanner.php" class="lx2-btn lx2-btn-green w-100">
                        <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                        <span>Scan Another Card</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>contact.php?request=support#inquiry" class="lx2-btn lx2-btn-outline w-100">Contact Support</a>
                </div>
            </div>
        <?php else:
            $vs = lx_public_verification_state($member);
            $valid_display = !empty($member['validity_date']) ? format_date($member['validity_date'], 'd M Y') : 'N/A';
        ?>
            <div class="bg-white rounded-4 border overflow-hidden mb-4" style="border-color: var(--lx2-border) !important; box-shadow: 0 14px 36px rgba(7,59,76,0.07);">
                <!-- Header Verification Banner -->
                <div class="p-4 text-center" style="background: linear-gradient(145deg, #073B4C 0%, #126C87 100%); color: #FFFFFF;">
                    <div class="small text-uppercase fw-bold mb-2" style="letter-spacing: 0.1em; color: rgba(255,255,255,0.78);">
                        <?php echo $is_authorized ? 'Authorized Member Record' : 'Public Card Verification'; ?>
                    </div>
                    <?php if ($is_authorized):
                        $has_photo = !empty($member['photo']) && file_exists(__DIR__ . '/' . $member['photo']);
                    ?>
                        <div class="mx-auto mb-3 rounded-circle overflow-hidden d-grid" style="width: 96px; height: 96px; place-items: center; background: #EFF8FC; border: 3px solid #FFFFFF; color: #073B4C; font-size: 2rem; font-weight: 800;">
                            <?php if ($has_photo): ?>
                                <img src="<?php echo BASE_URL . htmlspecialchars($member['photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?>" style="width:100%;height:100%;object-fit:cover;object-position:center 20%;">
                            <?php else: ?>
                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                            <?php endif; ?>
                        </div>
                        <h1 class="h3 fw-bold mb-2" style="color: #FFFFFF !important;"><?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <?php else: ?>
                        <div class="mx-auto mb-3 d-grid" style="width: 66px; height: 66px; place-items: center; border-radius: 18px; background: rgba(255,255,255,0.14); color: #7CE8B4; font-size: 1.9rem;">
                            <i class="fa-solid fa-shield-heart" aria-hidden="true"></i>
                        </div>
                        <h1 class="h3 fw-bold mb-2" style="color: #FFFFFF !important;"><?php echo htmlspecialchars(lx_mask_member_name((string)$member['name']), ENT_QUOTES, 'UTF-8'); ?></h1>
                    <?php endif; ?>

                    <span class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill small fw-bold" style="background: <?php echo $vs['bg']; ?>; color: <?php echo $vs['fg']; ?>; border: 1px solid <?php echo $vs['bd']; ?>;">
                        <i class="fa-solid <?php echo $vs['icon']; ?>" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($vs['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </span>
                </div>

                <div class="p-4">
                    <p class="text-center small text-muted mb-4"><?php echo htmlspecialchars($vs['msg'], ENT_QUOTES, 'UTF-8'); ?></p>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="p-3 rounded-3 text-center" style="background: var(--lx2-sky);">
                                <div class="small text-uppercase fw-bold text-muted" style="font-size: 0.68rem;">Member ID</div>
                                <div class="fw-bold font-monospace mt-1" style="color: var(--lx2-navy); font-size: 0.96rem;">
                                    <?php echo htmlspecialchars($is_authorized ? (string)$member['member_id'] : lx_mask_member_id((string)$member['member_id']), ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3 text-center" style="background: var(--lx2-mint);">
                                <div class="small text-uppercase fw-bold text-muted" style="font-size: 0.68rem;">Valid Thru</div>
                                <div class="fw-bold mt-1" style="color: var(--lx2-green-dark); font-size: 0.96rem;">
                                    <?php echo htmlspecialchars($valid_display, ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($is_authorized): ?>
                        <!-- Authorized Private Details (ONLY rendered for signed-in Admin / Owner) -->
                        <div class="border-top pt-3 mb-3">
                            <h2 class="h6 fw-bold mb-2" style="color: var(--lx2-navy);">Authorized Member Details</h2>
                            <div class="list-group list-group-flush small">
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Payment Status</span><strong class="<?php echo intval($member['payment_status'] ?? 0) === 1 ? 'text-success' : 'text-danger'; ?>"><?php echo intval($member['payment_status'] ?? 0) === 1 ? 'Payment Received' : 'Payment Pending'; ?></strong></div>
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Blood Group</span><strong class="text-danger"><?php echo htmlspecialchars((string)($member['blood_group'] ?? 'N/A'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Mobile</span><strong><?php echo htmlspecialchars((string)($member['mobile'] ?? '—'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Email</span><strong><?php echo htmlspecialchars((string)($member['email'] ?: '—'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">DOB / Gender</span><strong><?php echo htmlspecialchars(trim(($member['dob'] ?? '—') . ' (' . ($member['gender'] ?? '—') . ')'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Address</span><strong class="text-end"><?php echo htmlspecialchars(trim(($member['address'] ?? '') . ', ' . ($member['city'] ?? '') . ', ' . ($member['state'] ?? '') . ' ' . ($member['pincode'] ?? ''), ', '), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Emergency Contact</span><strong class="text-end"><?php echo htmlspecialchars(trim(($member['emergency_name'] ?? '—') . (!empty($member['emergency_mobile']) ? ' (' . $member['emergency_mobile'] . ')' : '')), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Allergies</span><strong><?php echo htmlspecialchars((string)($member['allergies'] ?: 'None reported'), ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <?php if (!empty($member['health_info'])): ?>
                                    <div class="list-group-item px-0 d-flex justify-content-between gap-2"><span class="text-muted">Health Notes</span><strong class="text-end"><?php echo htmlspecialchars((string)$member['health_info'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($family_members)): ?>
                            <h2 class="h6 fw-bold mt-3 mb-2" style="color: var(--lx2-navy);">Linked Family Members</h2>
                            <div class="d-grid gap-2 mb-3">
                                <?php foreach ($family_members as $fm): ?>
                                    <div class="p-2 px-3 rounded-3 d-flex justify-content-between align-items-center small" style="background: var(--lx2-bg); border: 1px solid var(--lx2-border);">
                                        <div><strong><?php echo htmlspecialchars($fm['name'], ENT_QUOTES, 'UTF-8'); ?></strong> <span class="text-muted">&bull; <?php echo htmlspecialchars($fm['relation'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                                        <span class="badge bg-white text-dark border"><?php echo htmlspecialchars($fm['blood_group'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($is_admin): ?>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <a href="<?php echo BASE_URL; ?>admin/view-member.php?id=<?php echo urlencode($member['member_id']); ?>" class="lx2-btn lx2-btn-primary lx2-btn-sm flex-grow-1">Open in Admin</a>
                                <a href="<?php echo BASE_URL; ?>admin/generate-card.php?id=<?php echo urlencode($member['member_id']); ?>" class="lx2-btn lx2-btn-green lx2-btn-sm flex-grow-1">View / Download Card</a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Privacy Notice for Public QR Scans -->
                        <div class="p-3 rounded-3 mb-4 small" style="background: #F4F9FB; border: 1px solid #D4E6EE; color: #274C5E;">
                            <div class="fw-bold mb-1"><i class="fa-solid fa-lock me-1" aria-hidden="true"></i> Privacy Protected</div>
                            <div>Personal contact details, residential address, date of birth, family records, photographs, and medical notes are restricted to authorized administrators only.</div>
                        </div>

                        <div class="p-3 rounded-3 mb-4 small" style="background: #FFFFFF; border: 1px solid var(--lx2-border);">
                            <div class="fw-bold mb-2" style="color: var(--lx2-navy);">Official Lurnixe Health Support</div>
                            <?php if ($support_email !== ''): ?>
                                <div><i class="fa-regular fa-envelope me-2 text-primary" aria-hidden="true"></i><a href="mailto:<?php echo htmlspecialchars($support_email, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($support_email, ENT_QUOTES, 'UTF-8'); ?></a></div>
                            <?php endif; ?>
                            <?php if ($support_phone !== ''): ?>
                                <div class="mt-1"><i class="fa-solid fa-phone me-2 text-success" aria-hidden="true"></i><a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $support_phone), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($support_phone, ENT_QUOTES, 'UTF-8'); ?></a></div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2">
                        <a href="<?php echo BASE_URL; ?>scanner.php" class="lx2-btn lx2-btn-green w-100">
                            <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            <span>Scan Another Card</span>
                        </a>
                        <?php if (!$is_authorized): ?>
                            <a href="<?php echo BASE_URL; ?>admin/login.php" class="lx2-btn lx2-btn-outline w-100">Authorized Staff Sign In</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
