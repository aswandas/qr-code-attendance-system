<?php
// update_student_profile.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);

$reg_no = $conn->real_escape_string($input['reg_no'] ?? '');
$email  = $conn->real_escape_string($input['email'] ?? '');

if (!$reg_no || !$email) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing reg_no or email']);
    exit;
}

$stmt = $conn->prepare("UPDATE students SET email = ? WHERE reg_no = ?");
$stmt->bind_param("ss", $email, $reg_no);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
    }
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB error: '.$conn->error]);
}

$stmt->close();
$conn->close();
?>
