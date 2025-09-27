<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$appointments = $pdo->query("SELECT a.*, c.make, c.model, u.username FROM appointments a JOIN cars c ON a.car_id = c.id JOIN users u ON a.user_id = u.id ORDER BY a.appointment_date DESC");
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Manage Appointments – Admin</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link href='../css/style.css' rel='stylesheet'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
    <style>
        body[data-bs-theme="dark"] {
            background-color: #181a1b;
            color: #f8f9fa;
        }
        .theme-toggle {
            position: absolute;
            top: 1.5rem;
            right: 2rem;
            z-index: 10;
        }
    </style>
</head>
<body data-bs-theme="light">
    <button class="btn btn-outline-secondary theme-toggle" id="themeToggle" title="Toggle light/dark mode">
        <i class="fa-solid fa-moon"></i>
    </button>
<?php include 'admin_nav.php'; ?>
<div class='container mt-5'>
    <h1 class='mb-4 text-center'>Manage Appointments</h1>
    <a href='dashboard.php' class='btn btn-secondary mb-3'>&larr; Back to Dashboard</a>
    <table class='table table-bordered table-hover'>
        <thead class='table-light'>
            <tr>
                <th>ID</th><th>Car</th><th>User</th><th>Date</th><th>Status</th><th>Notes</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($a = $appointments->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['make'] . ' ' . $a['model']) ?></td>
                <td><?= htmlspecialchars($a['username']) ?></td>
                <td><?= htmlspecialchars($a['appointment_date']) ?></td>
                <td><?= htmlspecialchars($a['status']) ?></td>
                <td><?= htmlspecialchars($a['notes']) ?></td>
                <td>
                    <a href='update_appointment.php?id=<?= $a['id'] ?>' class='btn btn-sm btn-primary'>Update Status</a>
                    <a href='delete_appointment.php?id=<?= $a['id'] ?>' class='btn btn-sm btn-danger' onclick="return confirm('Delete this appointment?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script>
// Theme toggle logic
const themeToggle = document.getElementById('themeToggle');
const htmlBody = document.body;
function setTheme(theme) {
    htmlBody.setAttribute('data-bs-theme', theme);
    localStorage.setItem('theme', theme);
    themeToggle.innerHTML = theme === 'dark' ? '<i class=\"fa-solid fa-sun\"></i>' : '<i class=\"fa-solid fa-moon\"></i>';
}
// On load, set theme from localStorage
const savedTheme = localStorage.getItem('theme') || 'light';
setTheme(savedTheme);
themeToggle.addEventListener('click', function() {
    setTheme(htmlBody.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
});
</script>
</body>
</html> 