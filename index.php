<?php
require_once 'includes/config.php';

// Top Selling Cars This Month
$top_cars = [];
$sql = "SELECT c.id, c.make, c.model, c.year, c.image_url, COUNT(s.id) as sales_count
        FROM sales s
        JOIN cars c ON s.car_id = c.id
        WHERE MONTH(s.sale_date) = MONTH(CURRENT_DATE()) AND YEAR(s.sale_date) = YEAR(CURRENT_DATE())
        GROUP BY c.id, c.make, c.model, c.year, c.image_url
        ORDER BY sales_count DESC
        LIMIT 3";
$stmt = $pdo->query($sql);
if ($stmt) {
    $top_cars = $stmt->fetchAll();
}

// Top Selling Cars This Week
$top_cars_week = [];
$sql = "SELECT c.id, c.make, c.model, c.year, c.image_url, COUNT(s.id) as sales_count
        FROM sales s
        JOIN cars c ON s.car_id = c.id
        WHERE YEARWEEK(s.sale_date, 1) = YEARWEEK(CURRENT_DATE(), 1)
        GROUP BY c.id, c.make, c.model, c.year, c.image_url
        ORDER BY sales_count DESC
        LIMIT 3";
$stmt = $pdo->query($sql);
if ($stmt) {
    $top_cars_week = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Sales - Find Your Dream Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cars.php">Browse Cars</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="container">
                <div class="row align-items-center min-vh-75">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <h1 class="hero-title">Find Your Dream Car</h1>
                            <p class="hero-subtitle">Browse our extensive collection of quality vehicles at the best prices.</p>
                            <a href="cars.php" class="btn btn-primary btn-lg">Browse Cars</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-car-container">
                            <div class="hero-car-image"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Featured Cars Section -->
            <section class="featured-cars-section">
                <div class="row">
                    <div class="col-12">
                        <h2 class="section-title">Featured Cars</h2>
                        <div class="featured-cars-container">
                            <div id="featuredCars">
                                <!-- Featured cars will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Top Selling Cars Section -->
            <section class="top-selling-section">
                <div class="row">
                    <div class="col-md-6">
                        <div class="top-selling-card">
                            <h3 class="card-title">Top Selling Cars This Month</h3>
                            <div class="top-cars-container">
                                <?php if (!empty($top_cars)): ?>
                                    <?php foreach ($top_cars as $car): ?>
                                        <div class="top-car-item">
                                            <img src="<?php echo !empty($car['image_url']) ? htmlspecialchars($car['image_url']) : 'https://via.placeholder.com/80x80/1e3a8a/ffffff?text=' . urlencode(substr($car['make'], 0, 1)); ?>" alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>" class="top-car-image">
                                            <div class="top-car-info">
                                                <h4><?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?></h4>
                                                <p class="year"><?php echo htmlspecialchars($car['year']); ?></p>
                                                <p class="sales-count"><?php echo htmlspecialchars($car['sales_count']); ?> sales</p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="no-data">No sales data for this month yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="top-selling-card">
                            <h3 class="card-title">Top Selling Cars This Week</h3>
                            <div class="top-cars-container">
                                <?php if (!empty($top_cars_week)): ?>
                                    <?php foreach ($top_cars_week as $car): ?>
                                        <div class="top-car-item">
                                            <img src="<?php echo !empty($car['image_url']) ? htmlspecialchars($car['image_url']) : 'https://via.placeholder.com/80x80/1e3a8a/ffffff?text=' . urlencode(substr($car['make'], 0, 1)); ?>" alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>" class="top-car-image">
                                            <div class="top-car-info">
                                                <h4><?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?></h4>
                                                <p class="year"><?php echo htmlspecialchars($car['year']); ?></p>
                                                <p class="sales-count"><?php echo htmlspecialchars($car['sales_count']); ?> sales</p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="no-data">No sales data for this week yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Why Choose Us Section -->
            <section class="why-choose-section">
                <div class="row">
                    <div class="col-12">
                        <h2 class="section-title text-center">Why Choose Us</h2>
                        <div class="row justify-content-center">
                            <div class="col-md-6 col-lg-4">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="fas fa-rocket"></i>
                                    </div>
                                    <h3 class="feature-title">Fast Process</h3>
                                    <p class="feature-description">Get your car faster with our streamlined buying process.</p>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h3 class="feature-title">Quality Assured</h3>
                                    <p class="feature-description">We list only verified and high-quality vehicles.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2025 Car Sales. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html> 