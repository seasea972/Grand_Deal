<?php
require 'db_con.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit_request"])) {
    $listing_id = filter_input(INPUT_POST, 'listing_id', FILTER_VALIDATE_INT);
    $buyer_id = $_SESSION['id'];
    $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if ($listing_id && $buyer_id && $location) {
        $query = "INSERT INTO buyer_requests (listing_id, buyer_id, location, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iiss", $listing_id, $buyer_id, $location, $message);

        if ($stmt->execute()) {
            echo "Request submitted successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
