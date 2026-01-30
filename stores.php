<?php
include 'includes/config.php';

$stores = mysqli_query($conn, "SELECT * FROM store_info ORDER BY branch_name");
?>
<?php include 'includes/header.php'; ?>

<div class="container py-4">
    <h1 class="mb-4">Our Stores</h1>
    <p class="lead text-muted mb-4">Visit SIMBA Supermarket at any of our locations.</p>

    <div class="row g-4">
        <?php if ($stores && mysqli_num_rows($stores) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($stores)): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['branch_name'] ?? 'Branch'); ?></h5>
                            <?php if (!empty($row['location'])): ?>
                                <p class="card-text mb-1"><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($row['opening_hours'])): ?>
                                <p class="card-text mb-1"><strong>Hours:</strong> <?php echo htmlspecialchars($row['opening_hours']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($row['phone'])): ?>
                                <p class="card-text mb-1"><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars(preg_replace('/\s+/', '', $row['phone'])); ?>"><?php echo htmlspecialchars($row['phone']); ?></a></p>
                            <?php endif; ?>
                            <?php if (!empty($row['email'])): ?>
                                <p class="card-text mb-0"><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Store information will be listed here.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
