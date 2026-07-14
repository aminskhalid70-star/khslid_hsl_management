<?php
// locate config/database.php in common locations and require it
$configPaths = [
    __DIR__ . '/config/database.php',
    __DIR__ . '/../config/database.php',
    __DIR__ . '/../../config/database.php',
    __DIR__ . '/config.php',
];
$found = false;
foreach ($configPaths as $p) {
    if (file_exists($p)) {
        require_once $p;
        $found = true;
        break;
    }
}
if (!$found) {
    http_response_code(500);
    echo "Configuration file not found. Checked: " . implode(', ', $configPaths);
    exit;
}
requireLogin();

$message = '';
$editingRoom = null;
try {
    $pdo = getConnection();

    if (isset($_GET['edit'])) {
        $editId = (int)$_GET['edit'];
        $editStmt = $pdo->prepare('SELECT id, room_number, total_beds, occupied_beds FROM rooms WHERE id = :id');
        $editStmt->execute(['id' => $editId]);
        $editingRoom = $editStmt->fetch();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? 'save';

        if ($action === 'delete' && isset($_POST['room_id'])) {
            $deleteId = (int)$_POST['room_id'];
            $deleteStmt = $pdo->prepare('DELETE FROM rooms WHERE id = :id');
            $deleteStmt->execute(['id' => $deleteId]);
            header('Location: rooms.php');
            exit;
        }

        $roomId = isset($_POST['room_id']) ? (int)$_POST['room_id'] : 0;
        $roomNumber = trim($_POST['room_number'] ?? '');
        $totalBeds = (int)($_POST['total_beds'] ?? 0);
        $occupiedBeds = (int)($_POST['occupied_beds'] ?? 0);
        $availableBeds = max($totalBeds - $occupiedBeds, 0);

        if ($roomNumber !== '' && $totalBeds > 0) {
            if ($roomId) {
                $stmt = $pdo->prepare('UPDATE rooms SET room_number = :room_number, total_beds = :total_beds, occupied_beds = :occupied_beds, available_beds = :available_beds WHERE id = :id');
                $stmt->execute([
                    'room_number' => $roomNumber,
                    'total_beds' => $totalBeds,
                    'occupied_beds' => $occupiedBeds,
                    'available_beds' => $availableBeds,
                    'id' => $roomId,
                ]);
                header('Location: rooms.php');
                exit;
            }

            $stmt = $pdo->prepare('INSERT INTO rooms (room_number, total_beds, occupied_beds, available_beds) VALUES (:room_number, :total_beds, :occupied_beds, :available_beds)');
            $stmt->execute([
                'room_number' => $roomNumber,
                'total_beds' => $totalBeds,
                'occupied_beds' => $occupiedBeds,
                'available_beds' => $availableBeds,
            ]);
            header('Location: rooms.php');
            exit;
        }

        $message = 'Please provide a room number and total beds.';
    }

    $rooms = $pdo->query('SELECT id, room_number, total_beds, occupied_beds, available_beds FROM rooms ORDER BY room_number ASC')->fetchAll();
} catch (PDOException $e) {
    $message = 'Unable to load rooms right now.';
}

$pageTitle = 'Rooms';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Room management</h2>
    </div>
</section>

<?php if ($message !== ''): ?>
    <div class="alert <?= strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3><?= $editingRoom ? 'Edit room' : 'Add room' ?></h3>
        <form method="POST" class="auth-form">
            <?php if ($editingRoom): ?>
                <input type="hidden" name="room_id" value="<?= (int)$editingRoom['id'] ?>">
            <?php endif; ?>
            <input type="hidden" name="action" value="save">

            <label>Room Number</label>
            <input type="text" name="room_number" value="<?= htmlspecialchars($editingRoom['room_number'] ?? '') ?>" required>

            <label>Total Beds</label>
            <input type="number" name="total_beds" min="1" value="<?= (int)($editingRoom['total_beds'] ?? 1) ?>" required>

            <label>Occupied Beds</label>
            <input type="number" name="occupied_beds" min="0" value="<?= (int)($editingRoom['occupied_beds'] ?? 0) ?>">

            <button type="submit"><?= $editingRoom ? 'Update Room' : 'Save Room' ?></button>
            <?php if ($editingRoom): ?>
                <a href="rooms.php" class="button-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </article>

    <article class="card">
        <h3>Room occupancy</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Total Beds</th>
                        <th>Occupied</th>
                        <th>Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td><?= htmlspecialchars($room['room_number']) ?></td>
                            <td><?= (int)$room['total_beds'] ?></td>
                            <td><?= (int)$room['occupied_beds'] ?></td>
                            <td><?= (int)$room['available_beds'] ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="rooms.php?edit=<?= (int)$room['id'] ?>">Edit</a>
                                    <form method="POST" class="inline-form" onsubmit="return confirm('Remove this room?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="room_id" value="<?= (int)$room['id'] ?>">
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
