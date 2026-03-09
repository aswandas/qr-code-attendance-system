<?php
header('Content-Type: application/json');
require 'db.php';

$students = [];

$result = $conn->query("SELECT id, reg_no, name, dept FROM students ORDER BY id DESC");

while($row = $result->fetch_assoc()){
    $students[] = $row;
}

echo json_encode($students);

$conn->close();
?>
