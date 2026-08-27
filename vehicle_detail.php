<?php
require 'db_con.php';
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<p class="mt-4">Invalid vehicle ID. Please provide a valid numeric ID.</p>';
    exit;
}

$vehicle_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($vehicle_id === false) {
    echo '<p class="mt-4">Invalid vehicle ID. Please provide a valid numeric ID.</p>';
    exit;
}

$query = "SELECT listings.*, users.firstname, users.lastname, GROUP_CONCAT(photos.file_path SEPARATOR ',') AS file_paths
          FROM listings
          LEFT JOIN photos ON listings.id = photos.id
          LEFT JOIN users ON listings.user_id = users.id
          WHERE listings.id = ?
          GROUP BY listings.id";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo '<p class="mt-4">Database error: ' . $conn->error . '</p>';
    exit;
}

$stmt->bind_param("i", $vehicle_id);

$vehicle = null;

if ($stmt->execute()) {
    $result = $stmt->get_result();
    $vehicle = $result->fetch_assoc();
    if (!$vehicle) {
        echo '<p class="mt-4">Vehicle not found.</p>';
    }
} else {
    echo '<p class="mt-4">Error executing query: ' . $stmt->error . '</p>';
}

$stmt->close();

// Check if the user has already submitted a purchase request for this vehicle and if it was declined
$already_submitted = false;
$request_declined = false;

