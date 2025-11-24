<?php
session_start();
include 'connection.php';

// Handle search
$search_term = '';
$where_clause = "WHERE is_available = 1";

if (isset($_GET['car_search']) && !empty(trim($_GET['car_search']))) {
    $search_term = mysqli_real_escape_string($con, $_GET['car_search']);
    $where_clause .= " AND (
        name LIKE '%$search_term%' OR
        model LIKE '%$search_term%' OR
        registration_number LIKE '%$search_term%' OR
        color LIKE '%$search_term%' OR
        car_type LIKE '%$search_term%' OR
        description LIKE '%$search_term%'
    )";
}

// Handle price filter
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;

if ($min_price > 0) {
    $where_clause .= " AND price_per_day >= $min_price";
}
if ($max_price > 0) {
    $where_clause .= " AND price_per_day <= $max_price";
}

// Fetch cars
$cars = $con->query("SELECT * FROM cars $where_clause ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Cars - Renten</title>
  <?php include 'headlink.php'; ?>
</head>
<body>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Header -->
<?php include 'header.php'; ?>

<!-- Banner -->
<section class="inner-page-banner bg_img overlay-3" data-background="assets/images/inner-page-bg.jpg">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="page-title">Reservation</h2>
        <ol class="page-list">
          <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
          <li><a href="#">Car List</a></li>
          <li>Reservation</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- Car Search Section -->
<section class="car-search-section pt-120 pb-120">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="car-search-filter-area">
          <div class="car-search-filter-form-area">
            <form class="car-search-filter-form" method="GET">
              <div class="row justify-content-between">
                <div class="col-lg-4 col-md-5 col-sm-6" >
                  <div class="cart-sort-field">
                    <span class="caption">Sort by:</span>
                    <select name="sort" class="">
                      <option value="latest">Latest</option>
                      <option value="oldest" <?= (isset($_GET['sort']) && $_GET['sort']=='oldest') ? 'selected' : '' ?>>Oldest</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-6 d-flex">
                  <input type="text" name="car_search" id="car_search" placeholder="Search what you want........"
                         value="<?= htmlspecialchars($search_term) ?>">
                  <button class="search-submit-btn">Search</button>
                </div>
              </div>
            </form>
          </div>
          <div class="view-style-toggle-area">
            <button class="view-btn list-btn"><i class="fa fa-bars"></i></button>
            <button class="view-btn grid-btn active"><i class="fa fa-th-large"></i></button>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-70">
      <div class="col-lg-8">
        <div class="car-search-result-area grid--view row mb-none-30">
          <?php if($cars && $cars->num_rows > 0): ?>
            <?php while ($car = $cars->fetch_assoc()): ?>
            <div class="col-md-6 col-12 mb-30">
              <div class="car-item">
                <div class="thumb bg_img" data-background="provider/uploads/<?= htmlspecialchars($car['image_url']) ?>"></div>
                <div class="car-item-body">
                  <div class="content">
                    <h4 class="title"><?= htmlspecialchars($car['name']) ?></h4>
                    <span class="price"><?= htmlspecialchars($car['car_type']) ?> • <?= htmlspecialchars($car['color']) ?></span>
                    <p><?= htmlspecialchars(substr($car['description'], 0, 100)) ?>...</p>
                    <p><strong>PKR <?= number_format($car['price_per_day'], 2) ?> / day</strong></p>
                    <a href="singlecar.php?id=<?= $car['id'] ?>" class="cmn-btn">Rent Car</a>
                  </div>
                  <div class="car-item-meta">
                    <ul class="details-list">
                      <li><i class="fa fa-car"></i>Model <?= htmlspecialchars($car['model']) ?></li>
                      <li><i class="fa fa-id-card"></i>Reg #: <?= htmlspecialchars($car['registration_number']) ?></li>
                      <li><i class="fa fa-sliders"></i><?= $car['is_available'] ? 'Available' : 'Not Available' ?></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="col-12">
              <p>No cars found matching your search/filter.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <aside class="sidebar">
          <div class="widget widget-price-filter">
            <h4 class="widget-title">Price Filter</h4>
            <div class="widget-body">
              <form method="GET">
                <!-- keep existing search term -->
                <input type="hidden" name="car_search" value="<?= htmlspecialchars($search_term) ?>">
                <input type="number" name="min_price" class="form-control mb-2" placeholder="Min Price"
                       value="<?= isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '' ?>">
                <input type="number" name="max_price" class="form-control mb-2" placeholder="Max Price"
                       value="<?= isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '' ?>">
                <button type="submit" class="btn btn-primary btn-block">Apply</button>
              </form>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include 'footer.php'; ?>
<?php include 'footerlink.php'; ?>

<!-- Fix for data-background image loading -->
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
