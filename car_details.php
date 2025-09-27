<?php
require_once 'includes/config.php';

$car_id = (isset($_GET['id']) && is_numeric($_GET['id'])) ? (int) $_GET['id'] : 0;

$sql = "SELECT id, make, model, year, price, mileage, color, transmission, fuel_type, status, description, image_url FROM cars WHERE id = ? AND status = 'available' LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    die("Car not found or not available.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($car['make'] . ' ' . $car['model'] . ' (' . $car['year'] . ')') ?> – Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center"><?= htmlspecialchars($car['make'] . ' ' . $car['model'] . ' (' . $car['year'] . ')') ?></h1>
        <div class="row">
            <div class="col-md-6">
                <img src="<?php echo !empty($car['image_url']) ? htmlspecialchars($car['image_url']) : 'https://via.placeholder.com/600x400/1e3a8a/ffffff?text=' . urlencode($car['make'] . ' ' . $car['model']); ?>" 
                     class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>">
            </div>
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="card-title">Car Details</h5>
                        <p class="card-text"><?= htmlspecialchars($car['description']) ?></p>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item">Price: $<?= number_format($car['price'], 2) ?></li>
                            <li class="list-group-item">Mileage: <?= number_format($car['mileage']) ?> miles</li>
                            <li class="list-group-item">Color: <?= htmlspecialchars($car['color']) ?></li>
                            <li class="list-group-item">Transmission: <?= ucfirst(htmlspecialchars($car['transmission'])) ?></li>
                            <li class="list-group-item">Fuel Type: <?= ucfirst(htmlspecialchars($car['fuel_type'])) ?></li>
                        </ul>
                        <a href="cars.php" class="btn btn-secondary">Back to Cars</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 