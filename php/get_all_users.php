<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

require "db.php";

// Fetch all users (some installations may not have created_at column)
$result = $conn->query("SELECT id, name, email, role FROM users ORDER BY id DESC");

if (!$result) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    exit;
}

$users = [];
while ($row = $result->fetch_assoc()) {
    // Default role to 'user' if not set
    $row['role'] = $row['role'] ?: 'user';
    $users[] = $row;
}

echo json_encode($users);
$conn->close();
?>
