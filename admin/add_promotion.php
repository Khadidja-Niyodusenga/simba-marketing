<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/csrf.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_promotion']) && csrf_verify()) {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $discount = trim($_POST['discount'] ?? '');
        $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
        $image_path = null;
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION) ?: 'jpg';
                $filename = 'promo_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (!is_dir(UPLOADS_DIR)) mkdir(UPLOADS_DIR, 0755, true);
                if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOADS_DIR . $filename)) {
                    $image_path = $filename;
                }
            }
        }
        $stmt = mysqli_prepare($conn, "INSERT INTO promotions (title, description, discount, image, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $title, $description, $discount, $image_path, $start_date, $end_date);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Promotion added successfully!";
        } else {
            $error = "Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } elseif (isset($_POST['update_promotion']) && csrf_verify()) {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $discount = trim($_POST['discount'] ?? '');
        $start_date = !empty($_POST['start_date']) ? $_POST['start_date'] : null;
        $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
        $status = in_array($_POST['status'] ?? '', ['active', 'expired']) ? $_POST['status'] : 'active';
        $res = mysqli_query($conn, "SELECT image FROM promotions WHERE id = $id");
        $image_path = ($res && ($row = mysqli_fetch_assoc($res))) ? $row['image'] : null;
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
                    if ($image_path && file_exists(UPLOADS_DIR . $image_path)) @unlink(UPLOADS_DIR . $image_path);
                    $image_path = $filename;
                }
            }
        }
        $stmt = mysqli_prepare($conn, "UPDATE promotions SET title=?, description=?, discount=?, image=?, start_date=?, end_date=?, status=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssssssi", $title, $description, $discount, $image_path, $start_date, $end_date, $status, $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Promotion updated!";
        } else {
            $error = "Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $res = mysqli_query($conn, "SELECT image FROM promotions WHERE id = $del_id");
    if ($res && ($row = mysqli_fetch_assoc($res)) && !empty($row['image']) && file_exists(UPLOADS_DIR . $row['image'])) {
        @unlink(UPLOADS_DIR . $row['image']);
    }
    mysqli_query($conn, "DELETE FROM promotions WHERE id = $del_id");
    header("Location: add_promotion.php");
    exit;
}

$promotions = mysqli_query($conn, "SELECT * FROM promotions ORDER BY id DESC");
?>
<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Manage Promotions</h2>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Add New Promotion</h5>
            <form method="POST" enctype="multipart/form-data" class="row g-3">
                <?php echo csrf_field(); ?>
                <div class="col-md-6">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. 20% Off Beverages" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Discount (text)</label>
                    <input type="text" name="discount" class="form-control" placeholder="e.g. 20% OFF">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Promotion details..."></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12">
                    <button type="submit" name="add_promotion" class="btn btn-success">Add Promotion</button>
                    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">All Promotions</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Discount</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($promotions)): ?>
                            <tr>
                                <td><?php echo (int)$row['id']; ?></td>
                                <td><?php if (!empty($row['image'])): ?>
                                    <img src="../<?php echo htmlspecialchars(UPLOADS_URL . $row['image']); ?>" alt="" class="img-thumbnail" style="max-height:40px">
                                <?php else: ?>—<?php endif; ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['discount'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars(($row['start_date'] ?? '') . ' → ' . ($row['end_date'] ?? '')); ?></td>
                                <td><span class="badge bg-<?php echo ($row['status'] ?? 'active') === 'active' ? 'success' : 'secondary'; ?>"><?php echo htmlspecialchars($row['status'] ?? 'active'); ?></span></td>
                                <td>
                                    <a href="edit_promotion.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="add_promotion.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this promotion?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>
