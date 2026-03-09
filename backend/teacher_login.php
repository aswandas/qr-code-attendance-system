<?php
// teacher_login.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$teacher_name = $conn->real_escape_string($input['teacher_name'] ?? '');
$password = $input['password'] ?? '';

if (!$teacher_name || !$password) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing fields']);
    exit;
}

// get teacher by name
$stmt = $conn->prepare("SELECT id, teacher_name, email, password_hash FROM teachers WHERE teacher_name = ?");
$stmt->bind_param("s", $teacher_name);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password_hash'])) {
        // remove password before sending to frontend
        unset($row['password_hash']);
        echo json_encode(['success' => true, 'teacher' => $row]);
    } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Invalid name or password']);
    }
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid name or password']);
}

$stmt->close();
$conn->close();
?>
