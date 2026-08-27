<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sender_id = $_SESSION['id'];
    $receiver_id = $_POST['receiver_id'];
    $message_id = $_POST['message_id']; // Retrieve message_id here
    $reply_message = $_POST['reply_message'];
    $timestamp = date("Y-m-d H:i:s");

    // Fetch the vehicle_id from the original message
    $vehicle_query = "SELECT vehicle_id FROM messages WHERE id = ?";
    $stmt = $conn->prepare($vehicle_query);
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
    $stmt->bind_result($vehicle_id);
    $stmt->fetch();
    $stmt->close();

    if ($vehicle_id) {
        // Insert the reply message into the messages table
        $query = "INSERT INTO messages (sender_id, receiver_id, message, timestamp, vehicle_id, reply_to)
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iissii", $sender_id, $receiver_id, $reply_message, $timestamp, $vehicle_id, $message_id);

        if ($stmt->execute()) {
            $_SESSION['notification'] = "Reply sent successfully!";
            header("Location: view_message.php?receiver_id=" . $receiver_id);
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error: Could not find the original message.";
    }

    $conn->close();
}
