<?php
// create_admin.php
// Run this once (or re-run) to ensure an admin user exists.
// Access via browser: http://localhost/database-website/php/create_admin.php

ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

require "db.php";

$name = 'admin';
$email = 'admin';
$password_plain = 'admin123';
$role = 'admin';

// Hash password
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

// Check if user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $user_id = $row['id'];
    // Update password and role
    $u = $conn->prepare("UPDATE users SET password = ?, role = ? WHERE id = ?");
    $u->bind_param('ssi', $hash, $role, $user_id);
    if ($u->execute()) {
        echo json_encode(['success' => true, 'message' => 'Admin user updated', 'id' => $user_id, 'email' => $email]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update admin: ' . $u->error]);
    }
    $u->close();
} else {
    // Insert new user
    $i = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    if (!$i) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
        exit;
    }
    $i->bind_param('ssss', $name, $email, $hash, $role);
    if ($i->execute()) {
        $new_id = $conn->insert_id;
        echo json_encode(['success' => true, 'message' => 'Admin user created', 'id' => $new_id, 'email' => $email]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Insert failed: ' . $i->error]);
    }
    $i->close();
}

$stmt->close();
$conn->close();
?>