<?php
/**
 * Lurnixe Health — Confirm Payment Endpoint (Phase 6)
 * Keeps payment status and membership status separate:
 *   - Sets payment_status = 1
 *   - Activates ONLY eligible 'pending' memberships
 *   - NEVER overrides administrative 'suspended' or 'deactivated' statuses
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security token mismatch. Please reload the page.']);
    exit;
}

$member_id = trim((string)($_POST['member_id'] ?? ''));
if ($member_id === '') {
    echo json_encode(['success' => false, 'message' => 'Member ID is required.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT member_id, status, payment_status FROM members WHERE member_id = ?");
    $stmt->execute([$member_id]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$member) {
        echo json_encode(['success' => false, 'message' => 'Member not found.']);
        exit;
    }

    $current_status = strtolower(trim((string)$member['status']));
    // Never override suspended, deactivated, or expired status automatically
    if ($current_status === 'pending') {
        $pdo->prepare("UPDATE members SET payment_status = 1, status = 'active' WHERE member_id = ?")->execute([$member_id]);
        $new_status = 'active';
        $msg = 'Payment confirmed and membership activated.';
    } else {
        $pdo->prepare("UPDATE members SET payment_status = 1 WHERE member_id = ?")->execute([$member_id]);
        $new_status = $current_status;
        if (in_array($current_status, ['suspended', 'deactivated'], true)) {
            $msg = 'Payment confirmed. Administrative status (' . strtoupper($current_status) . ') was preserved and NOT overridden.';
        } else {
            $msg = 'Payment confirmed.';
        }
    }

    log_activity($pdo, $_SESSION['admin_id'], 'confirm_payment', $member_id, "Payment confirmed (status: {$current_status} -> {$new_status})");
    echo json_encode(['success' => true, 'message' => $msg, 'status' => $new_status, 'payment_status' => 1]);
} catch (PDOException $e) {
    error_log('confirm-payment error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'A database error occurred while confirming payment.']);
}
