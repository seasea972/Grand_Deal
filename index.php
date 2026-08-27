<?php
require 'db_con.php';
session_start();

$userId = isset($_SESSION['id']) ? $_SESSION['id'] : null;

// Fetch listings based on the user's login status, excluding those with 'delivered' status
if ($userId) {
    $query = "SELECT l.*, p.file_path
              FROM listings l 
              LEFT JOIN photos p ON l.id = p.id
              LEFT JOIN purchase_requests pr ON l.id = pr.vehicle_id AND pr.status = 'delivered'
              WHERE l.user_id != ? AND pr.vehicle_id IS NULL
              ORDER BY l.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $userId);
} else {
    $query = "SELECT l.*, p.file_path
              FROM listings l 
              LEFT JOIN photos p ON l.id = p.id
              LEFT JOIN purchase_requests pr ON l.id = pr.vehicle_id AND pr.status = 'delivered'
              WHERE pr.vehicle_id IS NULL
              ORDER BY l.created_at DESC";
    $stmt = $conn->prepare($query);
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
            'horsepower' => $row['horsepower'],
            'engine' => $row['engine'],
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
$query = "SELECT DISTINCT make FROM listings";
$result = $conn->query($query);

$makes = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $makes[] = $row['make'];
    }
}

$stmt->close();
$conn->close();
?>

