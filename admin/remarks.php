<?php
require_once '../includes/db_connect.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$remarks = mysqli_query($conn, "SELECT r.*, u.F_name, u.L_name, u.email FROM remark r JOIN users u ON r.user_id = u.id ORDER BY r.date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews - Admin</title>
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
                    <a class="nav-link" href="dishes.php">
                        <i class="bi bi-egg-fried"></i> Dishes
                    </a>
                    <a class="nav-link" href="orders.php">
                        <i class="bi bi-bag-check"></i> Orders
                    </a>
                    <a class="nav-link" href="users.php">
                        <i class="bi bi-people"></i> Users
                    </a>
                    <a class="nav-link active" href="remarks.php">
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
                <h2 class="mb-4"><i class="bi bi-chat-quote"></i> Customer Reviews</h2>
                
                <div class="row g-3">
                    <?php if (mysqli_num_rows($remarks) > 0): ?>
                        <?php while ($remark = mysqli_fetch_assoc($remarks)): ?>
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <h6 class="mb-1">
                                                    <i class="bi bi-person-circle text-primary"></i> 
                                                    <?php echo htmlspecialchars($remark['F_name'] . ' ' . $remark['L_name']); ?>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-envelope"></i> 
                                                    <?php echo htmlspecialchars($remark['email']); ?>
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-star-fill"></i> Review
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar"></i> 
                                                    <?php echo date('M d, Y', strtotime($remark['date'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                        <hr>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($remark['remark'])); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="empty-state">
                                <i class="bi bi-chat-quote"></i>
                                <h3>No Reviews Yet</h3>
                                <p>Customer reviews will appear here</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>