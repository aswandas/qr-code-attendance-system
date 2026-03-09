<?php
// student_login.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$reg_no = $conn->real_escape_string($input['reg_no'] ?? '');
$password = $input['password'] ?? '';

if (!$reg_no || !$password) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Missing fields']);
    exit;
}

$stmt = $conn->prepare("SELECT id, reg_no, name, email, dept, password_hash FROM students WHERE reg_no = ?");
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password_hash'])) {
        // remove password_hash before returning
        unset($row['password_hash']);
        echo json_encode(['success'=>true,'student'=>$row]);
    } else {
        http_response_code(401);
        echo json_encode(['success'=>false,'message'=>'Invalid credentials']);
    }
} else {
    http_response_code(401);
    echo json_encode(['success'=>false,'message'=>'Invalid credentials']);
}

$stmt->close();
$conn->close();
?>
