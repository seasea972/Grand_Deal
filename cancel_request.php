<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit;
}

$buyer_id = $_SESSION['id'];
$request_id = $_POST['request_id'];

$query = "DELETE FROM purchase_requests WHERE id = ? AND buyer_id = ? AND status = 'Pending'";
$stmt = $conn->prepare($query);
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => 'Error preparing the statement: ' . $conn->error]);
    exit;
}
$stmt->bind_param("ii", $request_id, $buyer_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Order cancelled successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error executing the statement: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
