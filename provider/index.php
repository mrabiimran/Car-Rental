<?php
session_start();
include 'provider_login_check.php';
include 'connection.php';

$provider_id = $_SESSION['provider_id'];

// Handle Create
if (isset($_POST['add_car'])) {
    $name   = $_POST['car_name'];
    $model  = $_POST['car_model'];
    $reg    = $_POST['car_reg'];
    $color  = $_POST['car_color'];
    $type   = $_POST['car_type'];
    $avail  = $_POST['car_availability'];
    $desc   = $_POST['description'];
    $price  = floatval($_POST['price_per_day']);
    $avail_numeric = $avail === 'Available' ? 1 : 0;

    $img_name = $_FILES['car_image']['name'];
    $img_tmp  = $_FILES['car_image']['tmp_name'];
    $img_dest = 'uploads/' . $img_name;

    move_uploaded_file($img_tmp, $img_dest);

    $stmt = $con->prepare("INSERT INTO cars (provider_id, name, model, registration_number, color, car_type, is_available, description, image_url, price_per_day)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssssd", $provider_id, $name, $model, $reg, $color, $type, $avail_numeric, $desc, $img_name, $price);

    if ($stmt->execute()) {
        header("Location: car_upload.php");
        exit();
    } else {
        echo "<script>alert('Error adding car: " . $con->error . "');</script>";
    }
}

// Handle search
$search_term = '';
$where_clause = "WHERE provider_id = $provider_id";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = mysqli_real_escape_string($con, $_GET['search']);
    $where_clause .= " AND (
        name LIKE '%$search_term%' OR 
        model LIKE '%$search_term%' OR 
        registration_number LIKE '%$search_term%' OR
        color LIKE '%$search_term%' OR
        car_type LIKE '%$search_term%' OR
        description LIKE '%$search_term%'
    )";
}

// Fetch cars with search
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
            <h2>Upload Car</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="car_name" class="form-control mb-2" placeholder="Car Name" required>
                        <input type="text" name="car_model" class="form-control mb-2" placeholder="Model" required>
                        <input type="text" name="car_reg" class="form-control mb-2" placeholder="Registration Number" required>
                        <input type="text" name="car_color" class="form-control mb-2" placeholder="Color" required>
                        <input type="text" name="car_type" class="form-control mb-2" placeholder="Type" required>
                        <select name="car_availability" class="form-control mb-2" required>
                            <option value="Available">Available</option>
                            <option value="Not Available">Not Available</option>
                        </select>
                        <textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>
                        <input type="number" step="0.01" name="price_per_day" class="form-control mb-2" placeholder="Price per Day (PKR)" required>
                        <input type="file" name="car_image" class="form-control mb-2" required>
                        <button type="submit" name="add_car" class="btn btn-success">Add Car</button>
                    </div>
                </div>
            </form>

            <hr>

            <h3>My Uploaded Cars</h3>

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
                        <th>Availability</th>
                        <th>Description</th>
                        <th>Price/Day (PKR)</th>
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
                            <td><?= $row['is_available'] ? 'Available' : 'Not Available' ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= number_format($row['price_per_day'], 2) ?></td>
                            <td>
                                <a href="edit_car.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="cardelete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure to delete this car?')" class="btn btn-sm btn-danger">Delete</a>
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
