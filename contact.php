<?php
include 'includes/config.php';
include 'includes/csrf.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message']) && csrf_verify()) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $valid = true;
    if (strlen($name) < 2) {
        $error = "Please enter your name (at least 2 characters).";
        $valid = false;
    }
    if ($valid && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
        $valid = false;
    }
    if ($valid && strlen($message) < 10) {
        $error = "Message must be at least 10 characters.";
        $valid = false;
    }

    if ($valid) {
        $stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
        if (mysqli_stmt_execute($stmt)) {
            $success = "Thank you! Your message has been sent. We'll get back to you soon.";
            $_POST = [];
        } else {
            $error = "Sorry, we couldn't send your message. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-4">
    <h1 class="mb-4">Contact Us</h1>
    <p class="lead text-muted mb-4">We'd love to hear from you. Send us a message.</p>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Send a message</h5>
                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control" required minlength="2" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="5" required minlength="10"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" name="send_message" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Visit or call</h5>
                    <p class="mb-2">Find our store locations and opening hours on the <a href="stores.php">Stores</a> page.</p>
                    <p class="mb-0 text-muted small">We typically respond within 24–48 hours.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
