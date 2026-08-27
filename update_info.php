<?php
session_start();
require 'db_con.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $age = trim($_POST['age']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Server-side validation
    $phoneFormat = '/^\+63\d{10}$/';
    $passwordFormat = '/^.{8,}$/';
    $emailFormat = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';
    $ageFormat = '/^\d{2}$/';

    $phoneValid = preg_match($phoneFormat, $phone);
    $passwordValid = preg_match($passwordFormat, $password);
    $emailValid = preg_match($emailFormat, $email);
    $ageValid = preg_match($ageFormat, $age);

    if ($phoneValid && $passwordValid && $emailValid && $ageValid) {
        // Hash the password if it's changed
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare and bind
        $stmt = $conn->prepare("UPDATE users SET firstname = ?, lastname = ?, age = ?, phone = ?, email = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssisssi", $firstname, $lastname, $age, $phone, $email, $hashed_password, $user_id);

        if ($stmt->execute()) {
            // Update session variables
            $_SESSION['phone'] = $phone;
            $_SESSION['firstname'] = $firstname;
            $_SESSION['lastname'] = $lastname;
            $_SESSION['email'] = $email;
            // Prepare success message
            $response = '<div class="alert alert-success" role="alert">Update successful!</div>';
        } else {
            // Prepare error message
            $response = '<div class="alert alert-danger" role="alert">Error: ' . $stmt->error . '</div>';
        }

        // Return the response
        echo $response;
    } else {
        echo "Validation failed. Please ensure all fields are filled out correctly.";
    }
} else {
    // Fetch the current user information
    $stmt = $conn->prepare("SELECT firstname, lastname, age, phone, email, password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($firstname, $lastname, $age, $phone, $email, $password);
    $stmt->fetch();
    $stmt->close();
}
?>

<html>

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Information</title>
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
    <div class="container py-5">
        <h2 class="text-center mb-4">Update Information</h2>
        <form id="update-form" action="update_info.php" method="POST">
            <input type="text" id="firstname" name="firstname" placeholder="Enter your Firstname" value="<?php echo htmlspecialchars($firstname); ?>" required>
            <input type="text" id="lastname" name="lastname" placeholder="Enter your Lastname" value="<?php echo htmlspecialchars($lastname); ?>" required>
            <input type="number" id="age" name="age" placeholder="Enter your Age" value="<?php echo htmlspecialchars($age); ?>" required>
            <input type="text" id="phone" name="phone" placeholder="Phone Number" value="<?php echo htmlspecialchars($phone); ?>" required>
            <input type="text" id="email" name="email" placeholder="Enter your Email" value="<?php echo htmlspecialchars($email); ?>" required>
            <input type="password" id="password" name="password" placeholder="Enter your Password" value="<?php echo htmlspecialchars($password); ?>" required>
            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#update-form').on('submit', function(e) {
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

                // Validate form values
                var phoneValid = phoneFormat.test(phoneNumber);
                var passwordValid = passwordFormat.test(password);
                var emailValid = emailFormat.test(email);
                var ageValid = ageFormat.test(age);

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

                // If all validations pass, submit the form asynchronously
                $.ajax({
                    type: "POST",
                    url: "update_info.php",
                    data: $(this).serialize(),
                    success: function(response) {
                        // Update modal content with the response (which can be a success message or an error message)
                        $('.modal-body').html(response);
                    }
                });
            });
        });
    </script>
</body>

</html>