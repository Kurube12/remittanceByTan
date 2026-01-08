<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

echo "<h2>Adding QR Code Columns to Tables</h2>";

// Check and add qr_code_url column to remittances table
$result = $conn->query("SHOW COLUMNS FROM remittances LIKE 'qr_code_url'");
if ($result->num_rows == 0) {
    echo "<p>Adding qr_code_url to remittances table...</p>";
    $conn->query("ALTER TABLE remittances ADD COLUMN qr_code_url TEXT AFTER added_by");
    echo "<p style='color: green;'>✓ Column added to remittances table</p>";
} else {
    echo "<p style='color: green;'>✓ qr_code_url already exists in remittances table</p>";
}

// Check and add qr_code_url column to cash_out table
$result = $conn->query("SHOW COLUMNS FROM cash_out LIKE 'qr_code_url'");
if ($result->num_rows == 0) {
    echo "<p>Adding qr_code_url to cash_out table...</p>";
    $conn->query("ALTER TABLE cash_out ADD COLUMN qr_code_url TEXT AFTER added_by");
    echo "<p style='color: green;'>✓ Column added to cash_out table</p>";
} else {
    echo "<p style='color: green;'>✓ qr_code_url already exists in cash_out table</p>";
}

echo "<br><h3>Testing Transaction Details</h3>";

// Get a test transaction
$test_remit = $conn->query("SELECT id FROM remittances ORDER BY id DESC LIMIT 1");
$test_cashout = $conn->query("SELECT id FROM cash_out ORDER BY id DESC LIMIT 1");

if ($test_remit->num_rows > 0) {
    $row = $test_remit->fetch_assoc();
    $test_url = "transaction_view.html?type=remittance&id=" . $row['id'];
    echo "<p>Test Remittance Transaction: <a href='../$test_url' target='_blank'>View Transaction #{$row['id']}</a></p>";
}

if ($test_cashout->num_rows > 0) {
    $row = $test_cashout->fetch_assoc();
    $test_url = "transaction_view.html?type=cashout&id=" . $row['id'];
    echo "<p>Test Cash Out Transaction: <a href='../$test_url' target='_blank'>View Transaction #{$row['id']}</a></p>";
}

echo "<br><p><a href='../main.html'>Back to Admin Panel</a> | <a href='../user.html'>Back to Cashier Panel</a></p>";

$conn->close();
?>
