<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_request"])) {
    $vehicle_id = filter_input(INPUT_POST, 'vehicle_id', FILTER_VALIDATE_INT);
    $buyer_id = $_SESSION['id'];

    if ($vehicle_id && $buyer_id) {
        // Check if the user has already submitted a purchase request for this vehicle
        $check_query = "SELECT status FROM purchase_requests WHERE vehicle_id = ? AND buyer_id = ? ORDER BY created_at DESC LIMIT 1";
        $check_stmt = $conn->prepare($check_query);
        if ($check_stmt === false) {
            echo "Error preparing query: " . $conn->error;
            exit;
        }
        $check_stmt->bind_param("ii", $vehicle_id, $buyer_id);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $check_stmt->bind_result($status);
            $check_stmt->fetch();
            if ($status !== 'Declined') {
                // Request already exists and is not declined, redirect with an error indicator
                header("Location: vehicle_detail.php?id=$vehicle_id&error=already_submitted");
                $check_stmt->close();
                $conn->close();
                exit;
            }
        }
        $check_stmt->close();

        // Insert new purchase request
        $query = "INSERT INTO purchase_requests (vehicle_id, buyer_id,status) VALUES (?, ?, 'Pending')";
        $stmt = $conn->prepare($query);
        if ($stmt === false) {
            echo "Error preparing query: " . $conn->error;
            exit;
        }
        $stmt->bind_param("ii", $vehicle_id, $buyer_id);

        if ($stmt->execute()) {
            header("Location: vehicle_detail.php?id=$vehicle_id&success=true");
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Invalid input data.";
    }
}

$conn->close();
