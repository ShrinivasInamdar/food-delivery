<?php
require_once '../includes/db_connect.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$success = '';
$error = '';
$filter_restaurant = isset($_GET['restaurant_id']) ? intval($_GET['restaurant_id']) : 0;

// Handle Add Dish
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_dish'])) {
    $name = sanitize($_POST['name']);
    $price = floatval($_POST['price']);
    $restaurant_id = intval($_POST['restaurant_id']);
    
    $sql = "INSERT INTO dishes (name, Price, R_id) VALUES ('$name', $price, $restaurant_id)";
    
    if (mysqli_query($conn, $sql)) {
        $success = 'Dish added successfully!';
    } else {
        $error = 'Failed to add dish';
    }
}

// Handle Delete Dish
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM dishes WHERE d_id = $id";
    if (mysqli_query($conn, $sql)) {
        $success = 'Dish deleted successfully!';
    } else {
        $error = 'Failed to delete dish';
    }
}

// Get all restaurants for dropdown
$restaurants = mysqli_query($conn, "SELECT * FROM restaurant ORDER BY name ASC");

// Get dishes with restaurant info
if ($filter_restaurant > 0) {
    $dishes_sql = "SELECT d.*, r.name as restaurant_name FROM dishes d JOIN restaurant r ON d.R_id = r.R_id WHERE d.R_id = $filter_restaurant ORDER BY d.name ASC";
} else {
    $dishes_sql = "SELECT d.*, r.name as restaurant_name FROM dishes d JOIN restaurant r ON d.R_id = r.R_id ORDER BY r.name ASC, d.name ASC";
}
$dishes = mysqli_query($conn, $dishes_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Dishes - Admin</title>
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
                    <a class="nav-link" href="restaurants.php">
                        <i class="bi bi-shop"></i> Restaurants
                    </a>
                    <a class="nav-link active" href="dishes.php">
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
                    <h2><i class="bi bi-egg-fried"></i> Manage Dishes</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDishModal">
                        <i class="bi bi-plus-circle"></i> Add Dish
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

                <!-- Filter -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="GET" class="row g-3 align-items-end">
                            <div class="col-auto">
                                <label class="form-label">Filter by Restaurant:</label>
                                <select name="restaurant_id" class="form-select" onchange="this.form.submit()">
                                    <option value="0">All Restaurants</option>
                                    <?php
                                    mysqli_data_seek($restaurants, 0);
                                    while ($rest = mysqli_fetch_assoc($restaurants)):
                                    ?>
                                        <option value="<?php echo $rest['R_id']; ?>" <?php echo ($filter_restaurant == $rest['R_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($rest['name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <?php if ($filter_restaurant > 0): ?>
                                <div class="col-auto">
                                    <a href="dishes.php" class="btn btn-secondary">Clear Filter</a>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Dish Name</th>
                                        <th>Restaurant</th>
                                        <th>Price</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($dishes) > 0): ?>
                                        <?php while ($dish = mysqli_fetch_assoc($dishes)): ?>
                                            <tr>
                                                <td><?php echo $dish['d_id']; ?></td>
                                                <td><?php echo htmlspecialchars($dish['name']); ?></td>
                                                <td><?php echo htmlspecialchars($dish['restaurant_name']); ?></td>
                                                <td class="price-tag">₹<?php echo number_format($dish['Price'], 2); ?></td>
                                                <td>
                                                    <a href="?delete=<?php echo $dish['d_id']; ?><?php echo $filter_restaurant > 0 ? '&restaurant_id=' . $filter_restaurant : ''; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Delete this dish?')">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No dishes found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Dish Modal -->
    <div class="modal fade" id="addDishModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add New Dish</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Dish Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price (₹) *</label>
                            <input type="number" step="0.01" class="form-control" name="price" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Restaurant *</label>
                            <select class="form-select" name="restaurant_id" required>
                                <option value="">Select Restaurant</option>
                                <?php
                                mysqli_data_seek($restaurants, 0);
                                while ($rest = mysqli_fetch_assoc($restaurants)):
                                ?>
                                    <option value="<?php echo $rest['R_id']; ?>">
                                        <?php echo htmlspecialchars($rest['name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_dish" class="btn btn-primary">Add Dish</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>