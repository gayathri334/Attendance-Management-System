<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/db.php';

require_role(['admin']);
$page_title = "Admin Dashboard";

$db = Database::getConnection();

// Metrics queries
$total_students = $db->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$total_teachers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'")->fetchColumn();
$total_departments = $db->query("SELECT COUNT(*) FROM departments")->fetchColumn();

$today = date('Y-m-d');
$today_stats = $db->query("
    SELECT 
        SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count,
        SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count,
        SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count,
        SUM(CASE WHEN status = 'leave' THEN 1 ELSE 0 END) as leave_count,
        COUNT(*) as total_records
    FROM attendance 
    WHERE date = '{$today}'
")->fetch();

$present_count = $today_stats['present_count'] ?? 0;
$absent_count = $today_stats['absent_count'] ?? 0;
$late_count = $today_stats['late_count'] ?? 0;
$total_marked = $today_stats['total_records'] ?? 0;

$attendance_rate = $total_marked > 0 ? round(($present_count / $total_marked) * 100, 1) : 0;

// Recent Activity Log
$recent_activity = $db->query("
    SELECT a.*, u.name as student_name, c.name as class_name, m.name as marker_name
    FROM attendance a
    JOIN users u ON a.user_id = u.id
    LEFT JOIN classes c ON a.class_id = c.id
    LEFT JOIN users m ON a.marked_by = m.id
    ORDER BY a.created_at DESC LIMIT 6
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-medium">Today's Rate</span>
                    <h2 class="fw-bold mb-0 mt-1"><?= $attendance_rate ?>%</h2>
                </div>
                <div class="bg-primary text-white rounded-circle p-3">
                    <i class="fa-solid fa-chart-pie fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-medium">Total Students</span>
                    <h2 class="fw-bold mb-0 mt-1"><?= $total_students ?></h2>
                </div>
                <div class="bg-success text-white rounded-circle p-3">
                    <i class="fa-solid fa-user-graduate fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-medium">Present Today</span>
                    <h2 class="fw-bold text-success mb-0 mt-1"><?= $present_count ?></h2>
                </div>
                <div class="bg-info text-white rounded-circle p-3">
                    <i class="fa-solid fa-user-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-medium">Absent Today</span>
                    <h2 class="fw-bold text-danger mb-0 mt-1"><?= $absent_count ?></h2>
                </div>
                <div class="bg-danger text-white rounded-circle p-3">
                    <i class="fa-solid fa-user-xmark fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Attendance Overview (Weekly Trend)</h5>
            <canvas id="attendanceTrendChart" height="240"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Today's Status Ratio</h5>
            <canvas id="statusPieChart" height="240"></canvas>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Recent Attendance Logs</h5>
        <a href="attendance.php" class="btn btn-sm btn-outline-primary">View All Records</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Marked By</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_activity)): ?>
                    <tr><td colspan="6" class="text-center text-muted">No attendance logs available.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_activity as $act): ?>
                        <tr>
                            <td class="fw-medium"><?= sanitize($act['student_name']) ?></td>
                            <td><?= sanitize($act['class_name'] ?? 'N/A') ?></td>
                            <td><?= sanitize($act['date']) ?></td>
                            <td>
                                <span class="status-badge status-<?= sanitize($act['status']) ?>">
                                    <?= sanitize($act['status']) ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?= sanitize($act['marker_name'] ?? 'System') ?></td>
                            <td class="small text-muted"><?= date('H:i A', strtotime($act['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Pie Chart
    const ctxPie = document.getElementById('statusPieChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late'],
            datasets: [{
                data: [<?= $present_count ?>, <?= $absent_count ?>, <?= $late_count ?>],
                backgroundColor: ['#10b981', '#ef4444', '#f59e0b']
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    // Trend Chart
    const ctxTrend = document.getElementById('attendanceTrendChart').getContext('2d');
    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
            datasets: [{
                label: 'Attendance %',
                data: [88, 92, 85, 94, 90, 80],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, scales: { y: { min: 0, max: 100 } } }
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>