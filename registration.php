<?php
session_start();
include 'connection.php';

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $license = trim($_POST['license_number']);
    $identity = trim($_POST['identity_card']);
    $password = $_POST['password'];
    $repassword = $_POST['re_password'];

    // Password match check
    if ($password !== $repassword) {
        $error = "Passwords do not match.";
    } else {
        // Check for duplicate username or email
        $stmt = $con->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username or Email already exists.";
        } else {
            // Insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $con->prepare("INSERT INTO users (username, email, phone, license_number, identity_card, password) VALUES (?, ?, ?, ?, ?, ?)");
            $insert->bind_param("ssssss", $username, $email, $phone, $license, $identity, $hashed_password);

            if ($insert->execute()) {
                $success = "Account created! Waiting for admin approval...";
                header("refresh:3;url=login.php");
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Renten - Car Rental Registration</title>
  <?php include 'headlink.php'; ?>
</head>
<body>

<!-- preloader -->
<div id="preloader"></div>

<!-- header -->
<?php include 'header.php'; ?>

<!-- banner -->
<section class="inner-page-banner bg_img overlay-3" data-background="assets/images/inner-page-bg.jpg">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="page-title">Create New Account</h2>
        <ol class="page-list">
          <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
          <li>Registration</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- registration -->
<section class="registration-section pt-120 pb-120">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="registration-block text-center">
          <div class="registration-block-inner">
            <h3 class="title">Create Your Account</h3>

            <?php if ($error): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php elseif ($success): ?>
              <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <form class="registration-form" method="POST" action="">
              <div class="frm-group">
                <input type="text" name="username" placeholder="Username" required>
              </div>
              <div class="frm-group">
                <input type="email" name="email" placeholder="Email" required>
              </div>
              <div class="frm-group">
                <input type="text" name="phone" placeholder="Phone Number" required>
              </div>
              <div class="frm-group">
                <input type="text" name="license_number" placeholder="License Number" required>
              </div>
              <div class="frm-group">
                <input type="text" name="identity_card" placeholder="Identity Card Number" required>
              </div>
              <div class="frm-group">
                <input type="password" name="password" placeholder="Password" required>
              </div>
              <div class="frm-group">
                <input type="password" name="re_password" placeholder="Confirm Password" required>
              </div>
              <div class="frm-group">
                <input type="submit" value="Create New Account">
              </div>
              
            </form>

            <p class="mt-3"><a href="login.php">Already have an account? Login here</a></p>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- footer -->
<?php include 'footer.php'; ?>
<?php include 'footerlink.php'; ?>

</body>
</html>
