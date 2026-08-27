<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<p class="mt-4">Invalid vehicle ID.</p>';
    exit;
}

$vehicle_id = intval($_GET['id']);
$buyer_id = $_SESSION['id'];

$query = "INSERT INTO purchase_requests (vehicle_id, buyer_id) VALUES (?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $vehicle_id, $buyer_id);

if ($stmt->execute()) {
    echo '<p class="mt-4">Purchase request sent successfully.</p>';
} else {
    echo '<p class="mt-4">Error: ' . $stmt->error . '</p>';
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Now</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <a href="index.php" class="btn btn-primary">Back to Home</a>
    </div>
</body>

</html>