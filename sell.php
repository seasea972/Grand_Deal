<?php
require 'db_con.php';
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrandDeal</title>
    <link rel="stylesheet" href="bns.css">
    <link rel="stylesheet" type="text/css" href="footer.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
        }

        .product {
            border: 1px solid #ddd;
            padding: 20px;
            margin: 20px 0;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .product-photos img {
            max-width: 100px;
            margin: 5px;
        }

        .upload-section {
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

        .searchButton {
            padding: 10px;
            background-color: #11212d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 420px;
        }

        .searchButton:hover {
            background-color: #84a3bb;
        }
    </style>
</head>

<body>
    <!-- Seller Information Modal -->
    <div class="modal fade" id="sellerInfoModal" tabindex="-1" aria-labelledby="sellerInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sellerInfoModalLabel">Important Information for Seller</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>Documents to Provide:</h6>
                    <ol>
                        <li><strong>Deed of Sale</strong>
                            <p>This is a legal document that transfers ownership from the seller to the buyer. It should be at least 2 copies or more, notarized and include details such as the names of the buyer and seller, the purchase price, and a description of the vehicle (make, model, year, color, chassis number, engine number).</p>
                        </li>
                        <li><strong>Original Certificate of Registration (CR)</strong>
                            <p>This document proves that the vehicle is registered with the Land Transportation Office (LTO).</p>
                        </li>
                        <li><strong>Original Official Receipt (OR) of Registration</strong>
                            <p>This is the receipt from the LTO showing that the registration fees have been paid.</p>
                        </li>
                        <li><strong>Latest Official Receipt of Payment for the Motor Vehicle User’s Charge (MVUC)</strong>
                            <p>Also known as the road user’s tax, this receipt shows that the road tax has been paid.</p>
                        </li>
                        <li><strong>Photocopies of Valid Identification Documents</strong>
                            <p>The seller should provide photocopies of valid IDs (e.g., driver’s license, passport) to verify their identity.</p>
                        </li>
                        <li><strong>Emission Test Certificate</strong>
                            <p>A certificate proving that the vehicle has passed the emission test, which is required for registration.</p>
                        </li>
                        <li><strong>PNP-HPG Clearance</strong>
                            <p>Philippine National Police - Highway Patrol Group clearance to ensure that the vehicle is not stolen and has no legal encumbrances.</p>
                        </li>
                        <li><strong>Insurance Documents</strong>
                            <p>If the vehicle has an existing comprehensive insurance policy, provide the documents and discuss the possibility of transferring the policy to the buyer.</p>
                        </li>
                        <li><strong>Service and Maintenance Records</strong>
                            <p>Providing service and maintenance records can increase buyer confidence in the condition of the vehicle.</p>
                        </li>
                        <li><strong>Manual and Spare Key</strong>
                            <p>The original manual and any spare keys should be handed over to the buyer.</p>
                        </li>
                    </ol>

                    <h6>Information to Provide:</h6>
                    <ol>
                        <li><strong>Vehicle History</strong>
                            <p>Disclose any past accidents, major repairs, or modifications done to the vehicle.</p>
                        </li>
                        <li><strong>Outstanding Loans or Liens</strong>
                            <p>Inform the buyer if there are any outstanding loans or financial encumbrances on the vehicle.</p>
                        </li>
                        <li><strong>Registration Validity</strong>
                            <p>Inform the buyer of the expiration date of the current registration.</p>
                        </li>
                        <li><strong>Vehicle Identification Number (VIN)</strong>
                            <p>Ensure the buyer cross-checks the VIN on the car with the one on the documents to verify they match.</p>
                        </li>
                        <li><strong>Warranty</strong>
                            <p>If the vehicle is still under warranty, explain what is covered and provide any necessary documents.</p>
                        </li>
                        <li><strong>Fines or Penalties</strong>
                            <p>Make sure there are no outstanding traffic fines or penalties associated with the vehicle and inform the buyer accordingly.</p>
                        </li>
                    </ol>

                    <h6>Steps to Follow:</h6>
                    <ol>
                        <li><strong>Prepare and Notarize the Deed of Sale</strong>
                            <p>Ensure that the Deed of Sale is complete, accurate, and notarized.</p>
                        </li>
                        <li><strong>Settle All Outstanding Fees</strong>
                            <p>Pay any remaining fines, penalties, or fees related to the vehicle.</p>
                        </li>
                        <li><strong>Coordinate with the Buyer</strong>
                            <p>Ensure all necessary documents are ready and coordinate with the buyer for a smooth handover.</p>
                        </li>
                        <li><strong>Secure PNP-HPG Clearance</strong>
                            <p>Obtain the necessary clearance from the Philippine National Police - Highway Patrol Group.</p>
                        </li>
                        <li><strong>Cancel Insurance Policy (if applicable)</strong>
                            <p>Inform your insurance company about the sale and cancel the existing policy, if applicable.</p>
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
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px; color: #0183c0;"><strong>Sell</strong></a>';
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
        <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-img active">
                    <img src="img/sellnow.png" class="d-block w-100" alt="Sell Now">
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="img-text text-center">
            <h2>Upload the Details About<br>Your Vehicle</h2>
            <h3>Follow the Steps Below</h3>
        </div>
    </section>

    <div class="fun-facts py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-4">
                    <div class="counter">
                        <h2><strong>01</strong></h2>
                        <p class="count-text">Enter the details<br> of your vehicle</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="counter">
                        <h2><strong>02</strong></h2>
                        <p class="count-text">Enter your vehicle's<br> description</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="counter">
                        <h2><strong>03</strong></h2>
                        <p class="count-text">Upload the photos<br> of your vehicle</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="upload-section">
        <div class="container py-5">
            <h3 class="text-center mb-4" style="
            font-size: 2.5rem; /* Adjust this value to make the label larger or smaller */
            font-weight: bold; /* Optional: To make the label bold */
        ">Upload Vehicle Details</h3>
            <!-- 'i' button to trigger modal -->
            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#sellerInfoModal">
                <i style="font-size:24px" class="fa">&#xf05a;</i>
            </button>
            <label for="">Note: Click for important information!</label>

            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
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
                        <select id="make" name="make" class="form-select" required>
                            <option value="">Select Make</option>
                            <!-- Make options will be populated by JavaScript -->
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="model" class="form-label">Model:</label>
                        <select id="model" name="model" class="form-select" required>
                            <option value="">Select Model</option>
                            <!-- Model options will be populated by JavaScript -->
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="year" class="form-label">Year</label>
                        <select id="year" name="year" class="form-select" required>
                            <option value="">Select Year</option>
                            <?php
                            // Assuming you want years from 2000 to the current year
                            $currentYear = date("Y");
                            for ($i = 1950; $i <= $currentYear; $i++) {
                                echo "<option value=\"$i\">$i</option>";
                            }
                            ?>
                        </select>

                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="price" class="form-label">Price:</label>
                        <input type="number" id="price" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="location" class="form-label">Product Location</label>
                        <select class="form-select" id="location" name="location" required>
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
                        <label for="municipality" class="form-label">Municipality</label>
                        <select class="form-select" id="municipality" name="municipality" required>
                            <option value="">Select Municipality</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="mileage" class="form-label">Mileage</label>
                        <input type="number" id="mileage" name="mileage" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="fuel" class="form-label">Fuel:</label>
                        <select id="fuel" name="fuel" class="form-select" required>
                            <option value="">Select Fuel</option>
                            <option value="Gasoline">Gasoline</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Electric">Electric</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="transmission" class="form-label">Transmission:</label>
                        <select id="transmission" name="transmission" class="form-select" required>
                            <option value="">Select Transmission</option>
                            <option value="Automatic">Automatic</option>
                            <option value="Manual">Manual</option>
                            <option value="Semi-Automatic">Semi-Automatic</option>
                            <option value="CVT">CVT</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="engine" class="form-label">Engine:</label>
                        <select id="engine" name="engine" class="form-select" required>
                            <option value="">Select Engine</option>
                            <option value="I3">I3</option>
                            <option value="I4">I4</option>
                            <option value="I5">I5</option>
                            <option value="I6">I6</option>
                            <option value="V4">V4</option>
                            <option value="V6">V6</option>
                            <option value="V8">V8</option>
                            <option value="V10">V10</option>
                            <option value="V12">V12</option>
                            <option value="V16">V16</option>
                            <option value="W8">W8</option>
                            <option value="W12">W12</option>
                            <option value="W16">W16</option>
                            <option value="Flat-4 (Boxer-4)">Flat-4 (Boxer-4)</option>
                            <option value="Flat-6 (Boxer-6)">Flat-6 (Boxer-6)</option>
                            <option value="Electric Motor">Electric Motor</option>
                            <option value="Hybrid">Hybrid</option>
                            <option value="Turbocharged I4">Turbocharged I4</option>
                            <option value="Supercharged V6">Supercharged V6</option>
                            <option value="Rotary">Rotary</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="engine_size" class="form-label">Engine size:</label>
                        <select id="engine_size" name="engine_size" class="form-select" required>
                            <option value="">Select Engine Size</option>
                            <option value="50cc">50cc</option>
                            <option value="100cc">100cc</option>
                            <option value="110cc">110cc</option>
                            <option value="115cc">115cc</option>
                            <option value="125cc">125cc</option>
                            <option value="200cc">200cc</option>
                            <option value="250cc">250cc</option>
                            <option value="300cc">300cc</option>
                            <option value="400cc">400cc</option>
                            <option value="450cc">450cc</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="horsepower" class="form-label">Horsepower</label>
                        <input type="number" id="horsepower" name="horsepower" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="interior_color" class="form-label">Interior Color:</label>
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
                    <div class="col-md-4 mb-3">
                        <label for="exterior_color" class="form-label">Exterior Color:</label>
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
                    <div class="col-md-4 mb-3">
                        <label for="condition" class="form-label">Condition:</label>
                        <select id="condition" name="condition" class="form-select" required>
                            <option value="">Select Condition</option>
                            <option value="New">New</option>
                            <option value="Used">Used</option>
                            <option value="Certified Pre-Owned">Certified Pre-Owned</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="owners" class="form-label">Number of Owners:</label>
                        <select id="owners" name="owners" class="form-select" required>
                            <option value="">Select Number of Owners</option>
                            <?php
                            for ($i = 1; $i <= 100; $i++) {
                                echo "<option value=\"$i\">$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Description:</label>
                        <textarea id="description" name="description" rows="5" class="form-control" required></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="photos" class="form-label">Photos:</label>
                        <input type="file" id="photos" name="photos[]" class="form-control" multiple required>
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="searchButton">Submit</button>
                </div>
            </form>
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
        const municipalities = {
            "Abra": ["Bangued", "Boliney", "Bucay", "Bucloc", "Daguioman", "Danglas", "Dolores", "La Paz", "Lacub", "Lagangilang", "Lagayan", "Langiden", "Licuan-Baay", "Luba", "Malibcong", "Manabo", "Peñarrubia", "Pidigan", "Pilar", "Sallapadan", "San Isidro", "San Juan", "San Quintin", "Tayum", "Tineg", "Tubo", "Villaviciosa"],
            "Agusan del Norte": ["Buenavista", "Butuan", "Cabadbaran", "Carmen", "Jabonga", "Kitcharao", "Las Nieves", "Magallanes", "Nasipit", "Remedios T. Romualdez", "Santiago", "Tubay"],
            "Agusan del Sur": ["Bayugan", "Bunawan", "Esperanza", "La Paz", "Loreto", "Prosperidad", "Rosario", "San Francisco", "San Luis", "Santa Josefa", "Sibagat", "Talacogon", "Trento", "Veruela"],
            "Aklan": ["Altavas", "Balete", "Banga", "Batan", "Buruanga", "Ibajay", "Kalibo", "Lezo", "Libacao", "Madalag", "Makato", "Malay", "Malinao", "Nabas", "New Washington", "Numancia", "Tangalan"],
            "Albay": ["Bacacay", "Camalig", "Daraga", "Guinobatan", "Jovellar", "Legazpi", "Libon", "Ligao", "Malilipot", "Malinao", "Manito", "Oas", "Pio Duran", "Polangui", "Rapu-Rapu", "Santo Domingo", "Tabaco", "Tiwi"],
            "Antique": ["Anini-y", "Barbaza", "Belison", "Bugasong", "Caluya", "Culasi", "Hamtic", "Laua-an", "Libertad", "Pandan", "Patnongon", "San Jose", "San Remigio", "Sebaste", "Sibalom", "Tibiao", "Tobias Fornier", "Valderrama"],
            "Apayao": ["Calanasan", "Conner", "Flora", "Kabugao", "Luna", "Pudtol", "Santa Marcela"],
            "Aurora": ["Baler", "Casiguran", "Dilasag", "Dinalungan", "Dingalan", "Dipaculao", "Maria Aurora", "San Luis"],
            "Basilan": ["Akbar", "Al-Barka", "Hadji Mohammad Ajul", "Hadji Muhtamad", "Isabela City", "Lamitan", "Lantawan", "Maluso", "Sumisip", "Tabuan-Lasa", "Tipo-Tipo", "Tuburan", "Ungkaya Pukan"],
            "Bataan": ["Abucay", "Bagac", "Balanga", "Dinalupihan", "Hermosa", "Limay", "Mariveles", "Morong", "Orani", "Orion", "Pilar", "Samal"],
            "Batanes": ["Basco", "Itbayat", "Ivana", "Mahatao", "Sabtang", "Uyugan"],
            "Batangas": ["Agoncillo", "Alitagtag", "Balayan", "Balete", "Bauan", "Calaca", "Calatagan", "Cuenca", "Ibaan", "Laurel", "Lemery", "Lian", "Lipa", "Lobo", "Mabini", "Malvar", "Mataasnakahoy", "Nasugbu", "Padre Garcia", "Rosario", "San Jose", "San Juan", "San Luis", "San Nicolas", "San Pascual", "Santa Teresita", "Santo Tomas", "Taal", "Talisay", "Tanauan", "Taysan", "Tingloy", "Tuy"],
            "Benguet": ["Atok", "Baguio", "Bakun", "Bokod", "Buguias", "Itogon", "Kabayan", "Kapangan", "Kibungan", "La Trinidad", "Mankayan", "Sablan", "Tuba", "Tublay"],
            "Biliran": ["Almeria", "Biliran", "Cabucgayan", "Caibiran", "Culaba", "Kawayan", "Maripipi", "Naval"],
            "Bohol": ["Alburquerque", "Alicia", "Anda", "Antequera", "Baclayon", "Balilihan", "Batuan", "Bien Unido", "Bilar", "Buenavista", "Calape", "Candijay", "Carmen", "Catigbian", "Clarin", "Corella", "Cortes", "Dagohoy", "Danao", "Dauis", "Dimiao", "Duero", "Garcia Hernandez", "Guindulman", "Inabanga", "Jagna", "Lila", "Loay", "Loboc", "Loon", "Mabini", "Maribojoc", "Panglao", "Pilar", "Pres. Carlos P. Garcia", "Sagbayan", "San Isidro", "San Miguel", "Sevilla", "Sierra Bullones", "Sikatuna", "Tagbilaran", "Talibon", "Trinidad", "Tubigon", "Ubay", "Valencia"],
            "Bukidnon": ["Baungon", "Cabanglasan", "Damulog", "Dangcagan", "Don Carlos", "Impasugong", "Kadingilan", "Kalilangan", "Kibawe", "Kitaotao", "Lantapan", "Libona", "Malaybalay", "Malitbog", "Manolo Fortich", "Maramag", "Pangantucan", "Quezon", "San Fernando", "Sumilao", "Talakag", "Valencia"],
            "Bulacan": ["Angat", "Balagtas", "Baliuag", "Bocaue", "Bulacan", "Bustos", "Calumpit", "Doña Remedios Trinidad", "Guiguinto", "Hagonoy", "Malolos", "Marilao", "Meycauayan", "Norzagaray", "Obando", "Pandi", "Paombong", "Plaridel", "Pulilan", "San Ildefonso", "San Jose del Monte", "San Miguel", "San Rafael", "Santa Maria"],
            "Cagayan": ["Abulug", "Alcala", "Allacapan", "Amulung", "Aparri", "Baggao", "Ballesteros", "Buguey", "Calayan", "Camalaniugan", "Claveria", "Enrile", "Gattaran", "Gonzaga", "Iguig", "Lal-lo", "Lasam", "Pamplona", "Peñablanca", "Piat", "Rizal", "Sanchez-Mira", "Santa Ana", "Santa Praxedes", "Santa Teresita", "Santo Niño", "Solana", "Tuao", "Tuguegarao City"],
            "Camarines Norte": ["Basud", "Capalonga", "Daet", "Jose Panganiban", "Labo", "Mercedes", "Paracale", "San Lorenzo Ruiz", "San Vicente", "Santa Elena", "Talisay", "Vinzons"],
            "Camarines Sur": ["Baao", "Balatan", "Bato", "Bombon", "Buhi", "Bula", "Cabusao", "Calabanga", "Camaligan", "Canaman", "Caramoan", "Del Gallego", "Gainza", "Garchitorena", "Goa", "Iriga", "Lagonoy", "Libmanan", "Lupi", "Magarao", "Milaor", "Minalabac", "Nabua", "Ocampo", "Pamplona", "Pasacao", "Pili", "Presentacion", "Ragay", "Sagnay", "San Fernando", "San Jose", "Sipocot", "Siruma", "Tigaon", "Tinambac"],
            "Camiguin": ["Catarman", "Guinsiliban", "Mahinog", "Mambajao", "Sagay"],
            "Capiz": ["Cuartero", "Dao", "Dumalag", "Dumarao", "Ivisan", "Jamindan", "Ma-ayon", "Mambusao", "Panay", "Panitan", "Pilar", "Pontevedra", "President Roxas", "Roxas City", "Sapian", "Sigma", "Tapaz"],
            "Catanduanes": ["Bagamanoc", "Baras", "Bato", "Caramoran", "Gigmoto", "Pandan", "Panganiban", "San Andres", "San Miguel", "Viga", "Virac"],
            "Cavite": ["Alfonso", "Amadeo", "Bacoor", "Carmona", "Cavite City", "Dasmarinas", "General Emilio Aguinaldo", "General Mariano Alvarez", "General Trias", "Imus", "Indang", "Kawit", "Magallanes", "Maragondon", "Mendez", "Naic", "Noveleta", "Rosario", "Silang", "Tagaytay", "Tanza", "Ternate", "Trece Martires City"],
            "Cebu": ["Alcantara", "Alcoy", "Alegria", "Aloguinsan", "Argao", "Asturias", "Badian", "Balamban", "Bantayan", "Barili", "Bogo", "Boljoon", "Borbon", "Carcar", "Carmen", "Catmon", "Cebu City", "Compostela", "Consolacion", "Cordova", "Daanbantayan", "Dalaguete", "Danao City", "Dumanjug", "Ginatilan", "Lapu-Lapu City", "Liloan", "Madridejos", "Malabuyoc", "Mandaue City", "Medellin", "Minglanilla", "Moalboal", "Naga", "Oslob", "Pilar", "Pinamungajan", "Poro", "Ronda", "Samboan", "San Fernando", "San Francisco", "San Remigio", "Santa Fe", "Santander", "Sibonga", "Sogod", "Tabogon", "Tabuelan", "Talisay", "Toledo City", "Tuburan", "Tudela"],
            "Cotabato": ["Alamada", "Aleosan", "Antipas", "Arakan", "Banisilan", "Carmen", "Kabacan", "Kidapawan", "Libungan", "M'lang", "Magpet", "Makilala", "Matalam", "Midsayap", "Pigcawayan", "Pikit", "President Roxas", "Tulunan"],
            "Davao de Oro": ["Compostela", "Laak", "Mabini", "Maco", "Maragusan", "Mawab", "Monkayo", "Montevista", "Nabunturan", "New Bataan", "Pantukan"],
            "Davao del Norte": ["Asuncion", "Braulio E. Dujali", "Carmen", "Kapalong", "New Corella", "Panabo", "Samal", "San Isidro", "Santo Tomas", "Tagum City", "Talaingod"],
            "Davao del Sur": ["Bansalan", "Davao City", "Digos City", "Hagonoy", "Kiblawan", "Magsaysay", "Malalag", "Matanao", "Padada", "Santa Cruz", "Sulop"],
            "Davao Occidental": ["Don Marcelino", "Jose Abad Santos", "Malita", "Santa Maria", "Sarangani"],
            "Davao Oriental": ["Baganga", "Banaybanay", "Boston", "Caraga", "Cateel", "Governor Generoso", "Lupon", "Manay", "Mati City", "San Isidro", "Tarragona"],
            "Dinagat Islands": ["Basilisa", "Cagdianao", "Dinagat", "Libjo", "Loreto", "San Jose", "Tubajon"],
            "Eastern Samar": ["Arteche", "Balangiga", "Balangkayan", "Borongan", "Can-avid", "Dolores", "General MacArthur", "Giporlos", "Guiuan", "Hernani", "Jipapad", "Lawaan", "Llorente", "Maslog", "Maydolong", "Mercedes", "Oras", "Quinapondan", "Salcedo", "San Julian", "San Policarpo", "Sulat", "Taft"],
            "Guimaras": ["Buenavista", "Jordan", "Nueva Valencia", "San Lorenzo", "Sibunag"],
            "Ifugao": ["Aguinaldo", "Alfonso Lista", "Asipulo", "Banaue", "Hingyon", "Hungduan", "Kiangan", "Lagawe", "Lamut", "Mayoyao", "Tinoc"],
            "Ilocos Norte": ["Adams", "Badoc", "Bangui", "Banna", "Batac", "Burgos", "Carasi", "Currimao", "Dingras", "Dumalneg", "Marcos", "Nueva Era", "Pagudpud", "Paoay", "Pasuquin", "Piddig", "Pinili", "San Nicolas", "Sarrat", "Solsona", "Vintar"],
            "Ilocos Sur": ["Alilem", "Banayoyo", "Bantay", "Burgos", "Cabugao", "Candon", "Caoayan", "Cervantes", "Galimuyod", "Gregorio del Pilar", "Lidlidda", "Magsingal", "Nagbukel", "Narvacan", "Quirino", "Salcedo", "San Emilio", "San Esteban", "San Ildefonso", "San Juan", "San Vicente", "Santa", "Santa Catalina", "Santa Cruz", "Santa Lucia", "Santa Maria", "Santiago", "Santo Domingo", "Sigay", "Sinait", "Sugpon", "Suyo", "Tagudin"],
            "Iloilo": ["Ajuy", "Alimodian", "Anilao", "Badiangan", "Balasan", "Banate", "Barotac Nuevo", "Barotac Viejo", "Batad", "Bingawan", "Cabatuan", "Calinog", "Carles", "Concepcion", "Dingle", "Dueñas", "Dumangas", "Estancia", "Guimbal", "Igbaras", "Iloilo City", "Janiuay", "Lambunao", "Leganes", "Lemery", "Leon", "Maasin", "Miagao", "Mina", "New Lucena", "Oton", "Pavia", "Pototan", "San Dionisio", "San Enrique", "San Joaquin", "San Miguel", "San Rafael", "Santa Barbara", "Sara", "Tigbauan", "Tubungan", "Zarraga"],
            "Isabela": ["Alicia", "Angadanan", "Aurora", "Benito Soliven", "Burgos", "Cabagan", "Cabatuan", "Cauayan", "Cordon", "Delfin Albano", "Dinapigue", "Divilacan", "Echague", "Gamu", "Ilagan", "Jones", "Luna", "Maconacon", "Mallig", "Naguilian", "Palanan", "Quezon", "Quirino", "Ramon", "Reina Mercedes", "Roxas", "San Agustin", "San Guillermo", "San Isidro", "San Manuel", "San Mariano", "San Mateo", "San Pablo", "Santa Maria", "Santiago City", "Santo Tomas", "Tumauini"],
            "Kalinga": ["Balbalan", "Lubuagan", "Pasil", "Pinukpuk", "Rizal", "Tabuk City", "Tanudan", "Tinglayan"],
            "La Union": ["Agoo", "Aringay", "Bacnotan", "Bagulin", "Balaoan", "Bangar", "Bauang", "Burgos", "Caba", "Luna", "Naguilian", "Pugo", "Rosario", "San Fernando City", "San Gabriel", "San Juan", "Santo Tomas", "Santol", "Sudipen", "Tubao"],
            "Laguna": ["Alaminos", "Bay", "Biñan", "Cabuyao", "Calamba", "Calauan", "Cavinti", "Famy", "Kalayaan", "Liliw", "Los Baños", "Luisiana", "Lumban", "Mabitac", "Magdalena", "Majayjay", "Nagcarlan", "Paete", "Pagsanjan", "Pakil", "Pangil", "Pila", "Rizal", "San Pablo", "San Pedro", "Santa Cruz", "Santa Maria", "Siniloan", "Victoria"],
            "Lanao del Norte": ["Bacolod", "Baloi", "Baroy", "Iligan", "Kapatagan", "Kauswagan", "Kolambugan", "Lala", "Linamon", "Magsaysay", "Maigo", "Matungao", "Munai", "Nunungan", "Pantao Ragat", "Pantar", "Poona Piagapo", "Salvador", "Sapad", "Sultan Naga Dimaporo", "Tagoloan", "Tangcal", "Tubod"],
            "Lanao del Sur": ["Bacolod-Kalawi", "Balabagan", "Balindong", "Bayang", "Binidayan", "Buadiposo-Buntong", "Bubong", "Butig", "Calanogas", "Ditsaan-Ramain", "Ganassi", "Kapai", "Kapatagan", "Lumba-Bayabao", "Lumbaca-Unayan", "Lumbatan", "Lumbayanague", "Madalum", "Madamba", "Maguing", "Malabang", "Marantao", "Marogong", "Masiu", "Mulondo", "Pagayawan", "Piagapo", "Poona Bayabao", "Pualas", "Saguiaran", "Sultan Dumalondong", "Picong", "Tagoloan II", "Tamparan", "Taraka", "Tubaran", "Tugaya", "Wao"],
            "Leyte": ["Abuyog", "Alangalang", "Albuera", "Babatngon", "Barugo", "Bato", "Baybay", "Burauen", "Calubian", "Capoocan", "Carigara", "Dagami", "Dulag", "Hilongos", "Hindang", "Inopacan", "Isabel", "Jaro", "Javier", "Julita", "Kananga", "La Paz", "Leyte", "MacArthur", "Mahaplag", "Matag-ob", "Matalom", "Mayorga", "Merida", "Ormoc", "Palo", "Palompon", "Pastrana", "San Isidro", "San Miguel", "Santa Fe", "Tabango", "Tabontabon", "Tacloban", "Tanauan", "Tolosa", "Tunga", "Villaba"],
            "Maguindanao del Norte": ["Barira", "Buldon", "Datu Odin Sinsuat", "Kabuntalan", "Matanog", "Northern Kabuntalan", "Parang", "Sultan Kudarat", "Sultan Mastura", "Upi"],
            "Maguindanao del Sur": ["Ampatuan", "Barira", "Buldon", "Datu Abdullah Sangki", "Datu Anggal Midtimbang", "Datu Blah T. Sinsuat", "Datu Hoffer Ampatuan", "Datu Montawal", "Datu Odin Sinsuat", "Datu Paglas", "Datu Piang", "Datu Salibo", "Datu Saudi-Ampatuan", "Datu Unsay", "General Salipada K. Pendatun", "Guindulungan", "Mamasapano", "Mangudadatu", "Pagagawan", "Pagalungan", "Paglat", "Pandag", "Rajah Buayan", "Shariff Aguak", "Shariff Saydona Mustapha", "South Upi", "Sultan Kudarat", "Sultan Mastura", "Sultan sa Barongis", "Talayan", "Talitay", "Upi"],
            "Marinduque": ["Boac", "Buenavista", "Gasan", "Mogpog", "Santa Cruz", "Torrijos"],
            "Masbate": ["Aroroy", "Baleno", "Balud", "Batuan", "Cataingan", "Cawayan", "Claveria", "Dimasalang", "Esperanza", "Mandaon", "Masbate City", "Milagros", "Mobo", "Monreal", "Palanas", "Pio V. Corpuz", "Placer", "San Fernando", "San Jacinto", "San Pascual", "Uson"],
            "Metro Manila": ["Caloocan", "Las Piñas", "Makati", "Malabon", "Mandaluyong", "Manila", "Marikina", "Muntinlupa", "Navotas", "Parañaque", "Pasay", "Pasig", "Pateros", "Quezon City", "San Juan", "Taguig", "Valenzuela"],
            "Misamis Occidental": ["Aloran", "Baliangao", "Bonifacio", "Calamba", "Clarin", "Concepcion", "Don Victoriano Chiongbian", "Jimenez", "Lopez Jaena", "Oroquieta", "Ozamiz", "Panaon", "Plaridel", "Sapang Dalaga", "Sinacaban", "Tangub", "Tudela"],
            "Misamis Oriental": ["Alubijid", "Balingasag", "Balingoan", "Binuangan", "Cagayan de Oro", "Claveria", "El Salvador", "Gingoog", "Gitagum"],
            "Occidental Mindoro": ["Abra de Ilog", "Calintaan", "Looc", "Lubang", "Magsaysay", "Mamburao", "Paluan", "Rizal", "Sablayan", "San Jose", "Santa Cruz"],
            "Oriental Mindoro": ["Baco", "Bansud", "Bongabong", "Bulalacao", "Calapan", "Gloria", "Mansalay", "Naujan", "Pinamalayan", "Pola", "Puerto Galera", "Roxas", "San Teodoro", "Socorro", "Victoria"],
            "Palawan": ["Aborlan", "Agutaya", "Araceli", "Balabac", "Bataraza", "Brooke's Point", "Busuanga", "Cagayancillo", "Coron", "Culion", "Cuyo", "Dumaran", "El Nido", "Kalayaan", "Linapacan", "Magsaysay", "Narra", "Puerto Princesa", "Quezon", "Rizal", "Roxas", "San Vicente", "Sofronio Española", "Taytay"],
            "Pampanga": ["Angeles City", "Apalit", "Arayat", "Bacolor", "Candaba", "Floridablanca", "Guagua", "Lubao", "Mabalacat", "Macabebe", "Magalang", "Masantol", "Mexico", "Minalin", "Porac", "San Fernando", "San Luis", "San Simon", "Santa Ana", "Santa Rita", "Santo Tomas", "Sasmuan"],
            "Pangasinan": ["Agno", "Aguilar", "Alcala", "Anda", "Asingan", "Balungao", "Bani", "Basista", "Bautista", "Bayambang", "Binalonan", "Binmaley", "Bolinao", "Bugallon", "Burgos", "Calasiao", "Dagupan", "Dasol", "Infanta", "Labrador", "Laoac", "Lingayen", "Mabini", "Malasiqui", "Manaoag", "Mangaldan", "Mangatarem", "Mapandan", "Natividad", "Pozzorubio", "Rosales", "San Carlos", "San Fabian", "San Jacinto", "San Manuel", "San Nicolas", "San Quintin", "Santa Barbara", "Santa Maria", "Santo Tomas", "Sison", "Sual", "Tayug", "Umingan", "Urbiztondo", "Villasis"],
            "Quezon": ["Agdangan", "Alabat", "Atimonan", "Buenavista", "Burdeos", "Calauag", "Candelaria", "Catanauan", "Dolores", "General Luna", "General Nakar", "Guinayangan", "Gumaca", "Infanta", "Jomalig", "Lopez", "Lucban", "Lucena", "Macalelon", "Mauban", "Mulanay", "Padre Burgos", "Pagbilao", "Panukulan", "Patnanungan", "Perez", "Pitogo", "Plaridel", "Polillo", "Quezon", "Real", "Sampaloc", "San Andres", "San Antonio", "San Francisco", "San Narciso", "Sariaya", "Tagkawayan", "Tiaong", "Unisan"],
            "Quirino": ["Aglipay", "Cabarroguis", "Diffun", "Maddela", "Nagtipunan", "Saguday"],
            "Rizal": ["Angono", "Antipolo", "Baras", "Binangonan", "Cainta", "Cardona", "Jalajala", "Morong", "Pililla", "Rodriguez", "San Mateo", "Tanay", "Taytay", "Teresa"],
            "Romblon": ["Alcantara", "Banton", "Cajidiocan", "Calatrava", "Concepcion", "Corcuera", "Ferrol", "Looc", "Magdiwang", "Odiongan", "Romblon", "San Agustin", "San Andres", "San Fernando", "San Jose"],
            "Samar": ["Almagro", "Basey", "Calbayog", "Calbiga", "Catbalogan", "Daram", "Gandara", "Hinabangan", "Jiabong", "Marabut", "Matuguinao", "Motiong", "Pagsanghan", "Paranas", "Pinabacdao", "San Jorge", "San Jose de Buan", "San Sebastian", "Santa Margarita", "Santa Rita", "Santo Niño", "Tagapul-an", "Talalora", "Tarangnan", "Villareal", "Zumarraga"],
            "Sarangani": ["Alabel", "Glan", "Kiamba", "Maasim", "Maitum", "Malapatan", "Malungon"],
            "Siquijor": ["Enrique Villanueva", "Larena", "Lazi", "Maria", "San Juan", "Siquijor"],
            "Sorsogon": ["Barcelona", "Bulan", "Bulusan", "Casiguran", "Castilla", "Donsol", "Gubat", "Irosin", "Juban", "Magallanes", "Matnog", "Pilar", "Prieto Diaz", "Santa Magdalena", "Sorsogon City"],
            "South Cotabato": ["Banga", "General Santos City", "Koronadal City", "Lake Sebu", "Norala", "Polomolok", "Santo Niño", "Surallah", "T'boli", "Tampakan", "Tantangan", "Tupi"],
            "Southern Leyte": ["Anahawan", "Bontoc", "Hinunangan", "Hinundayan", "Libagon", "Liloan", "Limasawa", "Maasin", "Macrohon", "Malitbog", "Padre Burgos", "Pintuyan", "Saint Bernard", "San Francisco", "San Juan", "San Ricardo", "Silago", "Sogod", "Tomas Oppus"],
            "Sultan Kudarat": ["Bagumbayan", "Columbio", "Esperanza", "Isulan", "Kalamansig", "Lambayong", "Lebak", "Lutayan", "Palimbang", "President Quirino", "Senator Ninoy Aquino"],
            "Sulu": ["Banguingui", "Hadji Panglima Tahil", "Indanan", "Jolo", "Kalingalan Caluang", "Lugus", "Luuk", "Maimbung", "Old Panamao", "Omar", "Pandami", "Panglima Estino", "Pangutaran", "Parang", "Pata", "Patikul", "Siasi", "Talipao", "Tapul", "Tongkil"],
            "Surigao del Norte": ["Alegria", "Bacuag", "Burgos", "Claver", "Dapa", "Del Carmen", "General Luna", "Gigaquit", "Mainit", "Malimono", "Pilar", "Placer", "San Benito", "San Francisco", "San Isidro", "Santa Monica", "Sison", "Socorro", "Surigao City", "Tagana-an", "Tubod"],
            "Surigao del Sur": ["Barobo", "Bayabas", "Bislig", "Cagwait", "Cantilan", "Carmen", "Carrascal", "Cortes", "Hinatuan", "Lanuza", "Lianga", "Lingig", "Madrid", "Marihatag", "San Agustin", "San Miguel", "Tagbina", "Tago", "Tandag"],
            "Tarlac": ["Anao", "Bamban", "Camiling", "Capas", "Concepcion", "Gerona", "La Paz", "Mayantoc", "Moncada", "Paniqui", "Pura", "Ramos", "San Clemente", "San Jose", "San Manuel", "Santa Ignacia", "Tarlac City", "Victoria"],
            "Tawi-Tawi": ["Bongao", "Languyan", "Mapun", "Panglima Sugala", "Sapa-Sapa", "Simunul", "Sitangkai", "South Ubian", "Tandubas", "Turtle Islands"],
            "Zambales": ["Botolan", "Cabangan", "Candelaria", "Castillejos", "Iba", "Masinloc", "Olongapo", "Palauig", "San Antonio", "San Felipe", "San Marcelino", "San Narciso", "Santa Cruz", "Subic"],
            "Zamboanga del Norte": ["Baliguian", "Godod", "Gutalac", "Jose Dalman", "Kalawit", "Katipunan", "La Libertad", "Labason", "Leon B. Postigo", "Liloy", "Manukan", "Mutia", "Piñan", "Polanco", "President Manuel A. Roxas", "Rizal", "Salug", "Sergio Osmeña Sr.", "Siayan", "Sibuco", "Sibutad", "Sindangan", "Siocon", "Sirawai", "Tampilisan"],
            "Zamboanga del Sur": ["Aurora", "Bayog", "Dimataling", "Dinas", "Dumalinao", "Dumingag", "Guipos", "Josefina", "Kumalarang", "Labangan", "Lakewood", "Lapuyan", "Mahayag", "Margosatubig", "Midsalip", "Molave", "Pagadian", "Pitogo", "Ramon Magsaysay", "San Miguel", "San Pablo", "Sominot", "Tabina", "Tambulig", "Tigbao", "Tukuran", "Vincenzo A. Sagun"],
            "Zamboanga Sibugay": ["Alicia", "Buug", "Diplahan", "Imelda", "Ipil", "Kabasalan", "Mabuhay", "Malangas", "Naga", "Olutanga", "Payao", "Roseller Lim", "Siay", "Talusan", "Titay", "Tungawan"]
            // Add other provinces and their municipalities here
        };

        function populateMunicipalities() {
            const provinceSelect = document.getElementById('location');
            const municipalitySelect = document.getElementById('municipality');
            const selectedProvince = provinceSelect.value;

            municipalitySelect.innerHTML = '<option value="">Select Municipality</option>'; // Reset municipalities

            if (selectedProvince && municipalities[selectedProvince]) {
                municipalities[selectedProvince].forEach(municipality => {
                    const option = document.createElement('option');
                    option.value = municipality;
                    option.textContent = municipality;
                    municipalitySelect.appendChild(option);
                });
            }
        }
        document.getElementById('location').addEventListener('change', populateMunicipalities);
    </script>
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
                "Hatchback": ["3 Hatchback"],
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#logout').click(function() {
                $.ajax({
                    url: 'logout.php',
                    method: 'POST',
                    success: function(response) {
                        window.location.reload();
                    }
                });
            });
        });
    </script>

