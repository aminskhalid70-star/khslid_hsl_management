<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$message = '';
try {
    $pdo = getConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? 'submit';

        if ($action === 'delete' && isset($_POST['complaint_id'])) {
            $complaintId = (int)$_POST['complaint_id'];
            $stmt = $pdo->prepare('DELETE FROM complaints WHERE id = :id');
            $stmt->execute(['id' => $complaintId]);
            header('Location: complaints.php');
            exit;
        }

        if ($action === 'update_status' && isset($_POST['complaint_id'])) {
            $complaintId = (int)$_POST['complaint_id'];
            $status = trim($_POST['status'] ?? 'Pending');
            $stmt = $pdo->prepare('UPDATE complaints SET status = :status WHERE id = :id');
            $stmt->execute(['status' => $status, 'id' => $complaintId]);
            header('Location: complaints.php');
            exit;
        }

        $studentName = trim($_POST['student_name'] ?? '');
        $complaintType = trim($_POST['complaint_type'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $reportedBy = trim($_POST['reported_by'] ?? 'Patron');

        if ($studentName !== '' && $complaintType !== '' && $description !== '') {
            $stmt = $pdo->prepare('INSERT INTO complaints (student_name, complaint_type, description, reported_by, status) VALUES (:student_name, :complaint_type, :description, :reported_by, :status)');
            $stmt->execute([
                'student_name' => $studentName,
                'complaint_type' => $complaintType,
                'description' => $description,
                'reported_by' => $reportedBy,
                'status' => 'Pending',
            ]);
            header('Location: complaints.php');
            exit;
        }

        $message = 'Please complete all complaint fields.';
    }

    $complaints = $pdo->query('SELECT id, student_name, complaint_type, description, reported_by, status, created_at FROM complaints ORDER BY id DESC')->fetchAll();
} catch (PDOException $e) {
    $message = 'Unable to load complaints right now.';
}

$pageTitle = 'Complaints';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Student complaints</h2>
    </div>
</section>

<?php if ($message !== ''): ?>
    <div class="alert <?= strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3>Report a complaint</h3>
        <form method="POST" class="auth-form">
            <input type="hidden" name="action" value="submit">
            <label>Student Name</label>
            <input type="text" name="student_name" required>

            <label>Complaint Type</label>
            <input type="text" name="complaint_type" placeholder="Noise, Maintenance, Theft..." required>

            <label>Description</label>
            <textarea name="description" rows="4" required></textarea>

            <label>Reported By</label>
            <input type="text" name="reported_by" value="Patron">

            <button type="submit">Submit Complaint</button>
        </form>
    </article>

    <article class="card">
        <h3>Complaint list</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Reported By</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?= htmlspecialchars($complaint['student_name']) ?></td>
                            <td><?= htmlspecialchars($complaint['complaint_type']) ?></td>
                            <td><?= htmlspecialchars($complaint['description']) ?></td>
                            <td><?= htmlspecialchars($complaint['reported_by']) ?></td>
                            <td>
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="complaint_id" value="<?= (int)$complaint['id'] ?>">
                                    <select name="status">
                                        <option value="Pending" <?= $complaint['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="In Progress" <?= $complaint['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                        <option value="Resolved" <?= $complaint['status'] === 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" class="inline-form" onsubmit="return confirm('Delete this complaint?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="complaint_id" value="<?= (int)$complaint['id'] ?>">
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
