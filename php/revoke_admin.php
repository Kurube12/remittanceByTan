<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

require "db.php";

// Require user_id
if (!isset($_POST['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID required']);
    exit;
}

$user_id = intval($_POST['user_id']);

// Require the current admin's password for verification
if (!isset($_POST['admin_password']) || strlen($_POST['admin_password']) === 0) {
    echo json_encode(['success' => false, 'message' => 'Admin password required for verification']);
    exit;
}

$admin_password = $_POST['admin_password'];

// Prevent revoking self
if ($user_id === intval($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You cannot revoke your own admin role from this panel']);
    exit;
}

// Verify that the current session user is an admin and password matches
$current_user_id = intval($_SESSION['user_id']);
$check_stmt = $conn->prepare("SELECT password, role FROM users WHERE id = ? LIMIT 1");
if (!$check_stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL error: ' . $conn->error]);
    exit;
}

$check_stmt->bind_param("i", $current_user_id);
$check_stmt->execute();
$res = $check_stmt->get_result();
if ($res->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Current user not found']);
    exit;
}

$row = $res->fetch_assoc();
$check_stmt->close();

if (!isset($row['role']) || $row['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Only admins can perform this action']);
    exit;
}

// verify password (passwords are stored hashed)
if (!password_verify($admin_password, $row['password'])) {
    echo json_encode(['success' => false, 'message' => 'Admin password incorrect']);
    exit;
}

// Ensure role column exists
$check_column = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($check_column->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'user'");
}

$stmt = $conn->prepare("UPDATE users SET role = 'user' WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL error: ' . $conn->error]);
    exit;
}

$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Admin role revoked']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>