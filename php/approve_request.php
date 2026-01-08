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

// Check if data is sent
if (!isset($_POST['request_id'])) {
    echo json_encode(['success' => false, 'message' => 'Request ID required']);
    exit;
}

$request_id = $_POST['request_id'];
$admin_id = $_SESSION['user_id'];

// Get request details
$stmt = $conn->prepare("SELECT * FROM requests WHERE id = ? AND status = 'pending'");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Request not found or already processed']);
    $stmt->close();
    exit;
}

$request = $result->fetch_assoc();
$stmt->close();

// Create the actual transaction based on type
$transaction_id = null;
$qr_url = '';

if ($request['type'] === 'remittance') {
    // Insert into remittances table
    $stmt = $conn->prepare("INSERT INTO remittances (name, amount, description, date, added_by, qr_code_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssss", $request['name'], $request['amount'], $request['description'], $request['date'], $admin_id, $qr_url);
    
    if ($stmt->execute()) {
        $transaction_id = $conn->insert_id;
        
        // Update with QR code URL
        $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
        $path = dirname($_SERVER['PHP_SELF']);
        $qr_url = $base_url . $path . "/../transaction_view.html?type=remittance&id=" . $transaction_id;
        
        $update_stmt = $conn->prepare("UPDATE remittances SET qr_code_url = ? WHERE id = ?");
        $update_stmt->bind_param("si", $qr_url, $transaction_id);
        $update_stmt->execute();
        $update_stmt->close();
    }
    $stmt->close();
    
} elseif ($request['type'] === 'cashout') {
    // Check if sufficient cash for cash out
    $total_result = $conn->query("
        SELECT COALESCE(SUM(CASE WHEN type='remittance' THEN amount ELSE 0 END), 0) as cash_in,
               COALESCE(SUM(CASE WHEN type='cashout' THEN amount ELSE 0 END), 0) as cash_out
        FROM (
            SELECT amount, 'remittance' as type FROM remittances
            UNION ALL
            SELECT amount, 'cashout' as type FROM cash_out
        ) as combined
    ");
    
    if ($total_result) {
        $total_row = $total_result->fetch_assoc();
        $available_cash = floatval($total_row['cash_in']) - floatval($total_row['cash_out']);
        
        if (floatval($request['amount']) > $available_cash) {
            echo json_encode([
                'success' => false, 
                'message' => "Insufficient cash! Available: ₱" . number_format($available_cash, 2)
            ]);
            $conn->close();
            exit;
        }
    }
    
    // Insert into cash_out table
    $stmt = $conn->prepare("INSERT INTO cash_out (name, amount, description, date, added_by, qr_code_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssss", $request['name'], $request['amount'], $request['description'], $request['date'], $admin_id, $qr_url);
    
    if ($stmt->execute()) {
        $transaction_id = $conn->insert_id;
        
        // Update with QR code URL
        $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
        $path = dirname($_SERVER['PHP_SELF']);
        $qr_url = $base_url . $path . "/../transaction_view.html?type=cashout&id=" . $transaction_id;
        
        $update_stmt = $conn->prepare("UPDATE cash_out SET qr_code_url = ? WHERE id = ?");
        $update_stmt->bind_param("si", $qr_url, $transaction_id);
        $update_stmt->execute();
        $update_stmt->close();
    }
    $stmt->close();
}

// Update request status
$update_stmt = $conn->prepare("UPDATE requests SET status = 'approved', transaction_id = ?, approved_at = NOW() WHERE id = ?");
$update_stmt->bind_param("ii", $transaction_id, $request_id);
$update_stmt->execute();
$update_stmt->close();

echo json_encode([
    'success' => true, 
    'message' => 'Request approved successfully',
    'transaction_id' => $transaction_id
]);

$conn->close();
?>
