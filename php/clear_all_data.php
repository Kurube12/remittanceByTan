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

// Delete all records from remittances table
$remittance_result = $conn->query("DELETE FROM remittances");
if (!$remittance_result) {
    echo json_encode(['success' => false, 'message' => 'Error clearing remittances: ' . $conn->error]);
    exit;
}

// Delete all records from cash_out table
$cashout_result = $conn->query("DELETE FROM cash_out");
if (!$cashout_result) {
    echo json_encode(['success' => false, 'message' => 'Error clearing cash_out: ' . $conn->error]);
    exit;
}

// Delete all records from requests table as well (clear pending requests)
$requests_result = $conn->query("DELETE FROM requests");
if (!$requests_result) {
    echo json_encode(['success' => false, 'message' => 'Error clearing requests: ' . $conn->error]);
    exit;
}

echo json_encode(['success' => true, 'message' => 'All data cleared successfully']);

$conn->close();
?>
