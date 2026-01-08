<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');

// Return current POST and session for debugging
echo json_encode([
    'success' => true,
    'POST' => $_POST,
    'FILES' => $_FILES,
    'SESSION' => isset($_SESSION) ? $_SESSION : null,
    'time' => date('c')
]);
?>