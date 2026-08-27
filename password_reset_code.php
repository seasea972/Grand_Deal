<?php

session_start();
require 'db_con.php'; // Ensure this file contains your database connection setup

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

function send_password_reset($get_email, $token)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->SMTPAuth   = true;

        $mail->Host       = "smtp.gmail.com";
        $mail->Username   = "mun12doh@gmail.com";
        $mail->Password   = "nuqq oynf qama osey";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;

        $mail->setFrom('mun12doh@gmail.com',  'GranDeal');
        $mail->addAddress($get_email);     //Add a recipient

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Reset Password Notification';

        $email_template = "
            <h2> Hello</h2>
            <h5> You are receiving this because we received a password reset request for your account</h5>
            </br> </br>
            <a href='http://localhost/GranDeal/password_change.php?token=$token&email=$get_email'> Click Me! </a>
        ";

        $mail->Body    = $email_template;
        $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Enable verbose debug output

        $mail->send();
        echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

if (isset($_POST['password_reset'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $token = md5(rand());

    // Prepare a statement for selecting the user
    $check_email = "SELECT email FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($check_email);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $check_email_run = $stmt->get_result();

    if ($check_email_run->num_rows > 0) {
        $row = $check_email_run->fetch_assoc();
        $get_email = $row['email'];

        $update_token = "UPDATE users SET verify_token = ? WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($update_token);
        $stmt->bind_param("ss", $token, $get_email);
        $update_token_run = $stmt->execute();

        if ($update_token_run) {
            send_password_reset($get_email, $token);
            $_SESSION['status'] = "We emailed you a password reset link";
            header("Location: password_reset.php");
            exit(0);
        } else {
            $_SESSION['status'] = "Something went wrong";
            header("Location: password_reset.php");
            exit(0);
        }
    } else {
        $_SESSION['status'] = "No email found";
        header("Location: password_reset.php");
        exit(0);
    }
}

if (isset($_POST['password_update'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $token = mysqli_real_escape_string($conn, $_POST['token']);

    if (!empty($token)) {
        if (!empty($email) && !empty($new_password) && !empty($confirm_password)) {
            $stmt = $conn->prepare("SELECT verify_token FROM users WHERE verify_token = ? LIMIT 1");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $output = $stmt->get_result();

            if ($output->num_rows > 0) {
                if ($new_password == $confirm_password) {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $update_password = $conn->prepare("UPDATE users SET password = ?, verify_token = '' WHERE verify_token = ? LIMIT 1");
                    $update_password->bind_param("ss", $hashed_password, $token);
                    $update_token_run = $update_password->execute();

                    if ($update_token_run) {
                        $_SESSION['status'] = "New password updated successfully!";
                        header("Location: login.php");
                        exit(0);
                    } else {
                        $_SESSION['status'] = "Failed to update password!";
                        header("Location: password_change.php?token=$token&email=$email");
                        exit(0);
                    }
                } else {
                    $_SESSION['status'] = "Password and confirm password don't match";
                    header("Location: password_change.php?token=$token&email=$email");
                    exit(0);
                }
            } else {
                $_SESSION['status'] = "Invalid token";
                header("Location: password_change.php?token=$token&email=$email");
                exit(0);
            }
        } else {
            $_SESSION['status'] = "All fields are mandatory";
            header("Location: password_change.php?token=$token&email=$email");
            exit(0);
        }
    } else {
        $_SESSION['status'] = "No token available";
        header("Location: password_change.php?token=$token&email=$email");
        exit(0);
    }
}
