<?php
include 'includes/config.php';

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'active'";
$params = [];
$types = '';
if ($category_filter) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_filter;
    $types .= 'i';
}
if ($search !== '') {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $term = '%' . $search . '%';
    $params[] = $term;
    $params[] = $term;
    $types .= 'ss';
}
$sql .= " ORDER BY p.created_at DESC";

if ($params) {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $products = mysqli_stmt_get_result($stmt);
} else {
    $products = mysqli_query($conn, $sql);
}

$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
?>
<?php include 'includes/header.php'; ?>

<div class="container py-4">
    <h1 class="mb-4">Our Products</h1>
    <p class="lead text-muted mb-4">Quality products at great prices.</p>

    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                <?php if ($category_filter): ?><input type="hidden" name="category" value="<?php echo $category_filter; ?>"><?php endif; ?>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
        <div class="col-md-4">
            <form method="GET" class="d-flex">
                <?php if ($search): ?><input type="hidden" name="q" value="<?php echo htmlspecialchars($search); ?>"><?php endif; ?>
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($category_filter == $cat['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php if ($products && mysqli_num_rows($products) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($products)): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($row['image'])): ?>
                            <img src="<?php echo htmlspecialchars(UPLOADS_URL . $row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>" style="height:200px;object-fit:cover">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:200px">
                                <span class="text-muted">No image</span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                            <?php if (!empty($row['category_name'])): ?>
                                <p class="text-muted small mb-1"><?php echo htmlspecialchars($row['category_name']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($row['description'])): ?>
                                <p class="card-text small flex-grow-1"><?php echo htmlspecialchars(mb_substr($row['description'], 0, 100)); ?><?php echo mb_strlen($row['description']) > 100 ? '…' : ''; ?></p>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="h5 text-primary mb-0"><?php echo number_format((float)$row['price'], 2); ?> RWF</span>
                                <?php if (isset($row['stock'])): ?>
                                    <span class="badge bg-<?php echo (int)$row['stock'] > 0 ? 'success' : 'secondary'; ?>"><?php echo (int)$row['stock']; ?> in stock</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No products found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
