<?php
// car_upload.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'admin_login_check.php';
include 'connection.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $con->query("DELETE FROM cars WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Handle search
$search_term = '';
$where_clause = '';

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $where_clause = " WHERE 
        name LIKE '%$search_term%' OR
        model LIKE '%$search_term%' OR
        registration_number LIKE '%$search_term%' OR
        color LIKE '%$search_term%' OR
        car_type LIKE '%$search_term%' OR
        description LIKE '%$search_term%'";
}

// Fetch cars (with optional search)
$cars = $con->query("SELECT * FROM cars $where_clause ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Car Upload</title>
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

            <h3>All Cars</h3>

            <!-- Search Form -->
            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control custom-search-box"
                        placeholder="Search cars..."
                        value="<?php echo htmlspecialchars($search_term); ?>">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Model</th>
                        <th>Reg #</th>
                        <th>Color</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Price/Day</th>
                        <th>Availability</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $cars->fetch_assoc()): ?>
                        <tr>
                            <td><img src="uploads/<?= htmlspecialchars($row['image_url']) ?>" width="100"></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['model']) ?></td>
                            <td><?= htmlspecialchars($row['registration_number']) ?></td>
                            <td><?= htmlspecialchars($row['color']) ?></td>
                            <td><?= htmlspecialchars($row['car_type']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= number_format($row['price_per_day'], 2) ?> PKR</td>
                            <td><?= $row['is_available'] ? 'Available' : 'Not Available' ?></td>
                            <td>
                                <a href="edit_car.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="index.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this car?')" class="btn btn-sm btn-danger">Delete</a>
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
