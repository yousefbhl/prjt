<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($car_id) {
    // Delete related reviews
    $sql = "DELETE FROM reviews WHERE car_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$car_id]);
    // Delete related sales
    $sql = "DELETE FROM sales WHERE car_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$car_id]);
    // Delete related appointments
    $sql = "DELETE FROM appointments WHERE car_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$car_id]);
    // Now delete the car
    $sql = "DELETE FROM cars WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$car_id]);
}
header('Location: manage_cars.php');
exit; 