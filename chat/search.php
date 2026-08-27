<?php
require 'db_con.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Listings</title>
    <link rel="stylesheet" href="bns.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Radio+Canada+Big:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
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
                            <a class="nav-link" aria-current="page" href="buy.php" style="font-size: 18px;">Buy</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="sell.php" style="font-size: 18px;">Sell</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container py-5">
        <h3 class="text-center mb-4">Search Vehicle Listings</h3>
        <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="make" class="form-label">Make:</label>
                    <select id="make" name="make" class="form-select">
                        <option value="">Select Make</option>
                        <option value="Honda">Honda</option>
                        <option value="Toyota">Toyota</option>
                        <option value="Nissan">Nissan</option>
                        <option value="Mercedes-Benz">Mercedes-Benz</option>
                        <option value="BMW">BMW</option>
                        <option value="Audi">Audi</option>
                        <option value="Chevrolet">Chevrolet</option>
                        <option value="Ford">Ford</option>
                        <option value="Lexus">Lexus</option>
                        <option value="Mazda">Mazda</option>
                        <option value="Hyundai">Hyundai</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="model" class="form-label">Model:</label>
                    <input type="text" id="model" name="model" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="year" class="form-label">Year</label>
                    <input type="number" id="year" name="year" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="price_min" class="form-label">Min Price:</label>
                    <input type="number" id="price_min" name="price_min" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="price_max" class="form-label">Max Price:</label>
                    <input type="number" id="price_max" name="price_max" class="form-control">
                </div>
            </div>
            <div class="text-center">
                <button type="submit" name="search" class="btn btn-primary">Search</button>
            </div>
        </form>

        <script>
            const makeSelect = document.getElementById("make");
            const modelSelect = document.getElementById("model");

            function populateModels() {
                const modelsByMake = {
                    "Honda": ["Accord", "Civic", "CR-V", "Pilot"],
                    "Toyota": ["Corolla", "Camry", "RAV4", "Highlander"],
                    "Nissan": ["Altima", "Sentra", "Maxima", "Rogue"],
                    "Mercedes-Benz": ["C-Class", "E-Class", "S-Class", "GLA"],
                    "BMW": ["3 Series", "5 Series", "7 Series", "X5"],
                    "Audi": ["A3", "A4", "A6", "Q5"],
                    "Chevrolet": ["Cruze", "Malibu", "Impala", "Equinox"],
                    "Ford": ["Focus", "Fusion", "Mustang", "Escape"],
                    "Lexus": ["IS", "ES", "RX", "GX"],
                    "Mazda": ["Mazda3", "Mazda6", "CX-5", "CX-9"],
                    "Hyundai": ["Elantra", "Sonata", "Santa Fe", "Tucson"]
                };

                const selectedMake = makeSelect.value;
                modelSelect.innerHTML = '<option value="">Select Model</option>';

                if (selectedMake && modelsByMake[selectedMake]) {
                    modelsByMake[selectedMake].forEach(model => {
                        const option = document.createElement("option");
                        option.value = model;
                        option.textContent = model;
                        modelSelect.appendChild(option);
                    });
                }
            }

            makeSelect.addEventListener("change", populateModels);
        </script>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["search"])) {
            $make = filter_input(INPUT_GET, 'make', FILTER_SANITIZE_STRING);
            $model = filter_input(INPUT_GET, 'model', FILTER_SANITIZE_STRING);
            $year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);
            $price_min = filter_input(INPUT_GET, 'price_min', FILTER_VALIDATE_FLOAT);
            $price_max = filter_input(INPUT_GET, 'price_max', FILTER_VALIDATE_FLOAT);

            $query = "SELECT listings.*, photos.file_path FROM listings
                      LEFT JOIN photos ON listings.id = photos.id
                      WHERE 1=1";
            $params = [];

            if ($make) {
                $query .= " AND make = ?";
                $params[] = $make;
            }
            if ($model) {
                $query .= " AND model LIKE ?";
                $params[] = "%$model%";
            }
            if ($year) {
                $query .= " AND year = ?";
                $params[] = $year;
            }
            if ($price_min) {
                $query .= " AND price >= ?";
                $params[] = $price_min;
            }
            if ($price_max) {
                $query .= " AND price <= ?";
                $params[] = $price_max;
            }

            $stmt = $conn->prepare($query);

            if (!empty($params)) {
                $types = str_repeat('s', count($params));
                $stmt->bind_param($types, ...$params);
            }

            if ($stmt->execute()) {
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    echo '<div class="mt-4">';
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="product">';
                        if ($row['file_path']) {
                            echo '<div class="product-photos"><img src="' . htmlspecialchars($row['file_path']) . '" alt="Vehicle Photo"></div>';
                        }
                        echo '<h4>' . htmlspecialchars($row['make']) . ' ' . htmlspecialchars($row['model']) . '</h4>';
                        echo '<p>Year: ' . htmlspecialchars($row['year']) . '</p>';
                        echo '<p>Price: $' . htmlspecialchars($row['price']) . '</p>';
                        echo '<p>Mileage: ' . htmlspecialchars($row['mileage']) . '</p>';
                        echo '<p>Fuel: ' . htmlspecialchars($row['fuel']) . '</p>';
                        echo '<p>Condition: ' . htmlspecialchars($row['conditions']) . '</p>';
                        echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo '<p class="mt-4">No listings found.</p>';
                }
            } else {
                echo '<p class="mt-4">Error: ' . $stmt->error . '</p>';
            }

            $stmt->close();
            $conn->close();
        }
        ?>
    </div>
</body>

</html>