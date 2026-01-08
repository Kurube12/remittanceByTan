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

// Get all transactions (both remittances and cash_out) to calculate running balance
$query = "
    SELECT 'remittance' as type, id, name, amount, description, created_at 
    FROM remittances
    UNION ALL
    SELECT 'cashout' as type, id, name, -amount as amount, description, created_at 
    FROM cash_out
    ORDER BY created_at ASC
";

$allTransactions = $conn->query($query);
$runningBalance = 0;
$balanceMap = [];

// Calculate running balance for all transactions
while ($row = $allTransactions->fetch_assoc()) {
    $runningBalance += $row['amount'];
    $key = $row['type'] . '_' . $row['id'];
    $balanceMap[$key] = $runningBalance;
}

// Now get just remittances with their balance
$result = $conn->query("SELECT * FROM remittances ORDER BY created_at DESC");
$remittances = [];

while ($row = $result->fetch_assoc()) {
    $row['balance_after'] = $balanceMap['remittance_' . $row['id']];
    $remittances[] = $row;
}

echo json_encode($remittances);

$conn->close();
?>
