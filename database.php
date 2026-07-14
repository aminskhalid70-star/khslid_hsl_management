<?php
session_start();

$host = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'hsl_management';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';

function ensureDatabaseSchema(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL DEFAULT '',
        email VARCHAR(100) NOT NULL DEFAULT '',
        password_hash VARCHAR(255) NOT NULL DEFAULT '',
        role VARCHAR(50) NOT NULL DEFAULT 'manager',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS inventory_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category VARCHAR(100) NOT NULL,
        quantity INT NOT NULL DEFAULT 0,
        location VARCHAR(100) NOT NULL,
        status VARCHAR(50) NOT NULL DEFAULT 'In Stock',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        item_id INT NOT NULL,
        action VARCHAR(50) NOT NULL,
        quantity INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (item_id) REFERENCES inventory_items(id) ON DELETE CASCADE
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_name VARCHAR(100) NOT NULL,
        department VARCHAR(100) NOT NULL,
        room_number VARCHAR(50) NOT NULL,
        status VARCHAR(50) NOT NULL DEFAULT 'Active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS rooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_number VARCHAR(50) NOT NULL UNIQUE,
        total_beds INT NOT NULL DEFAULT 0,
        occupied_beds INT NOT NULL DEFAULT 0,
        available_beds INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS sweeping_roster (
        id INT AUTO_INCREMENT PRIMARY KEY,
        day VARCHAR(50) NOT NULL,
        task VARCHAR(100) NOT NULL,
        assigned_to VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS hostel_staff (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        role VARCHAR(100) NOT NULL,
        phone_number VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS complaints (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_name VARCHAR(100) NOT NULL,
        complaint_type VARCHAR(100) NOT NULL,
        description TEXT NOT NULL,
        reported_by VARCHAR(100) NOT NULL DEFAULT 'Patron',
        status VARCHAR(50) NOT NULL DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS damages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        item_name VARCHAR(150) NOT NULL,
        location VARCHAR(150) NOT NULL,
        description TEXT NOT NULL,
        damage_date DATE NOT NULL,
        status VARCHAR(50) NOT NULL DEFAULT 'Unresolved',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $stmt = $pdo->query("SELECT COLUMN_NAME FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users'");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('full_name', $columns, true)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN full_name VARCHAR(100) NOT NULL DEFAULT ''");
    }
    if (!in_array('email', $columns, true)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email VARCHAR(100) NOT NULL DEFAULT ''");
    }
    if (!in_array('password_hash', $columns, true)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT ''");
    }
    if (!in_array('role', $columns, true)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN role VARCHAR(50) NOT NULL DEFAULT 'manager'");
    }
    if (!in_array('remember_token', $columns, true)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN remember_token VARCHAR(255) DEFAULT NULL");
    }

    // Ensure default admin and manager users exist with known passwords if not present
    $exists = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $exists->execute(['email' => 'admin@example.com']);
    if ((int)$exists->fetchColumn() === 0) {
        $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (:full_name, :email, :hash, :role)')
            ->execute([
                'full_name' => 'Admin User',
                'email' => 'admin@example.com',
                'hash' => password_hash('khalid193', PASSWORD_DEFAULT),
                'role' => 'admin'
            ]);
    }

    $exists->execute(['email' => 'manager@example.com']);
    if ((int)$exists->fetchColumn() === 0) {
        $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (:full_name, :email, :hash, :role)')
            ->execute([
                'full_name' => 'Manager User',
                'email' => 'manager@example.com',
                'hash' => password_hash('manager2842', PASSWORD_DEFAULT),
                'role' => 'manager'
            ]);
    }

    // Force-set known passwords for admin and manager to ensure immediate access
    $pdo->prepare('UPDATE users SET password_hash = :hash WHERE email = :email')
        ->execute(['hash' => password_hash('khalid193', PASSWORD_DEFAULT), 'email' => 'admin@example.com']);
    $pdo->prepare('UPDATE users SET password_hash = :hash WHERE email = :email')
        ->execute(['hash' => password_hash('manager2842', PASSWORD_DEFAULT), 'email' => 'manager@example.com']);
}

function getConnection()
{
    global $host, $dbName, $dbUser, $dbPass;

    try {
        $serverPdo = new PDO(
            "mysql:host={$host};charset=utf8mb4",
            $dbUser,
            $dbPass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $pdo = new PDO(
            "mysql:host={$host};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        ensureDatabaseSchema($pdo);
        return $pdo;
    } catch (PDOException $e) {
        throw new PDOException('Database connection failed: ' . $e->getMessage());
    }
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        // check for remember token cookie
        if (!empty($_COOKIE['remember_token'])) {
            try {
                $pdo = getConnection();
                $stmt = $pdo->prepare('SELECT id, full_name, role FROM users WHERE remember_token = :token LIMIT 1');
                $stmt->execute(['token' => $_COOKIE['remember_token']]);
                $user = $stmt->fetch();
                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];
                    return;
                }
            } catch (PDOException $e) {
                // fall through to login redirect
            }
        }
        header('Location: auth/login.php');
        exit;
    }
}

function getCurrentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    try {
        $pdo = getConnection();
        $stmt = $pdo->prepare('SELECT id, full_name, email, role FROM users WHERE id = :id');
        $stmt->execute(['id' => $_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        return null;
    }
}
?>