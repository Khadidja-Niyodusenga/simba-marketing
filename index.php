<?php
include 'includes/config.php';

$featured_products = mysqli_query($conn, "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'active' ORDER BY p.created_at DESC LIMIT 6");
$today = date('Y-m-d');
$promos = mysqli_query($conn, "SELECT * FROM promotions WHERE status = 'active' AND (end_date IS NULL OR end_date >= '$today') ORDER BY id DESC LIMIT 3");
?>
<?php include 'includes/header.php'; ?>

<!-- Hero -->
<section class="bg-dark text-white py-5 rounded-3 mb-4" style="background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold mb-3">Welcome to SIMBA Supermarket</h1>
                <p class="lead mb-4">Your trusted supermarket for quality products and great prices. Fresh groceries, beverages, household items, and more—all under one roof.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="products.php" class="btn btn-primary btn-lg">Shop Products</a>
                    <a href="promotions.php" class="btn btn-outline-light btn-lg">View Promotions</a>
                    <a href="stores.php" class="btn btn-outline-light btn-lg">Find a Store</a>
                </div>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <span class="display-1 opacity-75">🛒</span>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- Promotions teaser -->
    <?php if ($promos && mysqli_num_rows($promos) > 0): ?>
        <section class="mb-5">
            <h2 class="mb-3">Current Offers</h2>
            <div class="row g-3">
                <?php while ($p = mysqli_fetch_assoc($promos)): ?>
                    <div class="col-md-4">
                        <a href="promotions.php" class="text-decoration-none text-dark">
                            <div class="card h-100 shadow-sm border-success border-opacity-50">
                                <?php if (!empty($p['image'])): ?>
                                    <img src="<?php echo htmlspecialchars(UPLOADS_URL . $p['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['title']); ?>" style="height:140px;object-fit:cover">
                                <?php else: ?>
                                    <div class="card-img-top bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="height:140px"><span class="fs-1">🎯</span></div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <?php if (!empty($p['discount'])): ?>
                                        <span class="badge bg-success"><?php echo htmlspecialchars($p['discount']); ?></span>
                                    <?php endif; ?>
                                    <h5 class="card-title mt-1"><?php echo htmlspecialchars($p['title']); ?></h5>
                                    <p class="card-text small text-muted mb-0"><?php echo htmlspecialchars(mb_substr($p['description'] ?? '', 0, 60)); ?><?php echo mb_strlen($p['description'] ?? '') > 60 ? '…' : ''; ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="mt-2">
                <a href="promotions.php" class="btn btn-outline-success">View all promotions →</a>
            </div>
        </section>
    <?php endif; ?>

    <!-- Featured products -->
    <section class="mb-5">
        <h2 class="mb-3">Featured Products</h2>
        <?php if ($featured_products && mysqli_num_rows($featured_products) > 0): ?>
            <div class="row g-4">
                <?php while ($row = mysqli_fetch_assoc($featured_products)): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <?php if (!empty($row['image'])): ?>
                                <img src="<?php echo htmlspecialchars(UPLOADS_URL . $row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>" style="height:180px;object-fit:cover">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px"><span class="text-muted">No image</span></div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <?php if (!empty($row['category_name'])): ?>
                                    <p class="text-muted small mb-1"><?php echo htmlspecialchars($row['category_name']); ?></p>
                                <?php endif; ?>
                                <p class="h5 text-primary mb-0"><?php echo number_format((float)$row['price'], 2); ?> RWF</p>
                            </div>
                            <div class="card-footer bg-white border-0">
                                <a href="products.php" class="btn btn-sm btn-outline-primary">View all products</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="mt-3">
                <a href="products.php" class="btn btn-primary">Browse all products →</a>
            </div>
        <?php else: ?>
            <p class="text-muted">Products will appear here once added from the admin panel.</p>
            <a href="products.php" class="btn btn-primary">Products</a>
        <?php endif; ?>
    </section>

    <!-- CTA -->
    <section class="py-4 mb-4">
        <div class="card bg-light border-0 shadow-sm">
            <div class="card-body text-center py-4">
                <h3 class="mb-2">Need help or have a question?</h3>
                <p class="text-muted mb-3">Visit our stores or get in touch via the contact form.</p>
                <a href="contact.php" class="btn btn-dark">Contact Us</a>
                <a href="stores.php" class="btn btn-outline-dark ms-2">Store Locations</a>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
