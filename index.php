<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Bed Availability System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .hero { background: url('hospital-hero.jpg') center/cover no-repeat; color: white; height: 70vh; display:flex; align-items:center; justify-content:center; flex-direction:column; text-shadow: 2px 2px 6px rgba(0,0,0,0.6);}
        .btn-primary { background-color: #007bff; border: none; }
        .btn-primary:hover { background-color: #0056b3; }
        footer { background: #343a40; color:white; padding: 20px 0; text-align:center; margin-top:50px; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Hospital System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
            <li class="nav-item"><a class="nav-link" href="service.php">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
            <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-2" href="login.php">Hospital Login</a></li>
        </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero text-center">
    <h1>Welcome to Hospital Bed Availability System</h1>
    <p>Check available beds in real-time and manage efficiently</p>
    <a href="get_beds.php" class="btn btn-primary btn-lg mt-3">View Available Beds</a>
</section>

<!-- Services Section -->
<section class="container my-5">
    <h2 class="text-center mb-4">Our Services</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <i class="fa-solid fa-bed fa-3x mb-2 text-primary"></i>
            <h4>Bed Management</h4>
            <p>Real-time bed availability and updates for hospitals.</p>
        </div>
        <div class="col-md-4 mb-3">
            <i class="fa-solid fa-hospital fa-3x mb-2 text-primary"></i>
            <h4>Hospital Directory</h4>
            <p>Find nearby hospitals with available beds quickly.</p>
        </div>
        <div class="col-md-4 mb-3">
            <i class="fa-solid fa-user-doctor fa-3x mb-2 text-primary"></i>
            <h4>Medical Services</h4>
            <p>Access hospital services and contact information instantly.</p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2026 Hospital Bed System | All Rights Reserved</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>