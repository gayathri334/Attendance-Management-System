<?php
require_once __DIR__ . '/includes/auth-check.php';

if (!is_logged_in()) {
    header("Location: " . APP_URL . "/login.php");
    exit;
}

$role = $_SESSION['user_role'] ?? 'student';

switch ($role) {
    case 'admin':
        header("Location: " . APP_URL . "/admin/dashboard.php");
        break;
    case 'teacher':
        header("Location: " . APP_URL . "/teacher/dashboard.php");
        break;
    case 'student':
    default:
        header("Location: " . APP_URL . "/student/dashboard.php");
        break;
}
exit;