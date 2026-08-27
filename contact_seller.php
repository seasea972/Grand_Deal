<?php
require 'db_con.php';
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<p class="mt-4">Invalid vehicle ID.</p>';
    exit;
}

$vehicle_id = intval($_GET['id']);

// Get vehicle details to find the seller
$query = "SELECT user_id FROM listings WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $vehicle_id);
$stmt->execute();
$result = $stmt->get_result();
$listing = $result->fetch_assoc();
$stmt->close();

if (!$listing) {
    echo '<p class="mt-4">Vehicle not found.</p>';
    exit;
}

$seller_id = $listing['user_id'];

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$buyer_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $message = trim($_POST['message']);
    if (!empty($message)) {
        $query = "INSERT INTO messages (sender_id, receiver_id, vehicle_id, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("iiis", $buyer_id, $seller_id, $vehicle_id, $message);
        if ($stmt->execute()) {
            $_SESSION['message_sent'] = true;
            // Redirect to seller_messages.php after sending the message
            header("Location: seller_messages.php");
            exit;
        } else {
            echo '<p class="mt-4">Error: ' . $stmt->error . '</p>';
        }
        $stmt->close();
    } else {
        echo '<p class="mt-4">Please enter a message.</p>';
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Seller</title>
    <link rel="stylesheet" href="bns.css">
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .firstname-section {
            color: #fff;
            /* White text color */
            background: linear-gradient(45deg, #11212d, #4a5c6a);
            /* Gradient background */
            padding: 5px 10px;
            /* Padding for spacing */
            border-radius: 5px;
            /* Rounded corners */
            font-size: 1.2rem;
            /* Increase font size */
            font-weight: bold;
            /* Bold text */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            /* Text shadow */
            margin-left: 30px;
            /* Margin for spacing */
            transition: transform 0.3s;
            /* Smooth transition */
            margin-top: 10px;
        }

        .firstname-section:hover {
            transform: scale(1.1);
        }
    </style>
</head>

<body>
    <!-- Notification Modal -->
    <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notificationModalLabel">Notification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Message sent successfully!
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
                    if (isset($_SESSION['firstname'])) {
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
                            // If user is logged in, display logout button
                            echo '<button class="btn btn-primary" id="accounts-btn"><i class="bx bxs-user-account me-2"></i>Profile</button>';
                            echo '<a href="my_listings.php" class="btn btn-info"><i class="bx bx-list-ul me-2"></i>My Listings</a>';
                            echo ' <a class="btn btn-primary" aria-current="page" href="seller_requests.php">Purchase Requests</a>';
                            echo '<a class="btn btn-info" aria-current="page" href="buyer_requests.php">My Requests</a>';  // Added link for buyer's purchase requests
                            echo '<button class="btn btn-danger" id="logout"><i class="bx bx-log-out-circle me-2"></i>Logout</button>';
                        } else {
                            // If user is not logged in, display login and signup buttons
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
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px;">Buy</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Buy</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px;">Sell</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Sell</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <!-- Display welcome message if user is logged in -->
                            <?php
                            if (isset($_SESSION['firstname'])) {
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


    <section>
        <div class="img-text">
            <h2>Contact Seller</h2>
            <?php
            if (isset($_SESSION['notification'])) {
                echo '<div class="alert alert-success" role="alert">' . htmlspecialchars($_SESSION['notification']) . '</div>';
                unset($_SESSION['notification']);
            }
            ?>

            <?php
            // Fetch and display the name of the seller
            require 'db_con.php';
            $query = "SELECT firstname, lastname FROM users WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $seller_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $seller = $result->fetch_assoc();
            $stmt->close();

            if ($seller) {
                echo '<h3>Seller: ' . htmlspecialchars($seller['firstname'] . ' ' . $seller['lastname']) . '</h3>';
            } else {
                echo '<h3>Seller not found</h3>';
            }
            ?>
        </div>
    </section>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>


    <script>
        document.getElementById('logout').addEventListener('click', function() {
            // Create a form element
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = 'logout.php'; // URL for logout handling

            // Append the form to the body and submit it
            document.body.appendChild(form);
            form.submit();
        });
        document.addEventListener('DOMContentLoaded', function() {
            <?php
            if (isset($_SESSION['message_sent']) && $_SESSION['message_sent']) {
                echo 'var notificationModal = new bootstrap.Modal(document.getElementById("notificationModal"));';
                echo 'notificationModal.show();';
                // Clear the session variable
                unset($_SESSION['message_sent']);
            }
            ?>
        });
    </script>
</body>

</html>