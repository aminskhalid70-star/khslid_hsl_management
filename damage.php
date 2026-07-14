<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$message = '';
$editingDamage = null;
try {
    $pdo = getConnection();

    if (isset($_GET['edit'])) {
        $editId = (int)$_GET['edit'];
        $editStmt = $pdo->prepare('SELECT id, item_name, location, description, damage_date, status FROM damages WHERE id = :id');
        $editStmt->execute(['id' => $editId]);
        $editingDamage = $editStmt->fetch();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? 'save';

        if ($action === 'delete' && isset($_POST['damage_id'])) {
            $deleteId = (int)$_POST['damage_id'];
            $deleteStmt = $pdo->prepare('DELETE FROM damages WHERE id = :id');
            $deleteStmt->execute(['id' => $deleteId]);
            header('Location: damage.php');
            exit;
        }

        $damageId = isset($_POST['damage_id']) ? (int)$_POST['damage_id'] : 0;
        $itemName = trim($_POST['item_name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $damageDate = trim($_POST['damage_date'] ?? '');
        $status = trim($_POST['status'] ?? 'Unresolved');

        if ($itemName !== '' && $location !== '' && $description !== '' && $damageDate !== '') {
            if ($damageId) {
                $stmt = $pdo->prepare('UPDATE damages SET item_name = :item_name, location = :location, description = :description, damage_date = :damage_date, status = :status WHERE id = :id');
                $stmt->execute([
                    'item_name' => $itemName,
                    'location' => $location,
                    'description' => $description,
                    'damage_date' => $damageDate,
                    'status' => $status,
                    'id' => $damageId,
                ]);
                header('Location: damage.php');
                exit;
            }

            $stmt = $pdo->prepare('INSERT INTO damages (item_name, location, description, damage_date, status) VALUES (:item_name, :location, :description, :damage_date, :status)');
            $stmt->execute([
                'item_name' => $itemName,
                'location' => $location,
                'description' => $description,
                'damage_date' => $damageDate,
                'status' => $status,
            ]);
            header('Location: damage.php');
            exit;
        }

        $message = 'Please fill in all damage report fields.';
    }

    $damages = $pdo->query('SELECT id, item_name, location, description, damage_date, status FROM damages ORDER BY damage_date DESC')->fetchAll();
} catch (PDOException $e) {
    $message = 'Unable to load damage records right now.';
}

$pageTitle = 'Damages';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Damage reports</h2>
    </div>
</section>

<?php if ($message !== ''): ?>
    <div class="alert <?= strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3><?= $editingDamage ? 'Edit damage report' : 'File a damage report' ?></h3>
        <form method="POST" class="auth-form">
            <?php if ($editingDamage): ?>
                <input type="hidden" name="damage_id" value="<?= (int)$editingDamage['id'] ?>">
            <?php endif; ?>
            <input type="hidden" name="action" value="save">

            <label>Item name</label>
            <input type="text" name="item_name" value="<?= htmlspecialchars($editingDamage['item_name'] ?? '') ?>" required>

            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($editingDamage['location'] ?? '') ?>" required>

            <label>Description</label>
            <textarea name="description" rows="4" required><?= htmlspecialchars($editingDamage['description'] ?? '') ?></textarea>

            <label>Damage date</label>
            <input type="date" name="damage_date" value="<?= htmlspecialchars($editingDamage['damage_date'] ?? '') ?>" required>

            <label>Status</label>
            <select name="status">
                <option value="Unresolved" <?= (isset($editingDamage['status']) && $editingDamage['status'] === 'Unresolved') ? 'selected' : '' ?>>Unresolved</option>
                <option value="In Progress" <?= (isset($editingDamage['status']) && $editingDamage['status'] === 'In Progress') ? 'selected' : '' ?>>In Progress</option>
                <option value="Resolved" <?= (isset($editingDamage['status']) && $editingDamage['status'] === 'Resolved') ? 'selected' : '' ?>>Resolved</option>
            </select>

            <button type="submit"><?= $editingDamage ? 'Update damage' : 'Save damage' ?></button>
            <?php if ($editingDamage): ?>
                <a href="damage.php" class="button-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </article>

    <article class="card">
        <h3>Damage list</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Location</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($damages as $damage): ?>
                        <tr>
                            <td><?= htmlspecialchars($damage['item_name']) ?></td>
                            <td><?= htmlspecialchars($damage['location']) ?></td>
                            <td><?= htmlspecialchars($damage['description']) ?></td>
                            <td><?= htmlspecialchars($damage['damage_date']) ?></td>
                            <td><?= htmlspecialchars($damage['status']) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="damage.php?edit=<?= (int)$damage['id'] ?>">Edit</a>
                                    <form method="POST" class="inline-form" onsubmit="return confirm('Remove this damage report?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="damage_id" value="<?= (int)$damage['id'] ?>">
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
