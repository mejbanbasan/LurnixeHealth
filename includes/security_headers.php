<?php
/**
 * Lurnixe Health — OWASP Defensive Security Headers & Privacy Masking Helpers (Phase 6)
 */
if (!function_exists('lx_send_security_headers')) {
    function lx_send_security_headers(): void {
        if (headers_sent()) return;
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=(self)');
        header('X-XSS-Protection: 0');
    }
}

if (!function_exists('lx_mask_member_id')) {
    function lx_mask_member_id(string $id): string {
        $id = trim($id);
        $len = strlen($id);
        if ($len <= 4) return str_repeat('•', max(0, $len - 1)) . substr($id, -1);
        $prefix = substr($id, 0, min(3, $len - 3));
        $suffix = substr($id, -3);
        return $prefix . str_repeat('•', max(2, $len - strlen($prefix) - 3)) . $suffix;
    }
}

if (!function_exists('lx_mask_member_name')) {
    function lx_mask_member_name(string $name): string {
        $parts = preg_split('/\s+/', trim($name));
        if (!$parts || $parts[0] === '') return 'Member';
        if (count($parts) === 1) return $parts[0];
        $first = $parts[0];
        $lastInitial = mb_substr($parts[count($parts) - 1], 0, 1);
        return $first . ' ' . mb_strtoupper($lastInitial) . '.';
    }
}

if (!function_exists('lx_public_verification_state')) {
    /**
     * Computes exact public-safe verification label & style keeping payment and membership status separate.
     */
    function lx_public_verification_state(array $row): array {
        $status = strtolower(trim((string)($row['status'] ?? 'active')));
        $paid = intval($row['payment_status'] ?? 0) === 1;
        $validRaw = (string)($row['validity_date'] ?? '');
        $pastDue = $validRaw !== '' && strtotime($validRaw) < strtotime(date('Y-m-d'));

        if ($status === 'suspended') {
            return ['key' => 'suspended', 'label' => 'Card Suspended', 'icon' => 'fa-ban', 'msg' => 'This health card is currently suspended. Please contact Lurnixe Health support.', 'bg' => '#FEF2F2', 'fg' => '#B42318', 'bd' => '#F6CCC8'];
        }
        if ($status === 'deactivated') {
            return ['key' => 'deactivated', 'label' => 'Card Deactivated', 'icon' => 'fa-circle-xmark', 'msg' => 'This health card is no longer active. Please contact member support.', 'bg' => '#FEF2F2', 'fg' => '#B42318', 'bd' => '#F6CCC8'];
        }
        if (!$paid || $status === 'pending') {
            return ['key' => 'pending', 'label' => 'Payment Pending — Not Yet Active', 'icon' => 'fa-clock', 'msg' => 'Membership registration is recorded, but payment has not yet been confirmed. Official activation is pending.', 'bg' => '#FFF8E6', 'fg' => '#9A5B04', 'bd' => '#F3D9A4'];
        }
        if ($status === 'expired' || $pastDue) {
            return ['key' => 'expired', 'label' => 'Membership Expired', 'icon' => 'fa-calendar-xmark', 'msg' => 'This membership has expired. Contact Lurnixe Health support to request renewal.', 'bg' => '#FFF4E5', 'fg' => '#9A5B04', 'bd' => '#F3D9B1'];
        }
        return ['key' => 'active', 'label' => 'Verified Active', 'icon' => 'fa-circle-check', 'msg' => 'This Lurnixe Family Health Card is active and valid.', 'bg' => '#E9F8F1', 'fg' => '#087C55', 'bd' => '#B7E4CE'];
    }
}

lx_send_security_headers();
