CREATE DATABASE IF NOT EXISTS clinic_db_lab05
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE clinic_db_lab05;

-- 1. Bảng Users 
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Bảng Patients (Bệnh nhân) 
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
    status VARCHAR(30) NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL DEFAULT NULL, 
    UNIQUE KEY unique_patient_email (email),
    INDEX idx_patients_created_at (created_at),
    INDEX idx_patients_phone (phone)
);

-- 3. Bảng Appointments (Lịch hẹn) 
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_code VARCHAR(50) NOT NULL,
    patient_name VARCHAR(100) NOT NULL,
    patient_email VARCHAR(150) NOT NULL,
    appointment_date DATETIME NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    note TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL DEFAULT NULL,
    UNIQUE KEY unique_appointment_code (appointment_code),
    INDEX idx_appointments_date (appointment_date),
    INDEX idx_appointments_status (status)
);

-- Dữ liệu mẫu để test phân trang
INSERT INTO patients (name, email, phone, gender, status) VALUES
('Nguyen Van A', 'a@gmail.com', '0901111111', 'male', 'active'),
('Le Thi B', 'b@gmail.com', '0902222222', 'female', 'active'),
('Tran Van C', 'c@gmail.com', '0903333333', 'male', 'inactive'),
('Pham Thi D', 'd@gmail.com', '0904444444', 'female', 'active'),
('Hoang Van E', 'e@gmail.com', '0905555555', 'male', 'active'),
('Vu Thi F', 'f@gmail.com', '0906666666', 'female', 'active'),
('Ngo Van G', 'g@gmail.com', '0907777777', 'male', 'inactive'),
('Trinh Thi H', 'h@gmail.com', '0908888888', 'female', 'active'),
('Ly Van I', 'i@gmail.com', '0909999999', 'male', 'active'),
('Mai Thi K', 'k@gmail.com', '0911111111', 'female', 'active'),
('Dao Van L', 'l@gmail.com', '0912222222', 'male', 'inactive'),
('Chau Thi M', 'm@gmail.com', '0913333333', 'female', 'active'),
('Phan Van N', 'n@gmail.com', '0914444444', 'male', 'active'),
('Truong Thi O', 'o@gmail.com', '0915555555', 'female', 'active'),
('Bui Van P', 'p@gmail.com', '0916666666', 'male', 'active'),
('Lam Thi Q', 'q@gmail.com', '0917777777', 'female', 'active');

INSERT INTO appointments (appointment_code, patient_name, patient_email, appointment_date, status) VALUES
('APT-001', 'Nguyen Van A', 'a@gmail.com', '2026-07-21 08:00:00', 'confirmed'),
('APT-002', 'Le Thi B', 'b@gmail.com', '2026-07-21 09:30:00', 'pending'),
('APT-003', 'Tran Van C', 'c@gmail.com', '2026-07-22 10:00:00', 'cancelled'),
('APT-004', 'Pham Thi D', 'd@gmail.com', '2026-07-22 13:30:00', 'completed'),
('APT-005', 'Hoang Van E', 'e@gmail.com', '2026-07-23 08:15:00', 'confirmed'),
('APT-006', 'Vu Thi F', 'f@gmail.com', '2026-07-23 14:00:00', 'pending'),
('APT-007', 'Ngo Van G', 'g@gmail.com', '2026-07-24 09:00:00', 'confirmed'),
('APT-008', 'Trinh Thi H', 'h@gmail.com', '2026-07-24 10:30:00', 'completed'),
('APT-009', 'Ly Van I', 'i@gmail.com', '2026-07-25 08:45:00', 'pending'),
('APT-010', 'Mai Thi K', 'k@gmail.com', '2026-07-25 15:00:00', 'confirmed'),
('APT-011', 'Dao Van L', 'l@gmail.com', '2026-07-26 09:15:00', 'cancelled'),
('APT-012', 'Chau Thi M', 'm@gmail.com', '2026-07-26 11:00:00', 'completed'),
('APT-013', 'Phan Van N', 'n@gmail.com', '2026-07-27 13:00:00', 'pending'),
('APT-014', 'Truong Thi O', 'o@gmail.com', '2026-07-27 14:30:00', 'confirmed'),
('APT-015', 'Bui Van P', 'p@gmail.com', '2026-07-28 08:30:00', 'confirmed'),
('APT-016', 'Lam Thi Q', 'q@gmail.com', '2026-07-28 10:00:00', 'pending');