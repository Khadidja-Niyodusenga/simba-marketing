<?php
include '../includes/config.php';
include '../includes/auth.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

// Fetch statistics safely
$product_count = 0;
$promo_count = 0;
$message_count = 0;

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
if ($result) $product_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM promotions");
if ($result) $promo_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages");
if ($result) $message_count = mysqli_fetch_assoc($result)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SIMBA Supermarket</title>
    <!-- Correct relative path to Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- PAGE HEADER -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">Admin Dashboard</h2>
            <p class="text-muted mb-0">Manage SIMBA Supermarket content</p>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
            <span class="badge bg-success px-3 py-2">
                Logged in as <?php echo htmlspecialchars($_SESSION['admin']); ?>
            </span>
        </div>
    </div>

    <!-- STATISTICS -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <div class="display-6 text-primary mb-2">📦</div>
                    <h6 class="text-muted">Total Products</h6>
                    <h2 class="fw-bold"><?php echo $product_count; ?></h2>
                    <a href="add_product.php" class="btn btn-primary btn-sm mt-3">Manage Products</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <div class="display-6 text-success mb-2">🎯</div>
                    <h6 class="text-muted">Promotions</h6>
                    <h2 class="fw-bold"><?php echo $promo_count; ?></h2>
                    <a href="add_promotion.php" class="btn btn-success btn-sm mt-3">Manage Promotions</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <div class="display-6 text-dark mb-2">✉️</div>
                    <h6 class="text-muted">Messages</h6>
                    <h2 class="fw-bold"><?php echo $message_count; ?></h2>
                    <a href="messages.php" class="btn btn-dark btn-sm mt-3">View Messages</a>
                </div>
            </div>
        </div>
    </div>

    <!-- STATISTICS CHART -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Statistics Overview</h5>
            <canvas id="statsChart" height="100"></canvas>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Quick Actions</h5>
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="add_product.php" class="btn btn-outline-primary w-100">➕ Add Product</a>
                </div>
                <div class="col-md-3">
                    <a href="add_promotion.php" class="btn btn-outline-success w-100">🎯 Add Promotion</a>
                </div>
                <div class="col-md-3">
                    <a href="../products.php" class="btn btn-outline-secondary w-100">👀 View Website</a>
                </div>
                <div class="col-md-3">
                    <a href="store_info.php" class="btn btn-outline-info w-100">📍 Store Info</a>
                </div>
                <div class="col-md-3">
                    <a href="../logout.php" class="btn btn-outline-danger w-100">🚪 Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- INFORMATION SECTION -->
    <div class="alert alert-info border-0 shadow-sm">
        <strong>Tip:</strong> Keep product prices and promotions updated so customers always see correct information.
    </div>

</div>

<!-- Correct relative path to Bootstrap JS (bundle includes Popper) -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>

<script>
    const ctx = document.getElementById('statsChart').getContext('2d');
    const statsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Products', 'Promotions', 'Messages'],
            datasets: [{
                label: 'Count',
                data: [<?php echo $product_count; ?>, <?php echo $promo_count; ?>, <?php echo $message_count; ?>],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.7)',
                    'rgba(25, 135, 84, 0.7)',
                    'rgba(33, 37, 41, 0.7)'
                ],
                borderColor: [
                    'rgba(13, 110, 253, 1)',
                    'rgba(25, 135, 84, 1)',
                    'rgba(33, 37, 41, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Current Dashboard Statistics'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
</script>

</body>
</html>
