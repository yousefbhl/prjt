<?php
require_once 'includes/config.php';

// Initialize variables
$username = $email = $full_name = $password = $confirm_password = '';
$username_err = $email_err = $full_name_err = $password_err = $confirm_password_err = $register_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate username
    if (empty($username)) {
        $username_err = 'Please enter a username.';
    } else {
        $sql = 'SELECT id FROM users WHERE username = ?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $username_err = 'This username is already taken.';
        }
    }

    // Validate email
    if (empty($email)) {
        $email_err = 'Please enter an email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = 'Invalid email format.';
    } else {
        $sql = 'SELECT id FROM users WHERE email = ?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $email_err = 'This email is already registered.';
        }
    }

    // Validate full name
    if (empty($full_name)) {
        $full_name_err = 'Please enter your full name.';
    }

    // Validate password
    if (empty($password)) {
        $password_err = 'Please enter a password.';
    } elseif (strlen($password) < 6) {
        $password_err = 'Password must have at least 6 characters.';
    }

    // Validate confirm password
    if (empty($confirm_password)) {
        $confirm_password_err = 'Please confirm password.';
    } elseif ($password !== $confirm_password) {
        $confirm_password_err = 'Passwords do not match.';
    }

    // If no errors, insert new user
    if (empty($username_err) && empty($email_err) && empty($full_name_err) && empty($password_err) && empty($confirm_password_err)) {
        $sql = 'INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, "user")';
        $stmt = $pdo->prepare($sql);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        if ($stmt->execute([$username, $hashed_password, $email, $full_name])) {
            $register_success = 'Registration successful! You can now <a href="login.php">login</a>.';
            $username = $email = $full_name = $password = $confirm_password = '';
        } else {
            $register_success = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Car Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="mb-4 text-center">Create an Account</h2>
                        <?php if ($register_success): ?>
                            <div class="alert alert-success"> <?= $register_success ?> </div>
                        <?php endif; ?>
                        <form action="" method="post" novalidate>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username" class="form-control <?php if($username_err) echo 'is-invalid'; ?>" value="<?= htmlspecialchars($username) ?>">
                                <div class="invalid-feedback"> <?= $username_err ?> </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control <?php if($email_err) echo 'is-invalid'; ?>" value="<?= htmlspecialchars($email) ?>">
                                <div class="invalid-feedback"> <?= $email_err ?> </div>
                            </div>
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Full Name</label>
                                <input type="text" name="full_name" id="full_name" class="form-control <?php if($full_name_err) echo 'is-invalid'; ?>" value="<?= htmlspecialchars($full_name) ?>">
                                <div class="invalid-feedback"> <?= $full_name_err ?> </div>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" id="password" class="form-control <?php if($password_err) echo 'is-invalid'; ?>">
                                <div class="invalid-feedback"> <?= $password_err ?> </div>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control <?php if($confirm_password_err) echo 'is-invalid'; ?>">
                                <div class="invalid-feedback"> <?= $confirm_password_err ?> </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Register</button>
                        </form>
                        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login here</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 