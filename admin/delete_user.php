<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($user_id && $user_id !== $_SESSION['user_id']) {
    // Delete all appointments for this user
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE user_id=?");
    $stmt->execute([$user_id]);
    // Delete all reviews for this user
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE user_id=?");
    $stmt->execute([$user_id]);
    // Delete all sales where this user is the seller
    $stmt = $pdo->prepare("DELETE FROM sales WHERE seller_id=?");
    $stmt->execute([$user_id]);
    // Delete all sales where this user is the buyer
    $stmt = $pdo->prepare("DELETE FROM sales WHERE buyer_id=?");
    $stmt->execute([$user_id]);
    // Now delete the user
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$user_id]);
}
header('Location: manage_users.php');
exit; 