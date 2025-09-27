<?php
require_once 'includes/auth.php';
require_once 'includes/config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$role = $_SESSION['role'];

// Handle appointment cancellation
if (isset($_GET['cancel_appointment'])) {
    $appt_id = (int)$_GET['cancel_appointment'];
    $sql = "UPDATE appointments SET status='cancelled' WHERE id=? AND user_id=? AND status='pending'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$appt_id, $user_id]);
    header('Location: profile.php');
    exit;
}

// Fetch user appointments
$sql = "SELECT a.*, c.make, c.model, c.year FROM appointments a JOIN cars c ON a.car_id = c.id WHERE a.user_id=? ORDER BY a.appointment_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll();

// Fetch user info for editing
$sql = "SELECT full_name, email FROM users WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user_info = $stmt->fetch();

// Fetch user wishlist cars
$wishlist_cars = [];
$sql = "SELECT c.* FROM wishlists w JOIN cars c ON w.car_id = c.id WHERE w.user_id = ? ORDER BY w.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$wishlist_cars = $stmt->fetchAll();

$edit_success = $edit_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_profile'])) {
    $new_name = trim($_POST['full_name']);
    $new_email = trim($_POST['email']);
    $new_password = $_POST['password'];
    if (empty($new_name) || empty($new_email)) {
        $edit_error = 'Name and email cannot be empty.';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $edit_error = 'Invalid email format.';
    } else {
        if (!empty($new_password)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET full_name=?, email=?, password=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$new_name, $new_email, $hashed, $user_id]);
        } else {
            $sql = "UPDATE users SET full_name=?, email=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$new_name, $new_email, $user_id]);
        }
        if ($stmt) {
            $edit_success = 'Profile updated successfully!';
            $user_info['full_name'] = $new_name;
            $user_info['email'] = $new_email;
        } else {
            $edit_error = 'Failed to update profile.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard – Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Welcome, <?= htmlspecialchars($username) ?>!</h1>
        <div class="mb-4 text-center">
            <span class="badge bg-info">Role: <?= htmlspecialchars($role) ?></span>
            <a href="logout.php" class="btn btn-outline-danger ms-3">Logout</a>
        </div>
        <div class="mb-4 text-center">
            <a href="cars.php" class="btn btn-primary">Browse Cars</a>
            <button class="btn btn-secondary ms-2" data-bs-toggle="collapse" data-bs-target="#editProfileForm">Edit Profile</button>
        </div>
        <div class="collapse mb-4" id="editProfileForm">
            <div class="card card-body">
                <?php if ($edit_success): ?><div class="alert alert-success"><?= $edit_success ?></div><?php endif; ?>
                <?php if ($edit_error): ?><div class="alert alert-danger"><?= $edit_error ?></div><?php endif; ?>
                <form method="post">
                    <input type="hidden" name="edit_profile" value="1">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" name="full_name" id="full_name" class="form-control" value="<?= htmlspecialchars($user_info['full_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($user_info['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </form>
            </div>
        </div>
        <h2 class="mb-3">My Appointments</h2>
        <?php if (empty($appointments)): ?>
            <div class="alert alert-info">You have no appointments yet.</div>
        <?php else: ?>
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Car</th><th>Date</th><th>Status</th><th>Notes</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($appointments as $appt): ?>
                    <tr>
                        <td><?= htmlspecialchars($appt['make'] . ' ' . $appt['model'] . ' (' . $appt['year'] . ')') ?></td>
                        <td><?= htmlspecialchars($appt['appointment_date']) ?></td>
                        <td><?= htmlspecialchars(ucfirst($appt['status'])) ?></td>
                        <td><?= htmlspecialchars($appt['notes']) ?></td>
                        <td>
                            <?php if ($appt['status'] === 'pending'): ?>
                                <a href="profile.php?cancel_appointment=<?= $appt['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Cancel this appointment?');">Cancel</a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <div class="mb-5">
            <h3 class="mb-3">My Wishlist</h3>
            <?php if (empty($wishlist_cars)): ?>
                <div class="alert alert-info">You have no cars in your wishlist yet.</div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($wishlist_cars as $car): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="card-title"><?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?></h5>
                                            <h6 class="card-subtitle mb-2 text-muted"><?= $car['year'] ?></h6>
                                        </div>
                                        <button class="btn btn-link p-0 remove-wishlist-btn" data-car-id="<?= $car['id'] ?>" title="Remove from Wishlist">
                                            <i class="fa-solid fa-heart text-danger fa-lg"></i>
                                        </button>
                                    </div>
                                    <div class="car-details">
                                        <p class="card-text">
                                            <strong>Price:</strong> $<?= number_format($car['price']) ?><br>
                                            <strong>Mileage:</strong> <?= number_format($car['mileage']) ?> miles<br>
                                            <strong>Transmission:</strong> <?= ucfirst($car['transmission']) ?><br>
                                            <strong>Fuel:</strong> <?= ucfirst($car['fuel_type']) ?>
                                        </p>
                                    </div>
                                    <div class="card-actions">
                                        <a href="car_details.php?id=<?= $car['id'] ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    $(document).on('click', '.remove-wishlist-btn', function(e) {
        e.preventDefault();
        var btn = $(this);
        var carId = btn.data('car-id');
        $.post('wishlist.php', {
            action: 'remove',
            car_id: carId
        }, function(res) {
            if (res.success) {
                btn.closest('.col-md-6, .col-lg-4').fadeOut(300, function() { $(this).remove(); });
            }
        }, 'json');
    });
    </script>
</body>
</html> 