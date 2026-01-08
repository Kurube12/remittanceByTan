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

$user_id = $_SESSION['user_id'];

// Get all requests for this user

$sql = "SELECT r.*, 
           CASE 
               WHEN r.type = 'remittance' AND r.status = 'approved' THEN rem.qr_code_url
               WHEN r.type = 'cashout' AND r.status = 'approved' THEN co.qr_code_url
               ELSE NULL
           END as qr_code_url
    FROM requests r
    LEFT JOIN remittances rem ON r.transaction_id = rem.id AND r.type = 'remittance'
    LEFT JOIN cash_out co ON r.transaction_id = co.id AND r.type = 'cashout'
    WHERE r.user_id = $user_id
    ORDER BY r.created_at DESC";

$result = $conn->query($sql);
if (!$result) {
    // Fallback: maybe older schema doesn't have created_at — order by id instead
    error_log('[get_user_requests] initial query failed: ' . $conn->error . ' | falling back to ORDER BY r.id');
    $sql = "SELECT r.*, 
           CASE 
               WHEN r.type = 'remittance' AND r.status = 'approved' THEN rem.qr_code_url
               WHEN r.type = 'cashout' AND r.status = 'approved' THEN co.qr_code_url
               ELSE NULL
           END as qr_code_url
    FROM requests r
    LEFT JOIN remittances rem ON r.transaction_id = rem.id AND r.type = 'remittance'
    LEFT JOIN cash_out co ON r.transaction_id = co.id AND r.type = 'cashout'
    WHERE r.user_id = $user_id
    ORDER BY r.id DESC";

    $result = $conn->query($sql);
    if (!$result) {
        error_log('[get_user_requests] fallback query failed: ' . $conn->error);
        echo json_encode([]);
        exit;
    }
}

$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}

echo json_encode($requests);
$conn->close();
?>
