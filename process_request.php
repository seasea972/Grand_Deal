<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
    $action = isset($_POST['approve']) ? 'Approved' : 'Rejected';

    $query = "UPDATE purchase_requests SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $action, $request_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Request " . strtolower($action) . " successfully.";
    } else {
        $_SESSION['error'] = "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
header("Location: seller_requests.php");
exit;
