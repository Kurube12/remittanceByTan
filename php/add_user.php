<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

// Check if data is sent
if (!isset($_POST['name'], $_POST['email'])) {
    die("NO DATA RECEIVED");
}

$name  = $_POST['name'];
$email = $_POST['email'];

// Prepare & insert
$stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
if (!$stmt) {
    die("SQL PREPARE ERROR: " . $conn->error);
}

$stmt->bind_param("ss", $name, $email);

if ($stmt->execute()) {
    echo "User added successfully (ID: " . $conn->insert_id . ")";
} else {
    die("EXECUTE ERROR: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>
