<?php
require_once '../includes/db_connect.php';

if (!isUserLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

// Get user statistics
$total_orders_sql = "SELECT COUNT(*) as total FROM orders WHERE user_id = $user_id";
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, $total_orders_sql))['total'];

$pending_orders_sql = "SELECT COUNT(*) as total FROM orders WHERE user_id = $user_id AND status = 'Pending'";
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, $pending_orders_sql))['total'];

$delivered_orders_sql = "SELECT COUNT(*) as total FROM orders WHERE user_id = $user_id AND status = 'Delivered'";
$delivered_orders = mysqli_fetch_assoc(mysqli_query($conn, $delivered_orders_sql))['total'];

// Get recent orders
$recent_orders_sql = "SELECT o.*, r.name as restaurant_name 
                      FROM orders o 
                      JOIN restaurant r ON o.R_id = r.R_id 
                      WHERE o.user_id = $user_id 
                      ORDER BY o.date DESC 
                      LIMIT 5";
$recent_orders = mysqli_query($conn, $recent_orders_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Food Delivery System</title>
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
                        <a class="nav-link active" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="restaurants.php">Restaurants</a>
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
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>
        
        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card stat-card">
                    <div class="card-body">
                        <i class="bi bi-bag-check" style="font-size: 2rem;"></i>
                        <h3 class="mt-2"><?php echo $total_orders; ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
                    <div class="card-body">
                        <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                        <h3 class="mt-2"><?php echo $pending_orders; ?></h3>
                        <p>Pending Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                    <div class="card-body">
                        <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                        <h3 class="mt-2"><?php echo $delivered_orders; ?></h3>
                        <p>Delivered Orders</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <a href="restaurants.php" class="text-decoration-none">
                    <div class="card text-center hover-card">
                        <div class="card-body p-4">
                            <i class="bi bi-shop text-danger" style="font-size: 3rem;"></i>
                            <h5 class="mt-3">Browse Restaurants</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="orders.php" class="text-decoration-none">
                    <div class="card text-center hover-card">
                        <div class="card-body p-4">
                            <i class="bi bi-list-check text-primary" style="font-size: 3rem;"></i>
                            <h5 class="mt-3">View Orders</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="remarks.php" class="text-decoration-none">
                    <div class="card text-center hover-card">
                        <div class="card-body p-4">
                            <i class="bi bi-star text-warning" style="font-size: 3rem;"></i>
                            <h5 class="mt-3">Write Review</h5>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="../index.php" class="text-decoration-none">
                    <div class="card text-center hover-card">
                        <div class="card-body p-4">
                            <i class="bi bi-house text-success" style="font-size: 3rem;"></i>
                            <h5 class="mt-3">Go Home</h5>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Orders -->
        <h3 class="mb-3"><i class="bi bi-clock-history"></i> Recent Orders</h3>
        <div class="card">
            <div class="card-body">
                <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Restaurant</th>
                                    <th>Quantity</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                    <tr>
                                        <td>#<?php echo $order['order_id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['restaurant_name']); ?></td>
                                        <td><?php echo $order['Quantity']; ?> items</td>
                                        <td><?php echo date('M d, Y', strtotime($order['date'])); ?></td>
                                        <td>
                                            <?php
                                            $status = $order['status'];
                                            $badge_class = 'badge-pending';
                                            if ($status == 'Processing') $badge_class = 'badge-processing';
                                            if ($status == 'Delivered') $badge_class = 'badge-delivered';
                                            if ($status == 'Cancelled') $badge_class = 'badge-cancelled';
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="orders.php" class="btn btn-outline-primary">View All Orders</a>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-bag-x"></i>
                        <h3>No Orders Yet</h3>
                        <p>Start ordering from your favorite restaurants!</p>
                        <a href="restaurants.php" class="btn btn-primary">Browse Restaurants</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>