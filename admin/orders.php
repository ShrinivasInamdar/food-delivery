<?php
require_once '../includes/db_connect.php';
if (!isAdminLoggedIn()) {
    redirect('login.php');
}
$success = '';
$error = '';
// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);
    
    $sql = "UPDATE orders SET status = '$status' WHERE order_id = $order_id";
    
    if (mysqli_query($conn, $sql)) {
        $success = 'Order status updated successfully!';
    } else {
        $error = 'Failed to update order status';
    }
}
// Get all orders
$orders_sql = "SELECT o.*, r.name as restaurant_name, u.F_name, u.L_name, u.email, u.address as user_address 
               FROM orders o 
               JOIN restaurant r ON o.R_id = r.R_id 
               JOIN users u ON o.user_id = u.id 
               ORDER BY o.date DESC";
$orders = mysqli_query($conn, $orders_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #dc3545;
            height: 100vh;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 10px 20px;
            transition: 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff;
        }
        .badge-pending { background-color: #ffc107; }
        .badge-processing { background-color: #0dcaf0; }
        .badge-delivered { background-color: #198754; }
        .badge-cancelled { background-color: #dc3545; }
    </style>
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
                    <a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a class="nav-link" href="restaurants.php"><i class="bi bi-shop"></i> Restaurants</a>
                    <a class="nav-link" href="dishes.php"><i class="bi bi-egg-fried"></i> Dishes</a>
                    <a class="nav-link active" href="orders.php"><i class="bi bi-bag-check"></i> Orders</a>
                    <a class="nav-link" href="users.php"><i class="bi bi-people"></i> Users</a>
                    <a class="nav-link" href="remarks.php"><i class="bi bi-chat-quote"></i> Reviews</a>
                    <hr class="border-light mx-3">
                    <a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                </nav>
            </div>
            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h2 class="mb-4"><i class="bi bi-bag-check"></i> Manage Orders</h2>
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
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Restaurant</th>
                                        <th>Quantity</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $modals = '';
                                    if (mysqli_num_rows($orders) > 0): 
                                        while ($order = mysqli_fetch_assoc($orders)): 
                                    ?>
                                        <tr id="order-row-<?php echo $order['order_id']; ?>">
                                            <td><strong>#<?php echo $order['order_id']; ?></strong></td>
                                            <td>
                                                <div><?php echo htmlspecialchars($order['F_name'] . ' ' . $order['L_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($order['email']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($order['restaurant_name']); ?></td>
                                            <td><?php echo $order['Quantity']; ?> items</td>
                                            <td><?php echo date('M d, Y H:i', strtotime($order['date'])); ?></td>
                                            <td>
                                                <?php
                                                $status = $order['status'];
                                                $badge_class = 'badge-pending';
                                                if ($status == 'Processing') $badge_class = 'badge-processing';
                                                if ($status == 'Delivered') $badge_class = 'badge-delivered';
                                                if ($status == 'Cancelled') $badge_class = 'badge-cancelled';
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?> order-status">
                                                    <?php echo $status; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-primary" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#orderModal<?php echo $order['order_id']; ?>">
                                                    <i class="bi bi-eye"></i> View
                                                </button>
                                            </td>
                                        </tr>
                                        <?php 
                                        // Build modals string
                                        ob_start(); ?>
                                        <div class="modal fade" id="orderModal<?php echo $order['order_id']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title mb-0">Order #<?php echo $order['order_id']; ?> Details</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <h6 class="fw-bold text-danger">Customer Information</h6>
                                                        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['F_name'] . ' ' . $order['L_name']); ?></p>
                                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                                                        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['user_address']); ?></p>
                                                        <hr>
                                                        <h6 class="fw-bold text-danger">Order Information</h6>
                                                        <p><strong>Restaurant:</strong> <?php echo htmlspecialchars($order['restaurant_name']); ?></p>
                                                        <p><strong>Quantity:</strong> <?php echo $order['Quantity']; ?> items</p>
                                                        <p><strong>Date:</strong> <?php echo date('F j, Y \a\t g:i A', strtotime($order['date'])); ?></p>
                                                        <hr>
                                                        <h6 class="fw-bold text-danger">Update Status</h6>
                                                        <form class="update-status-form" data-order-id="<?php echo $order['order_id']; ?>">
                                                            <div class="mb-3">
                                                                <select class="form-select" name="status" required>
                                                                    <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                                    <option value="Processing" <?php echo ($order['status'] == 'Processing') ? 'selected' : ''; ?>>Processing</option>
                                                                    <option value="Delivered" <?php echo ($order['status'] == 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                                                                    <option value="Cancelled" <?php echo ($order['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                                                </select>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary w-100">
                                                                <i class="bi bi-check-circle"></i> Update Status
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php 
                                        $modals .= ob_get_clean();
                                        endwhile;
                                    else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No orders found</td>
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
    
    <!-- All Modals Rendered Outside Table -->
    <?php echo $modals; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script>
    // AJAX Script for Updating Status
    document.addEventListener('DOMContentLoaded', () => {
        const forms = document.querySelectorAll('.update-status-form');
        
        forms.forEach(form => {
            form.addEventListener('submit', e => {
                e.preventDefault();
                const orderId = form.dataset.orderId;
                const status = form.querySelector('select[name="status"]').value;
                const submitBtn = form.querySelector('button[type="submit"]');
                
                // Disable submit button
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
                
                fetch('../ajax/update_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `order_id=${orderId}&status=${encodeURIComponent(status)}`
                })
                .then(res => {
                    // Check if response is ok
                    if (!res.ok) {
                        throw new Error(`HTTP error! status: ${res.status}`);
                    }
                    return res.text(); // Get as text first to debug
                })
                .then(text => {
                    console.log('Response text:', text); // Debug log
                    try {
                        const data = JSON.parse(text);
                        
                        if (data.success) {
                            // Close modal
                            const modalEl = document.getElementById(`orderModal${orderId}`);
                            const modal = bootstrap.Modal.getInstance(modalEl);
                            if (modal) {
                                modal.hide();
                            }
                            
                            // Update status badge in table
                            const row = document.getElementById(`order-row-${orderId}`);
                            if (row) {
                                const statusBadge = row.querySelector('.order-status');
                                if (statusBadge) {
                                    statusBadge.textContent = status;
                                    statusBadge.className = 'badge order-status badge-' + status.toLowerCase();
                                }
                            }
                            
                            // Show success message
                            if (typeof showToast === 'function') {
                                showToast(data.message, 'success');
                            } else {
                                alert(data.message);
                            }
                        } else {
                            // Show error message
                            if (typeof showToast === 'function') {
                                showToast(data.message || 'Failed to update order', 'danger');
                            } else {
                                alert(data.message || 'Failed to update order');
                            }
                        }
                    } catch (parseError) {
                        console.error('JSON parse error:', parseError);
                        console.error('Response was:', text);
                        alert('Server returned invalid response. Check console for details.');
                    }
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    if (typeof showToast === 'function') {
                        showToast('Something went wrong: ' + err.message, 'danger');
                    } else {
                        alert('Something went wrong: ' + err.message);
                    }
                })
                .finally(() => {
                    // Re-enable submit button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Update Status';
                });
            });
        });
    });
    </script>
</body>
</html>