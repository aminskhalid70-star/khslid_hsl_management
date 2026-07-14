<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

try {
    $pdo = getConnection();

    $studentCount = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    $roomCount = $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
    $occupiedBeds = $pdo->query('SELECT SUM(occupied_beds) FROM rooms')->fetchColumn();
    $availableBeds = $pdo->query('SELECT SUM(total_beds - occupied_beds) FROM rooms')->fetchColumn();
    $staffCount = $pdo->query('SELECT COUNT(*) FROM hostel_staff')->fetchColumn();
    $damageCount = $pdo->query('SELECT COUNT(*) FROM damages')->fetchColumn();
    $complaintCount = $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn();

    $roleRows = $pdo->query('SELECT role, COUNT(*) AS count FROM hostel_staff GROUP BY role')->fetchAll();
    $staffRoles = [];
    foreach ($roleRows as $row) {
        $staffRoles[$row['role']] = $row['count'];
    }

    $statusRows = $pdo->query('SELECT status, COUNT(*) AS count FROM students GROUP BY status')->fetchAll();
    $studentStatuses = [];
    foreach ($statusRows as $row) {
        $studentStatuses[$row['status']] = $row['count'];
    }

    $roomOverview = $pdo->query('SELECT room_number, occupied_beds, available_beds FROM rooms ORDER BY available_beds DESC LIMIT 6')->fetchAll();
} catch (PDOException $e) {
    $errorMessage = 'Unable to load dashboard data. Run setup.php first.';
}

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Hostel overview</h2>
    </div>
    <div class="dropdown">
        <button class="dropdown-btn">Quick Actions ▾</button>
        <div class="dropdown-menu">
            <a href="students.php">Student Records</a>
            <a href="rooms.php">Room Status</a>
            <a href="roster.php">Sweeping Roster</a>
            <a href="staff.php">Hostel Staff</a>
            <a href="complaints.php">Student Complaints</a>
            <a href="auth/logout.php">Logout</a>
        </div>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<section class="stats-grid">
    <?php if ((int)($studentCount ?? 0) > 0): ?>
        <article class="card stat-card">
            <h3>Students</h3>
            <p><?= (int)($studentCount ?? 0) ?></p>
        </article>
    <?php endif; ?>

    <?php if ((int)($roomCount ?? 0) > 0): ?>
        <article class="card stat-card">
            <h3>Rooms</h3>
            <p><?= (int)($roomCount ?? 0) ?></p>
        </article>
    <?php endif; ?>

    <?php if ((int)($occupiedBeds ?? 0) > 0): ?>
        <article class="card stat-card">
            <h3>Occupied Beds</h3>
            <p><?= (int)($occupiedBeds ?? 0) ?></p>
        </article>
    <?php endif; ?>

    <?php if ((int)($availableBeds ?? 0) > 0): ?>
        <article class="card stat-card">
            <h3>Available Beds</h3>
            <p><?= (int)($availableBeds ?? 0) ?></p>
        </article>
    <?php endif; ?>

    <?php if ((int)($staffCount ?? 0) > 0): ?>
        <article class="card stat-card">
            <h3>Staff</h3>
            <p><?= (int)($staffCount ?? 0) ?></p>
        </article>
    <?php endif; ?>

    <?php if ((int)($damageCount ?? 0) > 0): ?>
        <article class="card stat-card">
            <h3>Damages</h3>
            <p><?= (int)($damageCount ?? 0) ?></p>
        </article>
    <?php endif; ?>

    <?php if ((int)($complaintCount ?? 0) > 0): ?>
        <article class="card stat-card">
            <h3>Complaints</h3>
            <p><?= (int)($complaintCount ?? 0) ?></p>
        </article>
    <?php endif; ?>
</section>

<section class="content-grid">
    <article class="card">
        <div class="section-title">
            <h3>Student status summary</h3>
            <span>Hostel resident breakdown</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($studentStatuses)): ?>
                        <tr>
                            <td colspan="2">No student data available.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($studentStatuses as $status => $count): ?>
                            <tr>
                                <td><?= htmlspecialchars($status) ?></td>
                                <td><?= (int)$count ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p><a href="students.php" class="button-secondary">Manage students</a></p>
    </article>

    <article class="card">
        <div class="section-title">
            <h3>Staff overview</h3>
            <span>Staff count by role</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($staffRoles)): ?>
                        <tr>
                            <td colspan="2">No staff role summary available.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($staffRoles as $role => $count): ?>
                            <tr>
                                <td><?= htmlspecialchars($role) ?></td>
                                <td><?= (int)$count ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p><a href="staff.php" class="button-secondary">Manage staff</a></p>
    </article>

</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
