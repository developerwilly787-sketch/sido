<?php
require_once 'includes/db.php';

try {
    // 1. Delete any existing admin to avoid unique constraint errors
    $pdo->exec("DELETE FROM users WHERE username = 'admin'");

    // 2. Create a fresh secure password
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    
    // 3. Insert the fresh Admin record
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, role, status) VALUES (?, ?, ?, ?, 'admin', 'active')");
    $stmt->execute(['admin', $password, 'admin@sido.go.tz', 'SIDO Administrator']);

    echo "<div style='font-family: Arial; padding: 20px; border: 1px solid #2e7d32; background: #e8f5e9; border-radius: 8px;'>";
    echo "<h2 style='color: #2e7d32;'>SUCCESS!</h2>";
    echo "Akaunti ya Admin imerekebishwa kikamilifu.<br><br>";
    echo "Tumia taarifa hizi kuingia:<br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong><br><br>";
    echo "<a href='login.php' style='display: inline-block; padding: 10px 20px; background: #2e7d32; color: white; text-decoration: none; border-radius: 5px;'>Bofya hapa kwenda Login</a>";
    echo "</div>";
    
    // Auto-delete this file for security after it runs (optional, but good practice)
    // unlink(__FILE__); 
} catch (Exception $e) {
    echo "<div style='color: red; padding: 20px;'>ERROR: " . $e->getMessage() . "</div>";
}
?>
