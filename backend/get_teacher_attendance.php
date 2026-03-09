<?php
// get_teacher_attendance.php
header('Content-Type: application/json');
require 'db.php';

$teacher_id = intval($_GET['teacher_id'] ?? 0);
if (!$teacher_id) {
    http_response_code(400);
    echo json_encode([]);
    exit;
}

$sql = "SELECT 
          a.id,
          s.reg_no,
          s.name AS student_name,
          sess.class_code,
          sess.session_time,
          a.marked_at
        FROM attendance a
        JOIN students s ON a.student_id = s.id
        JOIN sessions sess ON a.session_id = sess.id
        WHERE sess.teacher_id = ?
        ORDER BY a.marked_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
$stmt->close();
$conn->close();
?>
