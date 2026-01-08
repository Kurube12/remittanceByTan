<?php
// Display errors for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// MySQL connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "simple_site";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB ERROR: " . $conn->connect_error);
}
?>
