<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/db.php';

require_role(['teacher', 'admin']);
$page_title = "Mark Attendance";

$db = Database::getConnection();
$selected_class_id = (int)($_GET['class_id'] ?? 1);
$selected_date = $_GET['date'] ?? date('Y-m-d');

// Fetch classes list
$classes = $db->query("SELECT * FROM classes ORDER BY name ASC")->fetchAll();

// Handle bulk submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf_token)) {
        set_flash('error', 'CSRF verification failed.');
    } else {
        $attendance_data = $_POST['status'] ?? [];
        $remarks_data = $_POST['remarks'] ?? [];
        $marked_by = $_SESSION['user_id'];

        try {
            $stmt = $db->prepare("
                INSERT INTO attendance (user_id, class_id, date, status, marked_by, remarks) 
                VALUES (:user_id, :class_id, :date, :status, :marked_by, :remarks)
                ON DUPLICATE KEY UPDATE status = VALUES(status), remarks = VALUES(remarks), marked_by = VALUES(marked_by)
            ");

            foreach ($attendance_data as $student_id => $status) {
                $remarks = $remarks_data[$student_id] ?? '';
                $stmt->execute([
                    'user_id' => $student_id,
                    'class_id' => $selected_class_id,
                    'date' => $selected_date,
                    'status' => $status,
                    'marked_by' => $marked_by,
                    'remarks' => $remarks
                ]);
            }
            set_flash('success', "Attendance saved for " . count($attendance_data) . " students on " . htmlspecialchars($selected_date));
        } catch (PDOException $e) {
            set_flash('error', "Failed to save attendance: " . $e->getMessage());
        }
    }
}

// Get roster for selected class
$students = $db->prepare("
    SELECT u.id, u.name, u.registration_number, a.status as current_status, a.remarks
    FROM users u
    LEFT JOIN attendance a ON u.id = a.user_id AND a.date = :date
    WHERE u.role = 'student' AND u.class_id = :class_id
    ORDER BY u.name ASC
");
$students->execute(['class_id' => $selected_class_id, 'date' => $selected_date]);
$roster = $students->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="card border-0 shadow-sm p-4 mb-4">
    <form method="GET" action="" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-medium">Select Class</label>
            <select name="class_id" class="form-select" onchange="this.form.submit()">
                <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $selected_class_id ? 'selected' : '' ?>>
                        <?= sanitize($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-medium">Attendance Date</label>
            <input type="date" name="date" class="form-control" value="<?= sanitize($selected_date) ?>" onchange="this.form.submit()">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-secondary w-100"><i class="fa-solid fa-filter me-1"></i> Filter Roster</button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm p-4">
    <form method="POST" action="">
        <?= csrf_field() ?>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Class Roster (<?= count($roster) ?> Students)</h5>
            <div class="btn-group btn-group-sm">
                <button type="button" class="btn btn-outline-success" onclick="markAll('present')">Mark All Present</button>
                <button type="button" class="btn btn-outline-danger" onclick="markAll('absent')">Mark All Absent</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Reg No</th>
                        <th>Student Name</th>
                        <th class="text-center">Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($roster)): ?>
                        <tr><td colspan="4" class="text-center text-muted">No students assigned to this class.</td></tr>
                    <?php else: ?>
                        <?php foreach ($roster as $s): 
                            $st = $s['current_status'] ?? 'present';
                        ?>
                            <tr>
                                <td><code><?= sanitize($s['registration_number'] ?? 'N/A') ?></code></td>
                                <td class="fw-medium"><?= sanitize($s['name']) ?></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check status-radio-present" name="status[<?= $s['id'] ?>]" id="pres_<?= $s['id'] ?>" value="present" <?= $st === 'present' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-success btn-sm" for="pres_<?= $s['id'] ?>">Present</label>

                                        <input type="radio" class="btn-check status-radio-absent" name="status[<?= $s['id'] ?>]" id="abs_<?= $s['id'] ?>" value="absent" <?= $st === 'absent' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger btn-sm" for="abs_<?= $s['id'] ?>">Absent</label>

                                        <input type="radio" class="btn-check" name="status[<?= $s['id'] ?>]" id="late_<?= $s['id'] ?>" value="late" <?= $st === 'late' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-warning btn-sm" for="late_<?= $s['id'] ?>">Late</label>

                                        <input type="radio" class="btn-check" name="status[<?= $s['id'] ?>]" id="leave_<?= $s['id'] ?>" value="leave" <?= $st === 'leave' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-info btn-sm" for="leave_<?= $s['id'] ?>">Leave</label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="remarks[<?= $s['id'] ?>]" class="form-control form-control-sm" placeholder="Optional notes" value="<?= sanitize($s['remarks'] ?? '') ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($roster)): ?>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary px-4 py-2"><i class="fa-solid fa-floppy-disk me-1"></i> Save Attendance Sheet</button>
            </div>
        <?php endif; ?>
    </form>
</div>

<script>
function markAll(status) {
    if (status === 'present') {
        document.querySelectorAll('.status-radio-present').forEach(el => el.checked = true);
    } else if (status === 'absent') {
        document.querySelectorAll('.status-radio-absent').forEach(el => el.checked = true);
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
