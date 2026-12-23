<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/db.php';

require_role(['student']);
$page_title = "Student Dashboard";

$db = Database::getConnection();
$student_id = $_SESSION['user_id'];

// Get overall metrics
$stats = $db->prepare("
    SELECT 
        SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count,
        SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count,
        SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count,
        SUM(CASE WHEN status = 'leave' THEN 1 ELSE 0 END) as leave_count,
        COUNT(*) as total_days
    FROM attendance
    WHERE user_id = :id
");
$stats->execute(['id' => $student_id]);
$my_stats = $stats->fetch();

$total_days = $my_stats['total_days'] ?? 0;
$present_count = $my_stats['present_count'] ?? 0;
$absent_count = $my_stats['absent_count'] ?? 0;
$late_count = $my_stats['late_count'] ?? 0;
$leave_count = $my_stats['leave_count'] ?? 0;

$attendance_pct = $total_days > 0 ? round(($present_count / $total_days) * 100, 1) : 100;

// Fetch full history logs for calendar JSON
$logs = $db->prepare("SELECT date, status, remarks FROM attendance WHERE user_id = :id");
$logs->execute(['id' => $student_id]);
$history = $logs->fetchAll();

$events = [];
foreach ($history as $h) {
    $color = '#10b981';
    if ($h['status'] === 'absent') $color = '#ef4444';
    if ($h['status'] === 'late') $color = '#f59e0b';
    if ($h['status'] === 'leave') $color = '#8b5cf6';

    $events[] = [
        'title' => ucfirst($h['status']),
        'start' => $h['date'],
        'backgroundColor' => $color,
        'borderColor' => $color
    ];
}

include __DIR__ . '/../includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center p-4">
            <h6 class="text-muted fw-bold">Overall Attendance Score</h6>
            <div class="my-3">
                <span class="display-4 fw-bold text-<?= $attendance_pct >= 75 ? 'success' : 'danger' ?>"><?= $attendance_pct ?>%</span>
            </div>
            <?php if ($attendance_pct < 75): ?>
                <div class="badge bg-danger p-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> Low Attendance Warning (<75%)</div>
            <?php else: ?>
                <div class="badge bg-success p-2"><i class="fa-solid fa-circle-check me-1"></i> Good Standing</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-6 col-sm-3">
                <div class="stat-card text-center">
                    <h4 class="fw-bold text-success mb-1"><?= $present_count ?></h4>
                    <span class="text-muted small">Present</span>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="stat-card text-center">
                    <h4 class="fw-bold text-danger mb-1"><?= $absent_count ?></h4>
                    <span class="text-muted small">Absent</span>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="stat-card text-center">
                    <h4 class="fw-bold text-warning mb-1"><?= $late_count ?></h4>
                    <span class="text-muted small">Late</span>
                </div>
            </div>
            <div class="col-6 col-sm-3">
                <div class="stat-card text-center">
                    <h4 class="fw-bold text-info mb-1"><?= $leave_count ?></h4>
                    <span class="text-muted small">Leave</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3"><i class="fa-regular fa-calendar-days text-primary me-2"></i> Attendance Calendar</h5>
    <div id="studentCalendar"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const calendarEl = document.getElementById('studentCalendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth'
        },
        events: <?= json_encode($events) ?>
    });
    calendar.render();
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>