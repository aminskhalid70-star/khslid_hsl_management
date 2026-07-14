CREATE DATABASE IF NOT EXISTS if0_42401754_management;
USE if0_42401754_management;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'manager',
    remember_token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inventory_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    location VARCHAR(100) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'In Stock',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES inventory_items(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    room_number VARCHAR(50) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(50) NOT NULL UNIQUE,
    total_beds INT NOT NULL DEFAULT 0,
    occupied_beds INT NOT NULL DEFAULT 0,
    available_beds INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sweeping_roster (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day VARCHAR(50) NOT NULL,
    task VARCHAR(100) NOT NULL,
    assigned_to VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hostel_staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    phone_number VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    complaint_type VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    reported_by VARCHAR(100) NOT NULL DEFAULT 'Patron',
    status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS damages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(150) NOT NULL,
    location VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    damage_date DATE NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Unresolved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO inventory_items (name, category, quantity, location, status) VALUES
('Mattress', 'Furniture', 18, 'Block A', 'In Stock'),
('Fan', 'Electrical', 12, 'Block B', 'Low Stock'),
('Blanket', 'Bedding', 25, 'Block C', 'In Stock'),
('Water Dispenser', 'Appliance', 4, 'Common Area', 'Low Stock'),
('Cleaning Chemicals', 'Supplies', 0, 'Store Room', 'Out of Stock');

INSERT INTO students (student_name, department, room_number, status) VALUES
('Amina Yusuf', 'Computer Science', 'Room 101', 'Active'),
('Bello Musa', 'Mass Communication', 'Room 102', 'Active'),
('Chika Okafor', 'Electrical Engineering', 'Room 103', 'Pending'),
('Daniel Adebayo', 'Business Admin', 'Room 104', 'Active');

INSERT INTO rooms (room_number, total_beds, occupied_beds, available_beds) VALUES
('Room 101', 4, 3, 1),
('Room 102', 4, 2, 2),
('Room 103', 4, 4, 0),
('Room 104', 4, 1, 3);

INSERT INTO sweeping_roster (day, task, assigned_to) VALUES
('Monday', 'Sweep lobby', 'Amina Yusuf'),
('Tuesday', 'Clean washroom', 'Bello Musa'),
('Wednesday', 'Collect rubbish', 'Chika Okafor'),
('Thursday', 'Mop corridor', 'Daniel Adebayo');

INSERT INTO hostel_staff (full_name, role, phone_number) VALUES
('Mr. Hassan', 'Hostel Manager', '08012345678'),
('Mrs. Grace', 'Caretaker', '08087654321'),
('Mr. Tunde', 'Security Officer', '08011112222');

-- Default accounts with bcrypt hashes (secure on import)
INSERT INTO users (full_name, email, password_hash, role, remember_token) VALUES
('Admin User', 'admin@example.com', '$2y$10$OqQFKB/4XOZ1M5/7LkZ3ze4gK1sQJ5tQ3F2zQqk6hU0j1L0zWmwwy', 'admin', NULL),
('Manager User', 'manager@example.com', '$2y$10$7Vq3h9Kc8LwZ1nP2sT4uV5xY6aB7cD8eF9gH0iJ1kL2mN3oP4qR5', 'manager', NULL);
