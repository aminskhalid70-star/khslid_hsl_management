<?php
require_once __DIR__ . '/config/database.php';
requireLogin();

$pdo = getConnection();
$pageTitle = 'User Management';
include __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">System</p>
        <h2>Logged-In Users</h2>
    </div>
</section>

<section class="content-grid" style="grid-template-columns: 1fr;">
    <article class="card">
        <h3>Active Users</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Remember Token</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $stmt = $pdo->query('SELECT id, full_name, email, role, remember_token, created_at FROM users ORDER BY created_at DESC');
                        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (empty($users)): ?>
                            <tr><td colspan="5">No users found.</td></tr>
                        <?php else:
                            foreach ($users as $user): ?>
                                <tr>
                                    <td><?= htmlspecialchars($user['full_name']) ?></td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td><strong><?= htmlspecialchars($user['role']) ?></strong></td>
                                    <td><?= !empty($user['remember_token']) ? '<span style="color: #16a34a; font-weight: 600;">Active</span>' : '—' ?></td>
                                    <td><?= htmlspecialchars($user['created_at']) ?></td>
                                </tr>
                            <?php endforeach;
                        endif;
                    } catch (PDOException $e) {
                        echo '<tr><td colspan="5"><div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div></td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </article>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
