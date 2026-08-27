<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$conversation_id = $_POST['conversation_id'];
$sender_id = $_SESSION['id'];
$message = $_POST['message'];

$query = "INSERT INTO messages (conversation_id, sender_id, message) VALUES (?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("iis", $conversation_id, $sender_id, $message);
$stmt->execute();
$stmt->close();

$conn->close();

header("Location: conversation.php?id=$conversation_id");
exit;
