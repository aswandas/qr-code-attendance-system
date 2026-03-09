<?php
// teacher_create_session.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$teacher_id = intval($input['teacher_id'] ?? 0);
$class_code = $conn->real_escape_string($input['class_code'] ?? '');
$session_time = $conn->real_escape_string($input['session_time'] ?? '');
$duration = intval($input['duration_minutes'] ?? 15);

if (!$teacher_id || !$class_code || !$session_time) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Missing fields']);
    exit;
}

$token = bin2hex(random_bytes(6)); // 12 hex characters
$expires_at = date('Y-m-d H:i:s', strtotime($session_time) + ($duration * 60));

$stmt = $conn->prepare("INSERT INTO sessions (teacher_id, class_code, session_time, token, expires_at, duration_minutes) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssi", $teacher_id, $class_code, $session_time, $token, $expires_at, $duration);

if ($stmt->execute()) {
    echo json_encode(['success'=>true,'token'=>$token]);
} else {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'DB error']);
}

$stmt->close();
$conn->close();
?>
