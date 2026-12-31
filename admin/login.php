<?php
/**
 * Lurnixe Health — Redesigned Secure Admin Login (Phase 4)
 * Preserves existing authentication, password hashing, CSRF, Remember Me HMAC,
 * lockout protection, session regeneration, and activity logging.
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/security_headers.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/cms_helpers.php';
require_once __DIR__ . '/../includes/card_renderer.php';

if (is_logged_in()) {
    header("Location: " . BASE_URL . "admin/dashboard.php");
    exit;
}

if (!empty($_COOKIE['remember_admin']) && !isset($_SESSION['admin_id'])) {
    $parts = explode('|', $_COOKIE['remember_admin']);
    if (count($parts) === 2) {
        $cookie_admin_id = $parts[0];
        $cookie_signature = $parts[1];
        $expected_signature = hash_hmac('sha256', $cookie_admin_id, defined('REMEMBER_SECRET') ? REMEMBER_SECRET : hash('sha256', (defined('DB_PASS') ? DB_PASS : '') . '|LURNIXE_RM_2026'));
        if (hash_equals($expected_signature, $cookie_signature)) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ? AND status = 'active'");
                $stmt->execute([$cookie_admin_id]);
                $admin = $stmt->fetch();
                if ($admin) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['last_activity'] = time();
                    log_activity($pdo, $admin['id'], 'login_success_remember', null, 'Autologin via Remember Me cookie');
                    header("Location: " . BASE_URL . "admin/dashboard.php");
                    exit;
                }
            } catch (PDOException $e) {
                error_log("Remember me autologin error: " . $e->getMessage());
            }
        }
    }
}

$error_msg = "";
$submitted_email = "";
$client_ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $submitted_email = $email;
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($csrf_token)) {
        $error_msg = "Security token mismatch. Please reload the page and try again.";
    } else {
        try {
            $cutoff = date('Y-m-d H:i:s', time() - (COOLDOWN_MINUTES * 60));
            $stmt = $pdo->prepare("SELECT COUNT(*) as failed_count FROM activity_logs WHERE action = 'login_failed' AND ip_address = ? AND created_at > ?");
            $stmt->execute([$client_ip, $cutoff]);
            $lockout = $stmt->fetch();

            if ($lockout && $lockout['failed_count'] >= MAX_LOGIN_ATTEMPTS) {
                $error_msg = "Too many failed attempts. Login is temporarily locked. Please try again in " . COOLDOWN_MINUTES . " minutes.";
            } else {
                $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
                $stmt->execute([$email]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password'])) {
                    if ($admin['status'] !== 'active') {
                        $error_msg = "Your account is currently inactive. Please contact the Super Admin.";
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['admin_id'] = $admin['id'];
                        $_SESSION['admin_name'] = $admin['name'];
                        $_SESSION['admin_role'] = $admin['role'];
                        $_SESSION['admin_email'] = $admin['email'];
                        $_SESSION['last_activity'] = time();
                        log_activity($pdo, $admin['id'], 'login_success', null, "Admin logged in");

                        if ($remember) {
                            $rm_secret = defined('REMEMBER_SECRET') ? REMEMBER_SECRET : hash('sha256', (defined('DB_PASS') ? DB_PASS : '') . '|LURNIXE_RM_2026');
                            $signature = hash_hmac('sha256', $admin['id'], $rm_secret);
                            $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
                            setcookie('remember_admin', $admin['id'] . '|' . $signature, [
                                'expires' => time() + (30 * 24 * 3600),
                                'path' => '/',
                                'secure' => $is_https,
                                'httponly' => true,
                                'samesite' => 'Lax',
                            ]);
                        }
                        header("Location: " . BASE_URL . "admin/dashboard.php");
                        exit;
                    }
                } else {
                    $error_msg = "Invalid email address or password.";
                    $admin_id_log = $admin ? $admin['id'] : 1;
                    log_activity($pdo, $admin_id_log, 'login_failed', null, "Failed login attempt for email: $email");
                }
            }
        } catch (PDOException $e) {
            error_log("Login database error: " . $e->getMessage());
            $error_msg = "A database error occurred. Please try again later.";
        }
    }
}

$csrf = get_csrf_token();
$settings = lx_get_settings($pdo);
$card_cfg = lx_get_card_settings($pdo, $settings);
$sample_photo = lx_safe_url(lx_setting($settings, 'card_sample_photo', 'assets/images/redesign/ananya-verma-sample.jpg'));
$sample_member = [
    'member_id' => 'LFC000000',
    'name' => 'Ananya Verma',
    'blood_group' => 'AB+',
    'validity_date' => '2027-09-30',
    'status' => 'active',
    'photo' => $sample_photo,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>assets/images/qr_logo.png?v=4.0">
    <title>Admin Sign In | Lurnixe Health</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php echo lx_render_card_styles(); ?>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #F2F7F9;
            color: #102F3A;
            overflow-x: clip;
        }
        .lx-login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
        }

        /* LEFT BRAND PANEL */
        .lx-login-brand {
            position: relative;
            background: linear-gradient(155deg, #052834 0%, #073B4C 48%, #0E687E 100%);
            color: #FFFFFF;
            padding: 44px 52px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }
        .lx-login-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M28 18h8v10h10v8H36v10h-8V36H18v-8h10z' fill='%238EE6C5'/%3E%3C/svg%3E");
            background-size: 84px 84px;
        }
        .lx-login-glow {
            position: absolute;
            right: -120px;
            bottom: -140px;
            width: 460px;
            height: 460px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(32, 173, 104, 0.28) 0%, rgba(32, 173, 104, 0) 68%);
            pointer-events: none;
        }
        .lx-login-brand-top {
            position: relative;
            z-index: 2;
        }
        .lx-login-brand-logo {
            display: inline-block;
            height: 46px;
            width: auto;
        }
        .lx-login-brand-copy {
            position: relative;
            z-index: 2;
            max-width: 520px;
            margin: 34px 0 28px;
        }
        .lx-login-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #7CE8B4;
            margin-bottom: 14px;
        }
        .lx-login-brand-copy h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(2rem, 3.1vw, 2.85rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.025em;
            color: #FFFFFF;
            margin: 0 0 14px;
        }
        .lx-login-brand-copy p {
            font-size: 1rem;
            line-height: 1.62;
            color: rgba(255, 255, 255, 0.84);
            margin: 0;
        }
        .lx-login-ecg {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 360px;
            height: 36px;
            margin: 22px 0 16px;
            display: block;
        }
        .lx-login-card-preview {
            position: relative;
            z-index: 2;
            max-width: 400px;
            filter: drop-shadow(0 24px 38px rgba(3, 21, 29, 0.42));
            transform: rotate(-1.5deg);
        }
        .lx-login-brand-foot {
            position: relative;
            z-index: 2;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.62);
            margin-top: 26px;
        }

        /* RIGHT FORM PANEL */
        .lx-login-main {
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 28px;
        }
        .lx-login-box {
            width: 100%;
            max-width: 410px;
        }
        .lx-login-mobile-logo {
            display: none;
            margin-bottom: 24px;
            text-align: center;
        }
        .lx-login-mobile-logo img {
            height: 44px;
            width: auto;
        }
        .lx-login-desk-logo {
            margin-bottom: 22px;
        }
        .lx-login-desk-logo img {
            height: 42px;
            width: auto;
        }
        .lx-login-box h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: #073B4C;
            letter-spacing: -0.02em;
            margin: 0 0 6px;
        }
        .lx-login-sub {
            font-size: 0.94rem;
            color: #506873;
            margin: 0 0 26px;
            line-height: 1.5;
        }
        .lx-alert {
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.87rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 18px;
            line-height: 1.45;
        }
        .lx-alert-danger {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }
        .lx-alert-warning {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            color: #92400E;
        }
        .lx-field {
            margin-bottom: 18px;
        }
        .lx-field label {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            color: #073B4C;
            margin-bottom: 7px;
        }
        .lx-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .lx-input-ico {
            position: absolute;
            left: 15px;
            color: #6B828E;
            font-size: 0.92rem;
            pointer-events: none;
        }
        .lx-input {
            width: 100%;
            min-height: 48px;
            padding: 12px 46px 12px 42px;
            border: 1.5px solid #CFDCE2;
            border-radius: 12px;
            background: #F9FCFD;
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            color: #073B4C;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }
        .lx-input:focus {
            border-color: #126C87;
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(18, 108, 135, 0.12);
        }
        .lx-input.is-invalid {
            border-color: #DC2626;
        }
        .lx-pw-toggle {
            position: absolute;
            right: 8px;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #506873;
            cursor: pointer;
            display: grid;
            place-items: center;
        }
        .lx-pw-toggle:hover {
            background: #EDF4F7;
            color: #073B4C;
        }
        .lx-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 6px 0 22px;
            font-size: 0.86rem;
            color: #506873;
            cursor: pointer;
            user-select: none;
        }
        .lx-remember input {
            width: 16px;
            height: 16px;
            accent-color: #087C55;
            cursor: pointer;
        }
        .lx-submit {
            width: 100%;
            min-height: 50px;
            border: 0;
            border-radius: 12px;
            background: #087C55;
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.96rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            cursor: pointer;
            transition: background-color 0.16s ease, transform 0.12s ease;
        }
        .lx-submit:hover { background: #066344; }
        .lx-submit:active { transform: scale(0.99); }
        .lx-submit:disabled { opacity: 0.78; cursor: wait; }
        .lx-back-wrap {
            margin-top: 24px;
            text-align: center;
        }
        .lx-back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #126C87;
            text-decoration: none;
        }
        .lx-back-link:hover { color: #073B4C; text-decoration: underline; }
        .lx-field-err {
            font-size: 0.78rem;
            color: #DC2626;
            margin-top: 5px;
            display: none;
        }
        .lx-field-err.is-show { display: block; }

        @media (max-width: 991.98px) {
            .lx-login-shell {
                grid-template-columns: 1fr;
                background: linear-gradient(160deg, #F0F7FA 0%, #E7F5EE 100%);
                padding: 24px 16px;
                align-items: center;
            }
            .lx-login-brand { display: none; }
            .lx-login-main {
                background: #FFFFFF;
                border-radius: 20px;
                padding: 32px 22px;
                max-width: 440px;
                width: 100%;
                margin: 0 auto;
                box-shadow: 0 18px 44px rgba(7, 59, 76, 0.10);
                border: 1px solid #DCE6EB;
            }
            .lx-login-desk-logo { display: none; }
            .lx-login-mobile-logo { display: block; }
            .lx-login-box h2, .lx-login-sub { text-align: center; }
        }
    </style>
</head>
<body>
<div class="lx-login-shell">
    <!-- Left Healthcare Brand Panel -->
    <section class="lx-login-brand" aria-label="Lurnixe Health Workspace">
        <div class="lx-login-pattern" aria-hidden="true"></div>
        <div class="lx-login-glow" aria-hidden="true"></div>

        <div class="lx-login-brand-top">
            <a href="<?php echo BASE_URL; ?>index.php" aria-label="Lurnixe Health Home">
                <img class="lx-login-brand-logo" src="<?php echo BASE_URL; ?>assets/images/logo-light.png" alt="Lurnixe Health">
            </a>
        </div>

        <div class="lx-login-brand-copy">
            <div class="lx-login-kicker">
                <i class="fa-solid fa-shield-heart" aria-hidden="true"></i>
                <span>Administration Portal</span>
            </div>
            <h1>Manage Care With Confidence.</h1>
            <p>Access your Lurnixe Health administration workspace to manage members, issue health cards, review inquiries, and keep public website content up to date.</p>

            <svg class="lx-login-ecg" viewBox="0 0 360 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M0 19 L92 19 L104 10 L114 27 L126 19 L142 19 L154 3 L168 33 L180 12 L190 19 L360 19" stroke="#6CE2A6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" stroke-opacity="0.82"/>
            </svg>

            <div class="lx-login-card-preview" aria-hidden="true">
                <?php echo lx_render_card_face('front', $sample_member, $card_cfg, ['is_sample' => true]); ?>
            </div>
        </div>

        <div class="lx-login-brand-foot">
            &copy; <?php echo date('Y'); ?> Lurnixe Health. Authorized staff access only.
        </div>
    </section>

    <!-- Right Sign-In Form -->
    <main class="lx-login-main">
        <div class="lx-login-box">
            <div class="lx-login-mobile-logo">
                <a href="<?php echo BASE_URL; ?>index.php">
                    <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Lurnixe Health">
                </a>
            </div>
            <div class="lx-login-desk-logo">
                <a href="<?php echo BASE_URL; ?>index.php">
                    <img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="Lurnixe Health">
                </a>
            </div>

            <h2>Welcome Back</h2>
            <p class="lx-login-sub">Sign in with your authorized administrator email and password.</p>

            <?php if (!empty($error_msg)): ?>
                <div class="lx-alert lx-alert-danger" role="alert">
                    <i class="fa-solid fa-circle-exclamation mt-1" aria-hidden="true"></i>
                    <span><?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error']) && $_GET['error'] === 'timeout'): ?>
                <div class="lx-alert lx-alert-warning" role="alert">
                    <i class="fa-solid fa-clock mt-1" aria-hidden="true"></i>
                    <span>Your session expired due to inactivity. Please sign in again.</span>
                </div>
            <?php endif; ?>

            <form action="" method="POST" id="lxLoginForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="lx-field">
                    <label for="email">Email Address</label>
                    <div class="lx-input-wrap">
                        <i class="fa-regular fa-envelope lx-input-ico" aria-hidden="true"></i>
                        <input type="email" class="lx-input" id="email" name="email" value="<?php echo htmlspecialchars($submitted_email, ENT_QUOTES, 'UTF-8'); ?>" required autocomplete="username" placeholder="name@lurnixehealth.com">
                    </div>
                    <div class="lx-field-err" id="emailErr">Please enter a valid email address.</div>
                </div>

                <div class="lx-field">
                    <label for="password">Password</label>
                    <div class="lx-input-wrap">
                        <i class="fa-solid fa-lock lx-input-ico" aria-hidden="true"></i>
                        <input type="password" class="lx-input" id="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                        <button type="button" class="lx-pw-toggle" id="pwToggle" aria-label="Show password" aria-pressed="false">
                            <i class="fa-regular fa-eye" id="pwIcon" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="lx-field-err" id="pwErr">Please enter your password.</div>
                </div>

                <label class="lx-remember" for="remember">
                    <input type="checkbox" id="remember" name="remember">
                    <span>Keep me signed in on this device (30 days)</span>
                </label>

                <button type="submit" class="lx-submit" id="loginSubmitBtn">
                    <i class="fa-solid fa-right-to-bracket" id="loginSubmitIcon" aria-hidden="true"></i>
                    <span id="loginSubmitText">Sign In</span>
                </button>

                <div class="lx-back-wrap">
                    <a href="<?php echo BASE_URL; ?>index.php" class="lx-back-link">
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        <span>Back to Website</span>
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
(function(){
    var pwInput = document.getElementById('password');
    var pwToggle = document.getElementById('pwToggle');
    var pwIcon = document.getElementById('pwIcon');
    if (pwToggle && pwInput) {
        pwToggle.addEventListener('click', function(){
            var showing = pwInput.type === 'text';
            pwInput.type = showing ? 'password' : 'text';
            pwToggle.setAttribute('aria-pressed', showing ? 'false' : 'true');
            pwToggle.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
            pwIcon.className = showing ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
        });
    }

    var form = document.getElementById('lxLoginForm');
    var email = document.getElementById('email');
    var emailErr = document.getElementById('emailErr');
    var pwErr = document.getElementById('pwErr');
    var btn = document.getElementById('loginSubmitBtn');
    var btnIcon = document.getElementById('loginSubmitIcon');
    var btnText = document.getElementById('loginSubmitText');

    if (form) {
        form.addEventListener('submit', function(e){
            var ok = true;
            if (!email.value.trim() || email.value.indexOf('@') === -1) {
                email.classList.add('is-invalid');
                emailErr.classList.add('is-show');
                ok = false;
            } else {
                email.classList.remove('is-invalid');
                emailErr.classList.remove('is-show');
            }
            if (!pwInput.value) {
                pwInput.classList.add('is-invalid');
                pwErr.classList.add('is-show');
                ok = false;
            } else {
                pwInput.classList.remove('is-invalid');
                pwErr.classList.remove('is-show');
            }
            if (!ok) {
                e.preventDefault();
                return;
            }
            btn.disabled = true;
            btnIcon.className = 'fa-solid fa-spinner fa-spin';
            btnText.textContent = 'Signing in...';
        });
    }
})();
</script>
</body>
</html>
