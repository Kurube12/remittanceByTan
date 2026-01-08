<?php
include "db.php";
$res = $conn->query("SELECT id,name,email,role FROM users");
if (!$res) { echo json_encode(['error'=>$conn->error]); exit; }
echo json_encode($res->fetch_all(MYSQLI_ASSOC));
?>