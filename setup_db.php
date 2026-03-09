<?php
// Setup Database for SIDO Management System
// This script will create the database and tables automatically.

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password is empty

try {
    // 1. Connect to MySQL without specifying a database
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Create the Database
    echo "Creating database 'sido_db'...<br>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS sido_db");
    echo "Database created successfully.<br><br>";

    // 3. Connect to the new database
    $pdo->exec("USE sido_db");

    // 4. Read the schema.sql file
    $sql = file_get_contents('schema.sql');
    if ($sql === false) {
        throw new Exception("Could not read schema.sql file.");
    }

    // 5. Execute the SQL commands
    echo "Importing schema...<br>";
    // We split by semicolon to execute one by one, but some statements might contain semicolons (e.g. within strings)
    // For simplicity in a prototype, we'll use exec() on the whole thing if PDO supports it, 
    // or better, use the MySQL command if possible.
    // However, PDO::exec() can execute multiple statements if they are separated by semicolons.
    $pdo->exec($sql);
    echo "Schema imported successfully.<br><br>";

    echo "<strong>SUCCESS!</strong> The database 'sido_db' has been created and the tables have been initialized.<br>";
    echo "You can now login with: <strong>admin / admin123</strong><br>";
    echo "<a href='index.php'>Go to Dashboard</a>";

} catch (PDOException $e) {
    echo "<strong>DATABASE ERROR:</strong> " . $e->getMessage() . "<br>";
    echo "Please ensure XAMPP MySQL is running and the username/password in this script are correct.";
} catch (Exception $e) {
    echo "<strong>ERROR:</strong> " . $e->getMessage();
}
?>
