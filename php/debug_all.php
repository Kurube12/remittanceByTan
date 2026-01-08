<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require "db.php";

// Get table structure and data
$tables = [];

// Check remittances
$remittances = $conn->query("SELECT * FROM remittances")->fetch_all(MYSQLI_ASSOC);
$tables['remittances'] = [
    'count' => count($remittances),
    'data' => $remittances
];

// Check cash_out
$cashOuts = $conn->query("SELECT * FROM cash_out")->fetch_all(MYSQLI_ASSOC);
$tables['cash_out'] = [
    'count' => count($cashOuts),
    'data' => $cashOuts
];

// Calculate totals
$remittance_total = $conn->query("SELECT SUM(amount) as total FROM remittances")->fetch_assoc();
$cashout_total = $conn->query("SELECT SUM(amount) as total FROM cash_out")->fetch_assoc();

$summary = [
    'remittance_sum' => $remittance_total['total'] ?? 0,
    'cashout_sum' => $cashout_total['total'] ?? 0,
    'available' => ($remittance_total['total'] ?? 0) - ($cashout_total['total'] ?? 0)
];

echo json_encode([
    'tables' => $tables,
    'summary' => $summary,
    'session' => [
        'user_id' => $_SESSION['user_id'] ?? 'not set',
        'user_name' => $_SESSION['user_name'] ?? 'not set'
    ]
]);

$conn->close();
?>
