<?php
session_start();
include 'admin_login_check.php';
include 'connection.php';

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$car_id) {
    echo "<script>alert('Invalid request.'); window.location.href='index.php';</script>";
    exit();
}

// Fetch existing car details
$result = $con->query("SELECT * FROM cars WHERE id = $car_id");
if ($result->num_rows === 0) {
    echo "<script>alert('Car not found.'); window.location.href='index.php';</script>";
    exit();
}
$car = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = $_POST['car_name'];
    $model  = $_POST['car_model'];
    $reg    = $_POST['car_reg'];
    $color  = $_POST['car_color'];
    $type   = $_POST['car_type'];
    $avail  = $_POST['car_availability'];
    $desc   = $_POST['car_description'];
    $price  = floatval($_POST['car_price']);
    $avail_numeric = ($avail === 'Available') ? 1 : 0;

    $update_img = "";
    if (!empty($_FILES['car_image']['name'])) {
        $img_name = $_FILES['car_image']['name'];
        $img_tmp  = $_FILES['car_image']['tmp_name'];
        $img_dest = 'uploads/' . $img_name;
        move_uploaded_file($img_tmp, $img_dest);
        $update_img = ", image_url='$img_name'";
    }

    $update = "
        UPDATE cars SET 
            name='$name',
            model='$model',
            registration_number='$reg',
            color='$color',
            car_type='$type',
            is_available=$avail_numeric,
            description='$desc',
            price_per_day=$price
            $update_img
        WHERE id=$car_id
    ";

    if ($con->query($update)) {
        echo "<script>alert('Car updated successfully.'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Update failed: " . $con->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Car</title>
    <?php include 'headlink.php'; ?>
</head>
<body class="sb-nav-fixed">
<?php include 'nav.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2>Edit Car</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="car_name" class="form-control mb-2" value="<?= htmlspecialchars($car['name']) ?>" required>
                        <input type="text" name="car_model" class="form-control mb-2" value="<?= htmlspecialchars($car['model']) ?>" required>
                        <input type="text" name="car_reg" class="form-control mb-2" value="<?= htmlspecialchars($car['registration_number']) ?>" required>
                        <input type="text" name="car_color" class="form-control mb-2" value="<?= htmlspecialchars($car['color']) ?>" required>
                        <input type="text" name="car_type" class="form-control mb-2" value="<?= htmlspecialchars($car['car_type']) ?>" required>

                        <select name="car_availability" class="form-control mb-2">
                            <option value="Available" <?= $car['is_available'] ? 'selected' : '' ?>>Available</option>
                            <option value="Not Available" <?= !$car['is_available'] ? 'selected' : '' ?>>Not Available</option>
                        </select>

                        <textarea name="car_description" class="form-control mb-2" placeholder="Description" rows="4" required><?= htmlspecialchars($car['description']) ?></textarea>

                        <input type="number" step="0.01" name="car_price" class="form-control mb-2" value="<?= htmlspecialchars($car['price_per_day']) ?>" placeholder="Price Per Day (PKR)" required>

                        <label>Current Image:</label><br>
                        <img src="uploads/<?= htmlspecialchars($car['image_url']) ?>" width="120" class="mb-2"><br>
                        <input type="file" name="car_image" class="form-control mb-2">

                        <button type="submit" class="btn btn-primary">Update Car</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>
<?php include 'footerlink.php'; ?>
</body>
</html>
