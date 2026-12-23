<?php
// Environment & Application Configuration

define('APP_NAME', 'EduTrack AMS');
define('APP_URL', 'http://localhost/Attendance-Management-System');
define('APP_VERSION', '1.0.0');

// Database Credentials
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'attendance_system');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Session & Security Settings
define('SESSION_LIFETIME', 3600); // 1 hour session timeout
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes lockout

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (Development Mode - toggle off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Directory Constants
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads/profiles/');
define('UPLOAD_URL', APP_URL . '/uploads/profiles/');
