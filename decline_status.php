<?php
require 'db_con.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
    $status = 'Declined';

    $query = "UPDATE purchase_requests SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $status, $request_id);

    if ($stmt->execute()) {
        $_SESSION['notification'] = [
            'type' => 'success',
            'message' => 'The request has been successfully declined.'
        ];
    } else {
        $_SESSION['notification'] = [
            'type' => 'error',
            'message' => 'There was an error declining the request: ' . $stmt->error
        ];
    }

    $stmt->close();
    $conn->close();

    header("Location: seller_requests.php");
    exit;
}
