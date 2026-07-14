<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Inventory System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <h1>Hostel Inventory Management</h1>
        <p>Responsive PHP and MySQL final-year-project system for tracking hostel inventory, stock levels, and room supplies.</p>
        <div class="auth-form">
            <a href="auth/login.php"><button type="button">Login</button></a>
            <a href="auth/register.php"><button type="button" style="background:#0f172a;">Create Account</button></a>
        </div>
    </div>
</body>
</html>
