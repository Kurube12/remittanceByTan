<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

echo "<h2>Table Structure Check</h2>";

// Show current table structure
$result = $conn->query("DESCRIBE users");
echo "<h3>Current 'users' table columns:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check if password column exists
$result = $conn->query("SHOW COLUMNS FROM users LIKE 'password'");
if ($result->num_rows == 0) {
    echo "<br><h3 style='color: red;'>❌ Password column is MISSING!</h3>";
    echo "<p>Adding password column now...</p>";
    
    $conn->query("ALTER TABLE users ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT ''");
    echo "<p style='color: green;'>✓ Password column added!</p>";
} else {
    echo "<br><h3 style='color: green;'>✓ Password column exists</h3>";
}

echo "<br><a href='setup_db.php'>Run full setup</a> | <a href='../index.html'>Go to login</a>";

$conn->close();
?>
