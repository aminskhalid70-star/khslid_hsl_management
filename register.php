<?php
require_once __DIR__ . '/../config/database.php';

if (isLoggedIn()) {
    header('Location: ../dashboard.php');
    exit;
}

$message = '';
$errorDetail = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $message = 'All fields are required.';
    } elseif ($password !== $confirmPassword) {
        $message = 'Passwords do not match.';
    } else {
        try {
            $pdo = getConnection();
            $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $check->execute(['email' => $email]);
            if ($check->fetch()) {
                $message = 'An account with that email already exists.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (:full_name, :email, :password_hash, :role)');
                $stmt->execute([
                    'full_name' => $fullName,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'manager'
                ]);
                $message = 'Account created successfully. Please login.';
            }
        } catch (PDOException $e) {
            $errorDetail = $e->getMessage();
            $message = 'Unable to create account right now.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Hostel Inventory</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <h1>Create Account</h1>
            <p>Register as a hostel manager and begin managing inventory.</p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert <?= strpos($message, 'successfully') !== false ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($errorDetail !== ''): ?>
            <div class="alert alert-danger"><small><?= htmlspecialchars($errorDetail) ?></small></div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Create password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" placeholder="Confirm password" required>

            <button type="submit">Create Account</button>
        </form>

        <p class="auth-link">Already have an account? <a href="login.php">Sign in</a></p>
    </div>
</body>
</html>
