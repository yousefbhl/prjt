<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$sales = $pdo->query("SELECT s.*, c.make, c.model, u1.username AS seller, u2.username AS buyer FROM sales s JOIN cars c ON s.car_id = c.id JOIN users u1 ON s.seller_id = u1.id JOIN users u2 ON s.buyer_id = u2.id ORDER BY s.sale_date DESC");
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Manage Sales – Admin</title>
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
    <h1 class='mb-4 text-center'>Manage Sales</h1>
    <a href='dashboard.php' class='btn btn-secondary mb-3'>&larr; Back to Dashboard</a>
    <table class='table table-bordered table-hover'>
        <thead class='table-light'>
            <tr>
                <th>ID</th><th>Car</th><th>Seller</th><th>Buyer</th><th>Price</th><th>Date</th><th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($s = $sales->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['make'] . ' ' . $s['model']) ?></td>
                <td><?= htmlspecialchars($s['seller']) ?></td>
                <td><?= htmlspecialchars($s['buyer']) ?></td>
                <td>$<?= number_format($s['sale_price'], 2) ?></td>
                <td><?= htmlspecialchars($s['sale_date']) ?></td>
                <td><?= htmlspecialchars($s['payment_status']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script>
// Theme toggle logic
const themeToggle = document.getElementById('themeToggle');
const htmlBody = document.body;
function setTheme(theme) {
    htmlBody.setAttribute('data-bs-theme', theme);
    localStorage.setItem('theme', theme);
    themeToggle.innerHTML = theme === 'dark' ? '<i class=\"fa-solid fa-sun\"></i>' : '<i class=\"fa-solid fa-moon\"></i>';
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