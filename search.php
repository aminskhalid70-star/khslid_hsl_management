<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$q = trim($_GET['q'] ?? '');
$results = ['students' => [], 'rooms' => [], 'staff' => [], 'complaints' => []];
try {
    $pdo = getConnection();
    if ($q !== '') {
        $like = '%' . $q . '%';
        $stmt = $pdo->prepare('SELECT id, student_name, department, room_number, status FROM students WHERE student_name LIKE :q OR department LIKE :q OR room_number LIKE :q ORDER BY id DESC');
        $stmt->execute(['q' => $like]);
        $results['students'] = $stmt->fetchAll();

        // fallback: if user searched a plain number (e.g. '101') but room stored as 'Room 101'
        if (empty($results['students']) && preg_match('/^\\d+$/', $q)) {
            $alt = '%Room ' . $q . '%';
            $stmt->execute(['q' => $alt]);
            $results['students'] = $stmt->fetchAll();
        }

        $stmt = $pdo->prepare('SELECT id, room_number, total_beds, occupied_beds, available_beds FROM rooms WHERE room_number LIKE :q ORDER BY id DESC');
        $stmt->execute(['q' => $like]);
        $results['rooms'] = $stmt->fetchAll();

        if (empty($results['rooms']) && preg_match('/^\\d+$/', $q)) {
            $alt = '%Room ' . $q . '%';
            $stmt->execute(['q' => $alt]);
            $results['rooms'] = $stmt->fetchAll();
        }

        $stmt = $pdo->prepare('SELECT id, full_name, role, phone_number FROM hostel_staff WHERE full_name LIKE :q OR role LIKE :q ORDER BY id DESC');
        $stmt->execute(['q' => $like]);
        $results['staff'] = $stmt->fetchAll();

        $stmt = $pdo->prepare('SELECT id, student_name, complaint_type, description, status, created_at FROM complaints WHERE student_name LIKE :q OR complaint_type LIKE :q OR description LIKE :q ORDER BY id DESC');
        $stmt->execute(['q' => $like]);
        $results['complaints'] = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    $errorMessage = 'Search failed.';
}

$pageTitle = 'Search results';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Search</p>
        <h2>Results for "<?= htmlspecialchars($q) ?>"</h2>
    </div>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3>Students</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Name</th><th>Department</th><th>Room</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($results['students'])): ?>
                        <tr><td colspan="4">No students found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($results['students'] as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['student_name']) ?></td>
                                <td><?= htmlspecialchars($s['department']) ?></td>
                                <td><?= htmlspecialchars($s['room_number']) ?></td>
                                <td><?= htmlspecialchars($s['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card">
        <h3>Rooms</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Room</th><th>Total</th><th>Occupied</th><th>Available</th><th>Students</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($results['rooms'])): ?>
                        <tr><td colspan="5">No rooms found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($results['rooms'] as $r): ?>
                            <?php
                                $stmt = $pdo->prepare('SELECT student_name FROM students WHERE room_number = :room ORDER BY student_name');
                                $stmt->execute(['room' => $r['room_number']]);
                                $studentsInRoom = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                $studentList = $studentsInRoom ? implode(', ', $studentsInRoom) : '';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($r['room_number']) ?></td>
                                <td><?= (int)$r['total_beds'] ?></td>
                                <td><?= (int)$r['occupied_beds'] ?></td>
                                <td><?= (int)$r['available_beds'] ?></td>
                                <td><?= htmlspecialchars($studentList ?: '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card">
        <h3>Staff</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Name</th><th>Role</th><th>Phone</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($results['staff'])): ?>
                        <tr><td colspan="3">No staff found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($results['staff'] as $f): ?>
                            <tr>
                                <td><?= htmlspecialchars($f['full_name']) ?></td>
                                <td><?= htmlspecialchars($f['role']) ?></td>
                                <td><?= htmlspecialchars($f['phone_number']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card">
        <h3>Complaints</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Student</th><th>Type</th><th>Description</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($results['complaints'])): ?>
                        <tr><td colspan="4">No complaints found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($results['complaints'] as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars($c['student_name']) ?></td>
                                <td><?= htmlspecialchars($c['complaint_type']) ?></td>
                                <td><?= htmlspecialchars($c['description']) ?></td>
                                <td><?= htmlspecialchars($c['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
