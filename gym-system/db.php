<?php
$host = "localhost:3307"; 
$user = "root";
$pass = "";
$dbname = "gym_management_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function logActivity($conn, $username, $operation, $table, $details) {
    $stmt = $conn->prepare("INSERT INTO activity_logs (username, operation_type, target_table, details) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $operation, $table, $details);
    $stmt->execute();
    $stmt->close();
}
?>