<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require "db.php";

// Just return the raw data from remittances and cash_out tables
$remittances = $conn->query("SELECT * FROM remittances")->fetch_all(MYSQLI_ASSOC);
$cashOuts = $conn->query("SELECT * FROM cash_out")->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    'remittances' => $remittances,
    'cash_outs' => $cashOuts,
    'remittances_count' => count($remittances),
    'cash_outs_count' => count($cashOuts)
]);

$conn->close();
?>
