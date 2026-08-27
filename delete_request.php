<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_id'])) {
    $request_id = $_POST['request_id'];

    $query = "DELETE FROM purchase_requests WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $request_id);

    if ($stmt->execute()) {
        $_SESSION['notification'] = ['type' => 'success', 'message' => 'Request deleted successfully.'];
    } else {
        $_SESSION['notification'] = ['type' => 'error', 'message' => 'Failed to delete the request.'];
    }

    $stmt->close();
} else {
    $_SESSION['notification'] = ['type' => 'error', 'message' => 'Invalid request.'];
}

header("Location: transaction_history.php");
exit;
