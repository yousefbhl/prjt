<?php
require_once 'includes/config.php';
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}
$user_id = $_SESSION['user_id'];
$action = isset($_POST['action']) ? $_POST['action'] : '';
$car_id = isset($_POST['car_id']) ? (int)$_POST['car_id'] : 0;
if (!$car_id) {
    echo json_encode(['success' => false, 'error' => 'Invalid car ID']);
    exit;
}
if ($action === 'add') {
    $stmt = $pdo->prepare('INSERT IGNORE INTO wishlists (user_id, car_id) VALUES (?, ?)');
    $success = $stmt->execute([$user_id, $car_id]);
    echo json_encode(['success' => $success]);
    exit;
} elseif ($action === 'remove') {
    $stmt = $pdo->prepare('DELETE FROM wishlists WHERE user_id = ? AND car_id = ?');
    $success = $stmt->execute([$user_id, $car_id]);
    echo json_encode(['success' => $success]);
    exit;
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid action']);
    exit;
} 