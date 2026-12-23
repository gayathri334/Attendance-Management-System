<?php
require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/config/db.php';

if (is_logged_in()) {
    header("Location: " . APP_URL . "/index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($csrf_token)) {
        $error = "Invalid CSRF security token.";
    } elseif (empty($email) || empty($password)) {
        $error = "Please fill in all credentials.";
    } else {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                if ($user['status'] !== 'active') {
                    $error = "Your account is currently inactive. Please contact system admin.";
                } else {
                    // Successful Authentication
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['profile_photo'] = $user['profile_photo'];
                    $_SESSION['last_activity'] = time();

                    set_flash('success', "Welcome back, " . htmlspecialchars($user['name']));
                    header("Location: " . APP_URL . "/index.php");
                    exit;
                }
            } else {
                $error = "Invalid email address or password.";
            }
        } catch (PDOException $e) {
            $error = "Database authentication error. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="auth-wrapper">
    <div class="card auth-card p-4 border-0">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-2" style="width: 54px; height: 54px;">
                <i class="fa-solid fa-graduation-cap fs-3"></i>
            </div>
            <h4 class="brand-font fw-bold text-dark mb-1"><?= APP_NAME ?></h4>
            <p class="text-muted small">Institution Portal Login</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show text-sm mb-3" role="alert">
                <i class="fa-solid fa-circle-exclamation me-1"></i> <?= sanitize($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="email" class="form-label text-muted small fw-medium">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-envelope text-muted"></i></span>
                    <input type="email" class="form-control bg-light border-start-0" id="email" name="email" value="<?= sanitize($_POST['email'] ?? '') ?>" placeholder="student@institution.edu" required>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label text-muted small fw-medium mb-0">Password</label>
                    <a href="forgot-password.php" class="small text-decoration-none text-primary">Forgot?</a>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                    <input type="password" class="form-control bg-light border-start-0" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                Sign In <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="text-center border-top pt-3">
            <span class="small text-muted">Don't have an account? </span>
            <a href="register.php" class="small fw-semibold text-decoration-none">Register here</a>
        </div>
    </div>
</body>
</html>