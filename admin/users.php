<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/db.php';

require_role(['admin']);
$page_title = "User Management";

$db = Database::getConnection();

// Handle User Creation / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf_token($csrf_token)) {
        set_flash('error', 'CSRF verification failed.');
    } elseif ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? 'student';
        $password = $_POST['password'] ?? 'password123';
        $pass_hash = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $db->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :pass, :role)");
            $stmt->execute(['name' => $name, 'email' => $email, 'pass' => $pass_hash, 'role' => $role]);
            set_flash('success', "User '{$name}' created successfully!");
        } catch (PDOException $e) {
            set_flash('error', 'Failed to create user: ' . $e->getMessage());
        }
    } elseif ($action === 'delete') {
        $user_id = (int)($_POST['user_id'] ?? 0);
        try {
            $stmt = $db->prepare("DELETE FROM users WHERE id = :id AND id != :my_id");
            $stmt->execute(['id' => $user_id, 'my_id' => $_SESSION['user_id']]);
            set_flash('success', "User deleted successfully!");
        } catch (PDOException $e) {
            set_flash('error', 'Failed to delete user.');
        }
    }
    header("Location: users.php");
    exit;
}

$users = $db->query("
    SELECT u.*, d.name as dept_name, c.name as class_name 
    FROM users u 
    LEFT JOIN departments d ON u.department_id = d.id 
    LEFT JOIN classes c ON u.class_id = c.id 
    ORDER BY u.created_at DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">System Users</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fa-solid fa-plus me-1"></i> Add User
    </button>
</div>

<div class="card border-0 shadow-sm p-4">
    <div class="table-responsive">
        <table id="usersTable" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Department</th>
                    <th>Class</th>
                    <th>Reg No</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="fw-medium"><?= sanitize($u['name']) ?></td>
                        <td><?= sanitize($u['email']) ?></td>
                        <td><span class="badge bg-secondary"><?= strtoupper(sanitize($u['role'])) ?></span></td>
                        <td><?= sanitize($u['dept_name'] ?? 'N/A') ?></td>
                        <td><?= sanitize($u['class_name'] ?? 'N/A') ?></td>
                        <td><code><?= sanitize($u['registration_number'] ?? 'N/A') ?></code></td>
                        <td><span class="badge bg-<?= $u['status'] === 'active' ? 'success' : 'danger' ?>"><?= sanitize($u['status']) ?></span></td>
                        <td>
                            <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                <form method="POST" action="" class="d-inline" onsubmit="return confirm('Delete this user?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add User -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Role</label>
                        <select name="role" class="form-select">
                            <option value="student">Student</option>
                            <option value="teacher">Teacher</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Default Password</label>
                        <input type="password" name="password" class="form-control" value="password123" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    $('#usersTable').DataTable({
        pageLength: 10,
        responsive: true
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
