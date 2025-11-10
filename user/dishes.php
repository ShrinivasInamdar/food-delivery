<?php
require_once '../includes/db_connect.php';

if (!isUserLoggedIn()) {
    redirect('../login.php');
}

$restaurant_id = isset($_GET['restaurant_id']) ? intval($_GET['restaurant_id']) : 0;

if ($restaurant_id == 0) {
    redirect('restaurants.php');
}

// Get restaurant info
$restaurant_sql = "SELECT * FROM restaurant WHERE R_id = $restaurant_id";
$restaurant_result = mysqli_query($conn, $restaurant_sql);

if (mysqli_num_rows($restaurant_result) == 0) {
    redirect('restaurants.php');
}

$restaurant = mysqli_fetch_assoc($restaurant_result);

// Get dishes for this restaurant
$dishes_sql = "SELECT * FROM dishes WHERE R_id = $restaurant_id ORDER BY name ASC";
$dishes = mysqli_query($conn, $dishes_sql);

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $dish_id = intval($_POST['dish_id']);
    $dish_name = sanitize($_POST['dish_name']);
    $price = floatval($_POST['price']);
    
    // Check if item already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['dish_id'] == $dish_id) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['cart'][] = [
            'dish_id' => $dish_id,
            'dish_name' => $dish_name,
            'price' => $price,
            'quantity' => 1,
            'restaurant_id' => $restaurant_id
        ];
    }
    
    $_SESSION['success_message'] = 'Item added to cart!';
    redirect("dishes.php?restaurant_id=$restaurant_id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($restaurant['name']); ?> - Menu</title>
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
                        <a class="nav-link position-relative" href="cart.php">
                            <i class="bi bi-cart"></i> Cart
                            <?php if (count($_SESSION['cart']) > 0): ?>
                                <span class="cart-badge cart-count"><?php echo count($_SESSION['cart']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">My Orders</a>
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

        <!-- Restaurant Header -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2 class="mb-2">
                            <i class="bi bi-shop text-danger"></i> 
                            <?php echo htmlspecialchars($restaurant['name']); ?>
                        </h2>
                        <span class="restaurant-type mb-2 d-inline-block">
                            <?php echo htmlspecialchars($restaurant['Type']); ?>
                        </span>
                        <p class="text-muted mb-1">
                            <i class="bi bi-clock"></i> <?php echo htmlspecialchars($restaurant['O_hrs']); ?>
                        </p>
                        <p class="text-muted mb-0">
                            <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($restaurant['address']); ?>
                        </p>
                    </div>
                    <a href="restaurants.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Back to Restaurants
                    </a>
                </div>
            </div>
        </div>

        <h3 class="mb-4"><i class="bi bi-book"></i> Our Menu</h3>

        <div class="row g-4">
            <?php if (mysqli_num_rows($dishes) > 0): ?>
                <?php while ($dish = mysqli_fetch_assoc($dishes)): ?>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($dish['name']); ?></h5>
                                <p class="price-tag mb-3">₹<?php echo number_format($dish['Price'], 2); ?></p>
                                
                                <form method="POST" action="">
                                    <input type="hidden" name="dish_id" value="<?php echo $dish['d_id']; ?>">
                                    <input type="hidden" name="dish_name" value="<?php echo htmlspecialchars($dish['name']); ?>">
                                    <input type="hidden" name="price" value="<?php echo $dish['Price']; ?>">
                                    <button type="submit" name="add_to_cart" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-basket"></i>
                        <h3>No Dishes Available</h3>
                        <p>This restaurant hasn't added their menu yet.</p>
                        <a href="restaurants.php" class="btn btn-primary">Browse Other Restaurants</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>