<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/db.php';

require_role(['teacher', 'admin']);
$page_title = "Teacher Dashboard";

$db = Database::getConnection();
$teacher_id = $_SESSION['user_id'];

// Get assigned classes
$classes = $db->query("SELECT * FROM classes ORDER BY name ASC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-chalkboard-user me-2 text-primary"></i>Assigned Classes & Roster</h5>
            <div class="row g-3">
                <?php foreach ($classes as $cls): ?>
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-0"><?= sanitize($cls['name']) ?></h6>
                                    <span class="badge bg-secondary mt-1"><?= sanitize($cls['code']) ?></span>
                                </div>
                                <a href="mark-attendance.php?class_id=<?= $cls['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-square-check me-1"></i> Mark
                                </a>
                            </div>
                            <small class="text-muted"><i class="fa-regular fa-clock me-1"></i> <?= sanitize($cls['schedule']) ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <a href="mark-attendance.php" class="btn btn-outline-primary w-100 mb-2 text-start">
                <i class="fa-solid fa-list-check me-2"></i> Today's Batch Attendance
            </a>
            <button class="btn btn-outline-secondary w-100 text-start" onclick="alert('QR Code generation feature ready for scanning endpoint.');">
                <i class="fa-solid fa-qrcode me-2"></i> Generate QR Code
            </button>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>