<?php include_once __DIR__ . '/config.php'; ?>
<?php $base = (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') !== false) ? '../' : ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SIMBA Supermarket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="<?php echo $base; ?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base; ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo $base; ?>index.php">SIMBA Supermarket</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#simbaNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="simbaNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>promotions.php">Promotions</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>stores.php">Stores</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo $base; ?>contact.php">Contact</a></li>

                <?php if (isset($_SESSION['admin'])): ?>
                    <li class="nav-item"><a class="nav-link text-warning" href="<?php echo $base; ?>admin/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="<?php echo $base; ?>logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link text-info" href="<?php echo $base; ?>login.php">Admin</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
