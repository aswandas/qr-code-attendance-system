<?php
require 'db.php';
$data=json_decode(file_get_contents("php://input"),true);

$id=intval($data['id']);
$password=password_hash($data['password'],PASSWORD_BCRYPT);

$stmt=$conn->prepare("UPDATE teachers SET password_hash=? WHERE id=?");
$stmt->bind_param("si",$password,$id);
$stmt->execute();
$stmt->close();
$conn->close();
?>
