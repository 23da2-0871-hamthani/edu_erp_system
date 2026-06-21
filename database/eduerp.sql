-- EduERP Database Schema + Seed Data
-- Import: mysql -u root < database/eduerp.sql

CREATE DATABASE IF NOT EXISTS eduerp_db;
USE eduerp_db;

-- ============================
-- 1. USERS TABLE
-- ============================
CREATE TABLE IF NOT EXISTS users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) NOT NULL UNIQUE,
    password      VARCHAR(255) NOT NULL,
    role          ENUM('admin','student') NOT NULL,
    student_id    INT NULL,
    status        ENUM('active','inactive') DEFAULT 'active',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================
-- 2. STUDENTS TABLE
-- ============================
CREATE TABLE IF NOT EXISTS students (
    student_id      INT AUTO_INCREMENT PRIMARY KEY,
    admission_no    VARCHAR(20) NOT NULL UNIQUE,
    full_name       VARCHAR(100) NOT NULL,
    dob             DATE NOT NULL,
    gender          ENUM('Male','Female','Other') NOT NULL,
    class           VARCHAR(20) NOT NULL,
    section         VARCHAR(10) NULL,
    contact_number  VARCHAR(20) NULL,
    email           VARCHAR(100) NULL,
    address         TEXT NULL,
    guardian_name   VARCHAR(100) NULL,
    guardian_contact VARCHAR(20) NULL,
    enrollment_date DATE NOT NULL,
    photo           VARCHAR(255) NULL,
    status          ENUM('active','inactive') DEFAULT 'active',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

ALTER TABLE users
    ADD CONSTRAINT fk_users_student
    FOREIGN KEY (student_id) REFERENCES students(student_id)
    ON DELETE CASCADE;

-- ============================
-- 3. ATTENDANCE TABLE
-- ============================
CREATE TABLE IF NOT EXISTS attendance (
    attendance_id   INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    attendance_date DATE NOT NULL,
    status          ENUM('present','absent','late','excused') NOT NULL,
    remarks         VARCHAR(255) NULL,
    marked_by       INT NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (marked_by) REFERENCES users(user_id),
    UNIQUE KEY unique_attendance_per_day (student_id, attendance_date)
);

-- ============================
-- 4. FEES TABLE
-- ============================
CREATE TABLE IF NOT EXISTS fees (
    fee_id          INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    fee_type        VARCHAR(50) NOT NULL,
    amount          DECIMAL(10,2) NOT NULL,
    paid_amount     DECIMAL(10,2) DEFAULT 0.00,
    due_date        DATE NOT NULL,
    paid_date       DATE NULL,
    status          ENUM('paid','pending','partial','overdue') DEFAULT 'pending',
    payment_method  VARCHAR(30) NULL,
    receipt_no      VARCHAR(50) NULL,
    remarks         VARCHAR(255) NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

-- ============================
-- 5. ACTIVITY LOG
-- ============================
CREATE TABLE IF NOT EXISTS activity_log (
    log_id        INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT NOT NULL,
    action        VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- ============================
-- SEED: Default admin (Username: admin, Password: Admin@123)
-- ============================
INSERT INTO users (username, password, role, status)
VALUES ('admin', '$2y$12$yjdyynPejm.FMbn3GS9FGuza3/QELCim8hDN.unpy5wT5mKscIoqW', 'admin', 'active');

-- Sample students for demo
INSERT INTO students (admission_no, full_name, dob, gender, class, section, contact_number, email, address, guardian_name, guardian_contact, enrollment_date, status)
VALUES
('ADM2024001', 'Rahul Sharma', '2010-05-15', 'Male', '10', 'A', '9876543210', 'rahul@example.com', '123 Main St, Delhi', 'Raj Sharma', '9876543211', '2024-04-01', 'active'),
('ADM2024002', 'Priya Patel', '2011-08-22', 'Female', '9', 'B', '9876543220', 'priya@example.com', '456 Park Ave, Mumbai', 'Anita Patel', '9876543221', '2024-04-01', 'active'),
('ADM2024003', 'Amit Kumar', '2009-12-03', 'Male', '10', 'A', '9876543230', 'amit@example.com', '789 Lake Rd, Bangalore', 'Suresh Kumar', '9876543231', '2024-04-01', 'active');

-- Sample attendance (last 7 days for class 10)
INSERT INTO attendance (student_id, attendance_date, status, marked_by)
SELECT s.student_id, CURDATE() - INTERVAL n DAY, 
    CASE WHEN RAND() > 0.2 THEN 'present' ELSE 'absent' END,
    1
FROM students s
CROSS JOIN (SELECT 0 AS n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6) days
WHERE s.class = '10' AND s.status = 'active';

-- Sample fees
INSERT INTO fees (student_id, fee_type, amount, paid_amount, due_date, paid_date, status, payment_method, receipt_no)
VALUES
(1, 'Tuition', 5000.00, 5000.00, '2024-06-01', '2024-05-28', 'paid', 'UPI', 'RCP2024001'),
(1, 'Exam', 1500.00, 750.00, '2024-07-01', NULL, 'partial', NULL, NULL),
(2, 'Tuition', 5000.00, 0.00, '2024-06-01', NULL, 'overdue', NULL, NULL),
(3, 'Tuition', 5000.00, 5000.00, '2024-06-01', '2024-06-02', 'paid', 'Cash', 'RCP2024002');
