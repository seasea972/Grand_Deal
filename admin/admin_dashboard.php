<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

require '../db_con.php';

// Fetch all users
$userQuery = "SELECT * FROM users";
$userStmt = $conn->prepare($userQuery);
$userStmt->execute();
$userResult = $userStmt->get_result();

$users = [];
while ($userRow = $userResult->fetch_assoc()) {
    $users[$userRow['id']] = $userRow;
}

// Fetch all listings
$query = "SELECT 
    l.*, 
    CONCAT('../', p.file_path) AS full_file_path,
    u.firstname AS owner_first_name,
    CASE 
        WHEN pr.status = 'Delivered' THEN 'Sold'
        WHEN pr.status IS NULL THEN 'Available'
        ELSE 'In process'
    END AS display_status
FROM listings l
LEFT JOIN photos p ON l.id = p.id
LEFT JOIN purchase_requests pr ON l.id = pr.vehicle_id
LEFT JOIN users u ON l.user_id = u.id
GROUP BY l.id, p.file_path, pr.status";
$stmt = $conn->prepare($query);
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
            'photos' => [],
            'owner_first_name' => $row['owner_first_name'],
            'full_file_path' => $row['full_file_path']
        ];
    }
    if (!empty($row['full_file_path'])) {
        $listings[$row['id']]['photos'][] = $row['full_file_path'];
    }
}

// Fetch purchase requests by status
$statuses = ['Pending', 'In Process', 'Declined'];
$purchaseRequests = [];

