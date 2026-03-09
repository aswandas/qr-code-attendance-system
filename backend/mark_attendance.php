<?php
// mark_attendance.php
header('Content-Type: application/json');
require 'db.php';

$input = json_decode(file_get_contents('php://input'), true);
$token = $conn->real_escape_string($input['token'] ?? '');
$reg_no = $conn->real_escape_string($input['reg_no'] ?? '');

if (!$token || !$reg_no) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Missing token or reg_no']);
    exit;
}

// find session and check expiry
$stmt = $conn->prepare("SELECT id FROM sessions WHERE token = ? AND expires_at > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$res = $stmt->get_result();

if (!$session = $res->fetch_assoc()) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Invalid or expired QR token']);
    exit;
}
$session_id = intval($session['id']);
$stmt->close();

// find student id
$stmt2 = $conn->prepare("SELECT id FROM students WHERE reg_no = ?");
$stmt2->bind_param("s", $reg_no);
$stmt2->execute();
$res2 = $stmt2->get_result();
if (!$student = $res2->fetch_assoc()) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Student not found']);
    exit;
}
$student_id = intval($student['id']);
$stmt2->close();

// insert attendance - handle duplicates
$stmt3 = $conn->prepare("INSERT INTO attendance (student_id, session_id) VALUES (?, ?)");
$stmt3->bind_param("ii", $student_id, $session_id);
if ($stmt3->execute()) {
    echo json_encode(['success'=>true,'message'=>'Attendance marked']);
} else {
    if ($conn->errno === 1062) {
        // duplicate
        echo json_encode(['success'=>false,'message'=>'Attendance already marked']);
    } else {
        http_response_code(500);
        echo json_encode(['success'=>false,'message'=>'DB error']);
    }
}
$stmt3->close();
$conn->close();
?>