</body>

</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    $body_style = filter_input(INPUT_POST, 'body_style', FILTER_SANITIZE_STRING);
    $make = filter_input(INPUT_POST, 'make', FILTER_SANITIZE_STRING);
    $model = filter_input(INPUT_POST, 'model', FILTER_SANITIZE_STRING);
    $fuel = filter_input(INPUT_POST, 'fuel', FILTER_SANITIZE_STRING);
    $transmission = filter_input(INPUT_POST, 'transmission', FILTER_SANITIZE_STRING);
    $engine = filter_input(INPUT_POST, 'engine', FILTER_SANITIZE_STRING);
    $engine_size = filter_input(INPUT_POST, 'engine_size', FILTER_SANITIZE_STRING);
    $horsepower = filter_input(INPUT_POST, 'horsepower', FILTER_VALIDATE_INT);
    $interior_color = filter_input(INPUT_POST, 'interior_color', FILTER_SANITIZE_STRING);
    $exterior_color = filter_input(INPUT_POST, 'exterior_color', FILTER_SANITIZE_STRING);
    $year = filter_input(INPUT_POST, 'year', FILTER_VALIDATE_INT);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_STRING);
    $municipality = filter_input(INPUT_POST, 'municipality', FILTER_SANITIZE_STRING);
    $mileage = filter_input(INPUT_POST, 'mileage', FILTER_VALIDATE_INT);
    $condition = filter_input(INPUT_POST, 'condition', FILTER_SANITIZE_STRING);
    $owners = filter_input(INPUT_POST, 'owners', FILTER_VALIDATE_INT);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
    $userId = $_SESSION['id']; // Assuming user ID is stored in session

    $stmt = $conn->prepare("INSERT INTO listings (user_id,body_style, make, model, fuel,transmission, engine, engine_size, horsepower,interior_color, exterior_color, year, price, location, municipality, mileage, conditions, owners, description) VALUES (?,?,?, ?, ?,?,?,?,?,?,?,?,?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('isssssssissidssssis', $userId, $body_style, $make, $model, $fuel, $transmission, $engine, $engine_size, $horsepower, $interior_color, $exterior_color, $year, $price, $location, $municipality, $mileage, $condition, $owners, $description);


    if ($stmt->execute()) {
        $listingId = $stmt->insert_id;
        $uploadedPhotos = $_FILES['photos'];

        foreach ($uploadedPhotos['tmp_name'] as $index => $tmpName) {
            if ($uploadedPhotos['error'][$index] === UPLOAD_ERR_OK) {
                $name = basename($uploadedPhotos['name'][$index]);
                $targetFile = 'uploads/' . $name;

                if (move_uploaded_file($tmpName, $targetFile)) {
                    $photoStmt = $conn->prepare("INSERT INTO photos (id,listing_id, file_path) VALUES (?,?, ?)");
                    $photoStmt->bind_param('iis', $listingId, $userId, $targetFile);
                    $photoStmt->execute();
                }
            }
        }

        echo "<script>alert('Vehicle details submitted successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>