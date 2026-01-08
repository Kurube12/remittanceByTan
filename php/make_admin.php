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

// Get user_id or email from POST
$user_id = null;

if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
} elseif (isset($_POST['email'])) {
    $email = $_POST['email'];
    
    // Check if user exists with this email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'No account found with this email. User must register first.']);
        $stmt->close();
        $conn->close();
        exit;
    }
    
    $row = $result->fetch_assoc();
    $user_id = $row['id'];
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'User ID or email required']);
    exit;
}

// First, check if users table has role column
$check_column = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if ($check_column->num_rows === 0) {
    // Add role column if it doesn't exist
    $conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'user'");
}

// Update user role to admin
$stmt = $conn->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL error: ' . $conn->error]);
    exit;
}

$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User is now an admin']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
