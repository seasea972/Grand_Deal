<?php
session_start();
require 'db_con.php';

if (isset($_POST['login_btn'])) {
    if (!empty(trim($_POST['email'])) && !empty(trim($_POST['password']))) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Prepare a statement for selecting the user
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $row['password'])) {
                if ($row['verify_status'] == "1") {
                    // Set session variables
                    $_SESSION['id'] = $row['id'];
                    $_SESSION['phone'] = $row['phone'];
                    $_SESSION['firstname'] = $row['firstname'];
                    $_SESSION['lastname'] = $row['lastname'];
                    $_SESSION['email'] = $row['email'];
                    // Redirect to the index page or dashboard
                    header("Location: index.php");
                    exit(0);
                } else {
                    $_SESSION['status'] = "Please verify your email address to login";
                    header("Location: login.php");
                    exit(0);
                }
            } else {
                $_SESSION['status'] = "Invalid email or password";
                header("Location: login.php");
                exit(0);
            }
        } else {
            $_SESSION['status'] = "Invalid email or password";
            header("Location: login.php");
            exit(0);
        }
        // Close statement
        $stmt->close();
    } else {
        $_SESSION['status'] = "All fields are mandatory";
        header("Location: login.php");
        exit(0);
    }
} else {
    // If login button is not clicked, redirect to login page or handle appropriately
    header("Location: login.php");
    exit(0);
}
