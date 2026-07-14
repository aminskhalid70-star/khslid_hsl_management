<?php
require_once __DIR__ . '/../config/database.php';
requireLogin();

if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

$message = '';
try {
    $pdo = getConnection();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';
        if ($email === '' || $newPassword === '') {
            $message = 'Please provide email and new password.';
        } else {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE email = :email');
            $stmt->execute(['hash' => $hash, 'email' => $email]);
            $message = 'Password updated for ' . htmlspecialchars($email);
        }
    }
} catch (PDOException $e) {
    $message = 'Unable to update password.';
}

$pageTitle = 'Reset user password';
include __DIR__ . '/../includes/header.php';
?>

<section class="page-header">
    <div>
        <p class="eyebrow">Admin</p>
        <h2>Reset user password</h2>
    </div>
</section>

<?php if ($message !== ''): ?>
    <div class="alert <?= strpos($message, 'updated') !== false ? 'alert-success' : 'alert-danger' ?>"><?= $message ?></div>
<?php endif; ?>

<section class="content-grid">
    <article class="card">
        <h3>Reset password for a user</h3>
        <form method="POST" class="auth-form">
            <label>User email</label>
            <input type="email" name="email" required>

            <label>New password</label>
            <input type="password" name="new_password" required>

            <button type="submit">Update password</button>
        </form>
    </article>
</section>
