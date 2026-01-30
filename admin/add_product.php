<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/csrf.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product']) && csrf_verify()) {
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $description = trim($_POST['description'] ?? '');
    $image_path = null;
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);
        if (in_array($mime, $allowed)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION) ?: 'jpg';
            $filename = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (!is_dir(UPLOADS_DIR)) mkdir(UPLOADS_DIR, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOADS_DIR . $filename)) {
                $image_path = $filename;
            }
        }
    }
    $stmt = mysqli_prepare($conn, "INSERT INTO products (name, price, stock, category_id, image, description) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sdiiss", $name, $price, $stock, $category_id, $image_path, $description);
    if (mysqli_stmt_execute($stmt)) {
        $success = "Product added successfully!";
    } else {
        $error = "Error adding product: " . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $res = mysqli_query($conn, "SELECT image FROM products WHERE id = $del_id");
    if ($res && ($row = mysqli_fetch_assoc($res)) && !empty($row['image']) && file_exists(UPLOADS_DIR . $row['image'])) {
        @unlink(UPLOADS_DIR . $row['image']);
    }
    mysqli_query($conn, "DELETE FROM products WHERE id = $del_id");
    header("Location: add_product.php");
    exit;
}

$products = mysqli_query($conn, "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$categories = [];
$cat_res = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
while ($r = mysqli_fetch_assoc($cat_res)) $categories[] = $r;
?>

<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Manage Products</h2>

    <!-- Success/Error Messages -->
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- ADD PRODUCT FORM -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Add New Product</h5>
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <?php echo csrf_field(); ?>
                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="Product Name" required>
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="stock" class="form-control" placeholder="Stock" required>
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">Category (optional)</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="file" name="image" class="form-control" accept="image/*" title="Image">
                </div>
                <div class="col-12">
                    <textarea name="description" class="form-control" rows="1" placeholder="Description (optional)"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" name="add_product" class="btn btn-primary mt-2">Add Product</button>
                    <a href="dashboard.php" class="btn btn-secondary mt-2">← Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>

    <!-- PRODUCTS TABLE -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">All Products</h5>
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><?php if (!empty($row['image'])): ?>
                                <img src="../<?php echo htmlspecialchars(UPLOADS_URL . $row['image']); ?>" alt="" class="img-thumbnail" style="max-height:40px">
                            <?php else: ?>—<?php endif; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['category_name'] ?? '—'); ?></td>
                            <td><?php echo number_format((float)$row['price'], 2); ?></td>
                            <td><?php echo (int)$row['stock']; ?></td>
                            <td><span class="badge bg-<?php echo ($row['status'] ?? 'active') === 'active' ? 'success' : 'secondary'; ?>"><?php echo htmlspecialchars($row['status'] ?? 'active'); ?></span></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="add_product.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>
