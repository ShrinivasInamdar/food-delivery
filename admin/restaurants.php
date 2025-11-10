<?php
require_once '../includes/db_connect.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$success = '';
$error = '';

// Handle Add Restaurant
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_restaurant'])) {
    $name = sanitize($_POST['name']);
    $type = sanitize($_POST['type']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);
    $o_hrs = sanitize($_POST['o_hrs']);
    $admin_id = $_SESSION['admin_id'];
    
    $sql = "INSERT INTO restaurant (name, Type, Phone, Email, address, O_hrs, admin_id) 
            VALUES ('$name', '$type', '$phone', '$email', '$address', '$o_hrs', $admin_id)";
    
    if (mysqli_query($conn, $sql)) {
        $success = 'Restaurant added successfully!';
    } else {
        $error = 'Failed to add restaurant';
    }
}

// Handle Delete Restaurant
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM restaurant WHERE R_id = $id";
    if (mysqli_query($conn, $sql)) {
        $success = 'Restaurant deleted successfully!';
    } else {
        $error = 'Failed to delete restaurant';
    }
}

// Get all restaurants
$restaurants = mysqli_query($conn, "SELECT r.*, COUNT(d.d_id) as dish_count FROM restaurant r LEFT JOIN dishes d ON r.R_id = d.R_id GROUP BY r.R_id ORDER BY r.name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Restaurants - Admin</title>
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
                    <a class="nav-link" href="index.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link active" href="restaurants.php">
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
                    <h2><i class="bi bi-shop"></i> Manage Restaurants</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRestaurantModal">
                        <i class="bi bi-plus-circle"></i> Add Restaurant
                    </button>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Operating Hours</th>
                                        <th>Dishes</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($restaurant = mysqli_fetch_assoc($restaurants)): ?>
                                        <tr>
                                            <td><?php echo $restaurant['R_id']; ?></td>
                                            <td><?php echo htmlspecialchars($restaurant['name']); ?></td>
                                            <td><span class="restaurant-type"><?php echo htmlspecialchars($restaurant['Type']); ?></span></td>
                                            <td><?php echo htmlspecialchars($restaurant['Phone']); ?></td>
                                            <td><?php echo htmlspecialchars($restaurant['Email']); ?></td>
                                            <td><?php echo htmlspecialchars($restaurant['O_hrs']); ?></td>
                                            <td><span class="badge bg-primary"><?php echo $restaurant['dish_count']; ?></span></td>
                                            <td>
                                                <a href="dishes.php?restaurant_id=<?php echo $restaurant['R_id']; ?>" class="btn btn-sm btn-info text-white">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="?delete=<?php echo $restaurant['R_id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Delete this restaurant and all its dishes?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Restaurant Modal -->
    <div class="modal fade" id="addRestaurantModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add New Restaurant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Restaurant Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type *</label>
                            <input type="text" class="form-control" name="type" placeholder="e.g., Indian, Chinese, Italian" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone *</label>
                            <input type="text" class="form-control" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address *</label>
                            <textarea class="form-control" name="address" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Operating Hours *</label>
                            <input type="text" class="form-control" name="o_hrs" placeholder="e.g., 10 AM - 11 PM" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_restaurant" class="btn btn-primary">Add Restaurant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>