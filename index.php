<?php
require_once 'includes/db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery System - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-shop"></i> FoodieExpress
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <?php if (isUserLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="user/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1><i class="bi bi-basket text-danger"></i> Welcome to FoodieExpress</h1>
            <p class="lead">Order delicious food from your favorite restaurants</p>
            <?php if (isUserLoggedIn()): ?>
                <a href="user/restaurants.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-search"></i> Browse Restaurants
                </a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-person-plus"></i> Get Started
                </a>
                <a href="login.php" class="btn btn-outline-primary btn-lg ms-2">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Why Choose Us?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body p-4">
                            <i class="bi bi-lightning-charge text-danger" style="font-size: 3rem;"></i>
                            <h4 class="mt-3">Fast Delivery</h4>
                            <p class="text-muted">Get your food delivered quickly and fresh</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body p-4">
                            <i class="bi bi-star-fill text-warning" style="font-size: 3rem;"></i>
                            <h4 class="mt-3">Quality Food</h4>
                            <p class="text-muted">Enjoy meals from the best restaurants</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-body p-4">
                            <i class="bi bi-shield-check text-success" style="font-size: 3rem;"></i>
                            <h4 class="mt-3">Safe & Secure</h4>
                            <p class="text-muted">Your data and payments are protected</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Restaurants -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Popular Restaurants</h2>
            <div class="row g-4">
                <?php
                $sql = "SELECT r.*, COUNT(d.d_id) as dish_count 
                        FROM restaurant r 
                        LEFT JOIN dishes d ON r.R_id = d.R_id 
                        GROUP BY r.R_id 
                        LIMIT 6";
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                ?>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-shop text-danger"></i> <?php echo htmlspecialchars($row['name']); ?>
                                </h5>
                                <p class="card-text">
                                    <span class="restaurant-type">
                                        <i class="bi bi-tag"></i> <?php echo htmlspecialchars($row['Type']); ?>
                                    </span>
                                </p>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-clock"></i> <?php echo htmlspecialchars($row['O_hrs']); ?>
                                </p>
                                <p class="text-muted mb-3">
                                    <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($row['address']); ?>
                                </p>
                                <p class="mb-3">
                                    <span class="badge bg-primary"><?php echo $row['dish_count']; ?> Dishes</span>
                                </p>
                                <?php if (isUserLoggedIn()): ?>
                                    <a href="user/dishes.php?restaurant_id=<?php echo $row['R_id']; ?>" class="btn btn-primary w-100">
                                        <i class="bi bi-eye"></i> View Menu
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-primary w-100">
                                        <i class="bi bi-box-arrow-in-right"></i> Login to Order
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile;
                else:
                ?>
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-shop"></i>
                            <h3>No Restaurants Available</h3>
                            <p>Check back later for amazing food options!</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="bi bi-shop"></i> FoodieExpress</h5>
                    <p class="text-muted">Your favorite food, delivered fast!</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="login.php" class="text-light text-decoration-none">Login</a></li>
                        <li><a href="register.php" class="text-light text-decoration-none">Register</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p class="text-muted">
                        <i class="bi bi-envelope"></i> support@foodieexpress.com<br>
                        <i class="bi bi-telephone"></i> +91 1234567890
                    </p>
                </div>
            </div>
            <hr class="border-light">
            <p class="text-center text-muted mb-0">
                &copy; 2024 FoodieExpress. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>