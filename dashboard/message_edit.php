<?php
session_start();
include 'admin_login_check.php';
include 'connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch message
$result = $con->query("SELECT * FROM contact_messages WHERE id = $id");
$message = $result->fetch_assoc();
if (!$message) {
    echo "Message not found.";
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['message'];

    $update = "UPDATE contact_messages SET name='$name', email='$email', message='$msg' WHERE id=$id";
    if ($con->query($update)) {
        echo "<script>alert('Message updated successfully'); window.location.href='messages.php';</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Message</title>
    <?php include 'headlink.php'; ?>
</head>
<body class="sb-nav-fixed">
<?php include 'nav.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h3>Edit Message</h3>
            <form method="POST">
                <div class="mb-3">
                    <label>Name:</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($message['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($message['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Message:</label>
                    <textarea name="message" class="form-control" rows="5" required><?= htmlspecialchars($message['message']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="messages.php" class="btn btn-secondary">Cancel</a>
            </form>
        </main>
    </div>
</div>
<?php include 'footerlink.php'; ?>
</body>
</html>
