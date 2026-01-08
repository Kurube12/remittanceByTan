<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require "db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

// Combined transactions with running balance
$query = "
    SELECT 'remittance' as type, id, name, amount, description, created_at 
    FROM remittances
    UNION ALL
    SELECT 'cashout' as type, id, name, -amount as amount, description, created_at 
    FROM cash_out
    ORDER BY created_at ASC
";

$allTransactions = $conn->query($query);
if (!$allTransactions) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    exit;
}

$runningBalance = 0;
$combined = [];

while ($row = $allTransactions->fetch_assoc()) {
    $runningBalance += floatval($row['amount']);
    $row['balance_after'] = $runningBalance;
    $combined[] = $row;
}

// Return in descending order (newest first)
$combined = array_reverse($combined);

echo json_encode($combined);

$conn->close();
?>