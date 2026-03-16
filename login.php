<?php
require_once 'includes/config.php';

// Initialize variables
$username_email = $password = '';
$login_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_email = trim($_POST['username_email']);
    $password = $_POST['password'];

    if (empty($username_email) || empty($password)) {
        $login_err = 'Please enter your username/email and password.';
    } else {
        // Check if user exists by username or email
        $sql = 'SELECT id, username, password, role FROM users WHERE username = ? OR email = ? LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username_email, $username_email]);
        $user = $stmt->fetch();
        if ($user) {
            if (password_verify($password, $user['password'])) {
                // Password is correct, start session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $login_err = 'Invalid password.';
            }
        } else {
            $login_err = 'No account found with that username/email.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="row justify-content-center w-100">
            <div class="col-md-5 col-lg-4">
                <div class="auth-card fade-in">
                    <div class="auth-card-header">
                        <h2><i class="fas fa-sign-in-alt me-2"></i>Login</h2>
                        <p class="mb-0 mt-2" style="opacity: 0.9;">Welcome back! Please login to your account.</p>
                    </div>
                    <div class="auth-card-body">
                        <?php if ($login_err): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i><?= $login_err ?>
                            </div>
                        <?php endif; ?>
                        <form action="" method="post" novalidate>
                            <div class="mb-3">
                                <label for="username_email" class="form-label">
                                    <i class="fas fa-user me-2"></i>Username or Email
                                </label>
                                <input type="text" name="username_email" id="username_email" class="form-control" 
                                       value="<?= htmlspecialchars($username_email) ?>" 
                                       placeholder="Enter your username or email" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <input type="password" name="password" id="password" class="form-control" 
                                       placeholder="Enter your password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </form>
                        <p class="mt-4 text-center">
                            Don't have an account? 
                            <a href="register.php" class="text-decoration-none fw-bold">Register here</a>.
                        </p>
                        <div class="text-center mt-3">
                            <a href="index.php" class="text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i>Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 