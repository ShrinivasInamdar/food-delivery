<?php
require_once '../includes/db_connect.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Get statistics
$total_restaurants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM restaurant"))['total'];
$total_dishes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM dishes"))['total'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Pending'"))['total'];

// Recent orders
$recent_orders_sql = "SELECT o.*, r.name as restaurant_name, u.F_name, u.L_name 
                      FROM orders o 
                      JOIN restaurant r ON o.R_id = r.R_id 
                      JOIN users u ON o.user_id = u.id 
                      ORDER BY o.date DESC 
                      LIMIT 5";
$recent_orders = mysqli_query($conn, $recent_orders_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Food Delivery System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="text-center py-4">
                    <h4 class="text-white"><i class="bi bi-shield-check"></i> Admin Panel</h4>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link active" href="index.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="restaurants.php">
                        <i class="bi bi-shop"></i> Restaurants
                    </a>
                    <a class="nav-link" href="dishes.php">
                        <i class="bi bi-egg-fried"></i> Dishes
                    </a>
                    <a class="nav-link" href="orders.php">
                        <i class="bi bi-bag-check"></i> Orders
                    </a>
                    <a class="nav-link" href="users.php">
                        <i class="bi bi-people"></i> Users
                    </a>
                    <a class="nav-link" href="remarks.php">
                        <i class="bi bi-chat-quote"></i> Reviews
                    </a>
                    <hr class="border-light mx-3">
                    <a class="nav-link" href="../logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
                    <div>
                        <span class="text-muted">Welcome, </span>
                        <strong><?php echo $_SESSION['admin_name']; ?></strong>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card stat-card">
                            <div class="card-body text-center">
                                <i class="bi bi-shop" style="font-size: 2.5rem;"></i>
                                <h3 class="mt-3"><?php echo $total_restaurants; ?></h3>
                                <p>Restaurants</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                            <div class="card-body text-center">
                                <i class="bi bi-egg-fried" style="font-size: 2.5rem;"></i>
                                <h3 class="mt-3"><?php echo $total_dishes; ?></h3>
                                <p>Dishes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                            <div class="card-body text-center">
                                <i class="bi bi-bag-check" style="font-size: 2.5rem;"></i>
                                <h3 class="mt-3"><?php echo $total_orders; ?></h3>
                                <p>Total Orders</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
                            <div class="card-body text-center">
                                <i class="bi bi-clock-history" style="font-size: 2.5rem;"></i>
                                <h3 class="mt-3"><?php echo $pending_orders; ?></h3>
                                <p>Pending Orders</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Stats -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="bi bi-people text-primary" style="font-size: 3rem;"></i>
                                <h3 class="mt-3"><?php echo $total_users; ?></h3>
                                <p class="text-muted">Registered Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="bi bi-graph-up text-success" style="font-size: 3rem;"></i>
                                <h3 class="mt-3">Active</h3>
                                <p class="text-muted">System Status</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Orders</h5>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Restaurant</th>
                                            <th>Quantity</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                            <tr>
                                                <td>#<?php echo $order['order_id']; ?></td>
                                                <td><?php echo htmlspecialchars($order['F_name'] . ' ' . $order['L_name']); ?></td>
                                                <td><?php echo htmlspecialchars($order['restaurant_name']); ?></td>
                                                <td><?php echo $order['Quantity']; ?></td>
                                                <td><?php echo date('M d, Y', strtotime($order['date'])); ?></td>
                                                <td>
                                                    <?php
                                                    $status = $order['status'];
                                                    $badge_class = 'badge-pending';
                                                    if ($status == 'Processing') $badge_class = 'badge-processing';
                                                    if ($status == 'Delivered') $badge_class = 'badge-delivered';
                                                    if ($status == 'Cancelled') $badge_class = 'badge-cancelled';
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                                </td>
                                                <td>
                                                    <a href="orders.php" class="btn btn-sm btn-primary">View</a>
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
                            <p class="text-center text-muted mb-0">No orders yet</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>