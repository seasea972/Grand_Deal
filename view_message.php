<?php
require 'db_con.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$sender_id = $_SESSION['id'];
$recipient_id = isset($_GET['receiver_id']) ? intval($_GET['receiver_id']) : 0;

// Fetch recipient's name
$sql = "SELECT firstname FROM users WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $recipient_id);
$stmt->execute();
$result = $stmt->get_result();
$recipient = $result->fetch_assoc();
$stmt->close();

// Fetch conversation messages and associated vehicle details
$sql = "SELECT messages.*, listings.id AS vehicle_id, listings.make, listings.model, listings.year, listings.user_id, CONCAT(photos.file_path) AS file_path, users.firstname AS sender_name 
        FROM messages 
        JOIN users ON messages.sender_id = users.id 
        LEFT JOIN listings ON messages.vehicle_id = listings.id
        LEFT JOIN photos ON listings.id = photos.id
        WHERE (messages.sender_id = ? AND messages.receiver_id = ?) 
           OR (messages.sender_id = ? AND messages.receiver_id = ?) 
        ORDER BY messages.timestamp ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('iiii', $sender_id, $recipient_id, $recipient_id, $sender_id);
$stmt->execute();
$messages_result = $stmt->get_result();
$stmt->close();

// Get the first vehicle details (assuming one vehicle per conversation)
$vehicle = null;
while ($message = $messages_result->fetch_assoc()) {
    if (!empty($message['vehicle_id']) && $message['user_id'] != $sender_id) {
        $vehicle = $message;
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message</title>
    <link rel="stylesheet" href="bns.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .firstname-section {
            color: #fff;
            background: linear-gradient(45deg, #11212d, #4a5c6a);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 1.2rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            margin-left: 30px;
            transition: transform 0.3s;
            margin-top: 10px;
        }

        .firstname-section:hover {
            transform: scale(1.1);
        }

        .message {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 10px;
        }

        .message.sent {
            justify-content: flex-end;
        }

        .message .card {
            max-width: 60%;
        }

        .message .card-body {
            padding: 10px;
        }

        .message .card-title {
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .message .card-text {
            margin-bottom: 0;
        }

        .message .text-muted {
            font-size: 0.8rem;
        }

        .reply-form {
            margin-top: 20px;
        }

        .vehicle-info-container {
            margin-top: 20px;
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }

        .vehicle-photo {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .vehicle-details {
            margin-top: 10px;
        }

        .vehicle-details p {
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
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
                                echo '<a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px;">Sell</a>';
                            } else {
                                echo '<a class="nav-link" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Sell</a>';
                            }
                            ?>
                        </li>
                        <li class="nav-item">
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
                    <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class='bx bx-user-circle'></i></a>
                </div>
            </div>
        </nav>
    </header>

    <div class="container">
        <h1>Conversation with <?php echo htmlspecialchars($recipient['firstname']); ?></h1>
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="message-container">
                    <?php
                    // Displaying messages
                    $messages_result->data_seek(0);
                    if ($messages_result->num_rows > 0) {
                        while ($message = $messages_result->fetch_assoc()) {
                            $message_class = ($message['sender_id'] == $sender_id) ? 'sent' : 'received';
                            echo '<div class="message ' . $message_class . '">';
                            echo '<div class="card">';
                            echo '<div class="card-body">';
                            echo '<h5 class="card-title">Message from: ' . htmlspecialchars($message['sender_name']) . '</h5>';
                            echo '<p class="card-text">' . htmlspecialchars($message['message']) . '</p>';
                            echo '<p class="card-text"><small class="text-muted">Sent on: ' . htmlspecialchars($message['timestamp']) . '</small></p>';
                            echo '<input type="hidden" class="message-id" value="' . htmlspecialchars($message['id']) . '">';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p>No messages yet.</p>';
                    }
                    ?>
                </div>
                <div class="card reply-form">
                    <div class="card-body">
                        <form method="POST" action="send_reply.php">
                            <div class="mb-3">
                                <label for="reply_message" class="form-label">Message</label>
                                <textarea class="form-control" id="reply_message" name="reply_message" rows="3" required placeholder="Enter a message"></textarea>
                            </div>
                            <input type="hidden" id="message_id" name="message_id" value="">
                            <input type="hidden" name="receiver_id" value="<?php echo $recipient_id; ?>">
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
                <?php
                if ($vehicle) {
                    echo '<div class="vehicle-info-container">';
                    echo '<img src="' . htmlspecialchars($vehicle['file_path']) . '" alt="Vehicle Photo" class="vehicle-photo">';
                    echo '<div class="vehicle-details">';
                    echo '<p>Make: ' . htmlspecialchars($vehicle['make']) . '</p>';
                    echo '<p>Model: ' . htmlspecialchars($vehicle['model']) . '</p>';
                    echo '<p>Year: ' . htmlspecialchars($vehicle['year']) . '</p>';
                    echo '</div>';
                    echo '<button class="btn btn-primary buy-now-btn" data-bs-toggle="modal" data-bs-target="#buyNowModal">Buy Now</button>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Buy Now Modal -->
    <div class="modal fade" id="buyNowModal" tabindex="-1" aria-labelledby="buyNowModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="buyNowModalLabel">Buy Now</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="submit_purchase_request.php" method="post">
                        <label>Confirm to submit an order!</label>
                        <input type="hidden" name="vehicle_id" value="<?php echo htmlspecialchars($vehicle['vehicle_id']); ?>">
                        <input type="hidden" name="submit_request" value="1">
                        <button type="submit" class="btn btn-success">Confirm</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const messageIdElements = document.querySelectorAll('.message-id');
            if (messageIdElements.length > 0) {
                const lastMessageId = messageIdElements[messageIdElements.length - 1].value;
                document.getElementById('message_id').value = lastMessageId;
            }

            const buyNowButton = document.querySelector('.buy-now-btn');
            if (buyNowButton) {
                buyNowButton.addEventListener('click', function(event) {
                    const sellerId = <?php echo $sender_id; ?>;
                    const vehicleSellerId = <?php echo $vehicle['user_id']; ?>;
                    if (sellerId == vehicleSellerId) {
                        event.preventDefault();
                        alert("You cannot buy your own vehicle.");
                    }
                });
            }
        });
    </script>
</body>

</html>