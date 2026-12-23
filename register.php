<?php
require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/config/db.php';

if (is_logged_in()) {
    header("Location: " . APP_URL . "/index.php");
    exit;
}

$error = '';
$success = '';

$db = Database::getConnection();
$departments = $db->query("SELECT * FROM departments ORDER BY name ASC")->fetchAll();
$classes = $db->query("SELECT * FROM classes ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $department_id = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null;
    $class_id = !empty($_POST['class_id']) ? (int)$_POST['class_id'] : null;
    $reg_num = trim($_POST['registration_number'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($csrf_token)) {
        $error = "Invalid CSRF security token.";
    } elseif (empty($name) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid institutional email.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        try {
            // Check existing email
            $stmt = $db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            if ($stmt->fetch()) {
                $error = "An account with this email already exists.";
            } else {
                $pass_hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $db->prepare("INSERT INTO users (name, email, password_hash, role, department_id, class_id, registration_number) VALUES (:name, :email, :pass, :role, :dept, :class, :reg)");
                $stmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'pass' => $pass_hash,
                    'role' => $role === 'teacher' ? 'teacher' : 'student',
                    'dept' => $department_id,
                    'class' => $class_id,
                    'reg' => !empty($reg_num) ? $reg_num : 'REG-' . rand(1000, 9999)
                ]);

                set_flash('success', "Registration successful! You can now log in.");
                header("Location: " . APP_URL . "/login.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Registration error. " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="auth-wrapper py-5">
    <div class="card auth-card p-4 border-0 my-auto" style="max-width: 500px;">
        <div class="text-center mb-3">
            <h4 class="brand-font fw-bold text-dark mb-1">Create Account</h4>
            <p class="text-muted small">Join EduTrack Institutional Portal</p>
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
                <label for="name" class="form-label text-muted small fw-medium">Full Name</label>
                <input type="text" class="form-control bg-light" id="name" name="name" value="<?= sanitize($_POST['name'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label text-muted small fw-medium">Email Address</label>
                <input type="email" class="form-control bg-light" id="email" name="email" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="role" class="form-label text-muted small fw-medium">Role</label>
                    <select class="form-select bg-light" id="role" name="role">
                        <option value="student">Student</option>
                        <option value="teacher">Teacher / Faculty</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="registration_number" class="form-label text-muted small fw-medium">Reg / ID Number</label>
                    <input type="text" class="form-control bg-light" id="registration_number" name="registration_number" placeholder="STU-2024-xxx">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="department_id" class="form-label text-muted small fw-medium">Department</label>
                    <select class="form-select bg-light" id="department_id" name="department_id">
                        <option value="">Select Dept</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>"><?= sanitize($dept['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="class_id" class="form-label text-muted small fw-medium">Class / Section</label>
                    <select class="form-select bg-light" id="class_id" name="class_id">
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $cls): ?>
                            <option value="<?= $cls['id'] ?>"><?= sanitize($cls['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label text-muted small fw-medium">Password</label>
                    <input type="password" class="form-control bg-light" id="password" name="password" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="confirm_password" class="form-label text-muted small fw-medium">Confirm Password</label>
                    <input type="password" class="form-control bg-light" id="confirm_password" name="confirm_password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3">
                Register Account
            </button>
        </form>

        <div class="text-center border-top pt-3">
            <span class="small text-muted">Already have an account? </span>
            <a href="login.php" class="small fw-semibold text-decoration-none">Sign In</a>
        </div>
    </div>
</body>
</html>