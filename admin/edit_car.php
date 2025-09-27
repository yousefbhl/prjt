<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$car_id) {
    header('Location: manage_cars.php');
    exit;
}

$error = '';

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
    $sql = "UPDATE cars SET make=?, model=?, year=?, price=?, mileage=?, color=?, transmission=?, fuel_type=?, status=?, description=?, image_url=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$make, $model, $year, $price, $mileage, $color, $transmission, $fuel_type, $status, $description, $image_url, $car_id])) {
        header('Location: manage_cars.php');
        exit;
    } else {
        $error = 'Failed to update car.';
    }
} else {
    $sql = "SELECT * FROM cars WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$car_id]);
    $car = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$car) {
        header('Location: manage_cars.php');
        exit;
    }
    extract($car);
}
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Edit Car – Admin</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='../css/style.css' rel='stylesheet'>
</head>
<body>
<div class='container mt-5'>
    <h1 class='mb-4 text-center'>Edit Car</h1>
    <a href='manage_cars.php' class='btn btn-secondary mb-3'>&larr; Back to Manage Cars</a>
    <?php if ($error): ?><div class='alert alert-danger'><?= $error ?></div><?php endif; ?>
    <form method='post'>
        <div class='row'>
            <div class='col-md-6 mb-3'><input type='text' name='make' class='form-control' placeholder='Make' value='<?= htmlspecialchars($make) ?>' required></div>
            <div class='col-md-6 mb-3'><input type='text' name='model' class='form-control' placeholder='Model' value='<?= htmlspecialchars($model) ?>' required></div>
        </div>
        <div class='row'>
            <div class='col-md-4 mb-3'><input type='number' name='year' class='form-control' placeholder='Year' value='<?= $year ?>' required></div>
            <div class='col-md-4 mb-3'><input type='number' name='price' class='form-control' placeholder='Price' value='<?= $price ?>' required></div>
            <div class='col-md-4 mb-3'><input type='number' name='mileage' class='form-control' placeholder='Mileage' value='<?= $mileage ?>' required></div>
        </div>
        <div class='row'>
            <div class='col-md-4 mb-3'><input type='text' name='color' class='form-control' placeholder='Color' value='<?= htmlspecialchars($color) ?>'></div>
            <div class='col-md-4 mb-3'><input type='text' name='transmission' class='form-control' placeholder='Transmission' value='<?= htmlspecialchars($transmission) ?>'></div>
            <div class='col-md-4 mb-3'><input type='text' name='fuel_type' class='form-control' placeholder='Fuel Type' value='<?= htmlspecialchars($fuel_type) ?>'></div>
        </div>
        <div class='row'>
            <div class='col-md-6 mb-3'><input type='text' name='status' class='form-control' placeholder='Status (available/sold)' value='<?= htmlspecialchars($status) ?>' required></div>
            <div class='col-md-6 mb-3'><input type='text' name='image_url' class='form-control' placeholder='Image URL' value='<?= htmlspecialchars($image_url) ?>'></div>
        </div>
        <div class='mb-3'><textarea name='description' class='form-control' placeholder='Description'><?= htmlspecialchars($description) ?></textarea></div>
        <button type='submit' class='btn btn-primary'>Update Car</button>
    </form>
</div>
</body>
</html> 