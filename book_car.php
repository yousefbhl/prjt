<?php
require_once 'includes/auth.php';
require_once 'includes/config.php';

requireLogin();

$car_id = (isset($_GET['id']) && is_numeric($_GET['id'])) ? (int) $_GET['id'] : 0;

// Check if car exists and is available
$sql = "SELECT id, make, model, year FROM cars WHERE id = ? AND status = 'available' LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    die('Car not found or not available.');
}

$booking_success = '';
$booking_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_date = trim($_POST['appointment_date']);
    if (empty($appointment_date)) {
        $booking_err = 'Please enter an appointment date.';
    } else {
        $user_id = $_SESSION['user_id'];
        $sql = "INSERT INTO appointments (car_id, user_id, appointment_date, status, notes) VALUES (?, ?, ?, 'pending', '')";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$car_id, $user_id, $appointment_date])) {
            $booking_success = 'Booking (appointment) created successfully!';
        } else {
            $booking_err = 'Booking failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Car - Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="cars.php">Browse Cars</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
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

    <section class="inner-hero">
        <div class="container">
            <h1>Book Appointment</h1>
            <p>Reserve a viewing slot for <?php echo htmlspecialchars($car['make'] . ' ' . $car['model'] . ' (' . $car['year'] . ')'); ?>.</p>
        </div>
    </section>

    <div class="main-content py-5">
        <div class="container">
            <?php if ($booking_success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($booking_success); ?></div>
            <?php endif; ?>
            <?php if ($booking_err): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($booking_err); ?></div>
            <?php endif; ?>

            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">Schedule Your Visit</div>
                        <div class="card-body">
                            <form action="" method="post" novalidate>
                                <div class="mb-3">
                                    <label for="appointment_date" class="form-label">Appointment Date</label>
                                    <input type="date" name="appointment_date" id="appointment_date" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
                            </form>
                            <p class="mt-3 text-center mb-0">
                                <a href="car_details.php?id=<?php echo $car_id; ?>" class="btn btn-outline-secondary btn-sm">Back to Car Details</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2026 Car Sales. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
