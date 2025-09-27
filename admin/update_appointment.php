<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$appointment_id) {
    header('Location: manage_appointments.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = trim($_POST['status']);
    $notes = trim($_POST['notes']);
    $sql = "UPDATE appointments SET status=?, notes=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$status, $notes, $appointment_id])) {
        header('Location: manage_appointments.php');
        exit;
    } else {
        $error = 'Failed to update appointment.';
    }
} else {
    $sql = "SELECT * FROM appointments WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$appointment_id]);
    $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$appointment) {
        header('Location: manage_appointments.php');
        exit;
    }
    extract($appointment);
}
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Update Appointment – Admin</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='../css/style.css' rel='stylesheet'>
</head>
<body>
<div class='container mt-5'>
    <h1 class='mb-4 text-center'>Update Appointment</h1>
    <a href='manage_appointments.php' class='btn btn-secondary mb-3'>&larr; Back to Manage Appointments</a>
    <?php if ($error): ?><div class='alert alert-danger'><?= $error ?></div><?php endif; ?>
    <form method='post'>
        <div class='mb-3'>
            <label for='status' class='form-label'>Status</label>
            <select name='status' id='status' class='form-select' required>
                <option value='pending' <?= ($status === 'pending') ? 'selected' : '' ?>>Pending</option>
                <option value='completed' <?= ($status === 'completed') ? 'selected' : '' ?>>Completed</option>
                <option value='cancelled' <?= ($status === 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
        <div class='mb-3'>
            <label for='notes' class='form-label'>Notes</label>
            <textarea name='notes' id='notes' class='form-control'><?= htmlspecialchars($notes) ?></textarea>
        </div>
        <button type='submit' class='btn btn-primary'>Update Appointment</button>
    </form>
</div>
</body>
</html> 