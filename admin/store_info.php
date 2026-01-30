<?php
include '../includes/config.php';
include '../includes/auth.php';
include '../includes/csrf.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

$success = $error = '';
$stores = mysqli_query($conn, "SELECT * FROM store_info ORDER BY id");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_verify()) {
    if (isset($_POST['add_store'])) {
        $branch_name = trim($_POST['branch_name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $opening_hours = trim($_POST['opening_hours'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $stmt = mysqli_prepare($conn, "INSERT INTO store_info (branch_name, location, opening_hours, phone, email) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $branch_name, $location, $opening_hours, $phone, $email);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Store added.";
        } else {
            $error = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } elseif (isset($_POST['update_store'])) {
        $id = (int)($_POST['id'] ?? 0);
        $branch_name = trim($_POST['branch_name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $opening_hours = trim($_POST['opening_hours'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $stmt = mysqli_prepare($conn, "UPDATE store_info SET branch_name=?, location=?, opening_hours=?, phone=?, email=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssssi", $branch_name, $location, $opening_hours, $phone, $email, $id);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Store updated.";
        } else {
            $error = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
    header("Location: store_info.php?success=" . ($success ? 1 : 0));
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM store_info WHERE id = $id");
    header("Location: store_info.php");
    exit;
}

if (isset($_GET['success'])) {
    $success = $_GET['success'] ? "Changes saved." : "";
}
$stores = mysqli_query($conn, "SELECT * FROM store_info ORDER BY id");
?>
<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Store Locations</h2>
    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Add New Store</h5>
            <form method="POST" class="row g-3">
                <?php echo csrf_field(); ?>
                <div class="col-md-6"><label class="form-label">Branch Name</label><input type="text" name="branch_name" class="form-control" placeholder="e.g. Main Branch" required></div>
                <div class="col-md-6"><label class="form-label">Location</label><input type="text" name="location" class="form-control" placeholder="Address / City"></div>
                <div class="col-md-4"><label class="form-label">Opening Hours</label><input type="text" name="opening_hours" class="form-control" placeholder="Mon-Sun 8AM-9PM"></div>
                <div class="col-md-4"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" placeholder="+250 ..."></div>
                <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" placeholder="info@..."></div>
                <div class="col-12"><button type="submit" name="add_store" class="btn btn-primary">Add Store</button></div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">All Stores</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-light"><tr><th>ID</th><th>Branch</th><th>Location</th><th>Hours</th><th>Phone</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($stores)): ?>
                            <tr>
                                <td><?php echo (int)$row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['branch_name'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($row['location'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($row['opening_hours'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($row['phone'] ?? '—'); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">Edit</button>
                                    <a href="store_info.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this store?')">Delete</a>
                                </td>
                            </tr>
                            <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header"><h5 class="modal-title">Edit Store</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            <form method="POST">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <div class="mb-2"><label class="form-label">Branch Name</label><input type="text" name="branch_name" class="form-control" value="<?php echo htmlspecialchars($row['branch_name'] ?? ''); ?>" required></div>
                                                <div class="mb-2"><label class="form-label">Location</label><input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($row['location'] ?? ''); ?>"></div>
                                                <div class="mb-2"><label class="form-label">Opening Hours</label><input type="text" name="opening_hours" class="form-control" value="<?php echo htmlspecialchars($row['opening_hours'] ?? ''); ?>"></div>
                                                <div class="mb-2"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone'] ?? ''); ?>"></div>
                                                <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>"></div>
                                                <button type="submit" name="update_store" class="btn btn-primary">Update</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <a href="dashboard.php" class="btn btn-secondary mt-2">← Back to Dashboard</a>
        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>
