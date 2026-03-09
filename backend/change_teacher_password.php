<?php
// change_teacher_password.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$teacher_id = intval($input['teacher_id'] ?? 0);
$old_password = $input['old_password'] ?? '';
$new_password = $input['new_password'] ?? '';

if (!$teacher_id || !$old_password || !$new_password) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Missing fields']);
    exit;
}

// fetch current hash
$stmt = $conn->prepare("SELECT password_hash FROM teachers WHERE id = ?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) {
    echo json_encode(['success'=>false,'message'=>'Teacher not found']);
    exit;
}
$current_hash = $row['password_hash'];

if (!password_verify($old_password, $current_hash)) {
    echo json_encode(['success'=>false,'message'=>'Old password is incorrect']);
    exit;
}

$new_hash = password_hash($new_password, PASSWORD_BCRYPT);
$stmt2 = $conn->prepare("UPDATE teachers SET password_hash = ? WHERE id = ?");
$stmt2->bind_param("si", $new_hash, $teacher_id);
if ($stmt2->execute()) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'DB error']);
}
$stmt2->close();
$conn->close();
?>
