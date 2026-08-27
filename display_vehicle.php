<?php
require 'db_con.php';
session_start();

$results = [];

if ($_SERVER["REQUEST_METHOD"] == "GET" && !empty($_GET)) {
    try {
        $make = isset($_GET['make']) ? $_GET['make'] : '';
        $model = isset($_GET['model']) ? $_GET['model'] : '';
        $minPrice = isset($_GET['min-price']) ? (int)$_GET['min-price'] : 0;
        $maxPrice = isset($_GET['max-price']) ? (int)$_GET['max-price'] : PHP_INT_MAX;
        $status = isset($_GET['conditions']) ? $_GET['conditions'] : '';

        $query = "SELECT id, make, model, price, conditions FROM listings WHERE conditions=?";



        $params = [$status];
        $types = "s"; // Type of the parameter

        if (!empty($make)) {
            $query .= " AND make=?";
            $params[] = $make;
            $types .= "s";
        }
        if (!empty($model)) {
            $query .= " AND model=?";
            $params[] = $model;
            $types .= "s";
        }
        if ($minPrice > 0) {
            $query .= " AND price >= ?";
            $params[] = $minPrice;
            $types .= "i";
        }
        if ($maxPrice < PHP_INT_MAX) {
            $query .= " AND price <= ?";
            $params[] = $maxPrice;
            $types .= "i";
        }

        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);

        $stmt->execute();

        // Bind result variables for all columns
        $stmt->bind_result($id, $make, $model, $price, $status);

        while ($stmt->fetch()) {
            $results[] = [
                'id' => $id,
                'make' => $make,
                'model' => $model,
                'price' => $price,
                'conditions' => $status,
            ];
        }

        // Debugging output
        // echo "Results: " . json_encode($results) . "<br>";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" href="img/Brand.ico" type="image/x-icon">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - GrandDeal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <h1>Search Results</h1>
        <?php if (!empty($results)) : ?>
            <div class="row">
                <?php foreach ($results as $product) : ?>
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <!-- Assuming you have an 'image_url' and 'zipcode' field in your database -->
                            <!-- If not, you might want to adjust this part accordingly -->
                            <img src="<?php echo htmlspecialchars($product['file_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['model']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['make'] . ' ' . $product['model']); ?></h5>
                                <p class="card-text">Price: &#8369;<?php echo number_format($product['price'], 2); ?></p>
                                <p class="card-text">Status: <?php echo htmlspecialchars($product['conditions']); ?></p>
                                <!-- Assuming you have a 'product_detail.php' page with an 'id' parameter -->
                                <a href="product_detail.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p>No products found matching your criteria.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>