<?php
session_start();
include 'admin_login_check.php';
include 'connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = $con->query("SELECT * FROM contact_messages WHERE id = $id")->fetch_assoc();
if (!$message) {
    echo "Message not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Message</title>
    <?php include 'headlink.php'; ?>
</head>
<body class="sb-nav-fixed">
<?php include 'nav.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h3>View Message</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($message['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($message['email']) ?></p>
            <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($message['message'])) ?></p>
            <p><strong>Submitted On:</strong> <?= $message['created_at'] ?></p>
            <a href="messages.php" class="btn btn-secondary">Back</a>
        </main>
    </div>
</div>
<?php include 'footerlink.php'; ?>
</body>
</html>
