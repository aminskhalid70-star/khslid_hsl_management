<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

try {
    $pdo = getConnection();

    $damageCount = $pdo->query('SELECT COUNT(*) FROM damages')->fetchColumn();
    $unresolvedDamageCount = $pdo->query("SELECT COUNT(*) FROM damages WHERE status = 'Unresolved'")->fetchColumn();
    $complaintCount = $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn();
    $pendingComplaintCount = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status = 'Pending'")->fetchColumn();

    $damages = $pdo->query('SELECT id, item_name, location, description, damage_date, status FROM damages ORDER BY damage_date DESC')->fetchAll();
    $complaints = $pdo->query('SELECT id, student_name, complaint_type, description, reported_by, status, created_at FROM complaints ORDER BY created_at DESC')->fetchAll();
} catch (PDOException $e) {
    $errorMessage = 'Unable to load report data right now.';
}

if (isset($_GET['download']) && $_GET['download'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="hostel-report.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Report Summary']);
    fputcsv($output, ['Damages', $damageCount]);
    fputcsv($output, ['Unresolved Damages', $unresolvedDamageCount]);
    fputcsv($output, ['Complaints', $complaintCount]);
    fputcsv($output, ['Pending Complaints', $pendingComplaintCount]);
    fputcsv($output, []);
    fputcsv($output, ['Type', 'Title', 'Location / Reported By', 'Description', 'Date', 'Status']);

    foreach ($damages as $damage) {
        fputcsv($output, [
            'Damage',
            $damage['item_name'],
            $damage['location'],
            $damage['description'],
            $damage['damage_date'],
            $damage['status'],
        ]);
    }

    foreach ($complaints as $complaint) {
        fputcsv($output, [
            'Complaint',
            $complaint['complaint_type'],
            $complaint['reported_by'],
            "{$complaint['student_name']} - {$complaint['description']}",
            $complaint['created_at'],
            $complaint['status'],
        ]);
    }

    fclose($output);
    exit;
}

$pageTitle = 'Reports';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Hostel Management</p>
        <h2>Damage & complaints report</h2>
    </div>
    <div class="report-actions">
        <form method="GET">
            <input type="hidden" name="download" value="csv">
            <button type="submit">Download CSV Report</button>
        </form>
    </div>
</section>

<section class="stats-grid">
    <article class="card stat-card">
        <h3>Total Damages</h3>
        <p><?= (int)($damageCount ?? 0) ?></p>
    </article>
    <article class="card stat-card">
        <h3>Unresolved</h3>
        <p><?= (int)($unresolvedDamageCount ?? 0) ?></p>
    </article>
    <article class="card stat-card">
        <h3>Total Complaints</h3>
        <p><?= (int)($complaintCount ?? 0) ?></p>
    </article>
    <article class="card stat-card">
        <h3>Pending</h3>
        <p><?= (int)($pendingComplaintCount ?? 0) ?></p>
    </article>
</section>

<?php if (!empty($errorMessage)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <div class="section-title">
            <h3>Hostel damages</h3>
            <span>Latest reported issues</span>
        </div>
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
                    <?php if (empty($damages)): ?>
                        <tr><td colspan="6">No damage records found.</td></tr>
                    <?php else: ?>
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
                                        <form method="POST" action="damage.php" style="display: inline;" onsubmit="return confirm('Delete this damage record?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="damage_id" value="<?= (int)$damage['id'] ?>">
                                            <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; text-decoration: underline; padding: 0; font-weight: 600;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card">
        <div class="section-title">
            <h3>Student complaints</h3>
            <span>All reported issues</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Reported By</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($complaints)): ?>
                        <tr><td colspan="7">No complaints found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($complaints as $complaint): ?>
                            <tr>
                                <td><?= htmlspecialchars($complaint['student_name']) ?></td>
                                <td><?= htmlspecialchars($complaint['complaint_type']) ?></td>
                                <td><?= htmlspecialchars($complaint['description']) ?></td>
                                <td><?= htmlspecialchars($complaint['reported_by']) ?></td>
                                <td><?= htmlspecialchars($complaint['status']) ?></td>
                                <td><?= htmlspecialchars($complaint['created_at']) ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="complaints.php?edit=<?= (int)$complaint['id'] ?>">Edit</a>
                                        <form method="POST" action="complaints.php" style="display: inline;" onsubmit="return confirm('Delete this complaint?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="complaint_id" value="<?= (int)$complaint['id'] ?>">
                                            <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; text-decoration: underline; padding: 0; font-weight: 600;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
