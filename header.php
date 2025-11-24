<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'connection.php';

$isApproved = null;

if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $stmt = $con->prepare("SELECT is_approved, username FROM users WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $userResult = $stmt->get_result()->fetch_assoc();
    
    if ($userResult) {
        $isApproved = $userResult['is_approved'];
        $_SESSION['username'] = $userResult['username'];
        $_SESSION['userloginsuccessfull'] = true;
    }
}
?>
<style>
  .header-section.header-section--style2 {
    top: 0px;
    background: #13181C;
}
</style>

<!--  header-section start  -->
<header class="header-section header-section--style2">
  <div class="header-bottom">
    <div class="container">
      <nav class="navbar navbar-expand-lg p-0">
        <a class="site-logo site-title" href="index.php">
          <img src="assets/images/logo2.png" alt="site-logo" width="70">
          <span class="logo-icon"><i class="flaticon-fire"></i></span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="menu-toggle"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav main-menu m-auto">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="products.php">Cars</a></li>
           
            <li><a href="contact.php">Contact Us</a></li>
          </ul>

          <div class="header-action d-flex align-items-center justify-content-between">
            <?php if (isset($_SESSION['userloginsuccessfull']) && isset($_SESSION['username']) && $isApproved !== null): ?>
              <?php if ($isApproved == 1): ?>
                <!-- Approved user -->
                <div class="dropdown">
                  <a href="#" class="btn btn-outline-light dropdown-toggle" id="userDropdown" data-toggle="dropdown"
                     aria-haspopup="true" aria-expanded="false">
                    👤 <?= htmlspecialchars($_SESSION['username']) ?>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="user_profile.php">My Profile</a>
                    <a class="dropdown-item" href="logout.php">Logout</a>
                  </div>
                </div>
              <?php else: ?>
                <!-- Not approved yet -->
                <span class="badge badge-warning text-dark">⏳ Pending Approval</span>
              <?php endif; ?>
            <?php else: ?>
              <!-- Guest -->
              <a href="login.php" class="cmn-btn">Login</a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
    </div>
  </div>
</header>
<!--  header-section end  -->
