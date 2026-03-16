<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$cars = $pdo->query("SELECT * FROM cars ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Manage Cars – Admin</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='../css/style.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
    <style>
        body[data-bs-theme="dark"] {
            background-color: #181a1b;
            color: #f8f9fa;
        }
        .theme-toggle {
            position: absolute;
            top: 1.5rem;
            right: 2rem;
            z-index: 10;
        }
    </style>
</head>
<body data-bs-theme="light">
    <button class="btn btn-outline-secondary theme-toggle" id="themeToggle" title="Toggle light/dark mode">
        <i class="fa-solid fa-moon"></i>
    </button>
<?php include 'admin_nav.php'; ?>
<div class='container mt-5'>
    <div class="page-header">
        <h1><i class="fas fa-car me-2"></i>Manage Cars</h1>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href='dashboard.php' class='btn btn-secondary'><i class="fas fa-arrow-left me-2"></i>Back to Dashboard</a>
        <a href='add_car.php' class='btn btn-success'><i class="fas fa-plus me-2"></i>Add New Car</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class='table table-hover mb-0'>
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-2"></i>ID</th>
                        <th><i class="fas fa-car me-2"></i>Make</th>
                        <th><i class="fas fa-car-side me-2"></i>Model</th>
                        <th><i class="fas fa-calendar me-2"></i>Year</th>
                        <th><i class="fas fa-dollar-sign me-2"></i>Price</th>
                        <th><i class="fas fa-info-circle me-2"></i>Status</th>
                        <th><i class="fas fa-cog me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($car = $cars->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr class="fade-in">
                        <td><strong><?= $car['id'] ?></strong></td>
                        <td><?= htmlspecialchars($car['make']) ?></td>
                        <td><?= htmlspecialchars($car['model']) ?></td>
                        <td><?= $car['year'] ?></td>
                        <td><strong class="text-success">$<?= number_format($car['price'], 2) ?></strong></td>
                        <td>
                            <span class="status-badge status-<?= strtolower($car['status']) ?>">
                                <?= htmlspecialchars(ucfirst($car['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href='edit_car.php?id=<?= $car['id'] ?>' class='btn btn-sm btn-primary' title="Edit Car">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href='delete_car.php?id=<?= $car['id'] ?>' class='btn btn-sm btn-danger' onclick="return confirm('Are you sure you want to delete this car?');" title="Delete Car">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                                <?php if ($car['status'] !== 'sold'): ?>
                                    <a href='mark_sold.php?id=<?= $car['id'] ?>' class='btn btn-sm btn-warning' title="Mark as Sold">
                                        <i class="fas fa-check-circle"></i> Mark Sold
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Theme toggle logic
const themeToggle = document.getElementById('themeToggle');
const htmlBody = document.body;
function setTheme(theme) {
    htmlBody.setAttribute('data-bs-theme', theme);
    localStorage.setItem('theme', theme);
    themeToggle.innerHTML = theme === 'dark' ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
}
const savedTheme = localStorage.getItem('theme') || 'light';
setTheme(savedTheme);
themeToggle.addEventListener('click', function() {
    setTheme(htmlBody.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
});
</script>
</body>
</html> 