<?php
session_start();
include 'admin_login_check.php';
include 'connection.php';

// Handle status update
if (isset($_GET['update_status']) && isset($_GET['status'])) {
    $id = intval($_GET['update_status']);
    $new_status = $_GET['status'];
    $allowed = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
    if (in_array($new_status, $allowed)) {
        $con->query("UPDATE bookings SET status = '$new_status' WHERE id = $id");
    }
    header("Location: bookings.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $con->query("DELETE FROM bookings WHERE id = $id");
    header("Location: bookings.php");
    exit();
}

// Handle search
$search_term = '';
$where_clause = '';

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $where_clause = "WHERE 
        u.username LIKE '%$search_term%' OR
        c.name LIKE '%$search_term%' OR
        b.pickup_location LIKE '%$search_term%' OR
        b.dropoff_location LIKE '%$search_term%' OR
        b.status LIKE '%$search_term%' OR
        b.pickup_date LIKE '%$search_term%' OR
        b.dropoff_date LIKE '%$search_term%' OR
        b.booking_date LIKE '%$search_term%'";
}

// Fetch bookings with optional search
$query = "
    SELECT b.*, 
           u.username AS user_name, 
           c.name AS car_name 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN cars c ON b.car_id = c.id
    $where_clause
    ORDER BY b.booking_date DESC
";

$bookings = $con->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <?php include 'headlink.php'; ?>
    <style>
        .custom-search-box {
            width: 300px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="sb-nav-fixed">
<?php include 'nav.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h3>All Bookings</h3>

            <!-- Search Form -->
            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control custom-search-box"
                        placeholder="Search bookings..."
                        value="<?php echo htmlspecialchars($search_term); ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Car</th>
                        <th>Pickup</th>
                        <th>Dropoff</th>
                        <th>Pickup Date</th>
                        <th>Dropoff Date</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($b = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td><?= htmlspecialchars($b['user_name']) ?></td>
                            <td><?= htmlspecialchars($b['car_name']) ?></td>
                            <td><?= htmlspecialchars($b['pickup_location']) ?></td>
                            <td><?= htmlspecialchars($b['dropoff_location']) ?></td>
                            <td><?= htmlspecialchars($b['pickup_date']) ?></td>
                            <td><?= htmlspecialchars($b['dropoff_date']) ?></td>
                            <td><?= htmlspecialchars($b['booking_date']) ?></td>
                            <td>
                                <span class="badge 
                                    <?= $b['status'] === 'Pending' ? 'bg-warning text-dark' : '' ?>
                                    <?= $b['status'] === 'Confirmed' ? 'bg-success' : '' ?>
                                    <?= $b['status'] === 'Cancelled' ? 'bg-danger' : '' ?>
                                    <?= $b['status'] === 'Completed' ? 'bg-primary' : '' ?>">
                                    <?= htmlspecialchars($b['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($b['status'] !== 'Confirmed'): ?>
                                    <a href="bookings.php?update_status=<?= $b['id'] ?>&status=Confirmed" class="btn btn-sm btn-success mb-1">Confirm</a>
                                <?php endif; ?>
                                <?php if ($b['status'] !== 'Cancelled'): ?>
                                    <a href="bookings.php?update_status=<?= $b['id'] ?>&status=Cancelled" class="btn btn-sm btn-danger mb-1">Cancel</a>
                                <?php endif; ?>
                                <?php if ($b['status'] !== 'Completed'): ?>
                                    <a href="bookings.php?update_status=<?= $b['id'] ?>&status=Completed" class="btn btn-sm btn-primary mb-1">Complete</a>
                                <?php endif; ?>
                                <a href="bookings.php?delete=<?= $b['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure you want to delete this booking?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>
<?php include 'footerlink.php'; ?>
</body>
</html>
