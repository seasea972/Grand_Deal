<?php
require 'db_con.php';
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission to delete the listing
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    $listingId = $_POST['listing_id'];

    $query = "DELETE FROM listings WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $listingId, $_SESSION['id']);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Listing deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to delete listing!";
    }

    $stmt->close();
    header("Location: my_listings.php");
    exit;
}

// Handle form submission to update the listing
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['confirm_delete'])) {
    $listingId = $_POST['listing_id'];
    $body_style = $_POST['body_style'];
    $make = $_POST['make'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $municipality = $_POST['municipality'];
    $mileage = $_POST['mileage'];
    $fuel = $_POST['fuel'];
    $transmission = $_POST['transmission'];
    $engine = $_POST['engine'];
    $engine_size = $_POST['engine_size'];
    $horsepower = $_POST['horsepower'];
    $interior_color = $_POST['interior_color'];
    $exterior_color = $_POST['exterior_color'];
    $conditions = $_POST['conditions'];
    $owners = $_POST['owners'];
    $description = $_POST['description'];

    $query = "UPDATE listings SET body_style = ?, make = ?,
     model = ?, year = ?, price = ?, location = ?, municipality ?,
     mileage = ?, fuel = ?, transmission = ?, engine = ?, 
     engine_size = ?, horsepower = ?, interior_color = ?, 
     exterior_color = ?, conditions = ?, owners = ?, description = ? WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "sssidsissssisssisii",
        $body_style,
        $make,
        $model,
        $year,
        $price,
        $location,
        $municipality,
        $mileage,
        $fuel,
        $transmission,
        $engine,
        $engine_size,
        $horsepower,
        $interior_color,
        $exterior_color,
        $conditions,
        $owners,
        $description,
        $listingId,
        $_SESSION['id']
    );

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Listing updated successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to update listing!";
    }

    $stmt->close();
    header("Location: my_listings.php");
    exit;
}

// Fetch the user's listings from the database, excluding listings with delivered vehicles
$userId = $_SESSION['id'];
$query = "SELECT 
    l.*, 
    p.file_path,
    CASE 
        WHEN pr.status = 'Delivered' THEN 'Sold'
        WHEN pr.status IS NULL THEN 'Available'
        ELSE 'In process'
    END AS display_status
FROM listings l
LEFT JOIN photos p ON l.id = p.id
LEFT JOIN purchase_requests pr ON l.id = pr.vehicle_id
WHERE l.user_id = ?
GROUP BY l.id, p.file_path, pr.status";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$listings = [];
while ($row = $result->fetch_assoc()) {
    if (!isset($listings[$row['id']])) {
        $listings[$row['id']] = [
            'body_style' => $row['body_style'],
            'make' => $row['make'],
            'model' => $row['model'],
            'price' => $row['price'],
            'location' => $row['location'],
            'municipality' => $row['municipality'],
            'mileage' => $row['mileage'],
            'fuel' => $row['fuel'],
            'transmission' => $row['transmission'],
            'engine' => $row['engine'],
            'engine_size' => $row['engine_size'],
            'horsepower' => $row['horsepower'],
            'interior_color' => $row['interior_color'],
            'exterior_color' => $row['exterior_color'],
            'year' => $row['year'],
            'conditions' => $row['conditions'],
            'owners' => $row['owners'],
            'description' => $row['description'],
            'created_at' => $row['created_at'],
            'display_status' => $row['display_status'],
            'photos' => []
        ];
    }
    if (!empty($row['file_path'])) {
        $listings[$row['id']]['photos'][] = $row['file_path'];
    }
}

// Fetch distinct makes and models for the dropdowns
$makes = [];
$models = [];
$years = range(date('Y'), 1950);

$make_query = "SELECT DISTINCT make FROM listings ORDER BY make";
$model_query = "SELECT DISTINCT model FROM listings ORDER BY model";
$result_make = $conn->query($make_query);
$result_model = $conn->query($model_query);

while ($row = $result_make->fetch_assoc()) {
    $makes[] = $row['make'];
}

