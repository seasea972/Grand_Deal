<?php
session_start();
require 'db_con.php';

if (!isset($_GET['id'])) {
    echo 'Listing not found.';
    exit;
}

$listingId = $_GET['id'];

$query = "SELECT l.*, p.file_path 
          FROM listings l 
          LEFT JOIN photos p ON l.id = p.listing_id 
          WHERE l.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $listingId);
$stmt->execute();
$result = $stmt->get_result();

$listing = null;
$photos = [];
while ($row = $result->fetch_assoc()) {
    if ($listing === null) {
        $listing = $row;
        $listing['photos'] = [];
    }
    if (!empty($row['file_path'])) {
        $listing['photos'][] = $row['file_path'];
    }
}

if ($listing) {
    echo '<h1>' . htmlspecialchars($listing['make']) . ' ' . htmlspecialchars($listing['model']) . '</h1>';
    echo '<p><strong>Year</strong>: ' . htmlspecialchars($listing['year']) . '</p>';
    echo '<p><strong>Price</strong>: ' . htmlspecialchars($listing['price']) . '</p>';
    echo '<p><strong>Location</strong>: ' . htmlspecialchars($listing['location']) . '</p>';
    echo '<p><strong>Description</strong>: ' . htmlspecialchars($listing['description']) . '</p>';
    echo '<p><strong>Listed by</strong>: ' . htmlspecialchars($listing['firstname']) . ' ' . htmlspecialchars($listing['lastname']) . '</p>';
    if (!empty($listing['photos'])) {
        echo '<div id="carouselListing" class="carousel slide" data-bs-ride="carousel">';
        echo '<div class="carousel-inner">';
        foreach ($listing['photos'] as $index => $photo) {
            echo '<div class="carousel-item ' . ($index === 0 ? 'active' : '') . '">';
            echo '<img src="' . htmlspecialchars($photo) . '" class="d-block w-100" alt="...">';
            echo '</div>';
        }
        echo '</div>';
        echo '<a class="carousel-control-prev" href="#carouselListing" role="button" data-bs-slide="prev">';
        echo '<span class="carousel-control-prev-icon" aria-hidden="true"></span>';
        echo '<span class="visually-hidden">Previous</span>';
        echo '</a>';
        echo '<a class="carousel-control-next" href="#carouselListing" role="button" data-bs-slide="next">';
        echo '<span class="carousel-control-next-icon" aria-hidden="true"></span>';
        echo '<span class="visually-hidden">Next</span>';
        echo '</a>';
        echo '</div>';
    }
} else {
    echo 'Listing not found.';
}
