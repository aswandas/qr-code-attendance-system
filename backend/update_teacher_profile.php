<?php
// update_teacher_profile.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$teacher_id = intval($input['teacher_id'] ?? 0);
$email = trim($input['email'] ?? '');

if (!$teacher_id || !$email) {
    http_response_code(400);
    echo json_encode(['success'=>false, 'message'=>'Missing fields']);
    exit;
}

$stmt = $conn->prepare("UPDATE teachers SET email = ? WHERE id = ?");
$stmt->bind_param("si", $email, $teacher_id);

if ($stmt->execute()) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'DB error']);
}
$stmt->close();
$conn->close();
?>
