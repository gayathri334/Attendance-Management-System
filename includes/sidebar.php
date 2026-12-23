<?php
$role = $_SESSION['user_role'] ?? '';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="p-3 d-flex align-items-center gap-2 border-bottom border-secondary">
        <i class="fa-solid fa-graduation-cap text-primary fs-4"></i>
        <span class="brand-font fs-5 fw-bold text-white"><?= APP_NAME ?></span>
    </div>
    
    <nav class="mt-3">
        <?php if ($role === 'admin'): ?>
            <a href="<?= APP_URL ?>/admin/dashboard.php" class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="<?= APP_URL ?>/admin/users.php" class="nav-link <?= $current_page === 'users.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i> Manage Users
            </a>
            <a href="<?= APP_URL ?>/admin/departments.php" class="nav-link <?= $current_page === 'departments.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-building"></i> Departments
            </a>
            <a href="<?= APP_URL ?>/admin/classes.php" class="nav-link <?= $current_page === 'classes.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-chalkboard"></i> Classes
            </a>
            <a href="<?= APP_URL ?>/admin/attendance.php" class="nav-link <?= $current_page === 'attendance.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-calendar-check"></i> Attendance Audit
            </a>
            <a href="<?= APP_URL ?>/admin/reports.php" class="nav-link <?= $current_page === 'reports.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-file-export"></i> Export Reports
            </a>
        <?php elseif ($role === 'teacher'): ?>
            <a href="<?= APP_URL ?>/teacher/dashboard.php" class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-house"></i> Overview
            </a>
            <a href="<?= APP_URL ?>/teacher/mark-attendance.php" class="nav-link <?= $current_page === 'mark-attendance.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-square-check"></i> Mark Attendance
            </a>
        <?php elseif ($role === 'student'): ?>
            <a href="<?= APP_URL ?>/student/dashboard.php" class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-user-graduate"></i> My Attendance
            </a>
        <?php endif; ?>

        <div class="mt-4 px-3">
            <small class="text-muted text-uppercase fw-bold">Account</small>
        </div>
        <a href="<?= APP_URL ?>/logout.php" class="nav-link text-danger mt-1">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </nav>
</aside>
