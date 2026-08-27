<?php

session_start();
require 'db_con.php'; // Ensure this file contains your database connection setup

if (isset($_SESSION['id'])) {
    // Redirect to the index page
    header("Location: index.php");
    exit;
}
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $email = trim($_POST['email']);
//     $password = trim($_POST['password']);
//     $recaptcha_response = $_POST['g-recaptcha-response'];

//     // // Server-side validation
//     // $phone_format = '/^\+63\d{10}$/';
//     // $password_format = '/^.{8,}$/';

//     // $errors = [];
//     // if (!preg_match($phone_format, $phone)) {
//     //     $errors[] = "Please enter a valid Philippine phone number (e.g., +639171234567).";
//     // }

//     // if (!preg_match($password_format, $password)) {
//     //     $errors[] = "Password must be at least 8 characters long.";
//     // }

//     // Verify reCAPTCHA
//     $recaptcha_secret = '6LfC2-wpAAAAAPpuePkTiECyOr_OIDMNx10xYy7Q'; // Replace with your reCAPTCHA secret key
//     $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
//     $recaptcha_response_data = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
//     $recaptcha_data = json_decode($recaptcha_response_data);

//     if (!$recaptcha_data->success) {
//         $errors[] = "Please complete the reCAPTCHA.";
//     }

//     if (empty($errors)) {
//         // Check if the user exists in the database
//         $stmt = $conn->prepare("SELECT id, firstname, lastname, email, password FROM users WHERE email = '$email' and password = '$password' LIMIT 1");
//         $stmt->bind_param("s", $email);
//         $stmt->execute();
//         $stmt->store_result();

//         if ($stmt->num_rows > 0) {
//             $stmt->bind_result($id, $firstname, $lastname, $email, $hashed_password);
//             $stmt->fetch();
//             echo "Stored Hashed Password: " . $hashed_password; // Display the hashed password from the database
//             echo "Entered Password (hashed): " . password_hash($password, PASSWORD_DEFAULT); // Hash the entered password

//             if (password_verify($password, $hashed_password)) {
//                 // echo $hashed_password . $phone . password_verify($password, $hashed_password);
//                 // Password is correct, create session variables
//                 $_SESSION['id'] = $id;
//                 $_SESSION['phone'] = $phone;
//                 $_SESSION['firstname'] = $firstname;
//                 $_SESSION['lastname'] = $lastname;
//                 $_SESSION['email'] = $email;
//                 // Redirect to the index page
//                 header("Location: index.php");
//                 exit;
//             } else {
//                 // echo $hashed_password . $phone . password_verify($password, $hashed_password);
//                 echo "<div class='alert alert-danger'>Invalid email or password.</div>";
//             }
//         } else {
//             echo "<div class='alert alert-danger'>No account found with that email.</div>";
//         }
//         $stmt->close();
//     } else {
//         foreach ($errors as $error) {
//             echo "<div class='alert alert-danger'>$error</div>";
//         }
//     }
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrandDeal</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" type="text/css" href="signup.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                            echo '<a class="btn btn-info" aria-current="page" href="buyer_requests.php">My Requests</a>';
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
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px;">Buy</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Buy</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px;" >Sell</a>';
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
                    <?php
                    if (isset($_SESSION['id'])) {
                    } else {
                        echo '<a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bx bxs-message-rounded-dots"></i></a>';
                        echo '<a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="bx bxs-user-account"></i></a>';
                    }
                    ?>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <div class="form-section">
            <h1 style="margin-top: 30px;">Welcome to GrandDeal</h1>
            <h2>Login</h2>
            <?php
            if (isset($_SESSION['status'])) {
            ?>
                <div class="alert alert-success">
                    <h5><?= $_SESSION['status']; ?></h5>
                </div>
            <?php
                unset($_SESSION['status']);
            }
            ?>
            <form id="login-form" method="POST" action="logincode.php">
                <span>Email</span>
                <input type="text" id="email" name="email" placeholder="Please enter your Email" required>
                <span>Password</span>
                <input type="password" id="password_log" name="password" placeholder="Please enter your password" required>
                <!--recaptcha-->
                <div class="g-recaptcha" data-sitekey="6LfC2-wpAAAAAMBVanD1JyPCdDS98SkaGcllqnz_" style="margin-left: 40px;"></div>
                <br>
                <button type="submit" name="login_btn">Login</button>
                <a href="password_reset.php" class="float-end" style="text-align: center;">Forgot your password?</a>
            </form>
        </div>
    </main>
</body>

</html>