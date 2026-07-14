<?php
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = getConnection();
    $adminEmail = 'admin@example.com';
    $managerEmail = 'manager@example.com';
    $adminPassword = 'khalid193';
    $managerPassword = 'manager2842';

    $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE email = :email');
    $stmt->execute(['hash' => password_hash($adminPassword, PASSWORD_DEFAULT), 'email' => $adminEmail]);
    $stmt->execute(['hash' => password_hash($managerPassword, PASSWORD_DEFAULT), 'email' => $managerEmail]);

    echo "Passwords updated for {$adminEmail} and {$managerEmail}.\n";
} catch (Exception $e) {
    echo "Failed to update passwords: " . $e->getMessage();
}
