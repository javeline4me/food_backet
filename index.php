<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmLink | Direct Farmer-Buyer Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            padding: 120px 0;
            color: white;
        }
        .nav-link:hover { color: #28a745 !important; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="index.php">🌾 FARMLINK</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">How it Works</a></li>
                    <li class="nav-item"><a class="nav-link" href="buyer.php">Marketplace</a></li>
                </ul>
                <div class="d-flex">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?= ($_SESSION['role'] == 'farmer' ? 'farmer.php' : 'buyer.php') ?>" class="btn btn-success me-2">My Dashboard</a>
                        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-success me-2">Login</a>
                        <a href="register.php" class="btn btn-success">Get Started</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Bridging the Gap Between <br> Farmers and Buyers</h1>
            <p class="lead mb-5">A secure web-based system designed to streamline agricultural trade.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="register.php" class="btn btn-success btn-lg px-5">Register as Farmer</a>
                <a href="buyer.php" class="btn btn-light btn-lg px-5">Browse Products</a>
            </div>
        </div>
    </header>

    <section id="how-it-works" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">System Navigation</h2>
                <p class="text-muted">Access all modules of the Farmer-Buyer Linkage System</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="mb-3">🚜</div>
                        <h4>Farmer Portal</h4>
                        <p>Farmers can list crops, set prices, and manage inventory.</p>
                        <a href="farmer.php" class="btn btn-sm btn-outline-success mt-auto">Go to Dashboard</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="mb-3">🛒</div>
                        <h4>Buyer Marketplace</h4>
                        <p>Search, filter, and purchase fresh produce directly from the source.</p>
                        <a href="buyer.php" class="btn btn-sm btn-outline-success mt-auto">Open Marketplace</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="mb-3">🔑</div>
                        <h4>User Access</h4>
                        <p>Manage your account or create a new profile to start trading.</p>
                        <div class="mt-auto">
                            <a href="login.php" class="btn btn-sm btn-link text-success">Login</a> | 
                            <a href="register.php" class="btn btn-sm btn-link text-success">Register</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5 class="text-success fw-bold">🌾 FARMLINK</h5>
                    <p class="small text-muted">A web-based solution for agricultural efficiency.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li><a href="index.php" class="text-white-50 text-decoration-none">Home</a></li>
                        <li><a href="register.php" class="text-white-50 text-decoration-none">Register</a></li>
                        <li><a href="login.php" class="text-white-50 text-decoration-none">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6>Dashboards</h6>
                    <ul class="list-unstyled small">
                        <li><a href="farmer.php" class="text-white-50 text-decoration-none">Farmer Area</a></li>
                        <li><a href="buyer.php" class="text-white-50 text-decoration-none">Buyer Marketplace</a></li>
                    </ul>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center small text-muted">
                &copy; 2026 Farmer-Buyer Linkage System.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>