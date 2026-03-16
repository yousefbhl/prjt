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
                        <a class="nav-link" href="cars.php">Browse Cars</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($username); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if ($role === 'admin'): ?>
                                <li><a class="dropdown-item" href="admin/dashboard.php">Admin Dashboard</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="profile-section fade-in">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </div>
                <div class="profile-info">
                    <h2>Welcome, <?= htmlspecialchars($username) ?>!</h2>
                    <p><span class="badge bg-info"><?= htmlspecialchars(ucfirst($role)) ?></span></p>
                </div>
            </div>
            <div class="d-flex gap-2 mb-4">
                <a href="cars.php" class="btn btn-primary">
                    <i class="fas fa-car me-2"></i>Browse Cars
                </a>
                <button class="btn btn-secondary" data-bs-toggle="collapse" data-bs-target="#editProfileForm">
                    <i class="fas fa-edit me-2"></i>Edit Profile
                </button>
                <a href="logout.php" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        <div class="collapse mb-4" id="editProfileForm">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Profile Information</h5>
                </div>
                <div class="card-body">
                    <?php if ($edit_success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i><?= $edit_success ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($edit_error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?= $edit_error ?>
                        </div>
                    <?php endif; ?>
                    <form method="post">
                        <input type="hidden" name="edit_profile" value="1">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">
                                <i class="fas fa-id-card me-2"></i>Full Name
                            </label>
                            <input type="text" name="full_name" id="full_name" class="form-control" 
                                   value="<?= htmlspecialchars($user_info['full_name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Email
                            </label>
                            <input type="email" name="email" id="email" class="form-control" 
                                   value="<?= htmlspecialchars($user_info['email']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>New Password
                            </label>
                            <input type="password" name="password" id="password" class="form-control"
                                   placeholder="Leave blank to keep current password">
                            <small class="form-text text-muted">Leave blank if you don't want to change your password.</small>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="profile-section fade-in">
            <h2 class="mb-4"><i class="fas fa-calendar-check me-2"></i>My Appointments</h2>
            <?php if (empty($appointments)): ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h3>No Appointments Yet</h3>
                    <p>You haven't booked any appointments. Start browsing cars to schedule a viewing!</p>
                    <a href="cars.php" class="btn btn-primary mt-3">
                        <i class="fas fa-car me-2"></i>Browse Cars
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="fas fa-car me-2"></i>Car</th>
                                <th><i class="fas fa-calendar me-2"></i>Date</th>
                                <th><i class="fas fa-info-circle me-2"></i>Status</th>
                                <th><i class="fas fa-sticky-note me-2"></i>Notes</th>
                                <th><i class="fas fa-cog me-2"></i>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($appointments as $appt): ?>
                            <tr class="fade-in">
                                <td><strong><?= htmlspecialchars($appt['make'] . ' ' . $appt['model'] . ' (' . $appt['year'] . ')') ?></strong></td>
                                <td><?= htmlspecialchars($appt['appointment_date']) ?></td>
                                <td>
                                    <span class="status-badge status-<?= strtolower($appt['status']) ?>">
                                        <?= htmlspecialchars(ucfirst($appt['status'])) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($appt['notes']) ?: '<span class="text-muted">-</span>' ?></td>
                                <td>
                                    <?php if ($appt['status'] === 'pending'): ?>
                                        <a href="profile.php?cancel_appointment=<?= $appt['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to cancel this appointment?');">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="profile-section fade-in">
            <h3 class="mb-4"><i class="fas fa-heart me-2"></i>My Wishlist</h3>
            <?php if (empty($wishlist_cars)): ?>
                <div class="empty-state">
                    <i class="fas fa-heart"></i>
                    <h3>Your Wishlist is Empty</h3>
                    <p>Start adding cars you like to your wishlist for easy access later!</p>
                    <a href="cars.php" class="btn btn-primary mt-3">
                        <i class="fas fa-car me-2"></i>Browse Cars
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($wishlist_cars as $car): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card car-card h-100">
                                <img src="<?php echo !empty($car['image_url']) ? htmlspecialchars($car['image_url']) : 'https://via.placeholder.com/400x250/1e3a8a/ffffff?text=' . urlencode($car['make'] . ' ' . $car['model']); ?>" 
                                     class="card-img-top" alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title"><?= htmlspecialchars($car['make'] . ' ' . $car['model']) ?></h5>
                                            <h6 class="card-subtitle mb-2 text-muted"><?= $car['year'] ?></h6>
                                        </div>
                                        <button class="btn btn-link p-0 remove-wishlist-btn" data-car-id="<?= $car['id'] ?>" title="Remove from Wishlist">
                                            <i class="fa-solid fa-heart text-danger fa-lg"></i>
                                        </button>
                                    </div>
                                    <div class="car-details mb-3">
                                        <p class="card-text mb-2">
                                            <strong><i class="fas fa-dollar-sign me-1"></i>Price:</strong> 
                                            <span class="text-success fw-bold">$<?= number_format($car['price']) ?></span>
                                        </p>
                                        <p class="card-text mb-2">
                                            <strong><i class="fas fa-tachometer-alt me-1"></i>Mileage:</strong> 
                                            <?= number_format($car['mileage']) ?> miles
                                        </p>
                                        <p class="card-text mb-2">
                                            <strong><i class="fas fa-cog me-1"></i>Transmission:</strong> 
                                            <?= ucfirst($car['transmission']) ?>
                                        </p>
                                        <p class="card-text">
                                            <strong><i class="fas fa-gas-pump me-1"></i>Fuel:</strong> 
                                            <?= ucfirst($car['fuel_type']) ?>
                                        </p>
                                    </div>
                                    <div class="card-actions">
                                        <a href="car_details.php?id=<?= $car['id'] ?>" class="btn btn-primary btn-sm w-100">
                                            <i class="fas fa-eye me-2"></i>View Details
                                        </a>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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