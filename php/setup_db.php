<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connect to MySQL (without selecting a database first)
$host = "localhost";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS simple_site";
if ($conn->query($sql)) {
    echo "✓ Database 'simple_site' ready<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db("simple_site");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "✓ Table 'users' ready<br>";
} else {
    die("Error creating table: " . $conn->error);
}

// Create remittances table
$sql = "CREATE TABLE IF NOT EXISTS remittances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    added_by INT NOT NULL,
    qr_code_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id)
)";

if ($conn->query($sql)) {
    echo "✓ Table 'remittances' ready<br>";
} else {
    die("Error creating remittances table: " . $conn->error);
}

// Create cash_out table
$sql = "CREATE TABLE IF NOT EXISTS cash_out (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    added_by INT NOT NULL,
    qr_code_url TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (added_by) REFERENCES users(id)
)";

if ($conn->query($sql)) {
    echo "✓ Table 'cash_out' ready<br>";
} else {
    die("Error creating cash_out table: " . $conn->error);
}

// Check if table has any data
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$row = $result->fetch_assoc();
echo "✓ Current users in database: " . $row['count'] . "<br>";

$result = $conn->query("SELECT COUNT(*) as count FROM remittances");
$row = $result->fetch_assoc();
echo "✓ Current remittance records: " . $row['count'] . "<br>";

$result = $conn->query("SELECT COUNT(*) as count FROM cash_out");
$row = $result->fetch_assoc();
echo "✓ Current cash out records: " . $row['count'] . "<br>";

echo "<br><strong>Setup complete! You can now use the application.</strong><br>";
echo "<a href='../index.html'>Go to application</a>";

$conn->close();
?>
