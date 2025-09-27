<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($user_id) {
    $sql = "UPDATE users SET role='admin' WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
}
header('Location: manage_users.php');
exit; 