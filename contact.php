<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Contact - Car Sales</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark">
		<div class="container">
			<a class="navbar-brand" href="index.php">
				<i class="fas fa-car me-2"></i>Car Sales
			</a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav me-auto">
					<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="cars.php">Browse Cars</a></li>
					<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
					<li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
				</ul>
				<div class="navbar-nav">
					<?php if (isset($_SESSION['user_id'])): ?>
						<div class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
								<i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
							</a>
							<ul class="dropdown-menu">
								<?php if ($_SESSION['role'] === 'admin'): ?>
									<li><a class="dropdown-item" href="admin/dashboard.php">Admin Dashboard</a></li>
								<?php endif; ?>
								<li><a class="dropdown-item" href="profile.php">My Profile</a></li>
								<li><a class="dropdown-item" href="logout.php">Logout</a></li>
							</ul>
						</div>
					<?php else: ?>
						<a class="nav-link" href="login.php">Login</a>
						<a class="btn btn-primary ms-2" href="register.php">Register</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</nav>

	<section class="inner-hero">
		<div class="container">
			<h1>Talk To Our Team</h1>
			<p>Have questions about a listing or appointment? Send us a message.</p>
		</div>
	</section>

	<main class="main-content py-5">
		<div class="container">
			<div class="row g-4 contact-layout">
				<div class="col-lg-7">
					<div class="card h-100">
						<div class="card-header">Send A Message</div>
						<div class="card-body">
							<form>
								<div class="row">
									<div class="col-md-6 mb-3">
										<label for="name" class="form-label">Full Name</label>
										<input type="text" id="name" class="form-control" placeholder="Your name">
									</div>
									<div class="col-md-6 mb-3">
										<label for="email" class="form-label">Email</label>
										<input type="email" id="email" class="form-control" placeholder="name@example.com">
									</div>
								</div>
								<div class="mb-3">
									<label for="subject" class="form-label">Subject</label>
									<input type="text" id="subject" class="form-control" placeholder="How can we help?">
								</div>
								<div class="mb-3">
									<label for="message" class="form-label">Message</label>
									<textarea id="message" class="form-control" rows="5" placeholder="Tell us what you need"></textarea>
								</div>
								<button type="button" class="btn btn-primary">Send Message</button>
							</form>
						</div>
					</div>
				</div>

				<div class="col-lg-5">
					<div class="info-card mb-4">
						<i class="fas fa-location-dot info-icon"></i>
						<h3>Visit Us</h3>
						<p>123 Auto Drive, Metro City</p>
					</div>
					<div class="info-card mb-4">
						<i class="fas fa-phone info-icon"></i>
						<h3>Call Us</h3>
						<p>+1 (555) 123-4567</p>
					</div>
					<div class="info-card">
						<i class="fas fa-envelope info-icon"></i>
						<h3>Email</h3>
						<p>support@carsales.local</p>
					</div>
				</div>
			</div>
		</div>
	</main>

	<footer class="footer">
		<div class="container">
			<div class="text-center">
				<p>&copy; 2026 Car Sales. All rights reserved.</p>
			</div>
		</div>
	</footer>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
