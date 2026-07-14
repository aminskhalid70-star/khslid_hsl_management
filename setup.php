<?php
require_once __DIR__ . '/config/database.php';

try {
    $pdo = new PDO(
        "mysql:host={$host};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo = getConnection();

    ensureDatabaseSchema($pdo);

    $pdo->exec("INSERT INTO inventory_items (name, category, quantity, location, status) VALUES
        ('Mattress', 'Furniture', 18, 'Block A', 'In Stock'),
        ('Fan', 'Electrical', 12, 'Block B', 'Low Stock'),
        ('Blanket', 'Bedding', 25, 'Block C', 'In Stock'),
        ('Water Dispenser', 'Appliance', 4, 'Common Area', 'Low Stock'),
        ('Cleaning Chemicals', 'Supplies', 0, 'Store Room', 'Out of Stock')
        ON DUPLICATE KEY UPDATE id=id");

    $pdo->exec("INSERT INTO students (student_name, department, room_number, status) VALUES
        ('Amina Yusuf', 'Computer Science', 'Room 101', 'Active'),
        ('Bello Musa', 'Mass Communication', 'Room 102', 'Active'),
        ('Chika Okafor', 'Electrical Engineering', 'Room 103', 'Pending'),
        ('Daniel Adebayo', 'Business Admin', 'Room 104', 'Active')
        ON DUPLICATE KEY UPDATE id=id");

    $pdo->exec("INSERT INTO rooms (room_number, total_beds, occupied_beds, available_beds) VALUES
        ('Room 101', 4, 3, 1),
        ('Room 102', 4, 2, 2),
        ('Room 103', 4, 4, 0),
        ('Room 104', 4, 1, 3)
        ON DUPLICATE KEY UPDATE id=id");

    $pdo->exec("INSERT INTO sweeping_roster (day, task, assigned_to) VALUES
        ('Monday', 'Sweep lobby', 'Amina Yusuf'),
        ('Tuesday', 'Clean washroom', 'Bello Musa'),
        ('Wednesday', 'Collect rubbish', 'Chika Okafor'),
        ('Thursday', 'Mop corridor', 'Daniel Adebayo')
        ON DUPLICATE KEY UPDATE id=id");

    $pdo->exec("INSERT INTO hostel_staff (full_name, role, phone_number) VALUES
        ('Mr. Hassan', 'Hostel Manager', '08012345678'),
        ('Mrs. Grace', 'Caretaker', '08087654321'),
        ('Mr. Tunde', 'Security Officer', '08011112222')
        ON DUPLICATE KEY UPDATE id=id");

    $defaultPasswordHash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO users (full_name, email, password_hash, role) VALUES
        ('Admin User', 'admin@example.com', '$defaultPasswordHash', 'admin')
        ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), email = VALUES(email), password_hash = VALUES(password_hash), role = VALUES(role)");

    echo 'Database setup completed successfully.';
} catch (PDOException $e) {
    echo 'Setup failed. Please make sure MySQL is running in XAMPP/WAMP and that your database credentials are correct. Error: ' . htmlspecialchars($e->getMessage());
}
?>
