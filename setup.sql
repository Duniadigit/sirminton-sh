-- ============================================
-- SIRMINTON-SH Database Setup
-- Jalankan di phpMyAdmin → tab SQL → klik Go
-- ============================================

CREATE DATABASE IF NOT EXISTS sirminton_sh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sirminton_sh;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'booker') DEFAULT 'booker',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Lapangan (4 lapangan, harga pagi-sore & malam berbeda)
CREATE TABLE IF NOT EXISTS courts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT,
    price_day DECIMAL(10,2) NOT NULL DEFAULT 50000,
    price_night DECIMAL(10,2) NOT NULL DEFAULT 75000,
    night_start_hour INT NOT NULL DEFAULT 17,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Tabel Bookings
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    court_id INT DEFAULT 1,
    booking_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    day_name VARCHAR(20) NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    duration_hours INT NOT NULL DEFAULT 1,
    price_type ENUM('pagi_sore','malam','campuran') DEFAULT 'pagi_sore',
    total_price DECIMAL(10,2) NOT NULL,
    dp_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (court_id) REFERENCES courts(id) ON DELETE SET NULL
);

-- ============================================
-- DATA AWAL
-- ============================================

-- Admin default (password: password)
INSERT INTO users (name, email, password, phone, role) VALUES
('Admin SIRMINTON', 'admin@sirminton.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- 4 Lapangan (semua harga sama)
INSERT INTO courts (name, description, price_day, price_night, night_start_hour) VALUES
('Lapangan A', 'Lapangan standar dengan lantai vinyl premium anti-slip', 50000, 75000, 17),
('Lapangan B', 'Lapangan standar dengan lantai vinyl premium anti-slip', 50000, 75000, 17),
('Lapangan C', 'Lapangan standar dengan lantai vinyl premium anti-slip', 50000, 75000, 17),
('Lapangan D', 'Lapangan standar dengan lantai vinyl premium anti-slip', 50000, 75000, 17)
ON DUPLICATE KEY UPDATE id=id;

-- Sample Booking
INSERT INTO bookings (user_id, court_id, booking_name, phone, day_name, booking_date, start_time, end_time, duration_hours, price_type, total_price, dp_amount, status) VALUES
(NULL, 1, 'Budi Santoso', '08123456789', 'Senin', CURDATE(), '08:00:00', '10:00:00', 2, 'pagi_sore', 100000, 50000, 'confirmed'),
(NULL, 2, 'Siti Rahayu', '08234567890', 'Senin', CURDATE(), '10:00:00', '12:00:00', 2, 'pagi_sore', 100000, 50000, 'confirmed'),
(NULL, 3, 'Ahmad Fauzi', '08345678901', 'Senin', CURDATE(), '19:00:00', '21:00:00', 2, 'malam', 150000, 75000, 'pending'),
(NULL, 4, 'Dewi Putri', '08456789012', 'Selasa', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '07:00:00', '09:00:00', 2, 'pagi_sore', 100000, 50000, 'confirmed'),
(NULL, 1, 'Hendra Wijaya', '08567890123', 'Rabu', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '18:00:00', '20:00:00', 2, 'malam', 150000, 75000, 'pending'),
(NULL, 2, 'Rina Kusuma', '08678901234', 'Kamis', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '14:00:00', '16:00:00', 2, 'pagi_sore', 100000, 50000, 'confirmed');
