<?php
require 'db_con.php';
session_start();

$results = []; // Initialize an empty array to store the fetched data

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["search"])) {
    $body_style = filter_input(INPUT_GET, 'body_style', FILTER_SANITIZE_STRING);
    $make = filter_input(INPUT_GET, 'make', FILTER_SANITIZE_STRING);
    $model = filter_input(INPUT_GET, 'model', FILTER_SANITIZE_STRING);
    $year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);
    $price_min = filter_input(INPUT_GET, 'price_min', FILTER_VALIDATE_FLOAT);
    $price_max = filter_input(INPUT_GET, 'price_max', FILTER_VALIDATE_FLOAT);
    $location = filter_input(INPUT_GET, 'location', FILTER_SANITIZE_STRING);

    // Get the current user's ID
    $current_user_id = $_SESSION['id'] ?? null;

    // Modify the SQL query to exclude listings associated with purchase requests that have a status of 'delivered'
    $query = "SELECT listings.*, MIN(photos.file_path) AS file_path, users.firstname, users.lastname 
              FROM listings
              LEFT JOIN photos ON listings.id = photos.id
              LEFT JOIN users ON listings.user_id = users.id
              LEFT JOIN purchase_requests ON listings.id = purchase_requests.vehicle_id
              WHERE 1=1";

    // Add condition to exclude listings with purchase requests that have status 'delivered'
    $query .= " AND (purchase_requests.status IS NULL OR purchase_requests.status != 'delivered')";
    $params = [];
    $types = '';

    // Exclude listings by the current user
    if ($current_user_id) {
        $query .= " AND listings.user_id != ?";
        $params[] = $current_user_id;
        $types .= 'i';
    }

    if ($make) {
        $query .= " AND make = ?";
        $params[] = $make;
        $types .= 's';
    }
    if ($model) {
        $query .= " AND model LIKE ?";
        $params[] = "%$model%";
        $types .= 's';
    }
    if ($year) {
        $query .= " AND year = ?";
        $params[] = $year;
        $types .= 'i';
    }
    if ($price_min) {
        $query .= " AND price >= ?";
        $params[] = $price_min;
        $types .= 'd';
    }
    if ($price_max) {
        $query .= " AND price <= ?";
        $params[] = $price_max;
        $types .= 'd';
    }
    if ($location) {
        $query .= " AND listings.location LIKE ?";
        $params[] = "%$location%";
        $types .= 's';
    }
    if ($body_style) {
        $query .= " AND listings.body_style LIKE ?";
        $params[] = "%$body_style%";
        $types .= 's';
    }

    $query .= " GROUP BY listings.id"; // Group by listings to avoid duplicates
    $stmt = $conn->prepare($query);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    if ($stmt->execute()) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    } else {
        echo '<p class="mt-4">Error: ' . $stmt->error . '</p>';
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrandDeal</title>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <link rel="stylesheet" href="bns.css">
    <link rel="stylesheet" type="text/css" href="footer.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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

        /*Sell you car*/
        .sell-your-car {
            margin-top: 10%;
            background-color: #3a6377;
            color: white;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .content-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            width: 100%;
            flex-wrap: wrap;
        }

        .text-content {
            max-width: 500px;
            margin: 20px;
        }

        .text-content h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .text-content p {
            font-size: 1.2em;
        }

        .car-image {
            margin: 20px;
        }

        .car-image img {
            max-width: 100%;
            height: auto;
        }

        .searchButton {
            padding: 10px;
            background-color: #11212d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 350px;
        }

        .searchButton:hover {
            background-color: #84a3bb;
        }

        .container {
            margin-top: 5%;
            background-color: #eef1f5;
        }

        .form-select {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            background-color: white;
            /* Optional: To make the shadow more visible */
        }

        .form-label {
            font-size: 120%;
            /* Adjust this value to make the label larger or smaller */
        }

        .row {
            margin-top: 5%;
        }

        .nav-link a {
            font-weight: bold;
        }

        /** */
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
    <!-- Buyer Information Modal -->
    <div class="modal fade" id="buyerInfoModal" tabindex="-1" aria-labelledby="buyerInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="buyerInfoModalLabel">Important Information for Buyer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Documents Needed:</h6>
                    <ol>
                        <li><strong>Deed of Sale</strong>
                            <p>This is a legal document that transfers ownership from the seller to the buyer. It should be notarized and include details such as the names of the buyer and seller, the purchase price, and a description of the vehicle (make, model, year, color, chassis number, engine number).</p>
                        </li>
                        <li><strong>Original and Photocopy of the Certificate of Registration (CR)</strong>
                            <p>This document proves that the vehicle is registered with the Land Transportation Office (LTO).</p>
                        </li>
                        <li><strong>Original and Photocopy of the Official Receipt (OR) of Registration</strong>
                            <p>This is the receipt from the LTO showing that the registration fees have been paid.</p>
                        </li>
                        <li><strong>Original and Photocopy of the Latest Official Receipt of Payment for the Motor Vehicle User’s Charge (MVUC)</strong>
                            <p>Also known as the road user’s tax, this receipt shows that the road tax has been paid.</p>
                        </li>
                        <li><strong>Taxpayer’s Identification Number (TIN)</strong>
                            <p>The buyer will need to provide their TIN for the transfer of ownership.</p>
                        </li>
                        <li><strong>Valid Identification Documents</strong>
                            <p>Both the buyer and the seller should provide valid IDs (e.g., driver’s license, passport) to verify their identities.</p>
                        </li>
                        <li><strong>Insurance Policy</strong>
                            <p>The buyer should secure their own insurance policy for the vehicle. If the vehicle has existing comprehensive insurance, the buyer and seller can discuss the transfer of the policy, if allowed by the insurance company.</p>
                        </li>
                        <li><strong>Emission Test Certificate</strong>
                            <p>A certificate proving that the vehicle has passed the emission test, which is required for registration.</p>
                        </li>
                        <li><strong>PNP-HPG Clearance</strong>
                            <p>Philippine National Police - Highway Patrol Group clearance to ensure that the vehicle is not stolen and has no legal encumbrances.</p>
                        </li>
                        <li><strong>Transfer of Ownership Forms</strong>
                            <p>Forms from the LTO to facilitate the transfer of ownership. These include the following:
                            <ul>
                                <li>Motor Vehicle Inspection Report (MVIR)</li>
                                <li>Request for Transfer of Ownership Form</li>
                                <li>Stencil of the Engine and Chassis Numbers</li>
                            </ul>
                            </p>
                        </li>
                    </ol>
                    <h6>Information to Know:</h6>
                    <ol>
                        <li><strong>Vehicle History</strong>
                            <p>It is crucial to check the history of the vehicle, including any past accidents, repairs, or major modifications.</p>
                        </li>
                        <li><strong>Outstanding Loans or Liens</strong>
                            <p>Ensure that the vehicle is not under any loan or financial encumbrance.</p>
                        </li>
                        <li><strong>Service Records</strong>
                            <p>Service and maintenance records provide insights into how well the vehicle has been maintained.</p>
                        </li>
                        <li><strong>Warranty</strong>
                            <p>Check if the vehicle is still under warranty and understand what is covered.</p>
                        </li>
                        <li><strong>Registration Validity</strong>
                            <p>Verify the expiration date of the current registration and understand the process for renewal.</p>
                        </li>
                        <li><strong>Vehicle Identification Number (VIN)</strong>
                            <p>Cross-check the VIN on the car with the one on the documents to ensure they match.</p>
                        </li>
                        <li><strong>Check for Existing Fines or Penalties</strong>
                            <p>Ensure that there are no outstanding traffic fines or penalties associated with the vehicle.</p>
                        </li>
                        <li><strong>Test Drive</strong>
                            <p>Always test drive the vehicle to check for any mechanical issues or irregularities.</p>
                        </li>
                    </ol>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
    <!-- Transaction Modal -->
    <div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionModalLabel">Set Up Meetup Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" action="buyer_request.php">
                        <input type="hidden" name="listing_id" id="listing_id">
                        <div class="mb-3">
                            <label for="location" class="form-label">Meetup Location</label>
                            <input type="text" class="form-control" id="location" name="location" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message (optional)</label>
                            <textarea class="form-control" id="message" name="message"></textarea>
                        </div>
                        <button type="submit" name="submit_request" class="btn btn-primary">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        var transactionModal = document.getElementById('transactionModal');
        transactionModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var listingId = button.getAttribute('data-listing-id');
            var modalListingId = transactionModal.querySelector('#listing_id');
            modalListingId.value = listingId;
        });
    </script>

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
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px; color: #0183c0;"><strong>Buy</strong></a>';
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
        <div class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-img active">
                    <img src="img/buynow.png" class="d-block w-100" alt="...">
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="img-text">
            <h2>Shopping for a Car?</h2>
            <h3>Know more, shop wisely</h3>
        </div>
    </section>

    <div class="container py-5">
        <h3 class="text-center mb-4">Search Vehicle Listings</h3>
        <!-- 'i' button to trigger modal -->
        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#buyerInfoModal">
            <i style="font-size:24px" class="fa">&#xf05a;</i>
        </button>
        <label for="">Note: Click for important information!</label>
        <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="body_style" class="form-label">Body Style:</label>
                    <select id="body_style" name="body_style" class="form-select" required>
                        <option value="">Select Body Style</option>
                        <option value="SUV">SUV</option>
                        <option value="Sedan">Sedan</option>
                        <option value="Pickup Truck">Pickup Truck</option>
                        <option value="Coupe">Coupe</option>
                        <option value="Hatchback">Hatchback</option>
                        <option value="Convertible">Convertible</option>
                        <option value="Wagon">Wagon</option>
                        <option value="Van">Van</option>
                        <option value="Minivan">Minivan</option>
                        <option value="Micro">Micro</option>
                        <option value="Camper Van">Camper Van</option>
                        <option value="Jeep">Jeep</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="make" class="form-label">Make:</label>
                    <select id="make" name="make" class="form-select">
                        <option value="">Select Make</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="model" class="form-label">Model:</label>
                    <select id="model" name="model" class="form-select">
                        <option value="">Select Model</option>
                        <!-- Model options will be populated by JavaScript -->
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="year" class="form-label">Year:</label>
                    <input type="number" id="year" name="year" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="price_min" class="form-label">Min Price:</label>
                    <input type="number" id="price_min" name="price_min" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label for="price_max" class="form-label">Max Price:</label>
                    <input type="number" id="price_max" name="price_max" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <!--Then eto yung sa buy na forms na nadagdag ko-->
                    <label for="location" class="form-label">Location:</label>
                    <select class="form-control" id="location" name="location">
                        <option value="">Select Location</option>
                        <option value="Abra">Abra</option>
                        <option value="Agusan del Norte">Agusan del Norte</option>
                        <option value="Agusan del Sur">Agusan del Sur</option>
                        <option value="Aklan">Aklan</option>
                        <option value="Albay">Albay</option>
                        <option value="Antique">Antique</option>
                        <option value="Apayao">Apayao</option>
                        <option value="Aurora">Aurora</option>
                        <option value="Basilan">Basilan</option>
                        <option value="Bataan">Bataan</option>
                        <option value="Batanes">Batanes</option>
                        <option value="Batangas">Batangas</option>
                        <option value="Benguet">Benguet</option>
                        <option value="Biliran">Biliran</option>
                        <option value="Bohol">Bohol</option>
                        <option value="Bukidnon">Bukidnon</option>
                        <option value="Bulacan">Bulacan</option>
                        <option value="Cagayan">Cagayan</option>
                        <option value="Camarines Norte">Camarines Norte</option>
                        <option value="Camarines Sur">Camarines Sur</option>
                        <option value="Camiguin">Camiguin</option>
                        <option value="Capiz">Capiz</option>
                        <option value="Catanduanes">Catanduanes</option>
                        <option value="Cavite">Cavite</option>
                        <option value="Cebu">Cebu</option>
                        <option value="Cotabato">Cotabato</option>
                        <option value="Davao de Oro">Davao de Oro</option>
                        <option value="Davao del Norte">Davao del Norte</option>
                        <option value="Davao del Sur">Davao del Sur</option>
                        <option value="Davao Occidental">Davao Occidental</option>
                        <option value="Davao Oriental">Davao Oriental</option>
                        <option value="Dinagat Islands">Dinagat Islands</option>
                        <option value="Eastern Samar">Eastern Samar</option>
                        <option value="Guimaras">Guimaras</option>
                        <option value="Ifugao">Ifugao</option>
                        <option value="Ilocos Norte">Ilocos Norte</option>
                        <option value="Ilocos Sur">Ilocos Sur</option>
                        <option value="Iloilo">Iloilo</option>
                        <option value="Isabela">Isabela</option>
                        <option value="Kalinga">Kalinga</option>
                        <option value="La Union">La Union</option>
                        <option value="Laguna">Laguna</option>
                        <option value="Lanao del Norte">Lanao del Norte</option>
                        <option value="Lanao del Sur">Lanao del Sur</option>
                        <option value="Leyte">Leyte</option>
                        <option value="Maguindanao del Norte">Maguindanao del Norte</option>
                        <option value="Maguindanao del Sur">Maguindanao del Sur</option>
                        <option value="Marinduque">Marinduque</option>
                        <option value="Masbate">Masbate</option>
                        <option value="Metro Manila">Metro Manila</option>
                        <option value="Misamis Occidental">Misamis Occidental</option>
                        <option value="Misamis Oriental">Misamis Oriental</option>
                        <option value="Mountain Province">Mountain Province</option>
                        <option value="Negros Occidental">Negros Occidental</option>
                        <option value="Negros Oriental">Negros Oriental</option>
                        <option value="Northern Samar">Northern Samar</option>
                        <option value="Nueva Ecija">Nueva Ecija</option>
                        <option value="Nueva Vizcaya">Nueva Vizcaya</option>
                        <option value="Occidental Mindoro">Occidental Mindoro</option>
                        <option value="Oriental Mindoro">Oriental Mindoro</option>
                        <option value="Palawan">Palawan</option>
                        <option value="Pampanga">Pampanga</option>
                        <option value="Pangasinan">Pangasinan</option>
                        <option value="Quezon">Quezon</option>
                        <option value="Quirino">Quirino</option>
                        <option value="Rizal">Rizal</option>
                        <option value="Romblon">Romblon</option>
                        <option value="Samar">Samar</option>
                        <option value="Sarangani">Sarangani</option>
                        <option value="Siquijor">Siquijor</option>
                        <option value="Sorsogon">Sorsogon</option>
                        <option value="South Cotabato">South Cotabato</option>
                        <option value="Southern Leyte">Southern Leyte</option>
                        <option value="Sultan Kudarat">Sultan Kudarat</option>
                        <option value="Sulu">Sulu</option>
                        <option value="Surigao del Norte">Surigao del Norte</option>
                        <option value="Surigao del Sur">Surigao del Sur</option>
                        <option value="Tarlac">Tarlac</option>
                        <option value="Tawi-Tawi">Tawi-Tawi</option>
                        <option value="Zambales">Zambales</option>
                        <option value="Zamboanga del Norte">Zamboanga del Norte</option>
                        <option value="Zamboanga del Sur">Zamboanga del Sur</option>
                        <option value="Zamboanga Sibugay">Zamboanga Sibugay</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label d-block">&nbsp;</label>
                    <button type="submit" name="search" value="Search" class="searchButton">Search</button>
                </div>
            </div>
        </form>

        <div class="row mt-4">
            <?php if (empty($results)) : ?>
                <p>No listings found.</p>
            <?php else : ?>
                <?php foreach ($results as $result) : ?>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <img src="<?php echo htmlspecialchars($result['file_path']); ?>" class="card-img-top" alt="..." style="width: 100%; max-width: 900px; /* Fixed width */ height: auto;">
                            <div class="card-body">
                                <h3 class="card-title" style="margin: 10px 0; text-align: center;"><?php echo htmlspecialchars($result['year'] . ' ' . $result['make'] . ' ' . $result['model']); ?></h3>
                                <p class="price" style="margin: 5px 0; font-size: 1.4em; color: green; text-align: center;">PHP <?php echo htmlspecialchars($result['price']); ?></p>
                                <p class="info" style="margin: 5px 0; font-size: 1em; text-align: center;"><?php echo htmlspecialchars($result['mileage'] . ' mi | ' . $result['horsepower'] . ' hp  | ' . $result['engine']); ?></p>
                                <p class="info" style="margin: 5px 0; font-size: 1em; text-align: center;"><?php echo htmlspecialchars($result['location']); ?></p>
                                <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transactionModal" data-listing-id="<?php echo htmlspecialchars($result['id']); ?>">Buy Now</button> -->
                                <center><a href="vehicle_detail.php?id=<?php echo htmlspecialchars($result['id']); ?>" class="button">View Details</a></center>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <section class="sell-your-car">
        <div class="content-wrapper">
            <div class="text-content">
                <h1>Find Your Match on Wheels</h1>
                <p>Compare multiple offers in one place, and find your best price.</p>
            </div>
            <div class="car-image">
                <img src="img/car3.png" alt="Car Image">
            </div>
        </div>
    </section>

    <!--footer-->
    <footer>
        <div class="footer-top">
            <div class="connect">
                <p>Connect with Us</p>
                <div class="social-icons">
                    <a href="#"><i class='bx bxl-facebook-circle'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-pinterest'></i></a>
                    <a href="#"><i class='bx bxl-youtube'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-linkedin'></i></a>
                </div>
            </div>
            <div class="newsletter">
                <p>Serving Grand Deals for Great Customers</p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="column">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">Our Team</a></li>
                </ul>
            </div>
            <div class="column">
                <h4>Terms</h4>
                <ul>
                    <li><a href="#">Terms of Use</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="column">
                <h4>Help</h4>
                <ul>
                    <li><a href="#">Help</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <script>
        const makeSelect = document.getElementById("make");
        const modelSelect = document.getElementById("model");
        const bodyStyleSelect = document.getElementById("body_style");

        const modelsByMakeAndBodyStyle = {
            "Honda": {
                "Sedan": ["Accord", "Civic", "Insight"],
                "SUV": ["CR-V", "Pilot", "Passport"],
                "Hatchback": ["Fit"],
                "Coupe": ["Civic Coupe"],
                "Minivan": ["Odyssey"],
            },
            "Toyota": {
                "Sedan": ["Corolla", "Camry", "Avalon"],
                "SUV": ["RAV4", "Highlander", "4Runner"],
                "Pickup Truck": ["Tacoma", "Tundra"],
                "Coupe": ["86", "Supra"],
                "Micro": ["Wigo"],
                "Minivan": ["Sienna", "Previa"],
                "Wagon": ["Corolla Touring Sports"]
            },
            "Nissan": {
                "Sedan": ["Altima", "Sentra", "Maxima"],
                "SUV": ["Rogue", "Murano", "Pathfinder"],
                "Pickup Truck": ["Frontier", "Titan"],
                "Coupe": ["370Z"],
                "Camper Van": ["NV"],
                "Van": ["NV"],
            },
            "Mercedes-Benz": {
                "Sedan": ["C-Class", "E-Class", "S-Class", "A-Class"],
                "SUV": ["GLA", "GLC", "GLE", "GLS"],
                "Coupe": ["C-Class Coupe", "E-Class Coupe"],
                "Convertible": ["SL", "SLC"],
                "Camper Van": ["Sprinter"],
                "Van": ["Sprinter", "Metris"],
                "Wagon": ["E-Class Wagon"],
            },
            "BMW": {
                "Sedan": ["3 Series", "5 Series", "7 Series", "2 Series"],
                "SUV": ["X1", "X3", "X5", "X7"],
                "Coupe": ["4 Series", "8 Series"],
                "Convertible": ["Z4"],
                "Wagon": ["3 Series Touring", "5 Series Touring"],
            },
            "Audi": {
                "Sedan": ["A3", "A4", "A6", "A8"],
                "SUV": ["Q3", "Q5", "Q7", "Q8"],
                "Coupe": ["TT", "R8"],
                "Convertible": ["A5 Cabriolet"],
                "Wagon": ["A4 Allroad", "A6 Allroad"],
            },
            "Chevrolet": {
                "Sedan": ["Cruze", "Malibu", "Impala"],
                "SUV": ["Equinox", "Tahoe", "Suburban"],
                "Pickup Truck": ["Colorado", "Silverado"],
                "Coupe": ["Camaro", "Corvette"],
                "Van": ["Express"],
            },
            "Ford": {
                "Sedan": ["Focus", "Fusion", "Taurus"],
                "SUV": ["Escape", "Edge", "Explorer", "Expedition"],
                "Pickup Truck": ["Ranger", "F-150", "F-250"],
                "Coupe": ["Mustang"],
                "Camper Van": ["Transit"],
                "Van": ["Transit", "Transit Connect"],
            },
            "Lexus": {
                "Sedan": ["IS", "ES", "GS", "LS"],
                "SUV": ["RX", "NX", "GX", "LX"],
                "Coupe": ["RC", "LC"],
                "Convertible": ["LC Convertible"]
            },
            "Mazda": {
                "Sedan": ["Mazda3", "Mazda6"],
                "SUV": ["CX-3", "CX-5", "CX-9"],
                "Hatchback": ["Mazda3 Hatchback"],
                "Convertible": ["MX-5 Miata"]
            },
            "Hyundai": {
                "Sedan": ["Elantra", "Sonata", "Accent"],
                "SUV": ["Santa Fe", "Tucson", "Palisade"],
                "Hatchback": ["Veloster"],
                "Coupe": ["Genesis Coupe"],
                "Micro": ["i10", "Eon"],
                "Van": ["Staria", "H-1"],
            },
            "Kia": {
                "Sedan": ["Forte", "Optima", "Stinger"],
                "SUV": ["Soul", "Sportage", "Sorento"],
                "Hatchback": ["Rio"],
                "Minivan": ["Sedona"],
                "Micro": ["Picanto"],
            },
            "Volkswagen": {
                "Sedan": ["Jetta", "Passat", "Arteon"],
                "SUV": ["Tiguan", "Atlas", "Taos"],
                "Hatchback": ["Golf", "Golf GTI"],
                "Convertible": ["Beetle Convertible"],
                "Camper Van": ["California", "Transporter"],
                "Van": ["Crafter", "Transporter"],
                "Wagon": ["Golf Alltrack", "Passat Wagon"],
            },
            "Subaru": {
                "Sedan": ["Impreza", "Legacy", "WRX"],
                "SUV": ["Forester", "Outback", "Ascent"],
                "Hatchback": ["Impreza Hatchback"],
                "Coupe": ["BRZ"],
                "Wagon": ["Outback", "Levorg"],
            },
            "Jeep": {
                "Jeep": ["Wrangler",
                    "Cherokee",
                    "Grand Cherokee",
                    "Renegade",
                    "Compass"
                ],
            },
            "Suzuki": {
                "Micro": ["Alto", "Celerio"]
            },
            "Mitsubishi": {
                "Micro": ["Mirage"]
            },
            "Volvo": {
                "Wagon": ["V60", "V90"]
            },

        };

        function populateMakes() {
            const selectedBodyStyle = bodyStyleSelect.value;
            makeSelect.innerHTML = '<option value="">Select Make</option>';
            modelSelect.innerHTML = '<option value="">Select Model</option>';

            const makesWithBodyStyle = Object.keys(modelsByMakeAndBodyStyle).filter(make =>
                modelsByMakeAndBodyStyle[make][selectedBodyStyle]
            );

            makesWithBodyStyle.forEach(make => {
                const option = document.createElement("option");
                option.value = make;
                option.textContent = make;
                makeSelect.appendChild(option);
            });

            if (makesWithBodyStyle.length === 0) {
                const option = document.createElement("option");
                option.value = "";
                option.textContent = "No make for this body style";
                makeSelect.appendChild(option);
            }
        }

        function populateModels() {
            const selectedMake = makeSelect.value;
            const selectedBodyStyle = bodyStyleSelect.value;
            modelSelect.innerHTML = '<option value="">Select Model</option>';

            if (selectedMake && selectedBodyStyle && modelsByMakeAndBodyStyle[selectedMake] && modelsByMakeAndBodyStyle[selectedMake][selectedBodyStyle]) {
                const models = modelsByMakeAndBodyStyle[selectedMake][selectedBodyStyle];
                if (models.length > 0) {
                    models.forEach(model => {
                        const option = document.createElement("option");
                        option.value = model;
                        option.textContent = model;
                        modelSelect.appendChild(option);
                    });
                } else {
                    const option = document.createElement("option");
                    option.value = "";
                    option.textContent = "No model for this body style";
                    modelSelect.appendChild(option);
                }
            } else {
                const option = document.createElement("option");
                option.value = "";
                option.textContent = "No model for this body style";
                modelSelect.appendChild(option);
            }
        }

        bodyStyleSelect.addEventListener("change", () => {
            populateMakes();
            populateModels();
        });

        makeSelect.addEventListener("change", populateModels);
    </script>
    <script>
        document.getElementById('logout').addEventListener('click', function() {
            // Create a form element
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = 'logout.php'; // URL for logout handling

            //
            // Append the form to the body and submit it
            document.body.appendChild(form);
            form.submit();
        });
    </script>
</body>

</html>