<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';

requireAdmin();

// Get stats
$car_count = $user_count = $sale_count = $appointment_count = 0;

$car_count = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$user_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$sale_count = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$appointment_count = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard – Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Admin Dashboard</h1>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <h5 class="card-title">Cars</h5>
                        <p class="display-5 fw-bold"><?= $car_count ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <h5 class="card-title">Users</h5>
                        <p class="display-5 fw-bold"><?= $user_count ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <h5 class="card-title">Sales</h5>
                        <p class="display-5 fw-bold"><?= $sale_count ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <h5 class="card-title">Appointments</h5>
                        <p class="display-5 fw-bold"><?= $appointment_count ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
// Theme toggle logic
const themeToggle = document.getElementById('themeToggle');
const htmlBody = document.body;
function setTheme(theme) {
    htmlBody.setAttribute('data-bs-theme', theme);
    localStorage.setItem('theme', theme);
    themeToggle.innerHTML = theme === 'dark' ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
}
// On load, set theme from localStorage
const savedTheme = localStorage.getItem('theme') || 'light';
setTheme(savedTheme);
themeToggle.addEventListener('click', function() {
    setTheme(htmlBody.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
});
</script>
</body>
</html> 