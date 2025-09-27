<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($car_id) {
    $sql = "UPDATE cars SET status='sold' WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$car_id]);
}
header('Location: manage_cars.php');
exit; 