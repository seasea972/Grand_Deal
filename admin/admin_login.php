<?php
session_start();
require '../db_con.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch admin details from the database
    $query = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && hash('sha256', $password) === $admin['password']) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header('Location: admin_dashboard.php'); // Redirect to the admin dashboard
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="../style.css">
    <style>
        body{
            /* background-color: #11212d; */
            background-image: linear-gradient(to top, #009999, white);
            background-size: cover;
            position: relative;
            background-size: cover;
            min-height: 100vh;
            
        }
    
        .btn{
            padding: 10px;
            background-color: #11212d;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%; /* This will make the button take the full width of its container */
            text-align: center; /* Center the text inside the button */
        }

        .btn:hover{
            background-color: #84a3bb;
        }
        
        .text-center{
            font-size: 3rem;
            font-weight: bold;
            color: #06141b; /* Change to your desired font color */
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); /* Adds shadow */
        }
        .form-label {
            font-size: 120%;
            /* Adjust this value to make the label larger or smaller */
        }
    </style>
</head>

<body>
<header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="../index.php"><img src="../img/Brand.png" alt="Brand Logo"></a>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="../index.php" style="font-size: 18px; color: #0183c0;"><strong>Home</strong></a>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="../buy.php" style="font-size: 18px">Buy</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop" >Buy</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
                            <!-- Change the link based on login status -->
                            <?php
                            if (isset($_SESSION['id'])) {
                                echo '<a class="nav-link" aria-current="page" href="../sell.php" style="font-size: 18px">Sell</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Sell</a>';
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

    <div class="container mt-5" >
        <div class="row justify-content-center" style="margin-top: 5%;">
            <div class="col-md-6" >
                <h2 class="text-center">Admin Login</h2>
                <?php if (isset($error)) : ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST" action="admin_login.php">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>