foreach ($statuses as $status) {
    $query = "SELECT * FROM purchase_requests WHERE status = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $purchaseRequests[$status] = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <script>
        function searchUsers() {
            let input = document.getElementById('userSearch').value.toLowerCase();
            let userCards = document.getElementsByClassName('user-card');
            Array.from(userCards).forEach(card => {
                let text = card.innerText.toLowerCase();
                if (text.includes(input)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function searchListings() {
            let input = document.getElementById('listingSearch').value.toLowerCase();
            let listingRows = document.getElementsByClassName('listing-row');
            Array.from(listingRows).forEach(row => {
                let text = row.innerText.toLowerCase();
                if (text.includes(input)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
    <style>
        
        .h-icons i{
            font-size: 25px;
            color: #06141B;
            margin-left: 20px;
            transition: all .50s ease;
            text-decoration: none;
            
    
        }
        .h-icons a{
            text-decoration: none;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .table th{
            style="background-color: #f2f2f2;"
        }
    </style>
</head>

<body>
<header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <h1 style="margin-left: 5%;">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h1>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="index.php" style="font-size: 18px; color: #0183c0;"></a>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px"></a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop" ></a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px"></a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"></a>';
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
                <div class="h-icons" style="margin-right: 10%;">
                    <a href="admin_logout.php"><i class="bx bx-log-out"><b>Logout</b></i></a>
                </div>
            </div>
        </nav>
    </header>

    <div class="container mt-5">

        <!-- Navigation Buttons -->
        <div class="mb-4">
            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#allListings" aria-expanded="false" aria-controls="allListings" onclick="scrollToSection('allListings')">
                All Listings
            </button>
            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#purchaseRequests" aria-expanded="false" aria-controls="purchaseRequests" onclick="scrollToSection('purchaseRequests')">
                Purchase Requests
            </button>
            <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#usersSection" aria-expanded="false" aria-controls="usersSection" onclick="scrollToSection('usersSection')">
                Users
            </button>

        </div>


        <!-- General Listings Section -->
        <div class="collapse" id="allListings">
            <h2>All Listings</h2>
            <input type="text" id="listingSearch" onkeyup="searchListings()" class="form-control mb-3" placeholder="Search for car titles...">
            <?php if (!empty($listings)) : ?>
                <table class="table table-bordered" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="background-color: #f2f2f2;">ID</th>
                            <th style="background-color: #f2f2f2;">Seller</th>
                            <th style="background-color: #f2f2f2;">Title</th>
                            <th style="background-color: #f2f2f2;">Description</th>
                            <th style="background-color: #f2f2f2;">Price</th>
                            <th style="background-color: #f2f2f2;">Status</th>
                            <th style="background-color: #f2f2f2;">Photos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listings as $id => $listing) : ?>
                            <tr class="listing-row">
                                <td><?php echo htmlspecialchars($id); ?></td>
                                <td><?php echo htmlspecialchars($listing['owner_first_name']); ?></td>
                                <td><?php echo htmlspecialchars($listing['make'] . ' ' . $listing['model']); ?></td>
                                <td><?php echo htmlspecialchars($listing['description']); ?></td>
                                <td><?php echo htmlspecialchars($listing['price']); ?></td>
                                <td><?php echo htmlspecialchars($listing['display_status']); ?></td>
                                <td>
                                    <?php if (!empty($listing['photos'])) : ?>
                                        <?php foreach ($listing['photos'] as $photo) : ?>
                                            <img src="<?php echo htmlspecialchars($photo); ?>" alt="Photo" style="width: 50px; height: auto;">
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>No listings found.</p>
            <?php endif; ?>
        </div>

        <!-- General Purchase Requests Section -->
        <div class="collapse" id="purchaseRequests" style="margin-top: 5%;">
            <h2>All Purchase Requests</h2>
            <?php foreach ($statuses as $status) : ?>
                <h3><?php echo htmlspecialchars($status); ?></h3>
                <?php if (!empty($purchaseRequests[$status])) : ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="background-color: #f2f2f2;">ID</th>
                                <th style="background-color: #f2f2f2;">Listing ID</th>
                                <th style="background-color: #f2f2f2;">Buyer ID</th>
                                <th style="background-color: #f2f2f2;">Status</th>
                                <th style="background-color: #f2f2f2;">Location</th>
                                <th style="background-color: #f2f2f2;">Requested At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($purchaseRequests[$status] as $request) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request['id']); ?></td>
                                    <td><?php echo htmlspecialchars($request['vehicle_id']); ?></td>
                                    <td><?php echo htmlspecialchars($request['buyer_id']); ?></td>
                                    <td><?php echo htmlspecialchars($request['status']); ?></td>
                                    <td><?php echo htmlspecialchars($request['location']); ?></td>
                                    <td><?php echo htmlspecialchars($request['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p>No <?php echo htmlspecialchars($status); ?> requests found.</p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Users Section -->
        <div class="collapse" id="usersSection">
            <h2>Users</h2>
            <input type="text" id="userSearch" onkeyup="searchUsers()" class="form-control mb-3" placeholder="Search for users...">
            <?php if (!empty($users)) : ?>
                <div class="accordion" id="usersAccordion">
                    <?php foreach ($users as $userId => $user) : ?>
                        <div class="accordion-item user-card">
                            <h2 class="accordion-header" id="heading<?php echo $userId; ?>">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $userId; ?>" aria-expanded="false" aria-controls="collapse<?php echo $userId; ?>">
                                    <?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>
                                </button>
                            </h2>
                            <div id="collapse<?php echo $userId; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $userId; ?>" data-bs-parent="#usersAccordion">
                                <div class="accordion-body">
                                    <h3>User Information</h3>
                                    <p><strong>First Name:</strong> <?php echo htmlspecialchars($user['firstname']); ?></p>
                                    <p><strong>Last Name:</strong> <?php echo htmlspecialchars($user['lastname']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>

                                    <!-- User Listings -->
                                    <?php
                                    $userListingsQuery = "SELECT 
                                            l.*, 
                                            CONCAT('../', p.file_path) AS full_file_path,
                                            CASE 
                                                WHEN pr.status = 'Delivered' THEN 'Sold'
                                                WHEN pr.status IS NULL THEN 'Available'
                                                ELSE 'In process'
                                            END AS display_status
                                        FROM listings l
                                        LEFT JOIN photos p ON l.id = p.id
                                        LEFT JOIN purchase_requests pr ON l.id = pr.vehicle_id
                                        WHERE l.user_id = ?";
                                    $userListingsStmt = $conn->prepare($userListingsQuery);
                                    $userListingsStmt->bind_param("i", $userId);
                                    $userListingsStmt->execute();
                                    $userListingsResult = $userListingsStmt->get_result();

                                    $userListings = [];
                                    while ($row = $userListingsResult->fetch_assoc()) {
                                        if (!isset($userListings[$row['id']])) {
                                            $userListings[$row['id']] = [
                                                'body_style' => $row['body_style'],
                                                'make' => $row['make'],
                                                'model' => $row['model'],
                                                'price' => $row['price'],
                                                'location' => $row['location'],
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
                                                'photos' => [],
                                                'full_file_path' => $row['full_file_path']
                                            ];
                                        }
                                        if (!empty($row['full_file_path'])) {
                                            $userListings[$row['id']]['photos'][] = $row['full_file_path'];
                                        }
                                    }
                                    ?>
                                    <section>
                                        <h3>User Listings</h3>
                                        <?php if (!empty($userListings)) : ?>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th style="background-color: #f2f2f2;">ID</th>
                                                        <th style="background-color: #f2f2f2;">Title</th>
                                                        <th style="background-color: #f2f2f2;">Description</th>
                                                        <th style="background-color: #f2f2f2;">Price</th>
                                                        <th style="background-color: #f2f2f2;">Status</th>
                                                        <th style="background-color: #f2f2f2;">Photos</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($userListings as $id => $listing) : ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($id); ?></td>
                                                            <td><?php echo htmlspecialchars($listing['make'] . ' ' . $listing['model']); ?></td>
                                                            <td><?php echo htmlspecialchars($listing['description']); ?></td>
                                                            <td><?php echo htmlspecialchars($listing['price']); ?></td>
                                                            <td><?php echo htmlspecialchars($listing['display_status']); ?></td>
                                                            <td>
                                                                <?php if (!empty($listing['photos'])) : ?>
                                                                    <?php foreach ($listing['photos'] as $photo) : ?>
                                                                        <img src="<?php echo htmlspecialchars($photo); ?>" alt="Photo" style="width: 50px; height: auto;">
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        <?php else : ?>
                                            <p>No listings found for this user.</p>
                                        <?php endif; ?>
                                    </section>

                                    <!-- User Purchase Requests -->
                                    <section>
                                        <h3>User Purchase Requests</h3>
                                        <?php foreach ($statuses as $status) : ?>
                                            <?php
                                            $userRequestQuery = "SELECT * FROM purchase_requests WHERE buyer_id = ? AND status = ?";
                                            $userRequestStmt = $conn->prepare($userRequestQuery);
                                            $userRequestStmt->bind_param("is", $userId, $status);
                                            $userRequestStmt->execute();
                                            $userRequestResult = $userRequestStmt->get_result();
                                            $userRequests = $userRequestResult->fetch_all(MYSQLI_ASSOC);
                                            ?>
                                            <h4><?php echo htmlspecialchars($status); ?></h4>
                                            <?php if (!empty($userRequests)) : ?>
                                                <table class="table table-bordered" style="margin-top: 5%;">
                                                    <thead>
                                                        <tr>
                                                            <th style="background-color: #f2f2f2;">ID</th>
                                                            <th style="background-color: #f2f2f2;">Listing ID</th>
                                                            <th style="background-color: #f2f2f2;">Buyer</th>
                                                            <th style="background-color: #f2f2f2;">Status</th>
                                                            <th style="background-color: #f2f2f2;">Location</th>
                                                            <th style="background-color: #f2f2f2;">Requested At</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($userRequests as $request) : ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($request['id']); ?></td>
                                                                <td><?php echo htmlspecialchars($request['vehicle_id']); ?></td>
                                                                <td><?php echo htmlspecialchars($request['buyer_id']); ?></td>
                                                                <td><?php echo htmlspecialchars($request['status']); ?></td>
                                                                <td><?php echo htmlspecialchars($request['location']); ?></td>
                                                                <td><?php echo htmlspecialchars($request['created_at']); ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            <?php else : ?>
                                                <p>No <?php echo htmlspecialchars($status); ?> requests found for this user.</p>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </section>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p>No users found.</p>
            <?php endif; ?>
        </div>


    </div>
    <script>
            function scrollToSection(sectionId) {
            var element = document.getElementById(sectionId);
            element.scrollIntoView({ behavior: 'smooth' });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>