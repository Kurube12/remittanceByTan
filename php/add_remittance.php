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

// Read form values (no date input; use created_at)
$name = isset($_POST['name']) ? $_POST['name'] : '';
$amount = isset($_POST['amount']) ? $_POST['amount'] : 0;
$description = isset($_POST['description']) ? $_POST['description'] : '';
$added_by = $_SESSION['user_id'];

// Prepare & insert (do not accept user-supplied date; use created_at TIMESTAMP)
$stmt = $conn->prepare("INSERT INTO remittances (name, amount, description, added_by, qr_code_url) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL error: ' . $conn->error]);
    exit;
}

// Create QR code URL placeholder (will be updated after we get the ID)
$qr_url = '';
$stmt->bind_param("sdsis", $name, $amount, $description, $added_by, $qr_url);

if ($stmt->execute()) {
    $insert_id = $conn->insert_id;
    
    // Update with actual QR code URL
    $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
    $path = dirname($_SERVER['PHP_SELF']);
    $qr_url = $base_url . $path . "/../transaction_view.html?type=remittance&id=" . $insert_id;
    
    $update_stmt = $conn->prepare("UPDATE remittances SET qr_code_url = ? WHERE id = ?");
    $update_stmt->bind_param("si", $qr_url, $insert_id);
    $update_stmt->execute();
    $update_stmt->close();
    
    echo json_encode(['success' => true, 'message' => 'Transaction added successfully', 'id' => $insert_id, 'qr_url' => $qr_url]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