while ($row = $result_model->fetch_assoc()) {
    $models[] = $row['model'];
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
    <title>My Listings</title>
    <link rel="stylesheet" href="bns.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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


        .container {
            max-width: 1200px;
        }

        .listing {
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 30px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        /*.listing h3 {
            color: #007bff;
            padding: 15px;
            margin: 0 -20px 20px -20px;
            font-size: 1.5rem;
            
        }*/

        .listing p {
            color: #333;
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .listing .details p strong {
            color: #007bff;
        }

        .listing img {
            max-width: 200px;
            margin: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        .listing .photos {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .listing .listing-details {
            padding: 15px 0;
        }

        /* Modal */
        #modal-dialog {
            max-width: 800px;
        }

        .modal-content {
            border-radius: 15px;
        }

        .modal-body img {
            width: 100%;
            height: auto;
            border-radius: 15px;
        }

        dl {
            font-size: 20px;
        }

        dt {
            font-weight: bold;
            float: left;
            clear: left;
            width: 150px;
            /* Adjust the width as needed */
            margin-right: 10px;
            /* Adjust the spacing between dt and dd */
        }

        dd {
            margin-left: 160px;
            /* Adjust to match dt width + margin-right */
        }

        .features {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 1000px;
            margin-top: 3%;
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
            color: #007bff;
        }

        .feature-item {
            margin: 0;
            color: #666;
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
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px;" >Buy</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Buy</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px; " >Sell</a>';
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
        <div class="container my-5">
            <div class="container mt-4">
                <?php if (isset($_SESSION['success_message'])) : ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success_message'];
                        unset($_SESSION['success_message']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error_message'])) : ?>
                    <div class="alert alert-danger">
                        <?php echo $_SESSION['error_message'];
                        unset($_SESSION['error_message']); ?>
                    </div>
                <?php endif; ?>

                <h2 class="img-text" style="text-align: center; font-size: 2.5rem; font-weight: bold; color: #06141b; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); "><i class='bx bxs-purchase-tag'></i> My Listings</h2>

                <?php
                $totalListings = count($listings);
                $soldListings = count(array_filter($listings, fn ($listing) => $listing['display_status'] === 'Sold'));
                $availableListings = $totalListings - $soldListings;
                ?>

                <div class="row mb-4">
                    <div class="col-4 text-center" style=" color: #11212D; padding: 15px; margin: 0; font-size: 1.5rem;">
                        <h4>Total Listings: <?php echo $totalListings; ?></h4>
                    </div>
                    <div class="col-4 text-center" style=" color: #11212D; padding: 15px; margin: 0; font-size: 1.5rem;">
                        <h4>Available: <?php echo $availableListings; ?></h4>
                    </div>
                    <div class="col-4 text-center" style="color: #11212D; padding: 15px; margin: 0; font-size: 1.5rem;">
                        <h4>Sold: <?php echo $soldListings; ?></h4>
                    </div>
                </div>

                <?php foreach ($listings as $id => $listing) : ?>
                    <div class="listing">
                        <h3 style="background-color: #11212D; color: white; padding: 15px; margin: 0 -20px 20px -20px; font-size: 1.5rem;"><?php echo htmlspecialchars($listing['make']) . ' ' . htmlspecialchars($listing['model']); ?></h3>
                        <div class="photos">
                            <?php foreach ($listing['photos'] as $photo) : ?>
                                <img src="<?php echo htmlspecialchars($photo); ?>" alt="Listing Photo" data-bs-toggle="modal" data-bs-target="#photoModal" data-photo="<?php echo htmlspecialchars($photo); ?>">
                            <?php endforeach; ?>
                        </div>
                        <div class="features">
                            <h2>Details</h2>
                            <div class="feature-list">
                                <div class="feature-item">
                                    <i class="fas fa-tachometer-alt"></i>
                                    <div>
                                        <h3>Price</h3>
                                        <p><?php echo htmlspecialchars($listing['price']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-tachometer-alt"></i>
                                    <div>
                                        <h3>Year</h3>
                                        <p><?php echo htmlspecialchars($listing['year']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-tachometer-alt"></i>
                                    <div>
                                        <h3>Mileage</h3>
                                        <p><?php echo htmlspecialchars($listing['mileage']); ?> miles</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-tint"></i>
                                    <div>
                                        <h3>Exterior color</h3>
                                        <p><?php echo htmlspecialchars($listing['exterior_color']); ?></p>
                                    </div>
                                </div>

                                <div class="feature-item">
                                    <i class="fas fa-chair"></i>
                                    <div>
                                        <h3>Interior color</h3>
                                        <p><?php echo htmlspecialchars($listing['interior_color']); ?> </p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-gas-pump"></i>
                                    <div>
                                        <h3>Fuel type</h3>
                                        <p><?php echo htmlspecialchars($listing['fuel']); ?> miles</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-engine"></i>
                                    <div>
                                        <h3>Engine</h3>
                                        <p><?php echo htmlspecialchars($listing['engine']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Engine size</h3>
                                        <p><?php echo htmlspecialchars($listing['engine_size']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Transmission</h3>
                                        <p><?php echo htmlspecialchars($listing['transmission']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Horse Power</h3>
                                        <p><?php echo htmlspecialchars($listing['horsepower']); ?> HP</p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Condition</h3>
                                        <p><?php echo htmlspecialchars($listing['conditions']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Status</h3>
                                        <p><?php echo htmlspecialchars($listing['display_status']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Number of owner</h3>
                                        <p><?php echo htmlspecialchars($listing['owners']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Location</h3>
                                        <p><?php echo htmlspecialchars($listing['municipality']);  ?><span>, </span><?php echo htmlspecialchars($listing['location']);  ?> </p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Created at</h3>
                                        <p><?php echo htmlspecialchars($listing['created_at']); ?></p>
                                    </div>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-car"></i>
                                    <div>
                                        <h3>Description</h3>
                                        <p><?php echo htmlspecialchars($listing['description']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btn-group" role="group">
                            <!--Eto naman yung sa part na ano if Sold eh delete lang lalabas, then if hindi eh may edit pa-->
                            <?php if ($listing['display_status'] === 'Sold') : ?>

                            <?php else : ?>
                                <button style="margin-right: 5px; margin-top: 5px;" type="button" class="btn btn-danger delete-btn" data-id="<?php echo $id; ?>" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">Delete</button>
                                <button style="margin-top: 5px;" class="btn btn-primary edit-btn" data-id="<?php echo $id; ?>" data-body_style="<?php echo htmlspecialchars($listing['body_style']); ?>" data-make="<?php echo htmlspecialchars($listing['make']); ?>" data-model="<?php echo htmlspecialchars($listing['model']); ?>" data-year="<?php echo htmlspecialchars($listing['year']); ?>" data-price="<?php echo htmlspecialchars($listing['price']); ?>" data-location="<?php echo htmlspecialchars($listing['location']); ?>" data-municipality="<?php echo htmlspecialchars($listing['municipality']); ?> data-mileage=" <?php echo htmlspecialchars($listing['mileage']); ?>" data-fuel="<?php echo htmlspecialchars($listing['fuel']); ?>" data-transmission="<?php echo htmlspecialchars($listing['transmission']); ?>" data-engine="<?php echo htmlspecialchars($listing['engine']); ?>" data-engine_size="<?php echo htmlspecialchars($listing['engine_size']); ?>" data-horsepower="<?php echo htmlspecialchars($listing['horsepower']); ?>" data-interior_color="<?php echo htmlspecialchars($listing['interior_color']); ?>" data-exterior_color="<?php echo htmlspecialchars($listing['exterior_color']); ?>" data-owners="<?php echo htmlspecialchars($listing['owners']); ?>" data-conditions="<?php echo htmlspecialchars($listing['conditions']); ?>" data-description="<?php echo htmlspecialchars($listing['description']); ?>" data-created_at="<?php echo htmlspecialchars($listing['created_at']); ?>" data-bs-toggle="modal" data-bs-target="#editListingModal">Edit</button>
                                <!--Dagdagan mo ng sold na button-->
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this listing?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="">
                        <input type="hidden" name="listing_id" id="confirmDeleteListingId">
                        <button type="submit" name="confirm_delete" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Photo Modal -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
        <div class="modal-dialog" id="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <img src="" alt="Vehicle Photo" id="modalPhoto" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Listing Modal -->
    <div class="modal fade" id="editListingModal" tabindex="-1" aria-labelledby="editListingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editListingModalLabel">Edit Listing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editListingForm" method="POST" action="">
                        <input type="hidden" name="listing_id" id="listing_id">
                        <div class="mb-3">
                            <label for="body_style" class="form-label">Body Style:</label>
                            <input type="text" class="form-control" id="body_style" name="body_style" required disabled>
                        </div>
                        <div class="mb-3">
                            <label for="make" class="form-label">Make</label>
                            <select class="form-control" id="make" name="make" required disabled>
                                <?php foreach ($makes as $make) : ?>
                                    <option value="<?php echo htmlspecialchars($make); ?>"><?php echo htmlspecialchars($make); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="model" class="form-label">Model</label>
                            <select class="form-control" id="model" name="model" required disabled>
                                <?php foreach ($models as $model) : ?>
                                    <option value="<?php echo htmlspecialchars($model); ?>"><?php echo htmlspecialchars($model); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="year" class="form-label">Year</label>
                            <select class="form-control" id="year" name="year" required disabled>
                                <?php foreach ($years as $year) : ?>
                                    <option value="<?php echo htmlspecialchars($year); ?>"><?php echo htmlspecialchars($year); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" required>
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" id="location" name="location" required disabled>
                        </div>
                        <div class="mb-3">
                            <label for="mileage" class="form-label">Mileage</label>
                            <input type="number" class="form-control" id="mileage" name="mileage" required>
                        </div>
                        <div class="mb-3">
                            <label for="fuel" class="form-label">Fuel</label>
                            <input type="text" class="form-control" id="fuel" name="fuel" required disabled>
                        </div>
                        <div class="mb-3">
                            <label for="engine" class="form-label">Engine</label>
                            <input type="text" class="form-control" id="engine" name="engine" required disabled>
                        </div>
                        <div class="mb-3">
                            <label for="engine_size" class="form-label">Engine size</label>
                            <input type="text" class="form-control" id="engine_size" name="engine_size" required disabled>
                        </div>
                        <div class="mb-3">
                            <label for="transmission" class="form-label">Transmission</label>
                            <input type="text" class="form-control" id="transmission" name="transmission" required disabled>
                        </div>
                        <div class="mb-3">
                            <label for="horsepower" class="form-label">Horsepower</label>
                            <input type="text" class="form-control" id="horsepower" name="horsepower" required disabled>
                        </div>
                        <div class="mb-3">
                            <label for="interior_color" class="form-label">Interior color</label>
                            <select id="interior_color" name="interior_color" class="form-select" required>
                                <option value="">Select Interior Color</option>
                                <option value="Black">Black</option>
                                <option value="Gray">Gray</option>
                                <option value="Beige">Beige</option>
                                <option value="Brown">Brown</option>
                                <option value="Red">Red</option>
                                <option value="Blue">Blue</option>
                                <option value="White">White</option>
                                <option value="Tan">Tan</option>
                                <option value="Cream">Cream</option>
                                <option value="Green">Green</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exterior_color" class="form-label">Exterior_color</label>
                            <select id="exterior_color" name="exterior_color" class="form-select" required>
                                <option value="">Select Exterior Color</option>
                                <option value="Black">Black</option>
                                <option value="White">White</option>
                                <option value="Silver">Silver</option>
                                <option value="Gray">Gray</option>
                                <option value="Red">Red</option>
                                <option value="Blue">Blue</option>
                                <option value="Green">Green</option>
                                <option value="Yellow">Yellow</option>
                                <option value="Orange">Orange</option>
                                <option value="Brown">Brown</option>
                                <option value="Gold">Gold</option>
                                <option value="Purple">Purple</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="owners" class="form-label">No. of owners</label>
                            <select id="owners" name="owners" class="form-select" required>
                                <option value="">Select Number of Owners</option>
                                <?php
                                for ($i = 1; $i <= 100; $i++) {
                                    echo "<option value=\"$i\">$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="conditions" class="form-label">Condition</label>
                            <select type="text" class="form-control" id="conditions" name="conditions" required>
                                <option value="">Select condition</option>
                                <option value="Used">Used</option>
                                <option value="New">New</option>
                                <option value="Certified Pre-Owned">Certified Pre-Owned</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="created_at" class="form-label">Created At</label>
                            <input type="text" class="form-control" id="created_at" name="created_at" required disabled>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Set the clicked image source to the modal image source
        document.querySelectorAll('.listing .photos img').forEach((img) => {
            img.addEventListener('click', () => {
                const modalImg = document.getElementById('modalPhoto');
                modalImg.src = img.src;
            });
        });
    </script>
    <script>
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', () => {
                const listingId = button.getAttribute('data-id');
                const body_style = button.getAttribute('data-body_style');
                const make = button.getAttribute('data-make');
                const model = button.getAttribute('data-model');
                const year = button.getAttribute('data-year');
                const price = button.getAttribute('data-price');
                const location = button.getAttribute('data-location');
                const municipality = button.getAttribute('data-municipality');
                const mileage = button.getAttribute('data-mileage');
                const fuel = button.getAttribute('data-fuel');
                const transmission = button.getAttribute('data-transmission');
                const engine = button.getAttribute('data-engine');
                const engine_size = button.getAttribute('data-engine_size');
                const horsepower = button.getAttribute('data-horsepower');
                const interior_color = button.getAttribute('data-interior_color');
                const exterior_color = button.getAttribute('data-exterior_color');
                const conditions = button.getAttribute('data-conditions');
                const owners = button.getAttribute('data-owners');
                const description = button.getAttribute('data-description');
                const created_at = button.getAttribute('data-created_at');

                document.getElementById('listing_id').value = listingId;
                document.getElementById('body_style').value = body_style;
                document.getElementById('make').value = make;
                document.getElementById('model').value = model;
                document.getElementById('year').value = year;
                document.getElementById('price').value = price;
                document.getElementById('location').value = location;
                document.getElementById('municipality').value = municipality;
                document.getElementById('mileage').value = mileage;
                document.getElementById('fuel').value = fuel;
                document.getElementById('transmission').value = transmission;
                document.getElementById('engine').value = engine;
                document.getElementById('engine_size').value = engine_size;
                document.getElementById('horsepower').value = horsepower;
                document.getElementById('interior_color').value = interior_color;
                document.getElementById('exterior_color').value = exterior_color;
                document.getElementById('conditions').value = conditions;
                document.getElementById('owners').value = owners;
                document.getElementById('description').value = description;
                document.getElementById('created_at').value = created_at;

                const editModal = new bootstrap.Modal(document.getElementById('editListingModal'));
                editModal.show();
            });
        });

        document.getElementById('editListingForm').addEventListener('submit', function() {
            document.getElementById('make').disabled = false;
            document.getElementById('body_style').disabled = false;
            document.getElementById('model').disabled = false;
            document.getElementById('engine').disabled = false;
            document.getElementById('engine_size').disabled = false;
            document.getElementById('horsepower').disabled = false;
            document.getElementById('transmission').disabled = false;
            document.getElementById('year').disabled = false;
            document.getElementById('fuel').disabled = false;
            document.getElementById('location').disabled = false;
            document.getElementById('created_at').disabled = false;
        });
        $(document).ready(function() {
            $('#editListingModal').on('hidden.bs.modal', function(e) {
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
            });
        });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', () => {
                const listingId = button.getAttribute('data-id');
                document.getElementById('confirmDeleteListingId').value = listingId;
            });
        });
        document.getElementById('logout').addEventListener('click', function() {
            window.location.href = 'logout.php';
        });
    </script>
</body>

</html>