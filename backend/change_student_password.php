<?php
// change_student_password.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);

$reg_no       = $conn->real_escape_string($input['reg_no'] ?? '');
$old_password = $input['old_password'] ?? '';
$new_password = $input['new_password'] ?? '';

if (!$reg_no || !$old_password || !$new_password) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing fields']);
    exit;
}

// 1️⃣ Get current password_hash from DB
$stmt = $conn->prepare("SELECT password_hash FROM students WHERE reg_no = ?");
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$result = $stmt->get_result();

if (!$row = $result->fetch_assoc()) {
    echo json_encode(['success' => false, 'message' => 'Student not found']);
    exit;
}

$current_hash = $row['password_hash'];

// 2️⃣ Check old password
if (!password_verify($old_password, $current_hash)) {
    echo json_encode(['success' => false, 'message' => 'Old password is incorrect']);
    exit;
}

// 3️⃣ Hash new password and update
$new_hash = password_hash($new_password, PASSWORD_BCRYPT);

$update = $conn->prepare("UPDATE students SET password_hash = ? WHERE reg_no = ?");
$update->bind_param("ss", $new_hash, $reg_no);

if ($update->execute()) {
    echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB error: '.$conn->error]);
}

$update->close();
$stmt->close();
$conn->close();
?>
