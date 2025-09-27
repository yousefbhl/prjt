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
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="mb-4 text-center">Login</h2>
                        <?php if ($login_err): ?>
                            <div class="alert alert-danger"> <?= $login_err ?> </div>
                        <?php endif; ?>
                        <form action="" method="post" novalidate>
                            <div class="mb-3">
                                <label for="username_email" class="form-label">Username or Email</label>
                                <input type="text" name="username_email" id="username_email" class="form-control" value="<?= htmlspecialchars($username_email) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                        <p class="mt-3 text-center">Don't have an account? <a href="register.php">Register here</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 