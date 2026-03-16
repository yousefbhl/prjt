<?php
require_once 'includes/config.php';

// Get filter parameters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 999999;
$transmission = isset($_GET['transmission']) ? $_GET['transmission'] : '';
$fuel_type = isset($_GET['fuel_type']) ? $_GET['fuel_type'] : '';
$min_year = isset($_GET['min_year']) ? (int)$_GET['min_year'] : 1990;
$max_year = isset($_GET['max_year']) ? (int)$_GET['max_year'] : date('Y');
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'price_asc';

// Build query with filters
$sql = "SELECT * FROM cars WHERE status = 'available'";
$params = [];

if (!empty($search)) {
    $sql .= " AND (make LIKE ? OR model LIKE ? OR CONCAT(make, ' ', model) LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$sql .= " AND price BETWEEN ? AND ?";
$params[] = $min_price;
$params[] = $max_price;

if (!empty($transmission)) {
    $sql .= " AND transmission = ?";
    $params[] = $transmission;
}

if (!empty($fuel_type)) {
    $sql .= " AND fuel_type = ?";
    $params[] = $fuel_type;
}

$sql .= " AND year BETWEEN ? AND ?";
$params[] = $min_year;
$params[] = $max_year;

// Add sorting
switch ($sort) {
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    case 'year_desc':
        $sql .= " ORDER BY year DESC";
        break;
    case 'year_asc':
        $sql .= " ORDER BY year ASC";
        break;
    case 'mileage_asc':
        $sql .= " ORDER BY mileage ASC";
        break;
    case 'mileage_desc':
        $sql .= " ORDER BY mileage DESC";
        break;
    default:
        $sql .= " ORDER BY price ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// Get filter options for dropdowns
$transmissions = $pdo->query("SELECT DISTINCT transmission FROM cars WHERE status = 'available'")->fetchAll(PDO::FETCH_COLUMN);
$fuel_types = $pdo->query("SELECT DISTINCT fuel_type FROM cars WHERE status = 'available'")->fetchAll(PDO::FETCH_COLUMN);
$min_car_year = $pdo->query("SELECT MIN(year) FROM cars WHERE status = 'available'")->fetchColumn();
$max_car_year = $pdo->query("SELECT MAX(year) FROM cars WHERE status = 'available'")->fetchColumn();
$min_car_price = $pdo->query("SELECT MIN(price) FROM cars WHERE status = 'available'")->fetchColumn();
$max_car_price = $pdo->query("SELECT MAX(price) FROM cars WHERE status = 'available'")->fetchColumn();

// Fetch wishlist car IDs for logged-in user
$wishlist_car_ids = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('SELECT car_id FROM wishlists WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $wishlist_car_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Cars - Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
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

    <div class="container mt-4">
        <h1 class="mb-4">Browse Cars</h1>
        
        <!-- Search, Sort, and Filter Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Browse Cars</h5>
            </div>
            <div class="card-body">
                <form id="filterForm" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-6 mb-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Search by make, model..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="sort" class="form-label">Sort by</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="year_desc" <?php echo $sort == 'year_desc' ? 'selected' : ''; ?>>Year: Newest First</option>
                                <option value="year_asc" <?php echo $sort == 'year_asc' ? 'selected' : ''; ?>>Year: Oldest First</option>
                                <option value="mileage_asc" <?php echo $sort == 'mileage_asc' ? 'selected' : ''; ?>>Mileage: Low to High</option>
                                <option value="mileage_desc" <?php echo $sort == 'mileage_desc' ? 'selected' : ''; ?>>Mileage: High to Low</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3 d-flex align-items-end">
                            <button class="btn btn-outline-secondary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                                Show Filters
                            </button>
                        </div>
                    </div>
                    <div class="collapse" id="filterCollapse">
                        <div class="row mt-3">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Price Range</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" class="form-control" name="min_price" placeholder="Min" 
                                               value="<?php echo $min_price == 0 ? '' : $min_price; ?>" min="<?php echo $min_car_price; ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" class="form-control" name="max_price" placeholder="Max" 
                                               value="<?php echo $max_price == 999999 ? '' : $max_price; ?>" max="<?php echo $max_car_price; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="transmission" class="form-label">Transmission</label>
                                <select class="form-select" id="transmission" name="transmission">
                                    <option value="">All</option>
                                    <?php foreach ($transmissions as $trans): ?>
                                        <option value="<?php echo htmlspecialchars($trans); ?>" 
                                                <?php echo $transmission == $trans ? 'selected' : ''; ?>>
                                            <?php echo ucfirst(htmlspecialchars($trans)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type</label>
                                <select class="form-select" id="fuel_type" name="fuel_type">
                                    <option value="">All</option>
                                    <?php foreach ($fuel_types as $fuel): ?>
                                        <option value="<?php echo htmlspecialchars($fuel); ?>" 
                                                <?php echo $fuel_type == $fuel ? 'selected' : ''; ?>>
                                            <?php echo ucfirst(htmlspecialchars($fuel)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Year Range</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" class="form-control" name="min_year" placeholder="Min" 
                                               value="<?php echo $min_year == 1990 ? '' : $min_year; ?>" 
                                               min="<?php echo $min_car_year; ?>" max="<?php echo $max_car_year; ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" class="form-control" name="max_year" placeholder="Max" 
                                               value="<?php echo $max_year == date('Y') ? '' : $max_year; ?>" 
                                               min="<?php echo $min_car_year; ?>" max="<?php echo $max_car_year; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">Filter</button>
                                <a href="cars.php" class="btn btn-outline-secondary">Clear</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Summary -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted"><?php echo count($cars); ?> car(s) found</span>
        </div>

        <!-- Cars List -->
        <div class="row">
            <?php if (empty($cars)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5>No cars found</h5>
                        <p>Try adjusting your search criteria or browse all available cars.</p>
                        <a href="cars.php" class="btn btn-primary">View All Cars</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($cars as $car): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card car-card h-100">
                            <img src="<?php echo !empty($car['image_url']) ? htmlspecialchars($car['image_url']) : 'https://via.placeholder.com/400x250/1e3a8a/ffffff?text=' . urlencode($car['make'] . ' ' . $car['model']); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="card-title"><?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?></h5>
                                        <h6 class="card-subtitle mb-2 text-muted"><?php echo $car['year']; ?></h6>
                                    </div>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <button class="btn btn-link p-0 wishlist-btn" data-car-id="<?php echo $car['id']; ?>" title="Save to Wishlist">
                                            <i class="fa-heart fa-lg <?php echo in_array($car['id'], $wishlist_car_ids) ? 'fa-solid text-danger' : 'fa-regular text-secondary'; ?>"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <div class="car-details">
                                    <p class="card-text">
                                        <strong>Price:</strong> $<?php echo number_format($car['price']); ?><br>
                                        <strong>Mileage:</strong> <?php echo number_format($car['mileage']); ?> miles<br>
                                        <strong>Transmission:</strong> <?php echo ucfirst($car['transmission']); ?><br>
                                        <strong>Fuel:</strong> <?php echo ucfirst($car['fuel_type']); ?>
                                    </p>
                                </div>
                                <div class="card-actions">
                                    <a href="car_details.php?id=<?php echo $car['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    <a href="book_car.php?id=<?php echo $car['id']; ?>" class="btn btn-success btn-sm">Book Appointment</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        // Auto-submit form when select elements change
        document.getElementById('sort').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
        
        // Enable Enter key to submit search
        document.getElementById('search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('filterForm').submit();
            }
        });
        // Optionally, auto-open filter if any filter is active
        document.addEventListener('DOMContentLoaded', function() {
            var hasFilter = false;
            var filterFields = ['min_price','max_price','transmission','fuel_type','min_year','max_year'];
            filterFields.forEach(function(field) {
                var el = document.getElementsByName(field)[0];
                if (el && el.value && el.value !== '' && el.value !== 'All') {
                    hasFilter = true;
                }
            });
            if (hasFilter) {
                var filterCollapse = document.getElementById('filterCollapse');
                if (filterCollapse && !filterCollapse.classList.contains('show')) {
                    new bootstrap.Collapse(filterCollapse, {toggle: true});
                }
            }
            // --- Autocomplete for search bar ---
            $("#search").autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "api/search-suggestions.php",
                        dataType: "json",
                        data: { q: request.term },
                        success: function(data) {
                            response($.map(data, function(item) {
                                return {
                                    label: item.text,
                                    value: item.text
                                };
                            }));
                        }
                    });
                },
                minLength: 2
            });
        });

        $(document).on('click', '.wishlist-btn', function(e) {
            e.preventDefault();
            var btn = $(this);
            var carId = btn.data('car-id');
            var icon = btn.find('i');
            var isWishlisted = icon.hasClass('fa-solid');
            $.post('wishlist.php', {
                action: isWishlisted ? 'remove' : 'add',
                car_id: carId
            }, function(res) {
                if (res.success) {
                    icon.toggleClass('fa-solid fa-regular text-danger text-secondary');
                } else if (res.error === 'Not logged in') {
                    window.location.href = 'login.php';
                }
            }, 'json');
        });
    </script>
</body>
</html> 