<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Capture any accidental output (warnings/notices) so JSON stays clean
ob_start();

// Helper to send JSON responses and include any buffered output for debugging
$json_sent = false;
function respond($payload) {
    global $json_sent;
    $buf = ob_get_clean();
    if (!empty($buf)) {
        // attach debug output but keep it separate
        $payload['debug_output'] = $buf;
    }
    header('Content-Type: application/json');
    echo json_encode($payload);
    $json_sent = true;
}

// Ensure that even on fatal errors we return JSON
register_shutdown_function(function() {
    global $json_sent;
    if ($json_sent) return;
    $buf = '';
    if (ob_get_length()) $buf = ob_get_clean();
    $last = error_get_last();
    $debug = $buf;
    if ($last) $debug .= "\nPHP_ERROR: " . json_encode($last);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Server error', 'debug_output' => $debug]);
});

require "db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    respond(['success' => false, 'message' => 'Not logged in']);
    exit;
}

// Read form values (no date input; use created_at)
$user_id = $_SESSION['user_id'];
$type = isset($_POST['type']) ? trim($_POST['type']) : '';
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
// Use server date for request date (do not accept user-supplied date)
$date = date('Y-m-d');

// Validate type
if (!in_array($type, ['remittance', 'cashout'])) {
    respond(['success' => false, 'message' => 'Invalid request type']);
    exit;
}

// Validate amount
if (!is_numeric($amount) || $amount <= 0) {
    respond(['success' => false, 'message' => 'Amount must be a positive number']);
    exit;
}

// Insert request (do not accept user-supplied date; created_at will be set by DB)
// Prepare statement and bind parameters
// include `date` column since the table requires it
// First attempt: include `date` column (newer schema)
$stmt = $conn->prepare("INSERT INTO requests (user_id, type, name, amount, description, date, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    if ($stmt) {
    // bind: user_id (i), type (s), name (s), amount (d), description (s), date (s)
    if (!$stmt->bind_param("issdss", $user_id, $type, $name, $amount, $description, $date)) {
        error_log('[add_request] bind_param (with date) failed: ' . $stmt->error . ' | POST: ' . json_encode($_POST));
        respond(['success' => false, 'message' => 'Binding parameters failed: ' . $stmt->error]);
        exit;
    }
} else {
    // Prepare failed — attempt fallback for older schema without `date` column
    error_log('[add_request] initial prepare failed: ' . $conn->error . ' | attempting fallback insert without `date`');
    $stmt = $conn->prepare("INSERT INTO requests (user_id, type, name, amount, description, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    if (!$stmt) {
        error_log('[add_request] fallback prepare failed: ' . $conn->error . ' | POST: ' . json_encode($_POST));
        respond(['success' => false, 'message' => 'Database prepare error: ' . $conn->error]);
        exit;
    }
    // bind: user_id (i), type (s), name (s), amount (d), description (s)
    if (!$stmt->bind_param("issds", $user_id, $type, $name, $amount, $description)) {
        error_log('[add_request] bind_param (fallback) failed: ' . $stmt->error . ' | POST: ' . json_encode($_POST));
        respond(['success' => false, 'message' => 'Binding parameters failed: ' . $stmt->error]);
        exit;
    }
}

if ($stmt->execute()) {
    $request_id = $conn->insert_id;
    respond([
        'success' => true,
        'message' => 'Request submitted successfully. Waiting for admin approval.',
        'request_id' => $request_id
    ]);
} else {
    error_log('[add_request] execute failed: ' . $stmt->error . ' | POST: ' . json_encode($_POST));
    respond(['success' => false, 'message' => 'Database execute error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
