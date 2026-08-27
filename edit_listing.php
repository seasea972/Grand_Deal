<?php
require 'db_con.php';
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $listingId = $_POST['listing_id'];
    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $conditions = $_POST['conditions'];
    $description = $_POST['description'];
    $created_at = $_POST['created_at'];

    $query = "UPDATE listings SET make = ?, model = ?, year = ?, price = ?, location = ?,  mileage = ?, fuel = ?, conditions = ?, description = ?, created_at = ? WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssidssssii", $make, $model, $year, $price, $location, $mileage, $fuel, $conditions, $description, $created_at, $listingId, $_SESSION['id']);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Listing updated successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to update listing!";
    }

    $stmt->close();
    $conn->close();

    header("Location: my_listings.php");
    exit;
} else {
    header("Location: my_listings.php");
    exit;
}
