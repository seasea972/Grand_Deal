<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$seller_id = $_SESSION['id'];

$query = "SELECT pr.id AS request_id, l.make, l.model, l.price, u.firstname, u.lastname, pr.status
          FROM purchase_requests pr
          JOIN listings l ON pr.vehicle_id = l.id
          JOIN users u ON pr.buyer_id = u.id
          WHERE l.user_id = ? AND pr.status = 'Pending'";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $seller_id);

if ($stmt->execute()) {
    $result = $stmt->get_result();
    $requests = $result->fetch_all(MYSQLI_ASSOC);
} else {
    echo '<p class="mt-4">Error: ' . $stmt->error . '</p>';
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Purchase Requests</h2>
        <?php if ($requests) : ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Buyer Name</th>
                        <th>Vehicle</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $request) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($request['firstname'] . ' ' . $request['lastname']); ?></td>
                            <td><?php echo htmlspecialchars($request['make'] . ' ' . $request['model']); ?></td>
                            <td>$<?php echo htmlspecialchars(number_format($request['price'], 2)); ?></td>
                            <td><?php echo htmlspecialchars($request['status']); ?></td>
                            <td>
                                <form action="process_request.php" method="post">
                                    <input type="hidden" name="request_id" value="<?php echo htmlspecialchars($request['request_id']); ?>">
                                    <button type="submit" name="approve" class="btn btn-success">Approve</button>
                                    <button type="submit" name="reject" class="btn btn-danger">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else : ?>
            <p class="mt-4">No pending purchase requests.</p>
        <?php endif; ?>
    </div>
</body>

</html>