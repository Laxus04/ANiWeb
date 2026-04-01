<?php
include("db_connect.php");

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
/*$role = $_POST['role']; // 'admin' or 'user'*/
$role = "admin";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $username, $email, $hashed_password, $role);

if ($stmt->execute()) 
{
    echo "Admin registered successfully!";
    header ("Location: login.html");
} else {
    echo "Error: " . $stmt->error;
}
?>