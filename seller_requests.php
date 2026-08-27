<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$seller_id = $_SESSION['id'];

$query = "SELECT pr.id AS request_id, l.make, l.model, l.price, u.firstname, u.lastname, pr.status, pr.location, pr.message, pr.delivered_date
          FROM purchase_requests pr
          JOIN listings l ON pr.vehicle_id = l.id
          JOIN users u ON pr.buyer_id = u.id
          WHERE l.user_id = ? AND pr.status IN ('Pending', 'In Process')
          ORDER BY 
          CASE 
              WHEN pr.status = 'In Process' THEN 1
              WHEN pr.status = 'Pending' THEN 2
          END ASC";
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
    <meta charset="utf-8">
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GrandDeal</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <style>
        .firstname-section {
            color: #fff;
            background: linear-gradient(45deg, #11212d, #4a5c6a);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 1.2rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            margin-left: 30px;
            transition: transform 0.3s;
            margin-top: 10px;
        }

        .firstname-section:hover {
            transform: scale(1.1);
        }

        .action-buttons form {
            display: inline-block;
            margin-right: 5px;
        }

        .background-section {
            position: relative;
            background-size: cover;
            min-height: 100vh;
            color: white;
        }

        .background-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(132, 151, 187, 0.5);
            z-index: 1;
        }

        .background-section .container {
            position: relative;
            z-index: 2;
        }
    </style>
</head>

<body>
    <!-- Rejection Reason Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Reason for Rejection</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="reject-form" action="update_request_status.php" method="POST">
                        <input type="hidden" name="request_id" id="modal-request-id">
                        <input type="hidden" name="status" value="Declined">
                        <div class="mb-3">
                            <label for="rejection-reason" class="form-label">Reason</label>
                            <textarea class="form-control" id="rejection-reason" name="rejection_reason" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Update Information Modal -->
    <div class="modal fade" id="updateInfoModal" tabindex="-1" aria-labelledby="updateInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateInfoModalLabel">Update Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe src="update_info.php" style="width:100%; height:500px; border:none;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <?php
                    if (isset($_SESSION['id'])) {
                        echo '<h1 class="modal-title fs-5" id="staticBackdropLabel">Welcome, ' . htmlspecialchars($_SESSION['firstname']) . ' ' . htmlspecialchars($_SESSION['lastname']) . '</h1>';
                    } else {
                        echo '<h1 class="modal-title fs-5" id="staticBackdropLabel">Accounts</h1>';
                    }
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-grid gap-2">
                        <?php
                        if (isset($_SESSION['id'])) {
                            echo '<button class="btn btn-primary" id="accounts-btn" data-bs-toggle="modal" data-bs-target="#updateInfoModal"><i class="bx bxs-user-account me-2"></i>Profile</button>';
                            echo '<a href="my_listings.php" class="btn btn-info"><i class="bx bx-list-ul me-2"></i>My Listings</a>';
                            echo ' <a class="btn btn-primary" aria-current="page" href="seller_requests.php">Purchase Requests</a>';
                            echo '<a class="btn btn-info" aria-current="page" href="buyer_requests.php">My Requests</a>';
                            echo '<a href="transaction_history.php" class="btn btn-secondary"><i class="bx bx-history me-2"></i>Transaction History</a>';
                            echo '<button class="btn btn-danger" id="logout"><i class="bx bx-log-out-circle me-2"></i>Logout</button>';
                        } else {
                            echo '<a href="login.php" class="btn btn-primary">Login</a>';
                            echo '<a href="signup.php" class="btn btn-secondary">Signup</a>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php"><img src="img/Brand.png" alt="Brand Logo"></a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="index.php" style="font-size: 18px;">Home</a>
                        </li>
                        <li class="nav-item">
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px;" >Buy</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Buy</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px; color: #0183c0;" ><strong>Sell</strong></a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Sell</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<span class="nav-link firstname-section">Welcome, ' . htmlspecialchars($_SESSION['firstname']) . '</span>';
                            }
                            ?>
                        </li>
                    </ul>
                </div>
                <div class="h-icons">
                    <a href="seller_messages.php"><i class='bx bxs-message-rounded-dots'></i></a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class='bx bxs-user-account'></i></a>
                </div>
            </div>
        </nav>
    </header>

    <div class="background-section" style="background: url('img/bg3.jpg') no-repeat center center; background-size: cover; min-height: 100vh;">
        <div class="container mt-4">
            <h2 style="color: white; font-size: 50px; margin-bottom: 5%;"><br>Purchase Requests</h2>
            <?php if (!empty($requests)) : ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Vehicle Make</th>
                            <th>Vehicle Model</th>
                            <th>Vehicle Price</th>
                            <th>Buyer Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request) : ?>
                            <tr>
                                <td><?= htmlspecialchars($request['make']) ?></td>
                                <td><?= htmlspecialchars($request['model']) ?></td>
                                <td><?= htmlspecialchars($request['price']) ?></td>
                                <td><?= htmlspecialchars($request['firstname']) . ' ' . htmlspecialchars($request['lastname']) ?></td>
                                <td><?= htmlspecialchars($request['status']) ?></td>
                                <td class="action-buttons">
                                    <?php if ($request['status'] == 'Pending') : ?>
                                        <form method="POST" action="update_request_status.php">
                                            <input type="hidden" name="request_id" value="<?= $request['request_id'] ?>">
                                            <input type="hidden" name="status" value="In Process">
                                            <button type="submit" class="btn btn-primary">Accept</button>
                                        </form>
                                        <form method="POST" action="update_request_status.php">
                                            <input type="hidden" name="request_id" value="<?= $request['request_id'] ?>">
                                            <input type="hidden" name="status" value="Declined">
                                            <button type="button" class="btn btn-danger reject-btn" data-bs-toggle="modal" data-bs-target="#rejectModal" data-request-id="<?= $request['request_id'] ?>">Decline</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($request['status'] == 'In Process') : ?>
                                        <form method="POST" action="update_request_status.php">
                                            <input type="hidden" name="request_id" value="<?= $request['request_id'] ?>">
                                            <input type="hidden" name="status" value="Delivered">
                                            <button type="submit" class="btn btn-success">Mark as Delivered</button>
                                        </form>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>No purchase requests found.</p>
            <?php endif; ?>
        </div>
    </div>
    <script>
        document.querySelectorAll('.reject-btn').forEach(button => {
            button.addEventListener('click', function() {
                const requestId = this.getAttribute('data-request-id');
                document.getElementById('modal-request-id').value = requestId;
            });
        });
        document.getElementById('logout').addEventListener('click', function() {
            window.location.href = 'logout.php';
        });
        window.onload = function() {
            <?php if (isset($_SESSION['notification'])) : ?>
                var notification = <?php echo json_encode($_SESSION['notification']); ?>;
                if (notification.type === 'success') {
                    document.getElementById('successMessage').textContent = notification.message;
                    var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                    successModal.show();
                } else if (notification.type === 'error') {
                    document.getElementById('errorMessage').textContent = notification.message;
                    var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                    errorModal.show();
                }
                <?php unset($_SESSION['notification']); ?>
            <?php endif; ?>
        };
    </script>
</body>

</html>