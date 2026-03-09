<?php
header('Content-Type: application/json');
require 'db.php';

// Count students
$students = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM students");
if($row = $result->fetch_assoc()){
    $students = (int)$row['total'];
}

// Count teachers
$teachers = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM teachers");
if($row = $result->fetch_assoc()){
    $teachers = (int)$row['total'];
}

// Count sessions
$sessions = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM sessions");
if($row = $result->fetch_assoc()){
    $sessions = (int)$row['total'];
}

// Count attendance
$attendance = 0;
$result = $conn->query("SELECT COUNT(*) AS total FROM attendance");
if($row = $result->fetch_assoc()){
    $attendance = (int)$row['total'];
}

echo json_encode([
    "students"   => $students,
    "teachers"   => $teachers,
    "sessions"   => $sessions,
    "attendance" => $attendance
]);

$conn->close();
?>
