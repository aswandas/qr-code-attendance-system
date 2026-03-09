<?php
// get_student_stats.php
header('Content-Type: application/json');
require 'db.php';

$reg_no = $conn->real_escape_string($_GET['reg_no'] ?? '');

if (!$reg_no) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing reg_no']);
    exit;
}

// find student id
$stmt = $conn->prepare("SELECT id FROM students WHERE reg_no = ? LIMIT 1");
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$res = $stmt->get_result();
if (!$row = $res->fetch_assoc()) {
    http_response_code(404);
    echo json_encode(['error' => 'Student not found']);
    exit;
}
$student_id = (int)$row['id'];
$stmt->close();

// total classes (all sessions)
$res2 = $conn->query("SELECT COUNT(*) AS total_classes FROM sessions");
$row2 = $res2->fetch_assoc();
$total_classes = (int)$row2['total_classes'];

// classes attended by this student
$stmt3 = $conn->prepare("SELECT COUNT(*) AS attended_classes FROM attendance WHERE student_id = ?");
$stmt3->bind_param("i", $student_id);
$stmt3->execute();
$res3 = $stmt3->get_result();
$row3 = $res3->fetch_assoc();
$attended_classes = (int)$row3['attended_classes'];
$stmt3->close();

$percentage = 0;
if ($total_classes > 0) {
    $percentage = round($attended_classes * 100.0 / $total_classes);
}

echo json_encode([
    'total_classes'     => $total_classes,
    'attended_classes'  => $attended_classes,
    'percentage'        => $percentage
]);

$conn->close();
?>