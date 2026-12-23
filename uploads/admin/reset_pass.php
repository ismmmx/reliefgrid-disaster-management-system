<?php
require_once __DIR__ . "/model/db.php";

$mydb = new mydb();
$conn = $mydb->openConn();

$email = "rtonmoy427@gmail.com";
$newPassword = password_hash("123456", PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE shelters SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $newPassword, $email);
$stmt->execute();

echo "Updated rows: " . $stmt->affected_rows;

$stmt->close();
$mydb->closeConn($conn);
?>