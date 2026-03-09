<?php
require 'db.php';
$data=json_decode(file_get_contents("php://input"),true);

$name=$data['name'];
$email=$data['email'];
$password=password_hash($data['password'],PASSWORD_BCRYPT);

$stmt=$conn->prepare("INSERT INTO teachers (teacher_name,email,password_hash) VALUES (?,?,?)");
$stmt->bind_param("sss",$name,$email,$password);
$stmt->execute();
$stmt->close();
$conn->close();
?>
