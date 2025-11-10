<?php
require_once '../includes/db_connect.php';

if (!isUserLoggedIn()) {
    redirect('../login.php');
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['remove_item'])) {
        $index = intval($_POST['item_index']);
        if (isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
        }
    } elseif (isset($_POST['update_quantity'])) {
        $index = intval($_POST['item_index']);
        $quantity = intval($_POST['quantity']);
        if (isset($_SESSION['cart'][$index]) && $quantity > 0) {
            $_SESSION['cart'][$index]['quantity'] = $quantity;
        }
    } elseif (isset($_POST['place_order'])) {
        if (!empty($_SESSION['cart'])) {
            $user_id = $_SESSION['user_id'];
            $restaurant_id = $_SESSION['cart'][0]['restaurant_id'];
            $total_quantity = 0;
            
            foreach ($_SESSION['cart'] as $item) {
                $total_quantity += $item['quantity'];
            }
            
            $sql = "INSERT INTO orders (user_id, R_id, Quantity, status) 
                    VALUES ($user_id, $restaurant_id, $total_quantity, 'Pending')";
            
            if (mysqli_query($conn, $sql)) {
                $_SESSION['cart'] = [];
                $_SESSION['success_message'] = 'Order placed successfully!';
                redirect('orders.php');
            }
        }
    }
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Food Delivery System</title>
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
                        <a class="nav-link active" href="cart.php">
                            <i class="bi bi-cart"></i> Cart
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
        <h2 class="mb-4"><i class="bi bi-cart"></i> Shopping Cart</h2>

        <?php if (!empty($cart)): ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Subtotal</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart as $index => $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['dish_name']); ?></td>
                                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                                <td>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                                        <div class="input-group" style="width: 120px;">
                                                            <input type="number" name="quantity" class="form-control form-control-sm" 
                                                                   value="<?php echo $item['quantity']; ?>" min="1" max="99">
                                                            <button type="submit" name="update_quantity" class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-check"></i>
                                                            </button>
                                                        </div>
                                                    </form>
                                                </td>
                                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                                <td>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                                        <button type="submit" name="remove_item" class="btn btn-sm btn-danger" 
                                                                onclick="return confirm('Remove this item from cart?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal:</span>
                                <strong>₹<?php echo number_format($total, 2); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Delivery Fee:</span>
                                <strong>₹0.00</strong>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total:</strong>
                                <strong class="text-danger">₹<?php echo number_format($total, 2); ?></strong>
                            </div>
                            
                            <form method="POST">
                                <button type="submit" name="place_order" class="btn btn-primary w-100 mb-2">
                                    <i class="bi bi-check-circle"></i> Place Order
                                </button>
                            </form>
                            
                            <a href="restaurants.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-cart-x"></i>
                <h3>Your Cart is Empty</h3>
                <p>Add some delicious items to get started!</p>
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