<?php
/**
 * Lurnixe Health Card System - User Profile Page
 * June 2026
 */
$page_title = "My Profile";
require_once __DIR__ . '/includes/header.php';

// Get member ID from the query or current session
$member_id = null;
if (isset($_GET['id'])) {
    $member_id = sanitize_input($_GET['id']);
} elseif (isset($_SESSION['member_id'])) {
    $member_id = $_SESSION['member_id'];
}

$member = null;
$error = "";
if (!empty($member_id)) {
    // Fetch member from database
    try {
        $stmt = $pdo->prepare("SELECT * FROM members WHERE member_id = ?");
        $stmt->execute([$member_id]);
        $member = $stmt->fetch();
        
        if (!$member) {
            $error = "Member profile not found.";
        }
    } catch (PDOException $e) {
        error_log("Failed to fetch member profile: " . $e->getMessage());
        $error = "An error occurred while loading your profile.";
    }
}

if (!$member):
?>
<main class="container py-5">
    <div class="card mx-auto p-4 border-0 rounded-4 shadow-sm text-center" style="max-width:440px">
        <i class="fa-solid fa-address-card text-success fs-1 mb-3"></i>
        <h1 class="h3">Your health card</h1>
        <p class="text-muted"><?php echo htmlspecialchars($error ?: 'Scan your card or choose a QR image to open your details.'); ?></p>
        <a class="btn btn-success py-3 rounded-3" href="scanner.php">Scan health card</a>
        <a class="btn btn-link mt-2" href="health-card.php">How to get a card</a>
        <a href="contact.php#inquiry">Contact support</a>
    </div>
</main>
<?php
require __DIR__ . '/includes/footer.php';
return;
endif;
?>
<style>
/* Profile Page Specific Styles */
.profile-page-container {
    background-color: #F8F9FA;
    min-height: 100vh;
    padding-bottom: 100px;
}

@media (max-width: 991.98px) {
    .profile-page-container {
        min-height: calc(100svh - var(--mobile-header-height) - var(--mobile-content-inset));
        padding-bottom: 16px;
    }
}
</style>

<div class="profile-page-container">
    <!-- Profile Header -->
    <div class="profile-header py-5">
        <div class="container">
            <div class="text-center" data-aos="fade-up">
                <!-- Avatar -->
                <div class="profile-avatar">
                    <?php if ($member && $member['photo'] && file_exists(__DIR__ . '/' . $member['photo'])): ?>
                        <img src="<?php echo BASE_URL . htmlspecialchars($member['photo']); ?>" alt="Profile">
                    <?php else: ?>
                        <i class="fa-solid fa-user"></i>
                    <?php endif; ?>
                </div>
                
                <!-- Name -->
                <h1 class="profile-name">
                    <?php echo $member ? htmlspecialchars($member['name']) : 'User Profile'; ?>
                </h1>
                
                <div class="profile-badge">Card status: <?php echo htmlspecialchars(ucfirst($member['status'] ?? 'Unknown')); ?></div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Health Information Section -->
        <div class="profile-section" data-aos="fade-up">
            <div class="profile-section-title">
                <i class="fa-solid fa-heart-pulse me-2"></i>
                Health Information
            </div>
            <div class="profile-section-content">
                <div class="profile-card-grid">
                    <div class="profile-info-card">
                        <div class="profile-info-label">Card ID</div>
                        <div class="profile-info-value"><?php echo $member ? htmlspecialchars($member['member_id']) : 'N/A'; ?></div>
                    </div>
                    <div class="profile-info-card health">
                        <div class="profile-info-label">Blood Group</div>
                        <div class="profile-info-value"><?php echo $member ? htmlspecialchars($member['blood_group']) : 'N/A'; ?></div>
                    </div>
                </div>
                <div style="padding: 16px;">
                    <div class="profile-item">
                        <span class="profile-item-label">Valid Upto</span>
                        <span class="profile-item-value">
                            <?php echo $member ? date('d M Y', strtotime($member['validity_date'])) : 'N/A'; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Information Section -->
        <div class="profile-section" data-aos="fade-up" data-aos-delay="200">
            <div class="profile-section-title">
                <i class="fa-solid fa-user-circle me-2"></i>
                Personal Information
            </div>
            <div class="profile-section-content">
                <div class="profile-item">
                    <span class="profile-item-label">Email Address</span>
                    <span class="profile-item-value">
                        <?php echo $member && $member['email'] ? htmlspecialchars($member['email']) : '<span class="empty">Not provided</span>'; ?>
                    </span>
                </div>
                <div class="profile-item">
                    <span class="profile-item-label">Mobile Number</span>
                    <span class="profile-item-value">
                        <?php echo $member ? htmlspecialchars($member['mobile']) : 'N/A'; ?>
                    </span>
                </div>
                <div class="profile-item">
                    <span class="profile-item-label">Date of Birth</span>
                    <span class="profile-item-value">
                        <?php echo $member ? date('d M Y', strtotime($member['dob'])) : 'N/A'; ?>
                    </span>
                </div>
                <div class="profile-item">
                    <span class="profile-item-label">Age</span>
                    <span class="profile-item-value">
                        <?php echo $member ? $member['age'] . ' years' : 'N/A'; ?>
                    </span>
                </div>
                <div class="profile-item">
                    <span class="profile-item-label">Gender</span>
                    <span class="profile-item-value">
                        <?php echo $member ? htmlspecialchars($member['gender']) : 'N/A'; ?>
                    </span>
                </div>
                <div class="profile-item">
                    <span class="profile-item-label">Allergies</span>
                    <span class="profile-item-value">
                        <?php echo $member && $member['allergies'] ? htmlspecialchars($member['allergies']) : '<span class="empty">None</span>'; ?>
                    </span>
                </div>
                <div class="profile-item">
                    <span class="profile-item-label">Health Info</span>
                    <span class="profile-item-value">
                        <?php echo $member && $member['health_info'] ? htmlspecialchars($member['health_info']) : '<span class="empty">None</span>'; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="d-grid gap-2 pb-3">
            <a class="btn btn-success py-3" href="scanner.php">Scan another card</a>
            <a class="btn btn-outline-primary py-3" href="contact.php#inquiry">Request a correction or get help</a>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