<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" cntent="width=device-width, initial-scale=1">
    <title>GrandDeal</title>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="footer.css">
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



        /**Make */
        .container-make {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;

        }

        .tabs {
            display: flex;
            border-bottom: 1px solid #ccc;
            margin-top: 10%;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            margin-left: 8%;
        }

        .tab.active {
            border-bottom: 2px solid #000;
            font-weight: bold;
        }

        .content {
            display: none;
            padding-top: 20px;
        }

        .content.active {
            display: block;
        }

        .car-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .car-list a {
            text-decoration: none;
            color: #000;
            text-align: center;
            flex: 1 1 calc(33.333% - 20px);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .car-list a:hover {
            transform: translateY(-10px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .car-list img {
            max-width: 100%;
            height: auto;
        }

        .car-list div {
            margin-top: 10px;
            font-weight: bold;
        }

        /** */
        .slider-container {
            position: relative;
            width: 90%;
            max-width: 900px;
            overflow: hidden;
            display: flex;
            align-items: center;
            margin: auto;
        }

        .slider-wrapper {
            overflow: hidden;
            width: 100%;
        }

        .slider {
            display: flex;
            transition: transform 0.3s ease-in-out;
        }

        .card {
            min-width: 31.33%;
            box-sizing: border-box;
            padding: 10px;
            background-color: #fff;
            margin: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            text-align: center;
            font-size: 1.5rem;
        }

        .slider-container button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: #007bff;
            border: none;
            color: white;
            padding: 10px;
            cursor: pointer;
            border-radius: 50%;
            font-size: 1.2rem;
            z-index: 1;
        }

        .prev-btn {
            left: 10px;
        }

        .next-btn {
            right: 10px;
        }

        .slider-container button:focus {
            outline: none;
        }

        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
            /* Ensures the image covers the area without distortion */
            border-radius: 8px 8px 0 0;
        }

        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card-img-top:hover {
            transform: scale(1.1);
        }

        .info {
            font-size: 0.7em;
            color: #555;
        }

        .connect p a {
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        /* .btn {
            padding: 10px;
            background-color: #11212d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 80%;
            text-align: center;
        }
        .btn:hover {
            background-color: #84a3bb;
        } */
        .info {
            flex: 1;
            /* Make info section take remaining space */
            font-size: 13px;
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



    <!---->
    <section>
        <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/content1.png" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="img/content4.png" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="img/content3.png" class="d-block w-100" alt="...">
                </div>
            </div>
        </div>
    </section>

    <div class="container-make">
        <div class="img-text">
            <h2>Premier Marketplace for Buying and Selling Cars!</h2>
        </div>
        <div class="tabs">
            <div class="tab active" data-tab="listings">Listings</div>
            <div class="tab" data-tab="popular-make">Popular Make</div>
            <div class="tab" data-tab="luxury">Luxury Cars</div>
            <div class="tab" data-tab="top-sell">Top-selling</div>
        </div>
        <div id="listings" class="content active">
            <div class="car-list">
                <?php
                // List of car makes as in the first snippet

                // Loop through car makes
                foreach ($makes as $make) :
                ?>
                    <a href="make_listings.php?make=<?php echo urlencode($make); ?>">

                        <div><?php echo htmlspecialchars($make); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div id="popular-make" class="content">
            <div class="car-list">
                <?php
                // List of car makes as in the first snippet
                $car_makes = [
                    "Audi", "BMW", "Honda", "Toyota",
                    "Hyundai", "Mercedes-Benz", "Subaru"  //<!--Na modify ito-->
                ];

                // Loop through car makes
                foreach ($car_makes as $make) :
                ?>
                    <a href="make_listings.php?make=<?php echo urlencode($make); ?>">

                        <div><?php echo htmlspecialchars($make); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div id="luxury" class="content">
            <div class="car-list">
                <?php
                // List of luxury car makes
                $luxury_car_makes = [
                    "Audi", "BMW", "Bentley", "Cadillac", "Mercedes-Benz",
                    "Lexus", "Maserati", "Porsche", "Land Rover"
                ];

                // Loop through luxury car makes
                foreach ($luxury_car_makes as $make) :
                ?>
                    <a href="make_listings.php?make=<?php echo urlencode($make); ?>">
                        <div><?php echo htmlspecialchars($make); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div id="top-sell" class="content">
            <div class="car-list">
                <?php
                // Array of top selling car makes (example)
                $top_selling_cars = [
                    "Toyota", "Ford", "Honda", "Mitsubishi",
                    "Nissan", "Hyundai", "Kia", "Mercedes-Benz"
                ];

                // Loop through top selling car makes
                foreach ($top_selling_cars as $make) :
                ?>
                    <a href="make_listings.php?make=<?php echo urlencode($make); ?>">
                        <div><?php echo htmlspecialchars($make); ?></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- Add similar content divs for other tabs -->
    </div>

    <!---->

    <!---->
    <div class="slider-container" style="margin-top: 5%;"> <!--Na modify ito-->
        <button class="prev-btn">&lt;</button>
        <div class="slider-wrapper">
            <div class="slider">
                <?php foreach ($listings as $id => $listing) : ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($listing['photos'][0] ?? 'img/default.jpg'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($listing['make'] . ' ' . $listing['model']); ?>">
                        <div class="card-body">
                            <h5 class="card-title" style="margin: 3px 0; text-align: center; font-size: 19px;"><strong><?php echo htmlspecialchars($listing['make'] . ' ' . $listing['model'] . ' ' . $listing['year']); ?></strong></h5>

                            <p style="margin: 5px 0; font-size: 20px; color: green; text-align: center;">₱<?php echo htmlspecialchars($listing['price']); ?><br>
                            <p class="info"><?php echo htmlspecialchars($listing['mileage'] . ' mi | ' . $listing['horsepower'] . ' hp  | ' . $listing['engine']); ?></p>
                            <p style="margin: 5px 0; font-size: 19px; text-align: center;"><?php echo htmlspecialchars($listing['municipality']); ?> <span>, </span><?php echo htmlspecialchars($listing['location']); ?><br></p>

                            <?php
                            if (!isset($_SESSION['id'])) {
                                echo '<a href="vehicle_detail.php?id=' . htmlspecialchars($id) . '" class="btn btn-primary">View Info</a>';
                            } else {
                                echo '<a href="vehicle_detail.php?id=' . htmlspecialchars($id) . '" class="btn btn-primary">View Info</a>';
                            }
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <button class="next-btn">&gt;</button>
    </div>


    <div class="about-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-image">
                        <img src="img/about.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="section-heading">
                        <h2 style="font-size: 3rem;
                    font-weight: bold; color: #4A5c6A; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); margin-left: 15%;">| ABOUT US</h2>
                    </div>
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How GranDeal work?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <strong>GranDeal</strong> operates as an online marketplace where users can
                                    seamlessly buy and sell a variety of products. To use our platform, simply sign up
                                    for an account, browse through our extensive listings, and either list an item for
                                    sale or make a purchase. Sellers can create detailed listings with images and
                                    descriptions of their products, while buyers can search for items based on their
                                    preferences.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    What are the features of this web application?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <strong>GrandDeal</strong> offers a range of features to enhance the buying and
                                    selling experience for our users, including a user-friendly interface for easy
                                    navigation, extensive product listings covering various categories, search and
                                    filter options to find specific items, and a messaging system to facilitate
                                    communication between buyers and sellers.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    What sets Grandeal apart from other buy and sell web application?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Diverse range of products available for sale, catering to a wide audience
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="info-table">
                        <ul>
                            <li>
                                <h2>Driving</h2>
                            </li>
                            <li>
                                <h2>Innovation</h2>
                            </li>
                            <li>
                                <h2>in the Car</h2>
                            </li>
                            <li>
                                <h2>Marketplace</h2>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--footer-->
    <footer>
        <div class="footer-top">
            <div class="connect">
                <p>Connect with <a href="admin/admin_login.php">Us</a></p>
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

    <!---->
    <script>
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.content').forEach(c => c.classList.remove('active'));

                tab.classList.add('active');
                document.getElementById(tab.getAttribute('data-tab')).classList.add('active');
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var carousels = document.querySelectorAll('#carListingCarousel');
            carousels.forEach(function(carousel) {
                var carouselInstance = new bootstrap.Carousel(carousel, {
                    interval: 3000,
                    wrap: true
                });
            });
        });
    </script>

    <script>
        const slider = document.querySelector('.slider');
        const prevBtn = document.querySelector('.prev-btn');
        const nextBtn = document.querySelector('.next-btn');
        const cards = document.querySelectorAll('.card');
        const cardsToShow = 3;
        const totalCards = cards.length;

        let currentIndex = 0;

        function updateSliderPosition() {
            const slideWidth = cards[0].clientWidth;
            slider.style.transform = `translateX(${-currentIndex * slideWidth}px)`;
        }

        nextBtn.addEventListener('click', () => {
            if (currentIndex < totalCards - cardsToShow) {
                currentIndex += cardsToShow;
                updateSliderPosition();
            }
        });

        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex -= cardsToShow;
                updateSliderPosition();
            }
        });

        window.addEventListener('resize', updateSliderPosition);
    </script>



</body>

</html>