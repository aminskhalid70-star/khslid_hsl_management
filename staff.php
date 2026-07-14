<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$message = '';
try {
    $pdo = getConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullName = trim($_POST['full_name'] ?? '');
        $role = trim($_POST['role'] ?? '');
        $phoneNumber = trim($_POST['phone_number'] ?? '');

        if ($fullName !== '' && $role !== '' && $phoneNumber !== '') {
            $stmt = $pdo->prepare('INSERT INTO hostel_staff (full_name, role, phone_number) VALUES (:full_name, :role, :phone_number)');
            $stmt->execute([
                'full_name' => $fullName,
                'role' => $role,
                'phone_number' => $phoneNumber,
            ]);
            $message = 'Staff added successfully.';
        } else {
            $message = 'Please fill in the staff details.';
        }
    }

    $staff = $pdo->query('SELECT full_name, role, phone_number FROM hostel_staff ORDER BY id DESC')->fetchAll();
} catch (PDOException $e) {
    $message = 'Unable to load staff right now.';
}

$pageTitle = 'Hostel Staff';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Staff management</h2>
    </div>
</section>

<?php if ($message !== ''): ?>
    <div class="alert <?= strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3>Add staff</h3>
        <form method="POST" class="auth-form">
            <label>Full Name</label>
            <input type="text" name="full_name" required>

            <label>Role</label>
            <input type="text" name="role" required>

            <label>Phone Number</label>
            <input type="text" name="phone_number" required>

            <button type="submit">Save Staff</button>
        </form>
    </article>

    <article class="card">
        <h3>Staff list</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staff as $member): ?>
                        <tr>
                            <td><?= htmlspecialchars($member['full_name']) ?></td>
                            <td><?= htmlspecialchars($member['role']) ?></td>
                            <td><?= htmlspecialchars($member['phone_number']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
