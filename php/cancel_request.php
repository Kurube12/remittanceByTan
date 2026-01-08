<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require "db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

// Check if request_id is provided
if (!isset($_POST['request_id'])) {
    echo json_encode(['success' => false, 'message' => 'Request ID required']);
    exit;
}

$request_id = intval($_POST['request_id']);

// Update request status to 'cancelled'
$stmt = $conn->prepare("UPDATE requests SET status = 'cancelled' WHERE id = ?");
$stmt->bind_param("i", $request_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Request cancelled successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}

$stmt->close();
$conn->close();
?>
