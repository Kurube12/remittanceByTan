<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

echo "<h2>Database Connection Debug</h2>";
echo "Connected to database: <strong>" . $conn->get_connection_stats()['db'] . "</strong><br>";
echo "Connection charset: " . $conn->character_set_name() . "<br><br>";

// Show all databases
echo "<h3>Available Databases:</h3>";
$result = $conn->query("SHOW DATABASES");
while ($row = $result->fetch_assoc()) {
    echo "- " . $row['Database'] . "<br>";
}

// Show current database
echo "<br><h3>Current Database:</h3>";
$result = $conn->query("SELECT DATABASE() as db");
$row = $result->fetch_assoc();
echo "Using: <strong>" . $row['db'] . "</strong><br>";

// Show tables in current database
echo "<br><h3>Tables in current database:</h3>";
$result = $conn->query("SHOW TABLES");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_array()) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "No tables found!<br>";
}

// Show users table data
echo "<br><h3>Data in 'users' table:</h3>";
$result = $conn->query("SELECT * FROM users");
if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Created</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . ($row['created_at'] ?? 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No users found in database!<br>";
}

$conn->close();
?>
