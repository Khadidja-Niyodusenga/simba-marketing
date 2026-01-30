<?php
include '../includes/config.php';
include '../includes/auth.php';

if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM messages WHERE id = $del_id");
    header("Location: messages.php");
    exit;
}

$messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>
<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <h2 class="mb-4">Contact Messages</h2>
    <p class="text-muted">Messages submitted via the contact form.</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($messages && mysqli_num_rows($messages) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($messages)): ?>
                                <tr>
                                    <td><?php echo (int)$row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></td>
                                    <td><?php echo htmlspecialchars(mb_substr($row['message'], 0, 80)); ?><?php echo mb_strlen($row['message']) > 80 ? '…' : ''; ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $row['id']; ?>">View</button>
                                        <a href="messages.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this message?')">Delete</a>
                                    </td>
                                </tr>
                                <div class="modal fade" id="msgModal<?php echo $row['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Message from <?php echo htmlspecialchars($row['name']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></p>
                                                <p><strong>Date:</strong> <?php echo htmlspecialchars($row['created_at']); ?></p>
                                                <hr>
                                                <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center text-muted">No messages yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-2">
                <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>
