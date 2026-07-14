<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$message = '';
$editingEntry = null;
try {
    $pdo = getConnection();

    if (isset($_GET['edit'])) {
        $editId = (int)$_GET['edit'];
        $editStmt = $pdo->prepare('SELECT id, day, task, assigned_to FROM sweeping_roster WHERE id = :id');
        $editStmt->execute(['id' => $editId]);
        $editingEntry = $editStmt->fetch();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? 'save';

        if ($action === 'delete' && isset($_POST['entry_id'])) {
            $deleteId = (int)$_POST['entry_id'];
            $deleteStmt = $pdo->prepare('DELETE FROM sweeping_roster WHERE id = :id');
            $deleteStmt->execute(['id' => $deleteId]);
            header('Location: roster.php');
            exit;
        }

        $entryId = isset($_POST['entry_id']) ? (int)$_POST['entry_id'] : 0;
        $day = trim($_POST['day'] ?? '');
        $task = trim($_POST['task'] ?? '');
        $assignedTo = trim($_POST['assigned_to'] ?? '');

        if ($day !== '' && $task !== '' && $assignedTo !== '') {
            if ($entryId) {
                $stmt = $pdo->prepare('UPDATE sweeping_roster SET day = :day, task = :task, assigned_to = :assigned_to WHERE id = :id');
                $stmt->execute([
                    'day' => $day,
                    'task' => $task,
                    'assigned_to' => $assignedTo,
                    'id' => $entryId,
                ]);
                header('Location: roster.php');
                exit;
            }

            $stmt = $pdo->prepare('INSERT INTO sweeping_roster (day, task, assigned_to) VALUES (:day, :task, :assigned_to)');
            $stmt->execute([
                'day' => $day,
                'task' => $task,
                'assigned_to' => $assignedTo,
            ]);
            header('Location: roster.php');
            exit;
        }

        $message = 'Please fill in the roster details.';
    }

    $roster = $pdo->query('SELECT id, day, task, assigned_to FROM sweeping_roster ORDER BY id ASC')->fetchAll();
} catch (PDOException $e) {
    $message = 'Unable to load sweeping roster right now.';
}

$pageTitle = 'Sweeping Roster';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Sweeping roster</h2>
    </div>
</section>

<?php if ($message !== ''): ?>
    <div class="alert <?= strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3><?= $editingEntry ? 'Edit roster entry' : 'Add roster entry' ?></h3>
        <form method="POST" class="auth-form">
            <?php if ($editingEntry): ?>
                <input type="hidden" name="entry_id" value="<?= (int)$editingEntry['id'] ?>">
            <?php endif; ?>
            <input type="hidden" name="action" value="save">

            <label>Day</label>
            <input type="text" name="day" value="<?= htmlspecialchars($editingEntry['day'] ?? '') ?>" required>

            <label>Task</label>
            <input type="text" name="task" value="<?= htmlspecialchars($editingEntry['task'] ?? '') ?>" required>

            <label>Assigned To</label>
            <input type="text" name="assigned_to" value="<?= htmlspecialchars($editingEntry['assigned_to'] ?? '') ?>" required>

            <button type="submit"><?= $editingEntry ? 'Update Entry' : 'Save Entry' ?></button>
            <?php if ($editingEntry): ?>
                <a href="roster.php" class="button-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </article>

    <article class="card">
        <h3>Current roster</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Task</th>
                        <th>Assigned To</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roster as $entry): ?>
                        <tr>
                            <td><?= htmlspecialchars($entry['day']) ?></td>
                            <td><?= htmlspecialchars($entry['task']) ?></td>
                            <td><?= htmlspecialchars($entry['assigned_to']) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a href="roster.php?edit=<?= (int)$entry['id'] ?>">Edit</a>
                                    <form method="POST" class="inline-form" onsubmit="return confirm('Remove this roster entry?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="entry_id" value="<?= (int)$entry['id'] ?>">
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
