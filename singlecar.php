<?php
include 'connection.php';
session_start();

$car = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $id = intval($_GET['id']);
  $stmt = $con->prepare("SELECT * FROM cars WHERE id = ? AND is_available = 1");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $car = $result->fetch_assoc();
}

if (!$car) {
  echo "<script>alert('Car not found');window.location.href='products.php';</script>";
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to book a car.');window.location.href='login.php';</script>";
    exit();
  }

  $user_id = $_SESSION['user_id'];

  $checkStmt = $con->prepare("SELECT is_approved FROM users WHERE id = ?");
  $checkStmt->bind_param("i", $user_id);
  $checkStmt->execute();
  $checkStmt->bind_result($is_approved);
  if ($checkStmt->fetch()) {
    if ($is_approved != 1) {
      echo "<script>alert('Your account is pending approval. You cannot book a car yet.');window.location.href='products.php';</script>";
      exit();
    }
  } else {
    echo "<script>alert('User not found.');window.location.href='products.php';</script>";
    exit();
  }
  $checkStmt->close();

  $pickup_location = $_POST['pickup_location'];
  $dropoff_location = $_POST['dropoff_location'];
  $pickup_date = $_POST['pickup_date'];
  $dropoff_date = $_POST['dropoff_date'];
  $car_id = $car['id'];

  $stmt = $con->prepare("INSERT INTO bookings (user_id, car_id, pickup_location, dropoff_location, pickup_date, dropoff_date) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("iissss", $user_id, $car_id, $pickup_location, $dropoff_location, $pickup_date, $dropoff_date);

  if ($stmt->execute()) {
    echo "<script>alert('Reservation successful');window.location.href='thankyou.php';</script>";
    exit();
  } else {
    echo "<script>alert('Reservation failed. Please try again.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title><?= htmlspecialchars($car['name']) ?> - Renten</title>
  <?php include 'headlink.php';?>
</head>
<body>

<div id="preloader"></div>
<?php include 'header.php';?>

<section class="inner-page-banner bg_img overlay-3" data-background="assets/images/inner-page-bg.jpg">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="page-title">Car Details</h2>
        <ol class="page-list">
          <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
          <li><a href="products.php">Car List</a></li>
          <li><?= htmlspecialchars($car['name']) ?></li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="reservation-section pt-120 pb-120">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <div class="reservation-details-area">
          <div class="thumb">
            <img src="provider/uploads/<?= htmlspecialchars($car['image_url']) ?>" alt="<?= htmlspecialchars($car['name']) ?>">
          </div>
          <div class="content">
            <div class="content-block">
              <h3 class="car-name"><?= htmlspecialchars($car['name']) ?></h3>
              <span class="price">Model <?= htmlspecialchars($car['model']) ?> | <?= htmlspecialchars($car['car_type']) ?> | <?= htmlspecialchars($car['color']) ?></span>
              <p class="mt-2 mb-2"><strong>PKR <?= number_format($car['price_per_day'], 2) ?> / day</strong></p>
              <p><?= htmlspecialchars($car['description']) ?></p>
            </div>
            <form class="reservation-form" method="POST">
              <div class="content-block">
                <h3 class="title">Reservation Details</h3>
                <div class="row">
                  <div class="form-group col-md-6">
                    <i class="fa fa-map-marker"></i>
                    <input class="form-control has-icon" name="pickup_location" type="text" placeholder="Pickup Location" required>
                  </div>
                  <div class="form-group col-md-6">
                    <i class="fa fa-map-marker"></i>
                    <input class="form-control has-icon" name="dropoff_location" type="text" placeholder="Drop Off Location" required>
                  </div>
                  <div class="form-group col-md-6">
                    <i class="fa fa-calendar"></i>
                    <input type='date' name="pickup_date" class='form-control has-icon' required>
                  </div>
                  <div class="form-group col-md-6">
                    <i class="fa fa-calendar"></i>
                    <input type='date' name="dropoff_date" class='form-control has-icon' required>
                  </div>
                </div>
              </div>
              <div class="content-block">
                <button type="submit" class="cmn-btn">Reserve Now</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <aside class="sidebar">
          <div class="widget widget-all-cars">
            <h4 class="widget-title">Our Cars</h4>
            <ul class="cars-list">
              <li><a href="#0">Toyota</a></li>
              <li><a href="#0">Mitsubishi</a></li>
              <li><a href="#0">Pajero</a></li>
              <li><a href="#0">Volkswagen</a></li>
            </ul>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php';?>
<?php include 'footerlink.php';?>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".bg_img").forEach(function (el) {
      const bg = el.getAttribute("data-background");
      if (bg) el.style.backgroundImage = `url(${bg})`;
    });
  });
</script>

</body>
</html>
