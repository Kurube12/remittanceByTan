<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'logged_in' => true,
        'user_id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'user'
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
?>
