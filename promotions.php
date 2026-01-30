<?php
include 'includes/config.php';

$today = date('Y-m-d');
$promotions = mysqli_query($conn, "SELECT * FROM promotions WHERE status = 'active' AND (end_date IS NULL OR end_date >= '$today') ORDER BY start_date DESC, id DESC");
?>
<?php include 'includes/header.php'; ?>

<div class="container py-4">
    <h1 class="mb-4">Current Promotions</h1>
    <p class="lead text-muted mb-4">Special offers and discounts at SIMBA Supermarket.</p>

    <div class="row g-4">
        <?php if ($promotions && mysqli_num_rows($promotions) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($promotions)): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-success">
                        <?php if (!empty($row['image'])): ?>
                            <img src="<?php echo htmlspecialchars(UPLOADS_URL . $row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['title']); ?>" style="height:180px;object-fit:cover">
                        <?php else: ?>
                            <div class="card-img-top bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="height:180px">
                                <span class="display-4 text-success">🎯</span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <?php if (!empty($row['discount'])): ?>
                                <span class="badge bg-success mb-2"><?php echo htmlspecialchars($row['discount']); ?></span>
                            <?php endif; ?>
                            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                            <?php if (!empty($row['description'])): ?>
                                <p class="card-text"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($row['start_date']) || !empty($row['end_date'])): ?>
                                <p class="small text-muted mb-0">
                                    <?php if (!empty($row['start_date'])) echo 'From ' . htmlspecialchars($row['start_date']); ?>
                                    <?php if (!empty($row['end_date'])) echo ' until ' . htmlspecialchars($row['end_date']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No active promotions at the moment. Check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
