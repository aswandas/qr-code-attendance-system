<?php
// get_teacher_student_stats.php
header('Content-Type: application/json');
require 'db.php';

$teacher_id = intval($_GET['teacher_id'] ?? 0);
if (!$teacher_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing teacher_id']);
    exit;
}

// total classes conducted by this teacher
$stmtTotal = $conn->prepare("SELECT COUNT(*) AS total_classes FROM sessions WHERE teacher_id = ?");
$stmtTotal->bind_param("i", $teacher_id);
$stmtTotal->execute();
$resTotal = $stmtTotal->get_result();
$rowTotal = $resTotal->fetch_assoc();
$total_classes = (int)($rowTotal['total_classes'] ?? 0);
$stmtTotal->close();

// attendance per student for this teacher
$sql = "SELECT 
          s.id AS student_id,
          s.reg_no,
          s.name AS student_name,
          COUNT(a.id) AS attended_classes
        FROM attendance a
        JOIN students s ON a.student_id = s.id
        JOIN sessions sess ON a.session_id = sess.id
        WHERE sess.teacher_id = ?
        GROUP BY s.id, s.reg_no, s.name
        ORDER BY s.reg_no ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($r = $res->fetch_assoc()) {
    $attended = (int)$r['attended_classes'];
    $percentage = 0;
    if ($total_classes > 0) {
        $percentage = round($attended * 100.0 / $total_classes);
    }
    $rows[] = [
        'student_id'       => $r['student_id'],
        'reg_no'           => $r['reg_no'],
        'student_name'     => $r['student_name'],
        'attended_classes' => $attended,
        'total_classes'    => $total_classes,
        'percentage'       => $percentage
    ];
}

echo json_encode($rows);
$stmt->close();
$conn->close();
?>
