<?php
session_start();
include 'connection.php';

// Redirect if not logged in
if (!isset($_SESSION['userloginsuccessfull']) || !isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $con->prepare("SELECT username, email, phone, license_number, identity_card, is_approved, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('User not found.'); window.location.href='index.php';</script>";
    exit();
}

$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <?php include 'headlink.php'; ?>
</head>
<body>
<?php include 'header.php'; ?>

<section class="pt-120 pb-120">
    <div class="container">
        <h2 class="text-center mb-4">My Profile</h2>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm p-4">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></li>
                        <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
                        <li class="list-group-item"><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></li>
                        <li class="list-group-item"><strong>License Number:</strong> <?= htmlspecialchars($user['license_number']) ?></li>
                        <li class="list-group-item"><strong>Identity Card:</strong> <?= htmlspecialchars($user['identity_card']) ?></li>
                        <li class="list-group-item"><strong>Registered On:</strong> <?= htmlspecialchars($user['created_at']) ?></li>
                        <li class="list-group-item">
                            <strong>Status:</strong>
                            <?= $user['is_approved'] ? '<span class="text-success">Approved ✅</span>' : '<span class="text-warning">Pending Approval ⏳</span>' ?>
                        </li>
                    </ul>
                  <!-- ...inside your <div class="text-center mt-4"> section -->
<div class="text-center mt-4">
    <a href="bookings.php" class="btn btn-primary">View My Bookings</a>
    <a href="logout.php" class="btn btn-danger ml-2">Logout</a>
</div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>
<?php include 'footerlink.php'; ?>
</body>
</html>
