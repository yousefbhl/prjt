<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($appointment_id) {
    $sql = "DELETE FROM appointments WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$appointment_id]);
}
header('Location: manage_appointments.php');
exit; 