if (isset($_SESSION['id'])) {
    $buyer_id = $_SESSION['id'];
    $check_query = "SELECT status FROM purchase_requests WHERE vehicle_id = ? AND buyer_id = ? ORDER BY created_at DESC LIMIT 1";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("ii", $vehicle_id, $buyer_id);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $check_stmt->bind_result($status);
        $check_stmt->fetch();



        if ($status === 'Declined') {
            $request_declined = true;
        } else {
            $already_submitted = true;
        }
    }
    $check_stmt->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Details</title>
    <link rel="stylesheet" href="bns.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .background-section {
            background-color: white;
            min-height: 100vh;
            padding: 40px 0;
            position: relative;
        }

        .background-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            z-index: 1;
        }

        .background-section .container {
            position: relative;
            z-index: 2;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .carousel-item img {
            border-radius: 8px;
        }

        .img-text h2 {
            text-align: center;
            font-size: 32px;
            color: #333;
            font-weight: 700;
            margin-bottom: 20px;
        }

        h3 {
            color: #007bff;
            font-weight: 700;
            margin-bottom: 20px;
        }

        dl {
            font-size: 20px;
        }

        dt {
            font-weight: bold;
            float: left;
            clear: left;
            width: 150px;
            margin-right: 10px;
        }

        dd {
            margin-left: 160px;
            margin-bottom: 10px;
            color: #333;
        }

        .firstname-section {
            color: #fff;
            background: linear-gradient(45deg, #11212d, #4a5c6a);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 1.2rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            margin-left: 30px;
            margin-top: 10px;
            transition: transform 0.3s;
        }

        .firstname-section:hover {
            transform: scale(1.1);
        }

        .btn-primary,
        .btn-success {
            margin-right: 10px;
        }

        .text-warning {
            font-weight: 600;
            color: #ffc107;
        }

        .car-listing-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .car-details {
            display: flex;
            flex-direction: row;
            width: 80%;
            margin-bottom: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .car-images {
            flex: 1;
            padding: 20px;
            position: relative;
        }

        .slideshow-container {
            position: relative;
            max-width: 100%;
        }

        .mySlides {
            display: none;
        }

        .main-image {
            width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .main-image:hover {
            transform: scale(1.05);
        }

        .dot {
            height: 15px;
            width: 15px;
            margin: 0 2px;
            background-color: #bbb;
            border-radius: 50%;
            display: inline-block;
            transition: background-color 0.6s ease;
        }

        .active {
            background-color: #717171;
        }

        .fade {
            animation-name: fade;
            animation-duration: 1.5s;
        }

        @keyframes fade {
            from {
                opacity: .4
            }

            to {
                opacity: 1
            }
        }

        .car-info {
            flex: 1;
            padding: 20px;
        }

        .car-info h2 {
            margin: 0;
            font-size: 1.5em;
            text-align: left;
        }

        .car-info .price {
            color: green;
            font-size: 1.2em;
            margin: 10px 0;
        }

        .car-info .deal {
            color: #555;
            margin-bottom: 10px;
        }

        .car-info .location,
        .car-info .rating {
            margin-bottom: 10px;
        }

        .request-info {
            flex: 1;
            padding: 20px;
            border-left: 1px solid #e4e4e4;
        }

        .request-info h3 {
            margin-top: 0;
        }

        .request-info form {
            display: flex;
            flex-direction: column;
        }

        .request-info label {
            margin-bottom: 5px;
            font-weight: bold;
        }

        .request-info input {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .request-info button {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            background-color: #007BFF;
            color: white;
            cursor: pointer;
            font-size: 1em;
        }

        .request-info button:hover {
            background-color: #0056b3;
        }

        .features {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 1000px;
            margin-top: 5%;
            margin-left: 5%
        }

        h2 {
            text-align: left;
            margin-bottom: 20px;
        }

        .feature-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .feature-item {
            display: flex;
            align-items: center;
            width: 48%;
            margin-bottom: 20px;
        }

        .feature-item i {
            font-size: 24px;
            margin-right: 10px;
        }

        .feature-item h3 {
            margin: 0;
            font-size: 16px;
        }

        .feature-item p {
            margin: 0;
            color: #666;
        }
    </style>
    </style>
</head>

<body>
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
                            echo '<button class="btn btn-primary" id="accounts-btn" data-bs-toggle="modal" data-bs-target="#updateInfoModal"><i class="bx bxs-user-account me-2"></i>Profile</button>';
                            echo '<a href="my_listings.php" class="btn btn-info"><i class="bx bx-list-ul me-2"></i>My Listings</a>';
                            echo ' <a class="btn btn-primary" aria-current="page" href="seller_requests.php">Purchase Requests</a>';
                            echo '<a class="btn btn-info" aria-current="page" href="buyer_requests.php">My Requests</a>';  // Added link for buyer's purchase requests
                            echo '<a href="transaction_history.php" class="btn btn-secondary"><i class="bx bx-history me-2"></i>Transaction History</a>';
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

    <!-- Header -->
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php"><img src="img/Brand.png" alt="Brand Logo"></a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="index.php" style="font-size: 18px">Home</a>
                        </li>
                        <li class="nav-item">
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px">Buy</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Buy</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px">Sell</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Sell</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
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

    <section class="background-section">
        <div>
            <div class="img-text">
                <h2 style="margin-top: -100px;"><br></h2>
            </div>
        </div>

        <div class="container py-5">
            <?php if ($vehicle) : ?>
                <div class="row">
                    <div class="col-md-6">
                        <?php
                        $file_paths = explode(',', $vehicle['file_paths']);
                        if (!empty($file_paths[0])) : ?>
                            <div id="vehicleCarousel" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($file_paths as $index => $file_path) : ?>
                                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>"> <!--Na modify ito sa imgage-->
                                            <img src="<?php echo htmlspecialchars($file_path); ?>" class="d-block w-100" style="border-radius: 15px; width: 100%; max-width: 900px; /* Fixed width */ height: 300px;" alt="Vehicle Image">
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#vehicleCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#vehicleCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="car-info">
                        <h2><?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model'] . ' ' . $vehicle['year']); ?></h2>
                        <p class="price">₱<?php echo htmlspecialchars(number_format($vehicle['price'], 2)); ?></p>
                        <!-- Placeholder for deal status -->
                        <p class="deal">FAIR DEAL</p>
                        <p class="location">Location: <?php echo htmlspecialchars($vehicle['municipality']); ?> <span> , </span> <?php echo htmlspecialchars($vehicle['location']); ?> </p>
                        <!-- Placeholder for dealer rating -->
                        <p class="listed-by">Listed By: <?php echo htmlspecialchars($vehicle['firstname'] . ' ' . $vehicle['lastname']); ?></p>
                        <?php if (!$already_submitted || $request_declined) : ?>
                            <!--ADDED CONDITION para dun sa if di naka login eh auto labas yung login modal -->
                            <?php if (isset($_SESSION['id'])) : ?>
                                <a href="contact_seller.php?id=<?php echo htmlspecialchars($vehicle['id']); ?>" class="btn btn-primary">Contact Seller</a>
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#buyNowModal">Buy Now</button>
                            <?php else : ?>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop" class="btn btn-primary">Contact Seller</a>
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Buy Now</button>
                            <?php endif; ?>
                            <!--ADDED CONDITION -->
                            <?php if ($request_declined) : ?>
                                <p class="text-warning">Your previous request was declined. You can submit a new request.</p>
                            <?php endif; ?>
                        <?php else : ?>
                            <a href="contact_seller.php?id=<?php echo htmlspecialchars($vehicle['id']); ?>" class="btn btn-primary">Contact Seller</a>
                            <p class="text-warning">You have already submitted a purchase request for this vehicle.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="features">
                    <h2>Features</h2>
                    <div class="feature-list">
                        <div class="feature-item">
                            <i class="fas fa-tachometer-alt"></i>
                            <div>
                                <h3>Mileage</h3>
                                <p><?php echo htmlspecialchars(number_format($vehicle['mileage'])); ?> miles</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-tint"></i>
                            <div>
                                <h3>Exterior color</h3>
                                <p><?php echo htmlspecialchars($vehicle['exterior_color']); ?></p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <i class="fas fa-chair"></i>
                            <div>
                                <h3>Interior color</h3>
                                <p><?php echo htmlspecialchars($vehicle['interior_color']); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-gas-pump"></i>
                            <div>
                                <h3>Fuel type</h3>
                                <p><?php echo htmlspecialchars($vehicle['fuel']); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-engine"></i>
                            <div>
                                <h3>Engine</h3>
                                <p><?php echo htmlspecialchars($vehicle['engine']); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-car"></i>
                            <div>
                                <h3>Engine size</h3>
                                <p><?php echo htmlspecialchars($vehicle['engine_size']); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-car"></i>
                            <div>
                                <h3>Transmission</h3>
                                <p><?php echo htmlspecialchars($vehicle['transmission']); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-car"></i>
                            <div>
                                <h3>Horse Power</h3>
                                <p><?php echo htmlspecialchars($vehicle['horsepower']) . " HP"; ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-car"></i>
                            <div>
                                <h3>Condition</h3>
                                <p><?php echo htmlspecialchars($vehicle['conditions']); ?></p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <i class="fas fa-car"></i>
                            <div>
                                <h3>Number of owner</h3>
                                <p><?php echo htmlspecialchars($vehicle['owners']); ?></p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-car"></i>
                            <div>
                                <h3>Description</h3>
                                <p><?php echo htmlspecialchars($vehicle['description']); ?></p>
                            </div>
                        </div>

                    </div>
                </div>

        </div>
    <?php else : ?>
        <p class="mt-4">Vehicle not found.</p>
    <?php endif; ?>
    </div>
    </section>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Request Submitted</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Your request has been submitted successfully!</p> <!--Na modify ito-->
                    <p>Wait for the seller's confirmation of your request!</p></br> <!--Na modify ito-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Buy Now Modal -->
    <div class="modal fade" id="buyNowModal" tabindex="-1" aria-labelledby="buyNowModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="buyNowModalLabel">Buy Now</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="submit_purchase_request.php" method="post">
                        <label for=""> Confirm to submit an order!</label>
                        <input type="hidden" name="vehicle_id" value="<?php echo htmlspecialchars($vehicle['id']); ?>">
                        <input type="hidden" name="submit_request" value="1"> <!-- Hidden field to indicate form submission -->
                        <button type="submit" class="btn btn-success">Confrim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if the URL contains the success indicator
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('success')) {
                // Show the success modal
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            }
        });
        document.getElementById('logout').addEventListener('click', function() {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = 'logout.php';
            document.body.appendChild(form);
            form.submit();
        });


        //added event listener for modal to appear kapag di nakalogin yung user
        document.addEventListener('DOMContentLoaded', function() {
            var buyNowButton = document.getElementById('buyNowButton');
            var contactSellerButton = document.getElementById('contactSellerButton');

            if (buyNowButton) {
                buyNowButton.addEventListener('click', function() {
                    if (!<?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>) {
                        var loginModal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
                        loginModal.show();
                    } else {
                        var confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
                        confirmationModal.show();
                    }
                });
            }

            if (contactSellerButton) {
                contactSellerButton.addEventListener('click', function() {
                    if (!<?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>) {
                        var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                        loginModal.show();
                    } else {
                        var contactSellerModal = new bootstrap.Modal(document.getElementById('contactSellerModal'));
                        contactSellerModal.show();
                    }
                });
            }
        });
    </script>
</body>

</html>