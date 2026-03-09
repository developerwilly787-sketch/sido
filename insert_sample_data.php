<?php
require_once 'includes/db.php';

try {
    // 1. Clear existing data (except admin)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE notifications");
    $pdo->exec("TRUNCATE TABLE repayments");
    $pdo->exec("TRUNCATE TABLE loans");
    $pdo->exec("TRUNCATE TABLE products");
    $pdo->exec("TRUNCATE TABLE training_participants");
    $pdo->exec("TRUNCATE TABLE trainings");
    $pdo->exec("TRUNCATE TABLE entrepreneurs");
    $pdo->exec("DELETE FROM users WHERE username != 'admin'");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // 2. Insert Users
    $password = password_hash('sido123', PASSWORD_DEFAULT);
    
    // Loan Officer
    $pdo->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, ?)")
        ->execute(['staff1', $password, 'staff1@sido.go.tz', 'Bakari Mfinanga', 'loan_officer']);
    $staff_id = $pdo->lastInsertId();

    // Entrepreneurs
    $pdo->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, ?)")
        ->execute(['mjasiriamali1', $password, 'johndoe@gmail.com', 'John Doe', 'entrepreneur']);
    $u1 = $pdo->lastInsertId();

    $pdo->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, ?)")
        ->execute(['mjasiriamali2', $password, 'mariam@yahoo.com', 'Mariam Juma', 'entrepreneur']);
    $u2 = $pdo->lastInsertId();

    // 3. Insert Entrepreneurs Profiles
    $pdo->prepare("INSERT INTO entrepreneurs (user_id, business_name, business_type, nida_number, phone, verification_status, address) VALUES (?, ?, ?, ?, ?, ?, ?)")
        ->execute([$u1, 'John Furniture Works', 'Manufacturing', '19900101-12345-00001-10', '0712345678', 'approved', 'Kurasini, Dar es Salaam']);
    $e1 = $pdo->lastInsertId();

    $pdo->prepare("INSERT INTO entrepreneurs (user_id, business_name, business_type, nida_number, phone, verification_status, address) VALUES (?, ?, ?, ?, ?, ?, ?)")
        ->execute([$u2, 'Mariam Food Processing', 'Food Processing', '19850512-54321-00002-20', '0755998877', 'approved', 'Kibaha, Pwani']);
    $e2 = $pdo->lastInsertId();

    // 4. Insert Loans
    // Active loan for John
    $pdo->prepare("INSERT INTO loans (entrepreneur_id, amount, interest_rate, tenure_months, purpose, status, application_date) VALUES (?, ?, ?, ?, ?, ?, ?)")
        ->execute([$e1, 5000000, 5.00, 12, 'Kununua mbao na mashine mpya ya kukata mbao.', 'active', '2026-01-10']);
    $l1 = $pdo->lastInsertId();

    // Overdue/Defaulted loan for Mariam
    $pdo->prepare("INSERT INTO loans (entrepreneur_id, amount, interest_rate, tenure_months, purpose, status, application_date) VALUES (?, ?, ?, ?, ?, ?, ?)")
        ->execute([$e2, 2000000, 5.00, 6, 'Mtaji wa kununua chupa za kusindika juisi.', 'active', '2025-11-15']);
    $l2 = $pdo->lastInsertId();

    // 5. Insert Repayments
    // John paid some
    $pdo->prepare("INSERT INTO repayments (loan_id, amount_paid, payment_date, payment_method, receipt_number) VALUES (?, ?, ?, ?, ?)")
        ->execute([$l1, 1500000, '2026-02-15', 'M-Pesa', 'SIDO-REF-001']);

    // Mariam paid very little
    $pdo->prepare("INSERT INTO repayments (loan_id, amount_paid, payment_date, payment_method, receipt_number) VALUES (?, ?, ?, ?, ?)")
        ->execute([$l2, 200000, '2025-12-20', 'Bank Transfer', 'SIDO-REF-002']);

    // 6. Insert Trainings
    $pdo->prepare("INSERT INTO trainings (title, description, trainer, start_date, end_date, location, capacity, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
        ->execute(['Usimamizi wa Fedha', 'Mafunzo ya jinsi ya kutunza mahesabu ya biashara ndogo.', 'Dr. Mwigulu', '2026-04-01', '2026-04-03', 'SIDO VTC Dar', 30, 'upcoming']);
    $t1 = $pdo->lastInsertId();

    // 7. Insert Products
    $pdo->prepare("INSERT INTO products (entrepreneur_id, name, description, price, stock_quantity, category) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$e1, 'Seti ya Sofa (6 Seater)', 'Sofa imara zilizotengenezwa kwa mbao za mninga.', 1200000, 2, 'Furniture']);

    $pdo->prepare("INSERT INTO products (entrepreneur_id, name, description, price, stock_quantity, category) VALUES (?, ?, ?, ?, ?, ?)")
        ->execute([$e2, 'Juisi ya Maembe (1L)', 'Juisi asilia isiyo na kemikali.', 3500, 50, 'Food']);

    echo "Sample data inserted successfully!";
} catch (Exception $e) {
    echo "Error inserting sample data: " . $e->getMessage();
}
?>
