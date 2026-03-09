-- SIDO Management System Database Schema
-- Database: sido_db

CREATE DATABASE IF NOT EXISTS sido_db;
USE sido_db;

-- 1. Users Table (Admins, Loan Officers, Entrepreneurs)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100),
    role ENUM('admin', 'loan_officer', 'entrepreneur') DEFAULT 'entrepreneur',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Entrepreneurs / SMEs Table
CREATE TABLE IF NOT EXISTS entrepreneurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    business_name VARCHAR(150) NOT NULL,
    business_type VARCHAR(100), -- Manufacturing, Food Processing, Textiles, etc.
    nida_number VARCHAR(20) UNIQUE,
    business_license VARCHAR(50),
    address TEXT,
    phone VARCHAR(20),
    verification_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    documents_json JSON, -- Stores paths to NIDA, business plan, etc.
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Loans Table
CREATE TABLE IF NOT EXISTS loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entrepreneur_id INT,
    amount DECIMAL(15, 2) NOT NULL,
    interest_rate DECIMAL(5, 2) DEFAULT 5.00, -- Monthly interest rate in %
    tenure_months INT NOT NULL,
    purpose TEXT,
    status ENUM('pending', 'approved', 'rejected', 'active', 'closed', 'defaulted') DEFAULT 'pending',
    application_date DATE,
    approval_date DATE,
    disbursement_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entrepreneur_id) REFERENCES entrepreneurs(id) ON DELETE CASCADE
);

-- 10. Notifications Table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    phone_number VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('payment', 'reminder', 'alert') DEFAULT 'alert',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Loan Repayments Table
CREATE TABLE IF NOT EXISTS repayments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT,
    amount_paid DECIMAL(15, 2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(50), -- Mobile Money (M-Pesa, Tigo-Pesa), Bank, Cash
    receipt_number VARCHAR(50) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (loan_id) REFERENCES loans(id) ON DELETE CASCADE
);

-- 5. Trainings / Workshops Table
CREATE TABLE IF NOT EXISTS trainings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    trainer VARCHAR(100),
    start_date DATE,
    end_date DATE,
    location VARCHAR(150),
    capacity INT,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Training Participants Table
CREATE TABLE IF NOT EXISTS training_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    training_id INT,
    entrepreneur_id INT,
    attendance_status ENUM('registered', 'attended', 'absent') DEFAULT 'registered',
    certificate_issued BOOLEAN DEFAULT FALSE,
    feedback TEXT,
    evaluation_score INT, -- 1 to 5
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (training_id) REFERENCES trainings(id) ON DELETE CASCADE,
    FOREIGN KEY (entrepreneur_id) REFERENCES entrepreneurs(id) ON DELETE CASCADE
);

-- 7. Products Table (Market Linkage)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entrepreneur_id INT,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(15, 2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    category VARCHAR(50),
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entrepreneur_id) REFERENCES entrepreneurs(id) ON DELETE CASCADE
);

-- 8. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    buyer_name VARCHAR(100),
    buyer_phone VARCHAR(20),
    quantity INT NOT NULL,
    total_amount DECIMAL(15, 2) NOT NULL,
    status ENUM('pending', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 9. Incubation / Business Development Table
CREATE TABLE IF NOT EXISTS incubation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entrepreneur_id INT,
    mentor_name VARCHAR(100),
    start_date DATE,
    expected_end_date DATE,
    milestones_json JSON, -- Stores tasks and progress
    status ENUM('active', 'graduated', 'terminated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entrepreneur_id) REFERENCES entrepreneurs(id) ON DELETE CASCADE
);

-- Default Admin User (password: admin123)
INSERT INTO users (username, password, email, full_name, role) VALUES 
('admin', '$2y$10$8W9fL/nQ5R.e5g8N6gY0r.3Z7H8O.U/6uKz0fGv1kH5R6O7X3I1zG', 'admin@sido.go.tz', 'SIDO Administrator', 'admin');
