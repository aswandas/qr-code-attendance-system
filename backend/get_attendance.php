<?php
// get_attendance.php
header('Content-Type: application/json');
require 'db.php';

$reg_no = $conn->real_escape_string($_GET['reg_no'] ?? '');
if (!$reg_no) {
    http_response_code(400);
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT a.id, s.reg_no, s.name, sess.class_code, sess.session_time, a.marked_at
     FROM attendance a
     JOIN students s ON a.student_id = s.id
     JOIN sessions sess ON a.session_id = sess.id
     WHERE s.reg_no = ?
     ORDER BY a.marked_at DESC"
);
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) $data[] = $row;

echo json_encode($data);
$stmt->close();
$conn->close();
?>
