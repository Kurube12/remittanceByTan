<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

// Create requests table
$sql = "CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description TEXT NOT NULL,
    date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    transaction_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
)";

if ($conn->query($sql)) {
    echo "✓ Table 'requests' ready<br>";
} else {
    die("Error creating requests table: " . $conn->error);
}

echo "<br>All tables set up successfully!<br>";
echo "<a href='../admin_settings.html'>Go to Admin Settings</a>";

$conn->close();
?>
