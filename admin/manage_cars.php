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
</head>
<body>
<?php include 'admin_nav.php'; ?>
<div class='container mt-5'>
    <h1 class='mb-4 text-center'>Manage Cars</h1>
    <a href='dashboard.php' class='btn btn-secondary mb-3'>&larr; Back to Dashboard</a>
    <table class='table table-bordered table-hover'>
        <thead class='table-light'>
            <tr>
                <th>ID</th><th>Make</th><th>Model</th><th>Year</th><th>Price</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($car = $cars->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $car['id'] ?></td>
                <td><?= htmlspecialchars($car['make']) ?></td>
                <td><?= htmlspecialchars($car['model']) ?></td>
                <td><?= $car['year'] ?></td>
                <td>$<?= number_format($car['price'], 2) ?></td>
                <td><?= htmlspecialchars($car['status']) ?></td>
                <td>
                    <a href='edit_car.php?id=<?= $car['id'] ?>' class='btn btn-sm btn-primary'>Edit</a>
                    <a href='delete_car.php?id=<?= $car['id'] ?>' class='btn btn-sm btn-danger' onclick="return confirm('Delete this car?');">Delete</a>
                    <?php if ($car['status'] !== 'sold'): ?>
                        <a href='mark_sold.php?id=<?= $car['id'] ?>' class='btn btn-sm btn-warning'>Mark as Sold</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <a href='add_car.php' class='btn btn-success'>Add New Car</a>
</div>
</body>
</html> 