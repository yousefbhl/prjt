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
    die("Car not found or not available.");
}

$booking_success = '';
$booking_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_date = trim($_POST['appointment_date']);
    if (empty($appointment_date)) {
        $booking_err = "Please enter an appointment date.";
    } else {
        // (Optional: further validate date, e.g. check if it's in the future, etc.)
        $user_id = $_SESSION['user_id'];
        $sql = "INSERT INTO appointments (car_id, user_id, appointment_date, status, notes) VALUES (?, ?, ?, 'pending', '')";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$car_id, $user_id, $appointment_date])) {
            $booking_success = "Booking (appointment) created successfully!";
        } else {
            $booking_err = "Booking failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Car – Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Book Car: <?= htmlspecialchars($car['make'] . ' ' . $car['model'] . ' (' . $car['year'] . ')') ?></h1>
        <?php if ($booking_success): ?>
            <div class="alert alert-success"><?= $booking_success ?></div>
        <?php endif; ?>
        <?php if ($booking_err): ?>
            <div class="alert alert-danger"><?= $booking_err ?></div>
        <?php endif; ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <form action="" method="post" novalidate>
                            <div class="mb-3">
                                <label for="appointment_date" class="form-label">Appointment Date (YYYY-MM-DD)</label>
                                <input type="date" name="appointment_date" id="appointment_date" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
                        </form>
                        <p class="mt-3 text-center"><a href="car_details.php?id=<?= $car_id ?>">Back to Car Details</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 