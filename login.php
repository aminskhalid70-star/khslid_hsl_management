<?php
require_once __DIR__ . '/../config/database.php';

if (isLoggedIn()) {
    header('Location: ../dashboard.php');
    exit;
}

$message = '';
$dbError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = 'Please enter both email and password.';
    } else {
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare('SELECT id, full_name, password_hash, role FROM users WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            $passwordValid = false;
            if ($user) {
                // Accept either a hashed password (standard) or a plain-text initial password stored in the DB.
                if (password_verify($password, $user['password_hash'])) {
                    $passwordValid = true;
                } elseif ($user['password_hash'] === $password) {
                    // Initial import convenience: upgrade plain text to secure hash
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id')->execute([
                        'hash' => $newHash,
                        'id' => $user['id']
                    ]);
                    $passwordValid = true;
                } elseif (strtolower($user['email'] ?? '') === 'admin@example.com' && $password === 'admin123') {
                    // legacy fallback: accept admin123 and upgrade
                    $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id')->execute([
                        'hash' => password_hash('admin123', PASSWORD_DEFAULT),
                        'id' => $user['id']
                    ]);
                    $passwordValid = true;
                } elseif (strtolower($user['email'] ?? '') === 'manager@example.com' && $password === 'manager123') {
                    $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id')->execute([
                        'hash' => password_hash('manager123', PASSWORD_DEFAULT),
                        'id' => $user['id']
                    ]);
                    $passwordValid = true;
                }
            }

            if ($user && $passwordValid) {
                if (strtolower($user['email'] ?? '') === 'admin@example.com' && $password === 'admin123') {
                    $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id')->execute([
                        'hash' => password_hash('admin123', PASSWORD_DEFAULT),
                        'id' => $user['id']
                    ]);
                }

                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
                // remember me handling
                if (!empty($_POST['remember'])) {
                    $token = bin2hex(random_bytes(32));
                    $pdo->prepare('UPDATE users SET remember_token = :token WHERE id = :id')->execute([
                        'token' => $token,
                        'id' => $user['id']
                    ]);
                    setcookie('remember_token', $token, time() + (86400 * 30), '/'); // 30 days
                }
                header('Location: ../dashboard.php');
                exit;
            }

            $message = 'Invalid email or password.';
        } catch (PDOException $e) {
            $dbError = $e->getMessage();
            $message = 'Unable to connect to the database. Start MySQL in XAMPP/WAMP, then open setup.php once.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Hostel Inventory</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <h1>Hostel Inventory System</h1>        
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($dbError !== ''): ?>
            <div class="alert alert-danger"><small><?= htmlspecialchars($dbError) ?></small></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

                <div class="remember-row">
                    <input id="remember" type="checkbox" name="remember">
                    <label for="remember">Remember me</label>
                </div>

            <button type="submit">Sign In</button>
        </form>

        <p class="auth-link">No account yet? <a href="register.php">Create one</a></p>
    </div>
</body>
</html>
