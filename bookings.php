<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['userloginsuccessfull']) || !isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$bookings = $con->query("
    SELECT b.*, c.name AS car_name, c.model AS car_model
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    WHERE b.user_id = $user_id
    ORDER BY b.booking_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <?php include 'headlink.php'; ?>
</head>
<body>
<?php include 'header.php'; ?>

<section class="pt-120 pb-60">
    <div class="container">
        <h2 class="text-center mb-4">My Bookings</h2>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if ($bookings->num_rows > 0): ?>
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Car</th>
                                <th>Pickup</th>
                                <th>Dropoff</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Status</th>
                                <th>Booked On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $sn = 1; while ($row = $bookings->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $sn++ ?></td>
                                    <td><?= htmlspecialchars($row['car_name'] . ' ' . $row['car_model']) ?></td>
                                    <td><?= htmlspecialchars($row['pickup_location']) ?></td>
                                    <td><?= htmlspecialchars($row['dropoff_location']) ?></td>
                                    <td><?= htmlspecialchars($row['pickup_date']) ?></td>
                                    <td><?= htmlspecialchars($row['dropoff_date']) ?></td>
                                    <td>
                                        <?php
                                        $status = $row['status'];
                                        $color = match($status) {
                                            'Confirmed' => 'success',
                                            'Pending' => 'warning text-dark',
                                            'Cancelled' => 'danger',
                                            'Completed' => 'primary',
                                            default => 'secondary'
                                        };
                                        echo "<span class='badge bg-$color'>$status</span>";
                                        ?>
                                    </td>
                                    <td><?= $row['booking_date'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">You have no bookings yet.</div>
                <?php endif; ?>
                <div class="text-center mt-4 mb-4">
                    <a href="user_profile.php" class="btn btn-secondary">← Back to Profile</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
<?php include 'footerlink.php'; ?>
</body>
</html>
