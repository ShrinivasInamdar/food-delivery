<?php
require_once '../includes/db_connect.php';

if (!isUserLoggedIn()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle remark submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_remark'])) {
    $remark = sanitize($_POST['remark']);
    
    if (empty($remark)) {
        $error = 'Please write your review';
    } else {
        $sql = "INSERT INTO remark (user_id, remark) VALUES ($user_id, '$remark')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Review submitted successfully!';
        } else {
            $error = 'Failed to submit review';
        }
    }
}

// Get user's remarks
$remarks_sql = "SELECT * FROM remark WHERE user_id = $user_id ORDER BY date DESC";
$remarks = mysqli_query($conn, $remarks_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reviews - Food Delivery System</title>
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
                        <a class="nav-link" href="orders.php">My Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="remarks.php">Reviews</a>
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
        <h2 class="mb-4"><i class="bi bi-star"></i> My Reviews</h2>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Write Review Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Write a Review</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="remark" class="form-label">Your Review</label>
                        <textarea class="form-control" id="remark" name="remark" rows="4" 
                                  placeholder="Share your experience with us..." required></textarea>
                    </div>
                    <button type="submit" name="submit_remark" class="btn btn-primary">
                        <i class="bi bi-send"></i> Submit Review
                    </button>
                </form>
            </div>
        </div>

        <!-- Previous Reviews -->
        <h3 class="mb-3"><i class="bi bi-clock-history"></i> Your Previous Reviews</h3>
        
        <?php if (mysqli_num_rows($remarks) > 0): ?>
            <div class="row g-3">
                <?php while ($remark = mysqli_fetch_assoc($remarks)): ?>
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <p class="mb-2"><?php echo nl2br(htmlspecialchars($remark['remark'])); ?></p>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar"></i> 
                                            <?php echo date('F j, Y \a\t g:i A', strtotime($remark['date'])); ?>
                                        </small>
                                    </div>
                                    <span class="badge bg-primary">
                                        <i class="bi bi-star-fill"></i> Review
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-chat-quote" style="font-size: 3rem; color: var(--primary-red-light);"></i>
                    <h4 class="mt-3">No Reviews Yet</h4>
                    <p class="text-muted">Write your first review above!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>