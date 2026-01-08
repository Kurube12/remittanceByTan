<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

$result = $conn->query("SELECT * FROM users");
$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);

$conn->close();
?>
