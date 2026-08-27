<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$seller_id = $_GET['seller_id'];
$customer_id = $_SESSION['id'];

// Check if a conversation already exists
$query = "SELECT id FROM conversations WHERE seller_id = ? AND customer_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $seller_id, $customer_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    // Create a new conversation
    $stmt->close();
    $query = "INSERT INTO conversations (seller_id, customer_id) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $seller_id, $customer_id);
    $stmt->execute();
    $conversation_id = $stmt->insert_id;
} else {
    $stmt->bind_result($conversation_id);
    $stmt->fetch();
}

$stmt->close();
$conn->close();

header("Location: conversation.php?id=$conversation_id");
exit;
