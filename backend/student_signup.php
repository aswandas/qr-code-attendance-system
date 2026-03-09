<?php
// student_signup.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$reg_no = $conn->real_escape_string($input['reg_no'] ?? '');
$name = $conn->real_escape_string($input['name'] ?? '');
$email = $conn->real_escape_string($input['email'] ?? null);
$dept = $conn->real_escape_string($input['dept'] ?? null);
$password = $input['password'] ?? '';

if (!$reg_no || !$name || !$password) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Missing fields']);
    exit;
}

$password_hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO students (reg_no, name, email, dept, password_hash) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $reg_no, $name, $email, $dept, $password_hash);

if ($stmt->execute()) {
    echo json_encode(['success'=>true,'message'=>'Registered']);
} else {
    if ($conn->errno === 1062) {
        http_response_code(409);
        echo json_encode(['success'=>false,'message'=>'Registration number already used']);
    } else {
        http_response_code(500);
        echo json_encode(['success'=>false,'message'=>'DB error']);
    }
}
$stmt->close();
$conn->close();
?>
