<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>About - Car Sales</title>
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
					<li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
					<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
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
			<h1>Driven By Trust</h1>
			<p>We connect car buyers with quality vehicles through transparent pricing and fast support.</p>
		</div>
	</section>

	<main class="main-content py-5">
		<div class="container">
			<section class="content-section mb-5">
				<div class="row g-4 align-items-center">
					<div class="col-lg-6">
						<h2 class="section-title text-start">Who We Are</h2>
						<p class="text-light-emphasis">Car Sales is a modern car marketplace built for drivers who value speed, quality, and confidence. Our team verifies every listing so you can focus on finding a car that matches your life, budget, and goals.</p>
						<p class="text-light-emphasis">From first search to appointment booking, we keep the process simple and transparent.</p>
					</div>
					<div class="col-lg-6">
						<div class="info-card h-100">
							<h3>Our Mission</h3>
							<p>Make car buying clear, reliable, and enjoyable for everyone by combining trusted inventory with a fast digital experience.</p>
						</div>
					</div>
				</div>
			</section>

			<section class="content-section">
				<h2 class="section-title">What Makes Us Different</h2>
				<div class="row g-4">
					<div class="col-md-4">
						<div class="info-card h-100">
							<i class="fas fa-circle-check info-icon"></i>
							<h3>Verified Listings</h3>
							<p>Each car record includes practical details to help you compare quickly.</p>
						</div>
					</div>
					<div class="col-md-4">
						<div class="info-card h-100">
							<i class="fas fa-bolt info-icon"></i>
							<h3>Fast Booking</h3>
							<p>Schedule appointments in a few clicks and hear back from our team promptly.</p>
						</div>
					</div>
					<div class="col-md-4">
						<div class="info-card h-100">
							<i class="fas fa-headset info-icon"></i>
							<h3>Real Support</h3>
							<p>Our staff helps you with filters, model comparison, and next-step guidance.</p>
						</div>
					</div>
				</div>
			</section>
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
