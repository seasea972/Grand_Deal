<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    // Handle rejection reason if the status is Declined
    if ($status == 'Declined') {
        $rejection_reason = $_POST['rejection_reason'];

        $query = "UPDATE purchase_requests SET status = ?, rejection_reason = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $status, $rejection_reason, $request_id);
    } else {
        if($status == 'Delivered'){
            $delivered_date = date('Y-m-d H:i:s'); // Current date and time
        $query = "UPDATE purchase_requests SET status = ?, delivered_date = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $status, $delivered_date, $request_id);
        }else{
            // If status is not 'Delivered', update only the status
        $query = "UPDATE purchase_requests SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $status, $request_id);
        }
        
    }

    if ($stmt->execute()) {
        $_SESSION['notification'] = [
            'type' => 'success',
            'message' => 'Request status updated successfully.'
        ];
    } else {
        $_SESSION['notification'] = [
            'type' => 'error',
            'message' => 'Error updating request status: ' . $stmt->error
        ];
    }

    $stmt->close();
    $conn->close();

    header("Location: seller_requests.php");
    exit;
} else {
    header("Location: seller_requests.php");
    exit;
}
