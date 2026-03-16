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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-car me-2"></i>Car Sales
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="cars.php">Browse Cars</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">Admin Dashboard</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="nav-link" href="login.php">Login</a>
                        <a class="btn btn-primary ms-2" href="register.php">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="page-header mb-4">
            <h1><i class="fas fa-car me-2"></i><?= htmlspecialchars($car['make'] . ' ' . $car['model'] . ' (' . $car['year'] . ')') ?></h1>
        </div>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="car-details-image">
                    <img src="<?php echo !empty($car['image_url']) ? htmlspecialchars($car['image_url']) : 'https://via.placeholder.com/600x400/1e3a8a/ffffff?text=' . urlencode($car['make'] . ' ' . $car['model']); ?>" 
                         class="img-fluid w-100" alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="car-details-container">
                    <h3 class="mb-4"><i class="fas fa-info-circle me-2"></i>Car Details</h3>
                    <?php if (!empty($car['description'])): ?>
                        <p class="mb-4" style="color: var(--text-light); line-height: 1.8;"><?= htmlspecialchars($car['description']) ?></p>
                    <?php endif; ?>
                    <ul class="car-specs-list list-group mb-4">
                        <li class="list-group-item">
                            <strong><i class="fas fa-dollar-sign me-2"></i>Price:</strong>
                            <span class="text-success fw-bold fs-5">$<?= number_format($car['price'], 2) ?></span>
                        </li>
                        <li class="list-group-item">
                            <strong><i class="fas fa-tachometer-alt me-2"></i>Mileage:</strong>
                            <span><?= number_format($car['mileage']) ?> miles</span>
                        </li>
                        <li class="list-group-item">
                            <strong><i class="fas fa-palette me-2"></i>Color:</strong>
                            <span><?= htmlspecialchars($car['color']) ?></span>
                        </li>
                        <li class="list-group-item">
                            <strong><i class="fas fa-cog me-2"></i>Transmission:</strong>
                            <span><?= ucfirst(htmlspecialchars($car['transmission'])) ?></span>
                        </li>
                        <li class="list-group-item">
                            <strong><i class="fas fa-gas-pump me-2"></i>Fuel Type:</strong>
                            <span><?= ucfirst(htmlspecialchars($car['fuel_type'])) ?></span>
                        </li>
                        <li class="list-group-item">
                            <strong><i class="fas fa-calendar me-2"></i>Year:</strong>
                            <span><?= $car['year'] ?></span>
                        </li>
                    </ul>
                    <div class="d-flex gap-2">
                        <a href="cars.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Back to Cars</a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="book_car.php?car_id=<?= $car['id'] ?>" class="btn btn-primary"><i class="fas fa-calendar-check me-2"></i>Book Appointment</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt me-2"></i>Login to Book</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 