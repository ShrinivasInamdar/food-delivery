<?php
require_once '../includes/db_connect.php';

if (!isUserLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT o.*, r.name as restaurant_name, r.address as restaurant_address 
        FROM orders o 
        JOIN restaurant r ON o.R_id = r.R_id 
        WHERE o.user_id = $user_id 
        ORDER BY o.date DESC";
$orders = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Food Delivery System</title>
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
                        <a class="nav-link" href="restaurants.php">Restaurants</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="orders.php">My Orders</a>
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
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h2 class="mb-4"><i class="bi bi-bag-check"></i> My Orders</h2>

        <?php if (mysqli_num_rows($orders) > 0): ?>
            <div class="row g-4">
                <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <h5 class="mb-0">Order #<?php echo $order['order_id']; ?></h5>
                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($order['date'])); ?></small>
                                    </div>
                                    <div class="col-md-3">
                                        <p class="mb-1"><strong><?php echo htmlspecialchars($order['restaurant_name']); ?></strong></p>
                                        <small class="text-muted"><?php echo htmlspecialchars($order['restaurant_address']); ?></small>
                                    </div>
                                    <div class="col-md-2">
                                        <p class="mb-0"><i class="bi bi-basket"></i> <?php echo $order['Quantity']; ?> items</p>
                                    </div>
                                    <div class="col-md-2">
                                        <?php
                                        $status = $order['status'];
                                        $badge_class = 'badge-pending';
                                        $icon = 'clock-history';
                                        
                                        if ($status == 'Processing') {
                                            $badge_class = 'badge-processing';
                                            $icon = 'arrow-repeat';
                                        } elseif ($status == 'Delivered') {
                                            $badge_class = 'badge-delivered';
                                            $icon = 'check-circle';
                                        } elseif ($status == 'Cancelled') {
                                            $badge_class = 'badge-cancelled';
                                            $icon = 'x-circle';
                                        }
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>">
                                            <i class="bi bi-<?php echo $icon; ?>"></i> <?php echo $status; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <?php if ($status == 'Delivered'): ?>
                                            <a href="remarks.php" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-star"></i> Write Review
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-bag-x"></i>
                <h3>No Orders Yet</h3>
                <p>Start ordering from your favorite restaurants!</p>
                <a href="restaurants.php" class="btn btn-primary">
                    <i class="bi bi-shop"></i> Browse Restaurants
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>