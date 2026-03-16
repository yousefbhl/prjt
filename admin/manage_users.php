<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireAdmin();

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Manage Users – Admin</title>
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
    <div class="page-header">
        <h1><i class="fas fa-users me-2"></i>Manage Users</h1>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href='dashboard.php' class='btn btn-secondary'><i class="fas fa-arrow-left me-2"></i>Back to Dashboard</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class='table table-hover mb-0'>
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-2"></i>ID</th>
                        <th><i class="fas fa-user me-2"></i>Username</th>
                        <th><i class="fas fa-envelope me-2"></i>Email</th>
                        <th><i class="fas fa-id-card me-2"></i>Full Name</th>
                        <th><i class="fas fa-user-tag me-2"></i>Role</th>
                        <th><i class="fas fa-cog me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($user = $users->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr class="fade-in">
                        <td><strong><?= $user['id'] ?></strong></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['full_name']) ?></td>
                        <td>
                            <span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-info' ?>">
                                <?= htmlspecialchars(ucfirst($user['role'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <a href='promote_user.php?id=<?= $user['id'] ?>' class='btn btn-sm btn-warning' title="Promote to Admin">
                                        <i class="fas fa-arrow-up"></i> Promote
                                    </a>
                                <?php endif; ?>
                                <a href='delete_user.php?id=<?= $user['id'] ?>' class='btn btn-sm btn-danger' 
                                   onclick="return confirm('Are you sure you want to delete this user?');" title="Delete User">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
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