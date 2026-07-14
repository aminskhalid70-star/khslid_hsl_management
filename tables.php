<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$pdo = getConnection();
$pageTitle = 'Database Tables';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Database</p>
        <h2>Table Details</h2>
    </div>
</section>

<section class="content-grid" style="grid-template-columns: 1fr;">
    <?php
    try {
        // Get all tables in the current database
        $stmt = $pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($tables as $tableName):
            // Get columns for this table
            $stmt = $pdo->prepare("SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, COLUMN_DEFAULT FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION");
            $stmt->execute([$tableName]);
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Get row count
            $countStmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM `" . $tableName . "`");
            $countStmt->execute();
            $rowCount = $countStmt->fetch()['cnt'] ?? 0;
            ?>
            <article class="card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3><?= htmlspecialchars($tableName) ?></h3>
                    <span style="color: #64748b; font-size: 0.9rem;"><?= (int)$rowCount ?> rows</span>
                </div>
                <div class="table-wrap">
                    <table style="margin-top: 12px;">
                        <thead>
                            <tr>
                                <th>Column Name</th>
                                <th>Type</th>
                                <th>Null</th>
                                <th>Key</th>
                                <th>Default</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($columns as $col): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($col['COLUMN_NAME']) ?></strong></td>
                                    <td><?= htmlspecialchars($col['COLUMN_TYPE']) ?></td>
                                    <td><?= $col['IS_NULLABLE'] === 'YES' ? 'Yes' : 'No' ?></td>
                                    <td><?= htmlspecialchars($col['COLUMN_KEY'] ?: '—') ?></td>
                                    <td><?= htmlspecialchars($col['COLUMN_DEFAULT'] ?: '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </article>
        <?php endforeach; 
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Unable to fetch table information: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
