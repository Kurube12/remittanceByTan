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

$name = isset($_POST['name']) ? $_POST['name'] : '';
$amount = isset($_POST['amount']) ? $_POST['amount'] : 0;
$description = isset($_POST['description']) ? $_POST['description'] : '';
$added_by = $_SESSION['user_id'];

error_log("[add_cash_out] Request received: name=$name, amount=$amount, description=$description, user_id=$added_by");

// Validate amount is positive
if (!is_numeric($amount) || $amount <= 0) {
    error_log("[add_cash_out] Invalid amount: $amount");
    echo json_encode(['success' => false, 'message' => 'Amount must be a positive number']);
    exit;
}

// Check if total cash is sufficient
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
    error_log("[add_cash_out] Cash check: cash_in=" . $total_row['cash_in'] . ", cash_out=" . $total_row['cash_out'] . ", available=" . $available_cash);
    
    if (floatval($amount) > $available_cash) {
        error_log("[add_cash_out] Insufficient cash: requested=$amount, available=$available_cash");
        echo json_encode([
            'success' => false, 
            'message' => "Insufficient cash! Available: ₱" . number_format($available_cash, 2) . ", Requested: ₱" . number_format($amount, 2)
        ]);
        exit;
    }
}

// Prepare & insert (do not accept user-supplied date, use created_at TIMESTAMP)
$stmt = $conn->prepare("INSERT INTO cash_out (name, amount, description, added_by, qr_code_url) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL error: ' . $conn->error]);
    exit;
}

// Create QR code URL placeholder (will be updated after we get the ID)
$qr_url = '';
$stmt->bind_param("sdsis", $name, $amount, $description, $added_by, $qr_url);

if ($stmt->execute()) {
    $insert_id = $conn->insert_id;
    error_log("[add_cash_out] Record inserted with ID: " . $insert_id);
    
    // Update with actual QR code URL
    $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
    $path = dirname($_SERVER['PHP_SELF']);
    $qr_url = $base_url . $path . "/../transaction_view.html?type=cashout&id=" . $insert_id;
    
    $update_stmt = $conn->prepare("UPDATE cash_out SET qr_code_url = ? WHERE id = ?");
    $update_stmt->bind_param("si", $qr_url, $insert_id);
    $update_stmt->execute();
    $update_stmt->close();
    
    echo json_encode(['success' => true, 'message' => 'Cash out successful', 'id' => $insert_id, 'qr_url' => $qr_url]);
    error_log("[add_cash_out] Success - ID: " . $insert_id);
} else {
    error_log("[add_cash_out] Execute failed: " . $stmt->error);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
