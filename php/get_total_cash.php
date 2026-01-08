<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require "db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    error_log("[get_total_cash] User not logged in");
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

// Calculate total: sum of remittances (cash in) minus sum of cash_out
$cashInQuery = "SELECT COALESCE(SUM(amount), 0) as total FROM remittances";
$cashOutQuery = "SELECT COALESCE(SUM(amount), 0) as total FROM cash_out";

$cashInResult = $conn->query($cashInQuery);
$cashOutResult = $conn->query($cashOutQuery);

if (!$cashInResult || !$cashOutResult) {
    error_log("[get_total_cash] Query failed: " . $conn->error);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
    exit;
}

$cashIn = $cashInResult->fetch_assoc()['total'];
$cashOut = $cashOutResult->fetch_assoc()['total'];

$total = floatval($cashIn) - floatval($cashOut);

error_log("[get_total_cash] Result - cash_in: $cashIn, cash_out: $cashOut, total: $total");

echo json_encode(['success' => true, 'total' => $total, 'cash_in' => $cashIn, 'cash_out' => $cashOut]);

$conn->close();
?>
