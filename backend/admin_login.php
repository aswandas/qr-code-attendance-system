<?php
header('Content-Type: application/json');
require 'db.php';

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// Check if fields are empty
if(!$username || !$password){
    echo json_encode(["success" => false]);
    exit;
}

// Prepare statement (prevents SQL injection)
$stmt = $conn->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()){

    // Verify password
    if(password_verify($password, $row['password_hash'])){
        
        // Remove password hash before sending
        unset($row['password_hash']);

        echo json_encode([
            "success" => true,
            "admin" => $row
        ]);
    } else {
        echo json_encode(["success" => false]);
    }

} else {
    echo json_encode(["success" => false]);
}

$stmt->close();
$conn->close();
?>
