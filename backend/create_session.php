<?php
// create_session.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);

$teacher_id       = intval($input['teacher_id'] ?? 0);
$class_code       = $conn->real_escape_string($input['class_code'] ?? '');
$session_time     = $conn->real_escape_string($input['session_time'] ?? '');
$duration_minutes = intval($input['duration_minutes'] ?? 15);

if (!$teacher_id || !$class_code || !$session_time) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing fields']);
    exit;
}

// generate random token
$token = bin2hex(random_bytes(4)); // 8-char token

// expires_at = session_time + duration_minutes
$stmt = $conn->prepare(
    "INSERT INTO sessions (teacher_id, class_code, session_time, token, expires_at, duration_minutes)
     VALUES (?, ?, ?, ?, DATE_ADD(?, INTERVAL ? MINUTE), ?)"
);
$stmt->bind_param(
    "issssii",
    $teacher_id,
    $class_code,
    $session_time,
    $token,
    $session_time,
    $duration_minutes,
    $duration_minutes
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Session created',
        'token'   => $token,
        'session_id' => $stmt->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB error: '.$conn->error]);
}

$stmt->close();
$conn->close();
?>
