<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/csrf.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: add_promotion.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM promotions WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$promo = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$promo) {
    header('Location: add_promotion.php');
    exit;
}

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_promotion']) && csrf_verify()) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $discount = trim($_POST['discount'] ?? '');
    $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
    $status = in_array($_POST['status'] ?? '', ['active', 'expired']) ? $_POST['status'] : 'active';
    $image_path = $promo['image'];
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);
        if (in_array($mime, $allowed)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION) ?: 'jpg';
            $filename = 'promo_' . $id . '_' . time() . '.' . $ext;
            if (!is_dir(UPLOADS_DIR)) mkdir(UPLOADS_DIR, 0755, true);
            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOADS_DIR . $filename)) {
                if ($promo['image'] && file_exists(UPLOADS_DIR . $promo['image'])) @unlink(UPLOADS_DIR . $promo['image']);
                $image_path = $filename;
            }
        }
    }
    $stmt = mysqli_prepare($conn, "UPDATE promotions SET title=?, description=?, discount=?, image=?, start_date=?, end_date=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssssi", $title, $description, $discount, $image_path, $start_date, $end_date, $status, $id);
    if (mysqli_stmt_execute($stmt)) {
        $success = "Promotion updated!";
        $promo = array_merge($promo, compact('title', 'description', 'discount', 'start_date', 'end_date', 'status', 'image_path'));
    } else {
        $error = "Error: " . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);
}
?>
<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Edit Promotion</h2>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="id" value="<?php echo (int)$promo['id']; ?>">
                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($promo['title']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Discount (text)</label>
                    <input type="text" name="discount" class="form-control" value="<?php echo htmlspecialchars($promo['discount'] ?? ''); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2"><?php echo htmlspecialchars($promo['description'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($promo['start_date'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo htmlspecialchars($promo['end_date'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?php echo ($promo['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="expired" <?php echo ($promo['status'] ?? '') === 'expired' ? 'selected' : ''; ?>>Expired</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Image</label>
                    <?php if (!empty($promo['image'])): ?>
                        <div class="mb-1"><img src="../<?php echo htmlspecialchars(UPLOADS_URL . $promo['image']); ?>" alt="" class="img-thumbnail" style="max-height:50px"></div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <button type="submit" name="update_promotion" class="btn btn-primary">Update Promotion</button>
                    <a href="add_promotion.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>
