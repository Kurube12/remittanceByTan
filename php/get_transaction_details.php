<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require "db.php";

// Get parameters
$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if (empty($type) || empty($id)) {
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

// Validate type
if ($type !== 'remittance' && $type !== 'cashout') {
    echo json_encode(['error' => 'Invalid transaction type']);
    exit;
}

// Get all transactions to calculate balance
$query = "
    SELECT 'remittance' as type, id, name, amount, description, date, created_at 
    FROM remittances
    UNION ALL
    SELECT 'cashout' as type, id, name, -amount as amount, description, date, created_at 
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

// Get specific transaction
if ($type === 'remittance') {
    $stmt = $conn->prepare("SELECT * FROM remittances WHERE id = ?");
} else {
    $stmt = $conn->prepare("SELECT * FROM cash_out WHERE id = ?");
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $transaction = $result->fetch_assoc();
    $transaction['type'] = $type;
    $transaction['balance_after'] = $balanceMap[$type . '_' . $id];
    
    echo json_encode($transaction);
} else {
    echo json_encode(['error' => 'Transaction not found']);
}

$stmt->close();
$conn->close();
?>
