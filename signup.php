<?php

session_start();
require 'db_con.php';
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

if (isset($_SESSION['id'])) {
    // Redirect to the index page
    header("Location: index.php");
    exit;
}

function sendemail_verify($firstname, $email, $verify_token)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->SMTPAuth   = true;


        $mail->Host       = "smtp.gmail.com";
        $mail->Username   = "mun12doh@gmail.com";
        $mail->Password   = "nuqq oynf qama osey"; // in app password to avoid blockage of the email usedp

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;

        $mail->setFrom('mun12doh@gmail.com',  'GranDeal'); // sender admin 
        $mail->addAddress($email);     //Add a recipient

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Email Verification from GranDeal';

        $email_template = "
            <h2> You have registered with GranDeal</h2>
            <h5> Verifiy Your email address to login with the given link below</h5>
            </br> </br>
            <a href='http://localhost/GranDeal/verify_email.php?token=$verify_token'> Click Me! </a>
    ";

        $mail->Body    = $email_template;
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Enable verbose debug output

        $mail->send();
        echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $age = trim($_POST['age']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $verify_token = md5(rand());


    $check_email_query = "SELECT email FROM users WHERE email = '$email' LIMIT 1";
    $check_email_query_run = mysqli_query($conn, $check_email_query);

    //Server-side validation
    $phoneFormat = '/^\+63\d{10}$/';
    $passwordFormat = '/^.{8,}$/';
    $emailFormat = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';
    $ageFormat = '/^\d{2}$/';

    $phoneValid = preg_match($phoneFormat, $phone);
    $passwordValid = preg_match($passwordFormat, $password);
    $emailValid = preg_match($emailFormat, $email);
    $ageValid = preg_match($ageFormat, $age);

    if ($phoneValid && $passwordValid && $emailValid && $ageValid) {
        // Hash the password for secure storage 
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        if (mysqli_num_rows($check_email_query_run) > 0) {
            $_SESSION['status'] = "Email Address already exists";
            header('Location: signup.php');
        } else {
            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, age, phone, email, password, verify_token) VALUES (?, ?, ?, ?, ?, ?,?)");
            $stmt->bind_param("ssissss", $firstname, $lastname, $age, $phone, $email, $hashed_password, $verify_token);
            echo "Hashed Password: " . $hashed_password; // Display the hashed password

            if ($stmt->execute()) {
                sendemail_verify("$firstname", "$email", "$verify_token");
                // Create session variables
                $_SESSION['phone'] = $phone;
                $_SESSION['firstname'] = $firstname;
                $_SESSION['lastname'] = $lastname;
                $_SESSION['email'] = $email;
                // Redirect to the index page
                header("Location: index.php");
                exit;
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        }
    } else {
        echo "Validation failed. Please ensure all fields are filled out correctly.";
    }
}

?>

<html>

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GrandDeal</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" type="text/css" href="login.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>

<body>
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Accounts</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-grid gap-2">
                        <a href="login.php" class="btn btn-primary">Login</a>
                        <a href="signup.php" class="btn btn-secondary">Signup</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php"><img src="img/Brand.png"></a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="buy.php">Buy</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="sell.php">Sell</a>
                        </li>
                    </ul>
                </div>
                <div class="h-icons">
                    <a href="#"><i class='bx bxs-message-rounded-dots' id="accounts"></i></a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class='bx bxs-user-account'></i></a>
                </div>
            </div>
        </nav>
    </header>

    <div class="form-section">
        <h1 style="margin-top: -20px;">Welcome to GranDealz</h1>
        <h3 style="margin-top: -15px;">Sign Up</h3>
        <form id="signup-form" action="signup.php" method="POST">
            <input type="text" id="firstname" name="firstname" placeholder="Enter your Firstname" required>
            <input type="text" id="lastname" name="lastname" placeholder="Enter your Lastname" required>
            <input type="number" id="age" name="age" placeholder="Enter your Age" required>
            <input type="text" id="phone" name="phone" placeholder="Phone Number" required>
            <input type="text" id="email" name="email" placeholder="Enter your Email" required>
            <input type="password" id="password" name="password" placeholder="Enter your Password" required>
            <!--recaptcha-->
            <div class="g-recaptcha" data-sitekey="6Lfw3OopAAAAAHBB0ekzMX6rTmZZ7LBJTWwBxnpA" style="margin-left: 40px;">
            </div>
            <button type="submit" style="margin-top: 10px;">Sign Up</button>
        </form>
    </div>



    <script>
        $(document).ready(function() {
            $('#signup-form').on('submit', function(e) {
                e.preventDefault();

                // Define your validation formats
                var phoneFormat = /^\+63\d{10}$/;
                var passwordFormat = /^.{8,}$/;
                var emailFormat = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                var ageFormat = /^\d{2}$/; // Assuming age should be exactly 2 digits

                // Get form values
                var phoneNumber = $('#phone').val().trim();
                var password = $('#password').val().trim();
                var email = $('#email').val().trim();
                var age = $('#age').val().trim();
                var captchaResponse = grecaptcha.getResponse();

                // Validate form values
                var phoneValid = phoneFormat.test(phoneNumber);
                var passwordValid = passwordFormat.test(password);
                var emailValid = emailFormat.test(email);
                var ageValid = ageFormat.test(age);
                var captchaValid = captchaResponse.length > 0;

                // Show alert if validation fails
                if (!emailValid) {
                    alert('Please enter a valid email address.');
                    return;
                }

                if (!passwordValid) {
                    alert('Password must be at least 8 characters long.');
                    return;
                }

                if (!ageValid) {
                    alert('Please enter a valid age with 2 digits.');
                    return;
                }

                if (!phoneValid) {
                    alert('Please enter a valid Philippine phone number (e.g., +639171234567).');
                    return;
                }

                if (!captchaValid) {
                    alert('Please complete the reCAPTCHA.');
                    return;
                }

                // If all validations pass, submit the form
                alert("Signup Success");
                this.submit();
            });
        });
    </script>
</body>

</html>