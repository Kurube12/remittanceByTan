<?php
include "db.php";
$res = $conn->query("SELECT id,name,amount,description,added_by,qr_code_url,created_at FROM cash_out");
if (!$res) { echo json_encode(['error'=>$conn->error]); exit; }
echo json_encode($res->fetch_all(MYSQLI_ASSOC));
?>