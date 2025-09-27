<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make = trim($_POST['make']);
    $model = trim($_POST['model']);
    $year = (int)$_POST['year'];
    $price = (float)$_POST['price'];
    $mileage = (int)$_POST['mileage'];
    $color = trim($_POST['color']);
    $transmission = trim($_POST['transmission']);
    $fuel_type = trim($_POST['fuel_type']);
    $status = trim($_POST['status']);
    $description = trim($_POST['description']);
    $image_url = trim($_POST['image_url']);
    $sql = "INSERT INTO cars (make, model, year, price, mileage, color, transmission, fuel_type, status, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$make, $model, $year, $price, $mileage, $color, $transmission, $fuel_type, $status, $description, $image_url])) {
        header('Location: manage_cars.php');
        exit;
    } else {
        $error = 'Failed to add car.';
    }
}
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Add Car – Admin</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='../css/style.css' rel='stylesheet'>
</head>
<body>
<div class='container mt-5'>
    <h1 class='mb-4 text-center'>Add New Car</h1>
    <a href='manage_cars.php' class='btn btn-secondary mb-3'>&larr; Back to Manage Cars</a>
    <?php if ($error): ?><div class='alert alert-danger'><?= $error ?></div><?php endif; ?>
    <form method='post'>
        <div class='row'>
            <div class='col-md-6 mb-3'><input type='text' name='make' class='form-control' placeholder='Make' required></div>
            <div class='col-md-6 mb-3'><input type='text' name='model' class='form-control' placeholder='Model' required></div>
        </div>
        <div class='row'>
            <div class='col-md-4 mb-3'><input type='number' name='year' class='form-control' placeholder='Year' required></div>
            <div class='col-md-4 mb-3'><input type='number' name='price' class='form-control' placeholder='Price' required></div>
            <div class='col-md-4 mb-3'><input type='number' name='mileage' class='form-control' placeholder='Mileage' required></div>
        </div>
        <div class='row'>
            <div class='col-md-4 mb-3'><input type='text' name='color' class='form-control' placeholder='Color'></div>
            <div class='col-md-4 mb-3'><input type='text' name='transmission' class='form-control' placeholder='Transmission'></div>
            <div class='col-md-4 mb-3'><input type='text' name='fuel_type' class='form-control' placeholder='Fuel Type'></div>
        </div>
        <div class='row'>
            <div class='col-md-6 mb-3'><input type='text' name='status' class='form-control' placeholder='Status (available/sold)' required></div>
            <div class='col-md-6 mb-3'><input type='text' name='image_url' class='form-control' placeholder='Image URL'></div>
        </div>
        <div class='mb-3'><textarea name='description' class='form-control' placeholder='Description'></textarea></div>
        <button type='submit' class='btn btn-success'>Add Car</button>
    </form>
</div>
</body>
</html> 