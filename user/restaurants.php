<?php
require_once '../includes/db_connect.php';

if (!isUserLoggedIn()) {
    redirect('../login.php');
}

$sql = "SELECT r.*, COUNT(d.d_id) as dish_count 
        FROM restaurant r 
        LEFT JOIN dishes d ON r.R_id = d.R_id 
        GROUP BY r.R_id 
        ORDER BY r.name ASC";
$restaurants = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants - Food Delivery System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="bi bi-shop"></i> FoodieExpress
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="restaurants.php">Restaurants</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">My Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="remarks.php">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['user_name']; ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-shop"></i> All Restaurants</h2>
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" id="searchInput" placeholder="Search restaurants...">
            </div>
        </div>

        <div class="row g-4" id="restaurantContainer">
            <?php if (mysqli_num_rows($restaurants) > 0): ?>
                <?php while ($restaurant = mysqli_fetch_assoc($restaurants)): ?>
                    <div class="col-md-4 searchable-item">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">
                                        <i class="bi bi-shop text-danger"></i> 
                                        <?php echo htmlspecialchars($restaurant['name']); ?>
                                    </h5>
                                    <span class="restaurant-type">
                                        <?php echo htmlspecialchars($restaurant['Type']); ?>
                                    </span>
                                </div>
                                
                                <div class="mb-3">
                                    <p class="text-muted mb-1">
                                        <i class="bi bi-clock"></i> 
                                        <?php echo htmlspecialchars($restaurant['O_hrs']); ?>
                                    </p>
                                    <p class="text-muted mb-1">
                                        <i class="bi bi-geo-alt"></i> 
                                        <?php echo htmlspecialchars($restaurant['address']); ?>
                                    </p>
                                    <p class="text-muted mb-1">
                                        <i class="bi bi-telephone"></i> 
                                        <?php echo htmlspecialchars($restaurant['Phone']); ?>
                                    </p>
                                    <p class="text-muted mb-0">
                                        <i class="bi bi-envelope"></i> 
                                        <?php echo htmlspecialchars($restaurant['Email']); ?>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-primary">
                                        <?php echo $restaurant['dish_count']; ?> Dishes Available
                                    </span>
                                    <a href="dishes.php?restaurant_id=<?php echo $restaurant['R_id']; ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-eye"></i> View Menu
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-shop"></i>
                        <h3>No Restaurants Available</h3>
                        <p>Check back later for delicious options!</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script>
        searchItems('searchInput', 'restaurantContainer');
    </script>
</body>
</html>