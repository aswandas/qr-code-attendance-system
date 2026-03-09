<?php
require 'db.php';

$id = intval($_GET['id'] ?? 0);

if($id > 0){

    // Delete attendance first (foreign key safety)
    $stmt1 = $conn->prepare("DELETE FROM attendance WHERE student_id = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();

    // Delete student
    $stmt2 = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();
}

$conn->close();
?>
