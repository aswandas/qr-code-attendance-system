<?php
require 'db.php';

$id = intval($_GET['id'] ?? 0);

if($id > 0){

    // Delete sessions created by teacher
    $stmt1 = $conn->prepare("DELETE FROM sessions WHERE teacher_id = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();

    // Delete teacher
    $stmt2 = $conn->prepare("DELETE FROM teachers WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();
}

$conn->close();
?>
