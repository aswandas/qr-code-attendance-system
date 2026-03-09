<?php
header('Content-Type: application/json');
require 'db.php';

$teachers = [];

$result = $conn->query("SELECT id, teacher_name, email FROM teachers ORDER BY id DESC");

while($row = $result->fetch_assoc()){
    $teachers[] = $row;
}

echo json_encode($teachers);

$conn->close();
?>
