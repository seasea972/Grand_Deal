<?php
require 'db_con.php';
session_start();

$userId = isset($_SESSION['id']) ? $_SESSION['id'] : null;
$selectedMake = isset($_GET['make']) ? $_GET['make'] : null;

// Fetch listings based on the user's login status, excluding those with 'delivered' status and filtered by selected make if provided
if ($userId) {
    $query = "SELECT l.*, p.file_path
              FROM listings l 
              LEFT JOIN photos p ON l.id = p.id
              LEFT JOIN purchase_requests pr ON l.id = pr.vehicle_id AND pr.status = 'delivered'
              WHERE l.user_id != ? AND pr.vehicle_id IS NULL";
    if ($selectedMake) {
        $query .= " AND l.make = ?";
    }
    $query .= " ORDER BY l.created_at DESC";
    $stmt = $conn->prepare($query);
    if ($selectedMake) {
        $stmt->bind_param("is", $userId, $selectedMake);
    } else {
        $stmt->bind_param("i", $userId);
    }
} else {
    $query = "SELECT l.*, p.file_path
              FROM listings l 
              LEFT JOIN photos p ON l.id = p.id
              LEFT JOIN purchase_requests pr ON l.id = pr.vehicle_id AND pr.status = 'delivered'
              WHERE pr.vehicle_id IS NULL";
    if ($selectedMake) {
        $query .= " AND l.make = ?";
    }
    $query .= " ORDER BY l.created_at DESC";
    $stmt = $conn->prepare($query);
    if ($selectedMake) {
        $stmt->bind_param("s", $selectedMake);
    }
}

$stmt->execute();
$result = $stmt->get_result();

$listings = [];
while ($row = $result->fetch_assoc()) {
    if (!isset($listings[$row['id']])) {
        $listings[$row['id']] = [
            'make' => $row['make'],
            'model' => $row['model'],
            'year' => $row['year'],
            'price' => $row['price'],
            'location' => $row['location'],
            'municipality' => $row['municipality'],
            'mileage' => $row['mileage'],
            'fuel' => $row['fuel'],
            'engine' => $row['engine'],
            'horsepower' => $row['horsepower'],
            'conditions' => $row['conditions'],
            'description' => $row['description'],
            'created_at' => $row['created_at'],
            'photos' => []
        ];
    }
    if (!empty($row['file_path'])) {
        $listings[$row['id']]['photos'][] = $row['file_path'];
    }
}

$makes = [];
$make_query = "SELECT DISTINCT make FROM listings ORDER BY make";
$make_result = $conn->query($make_query);
if ($make_result->num_rows > 0) {
    while ($row = $make_result->fetch_assoc()) {
        $makes[] = $row['make'];
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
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
        /* Custom styles for the first name section */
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
            /* Scale up on hover */
        }

        .nav-link a {
            font-weight: bold;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px;
            margin-left: 8%;
        }

        .card {
            border: 1px solid #ccc;
            border-radius: 10px;
            width: 300px;
            margin: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card img:hover {
            transform: scale(1.1);
        }

        .card-content {
            padding: 15px;
            text-align: center;
        }

        .card-content h3 {
            margin: 10px 0;
            font-size: 1.2em;
        }

        .card-content p {
            margin: 5px 0;
            font-size: 1em;
        }

        .card-content .price {
            font-size: 1em;
            color: green;
        }

        .card-content .info {
            font-size: 0.9em;
            color: #555;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            margin: 10px;
            color: #fff;
            background-color: #007BFF;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .button:hover {
            background-color: #0056b3;
        }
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

    <!-- Modal -->
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php"><img src="img/Brand.png" alt="Brand Logo"></a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="index.php" style="font-size: 18px; color: #0183c0;"><strong>Home</strong></a>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px">Buy</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop" >Buy</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px">Sell</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Sell</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <!-- Display welcome message if user is logged in -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<span class="nav-link firstname-section">Welcome, ' . htmlspecialchars($_SESSION['firstname']) . '</span>';
                            }
                            ?>
                        </li>
                    </ul>
                </div>
                <div class="h-icons">
                    <?php
                    if (isset($_SESSION['id'])) {
                        echo '<a href="seller_messages.php"><i class="bx bxs-message-rounded-dots"></i></a>';
                        echo  '<a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bx bxs-user-account"></i></a>';
                    } else {
                        echo '<a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bx bxs-message-rounded-dots"></i></a>';
                        echo  '<a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bx bxs-user-account"></i></a>';
                    }
                    ?>

                </div>
            </div>
        </nav>
    </header>


    <div class="container">
        <?php if (!empty($listings)) : ?>
            <?php $counter = 0; ?>
            <div class="row">
                <?php foreach ($listings as $id => $listing) : ?>
                    <?php if ($counter % 4 == 0 && $counter != 0) : ?>
            </div>
            <div class="row">
            <?php endif; ?>
            <div class="card">
                <!-- Display the first photo as the main image -->
                <img src="<?php echo htmlspecialchars($listing['photos'][0] ?? 'img/default.jpg'); ?>" alt="<?php echo htmlspecialchars($listing['make'] . ' ' . $listing['model']); ?>">
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($listing['year'] . ' ' . $listing['make'] . ' ' . $listing['model']); ?></h3>
                    <p class="price">PHP <?php echo htmlspecialchars($listing['price']); ?></p>
                    <p class="info"><?php echo htmlspecialchars($listing['mileage'] . ' mi | ' . $listing['horsepower'] . ' hp  | ' . $listing['engine']); ?></p>
                    <p class="info"><?php echo htmlspecialchars($listing['municipality']); ?> <span>, </span><?php echo htmlspecialchars($listing['location']); ?></p>
                    <?php
                    if (!isset($_SESSION['id'])) {
                        echo '<a href="vehicle_detail.php?id=' . htmlspecialchars($id) . '" class="btn btn-primary">View Info</a>';
                    } else {
                        echo '<a href="vehicle_detail.php?id=' . htmlspecialchars($id) . '" class="btn btn-primary">View Info</a>';
                    }
                    ?>
                </div>
            </div>
            <?php $counter++; ?>
        <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p>No listings found</p>
        <?php endif; ?>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Logout button click event
            $('#logout').click(function() {
                // AJAX request to logout.php to destroy the session
                $.ajax({
                    url: 'logout.php',
                    method: 'POST',
                    success: function(response) {
                        // Redirect to login page after successful logout
                        window.location.href = 'login.php';
                    }
                });
            });
        });
    </script>
</body>

</html>