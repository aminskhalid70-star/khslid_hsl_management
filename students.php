<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$message = '';
$editingStudent = null;
try {
    $pdo = getConnection();

    if (isset($_GET['edit'])) {
        $editId = (int)$_GET['edit'];
        $editStmt = $pdo->prepare('SELECT id, student_name, department, room_number, status FROM students WHERE id = :id');
        $editStmt->execute(['id' => $editId]);
        $editingStudent = $editStmt->fetch();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['student_id'])) {
            $deleteId = (int)$_POST['student_id'];
            $deleteStmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
            $deleteStmt->execute(['id' => $deleteId]);
            $message = 'Student removed successfully.';
            header('Location: students.php');
            exit;
        }

        $studentId = isset($_POST['student_id']) ? (int)$_POST['student_id'] : null;
        $studentName = trim($_POST['student_name'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $roomNumber = trim($_POST['room_number'] ?? '');
        $status = trim($_POST['status'] ?? 'Active');

        if ($studentName !== '' && $department !== '' && $roomNumber !== '') {
            if ($studentId) {
                $updateStmt = $pdo->prepare('UPDATE students SET student_name = :student_name, department = :department, room_number = :room_number, status = :status WHERE id = :id');
                $updateStmt->execute([
                    'student_name' => $studentName,
                    'department' => $department,
                    'room_number' => $roomNumber,
                    'status' => $status,
                    'id' => $studentId,
                ]);
                $message = 'Student updated successfully.';
                header('Location: students.php');
                exit;
            } else {
                $stmt = $pdo->prepare('INSERT INTO students (student_name, department, room_number, status) VALUES (:student_name, :department, :room_number, :status)');
                $stmt->execute([
                    'student_name' => $studentName,
                    'department' => $department,
                    'room_number' => $roomNumber,
                    'status' => $status,
                ]);
                $message = 'Student added successfully.';
                header('Location: students.php');
                exit;
            }
        } else {
            $message = 'Please fill in all required student fields.';
        }
    }

    $students = $pdo->query('SELECT id, student_name, department, room_number, status FROM students ORDER BY id DESC')->fetchAll();
} catch (PDOException $e) {
    $message = 'Unable to load students right now.';
}

$pageTitle = 'Students';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Student registration</h2>
    </div>
</section>

<?php if ($message !== ''): ?>
    <div class="alert <?= strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3><?= $editingStudent ? 'Edit student' : 'Add new student' ?></h3>
        <form method="POST" class="auth-form">
            <?php if ($editingStudent): ?>
                <input type="hidden" name="student_id" value="<?= (int)$editingStudent['id'] ?>">
            <?php endif; ?>
            <label>Student Name</label>
            <input type="text" name="student_name" value="<?= htmlspecialchars($editingStudent['student_name'] ?? '') ?>" required>

            <label>Department</label>
            <input type="text" name="department" value="<?= htmlspecialchars($editingStudent['department'] ?? '') ?>" required>

            <label>Room Number</label>
            <input type="text" name="room_number" value="<?= htmlspecialchars($editingStudent['room_number'] ?? '') ?>" required>

            <label>Status</label>
            <select name="status">
                <option value="Active" <?= (isset($editingStudent['status']) && $editingStudent['status'] === 'Active') ? 'selected' : '' ?>>Active</option>
                <option value="Pending" <?= (isset($editingStudent['status']) && $editingStudent['status'] === 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option value="Checked Out" <?= (isset($editingStudent['status']) && $editingStudent['status'] === 'Checked Out') ? 'selected' : '' ?>>Checked Out</option>
            </select>

            <button type="submit"><?= $editingStudent ? 'Update Student' : 'Save Student' ?></button>
            <?php if ($editingStudent): ?>
                <a href="students.php" class="button-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </article>

    <article class="card">
        <h3>Student list</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Room</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['student_name']) ?></td>
                            <td><?= htmlspecialchars($student['department']) ?></td>
                            <td><?= htmlspecialchars($student['room_number']) ?></td>
                            <td><?= htmlspecialchars($student['status']) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="students.php?edit=<?= (int)$student['id'] ?>">Edit</a>
                                    <form method="POST" class="inline-form" onsubmit="return confirm('Remove this student?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="student_id" value="<?= (int)$student['id'] ?>">
                                        <button type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
