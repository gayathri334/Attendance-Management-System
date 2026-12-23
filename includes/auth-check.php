<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/csrf.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 */
function is_logged_in(): bool {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    // Check session timeout
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_unset();
        session_destroy();
        return false;
    }

    $_SESSION['last_activity'] = time();
    return true;
}

/**
 * Require login, otherwise redirect to login page
 */
function require_login(): void {
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = "Please log in to access this page.";
        header("Location: " . APP_URL . "/login.php");
        exit;
    }
}

/**
 * Require specific user role(s)
 */
function require_role(array $allowed_roles): void {
    require_login();
    if (!in_array($_SESSION['user_role'] ?? '', $allowed_roles, true)) {
        header("Location: " . APP_URL . "/index.php");
        exit;
    }
}

/**
 * Sanitize output string
 */
function sanitize(?string $data): string {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Set flash message
 */
function set_flash(string $type, string $message): void {
    $_SESSION["flash_{$type}"] = $message;
}

/**
 * Get and clear flash message
 */
function get_flash(string $type): ?string {
    if (isset($_SESSION["flash_{$type}"])) {
        $msg = $_SESSION["flash_{$type}"];
        unset($_SESSION["flash_{$type}"]);
        return $msg;
    }
    return null;
}
