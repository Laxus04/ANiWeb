<?php
session_start();
include("db_connect.php");

$video_id = $_POST['video_id'];
$user_id = $_SESSION['user_id'];
$comment = $_POST['comment'];

$sql = "INSERT INTO comments (video_id, user_id, comment) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $video_id, $user_id, $comment);

if ($stmt->execute()) 
{
  header("Location: user_home.php");
  exit();
} else 
{
  echo "Error: " . $stmt->error;
}
?>