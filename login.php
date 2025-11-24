<?php
session_start();
include 'connection.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepare SQL to check user by email
    $stmt = $con->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $user_name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $user_name;
            $_SESSION['userloginsuccessfull'] = true;

            header("Location: index.php"); // redirect to home/dashboard
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Renten - Car Rental Service</title>
  <?php include 'headlink.php'; ?>
</head>
<body>

<!-- preloader start -->
<div id="preloader"></div>
<!-- preloader end -->

<!-- header start -->
<?php include 'header.php'; ?>
<!-- header end -->

<!-- inner-page-banner start -->
<section class="inner-page-banner bg_img overlay-3" data-background="assets/images/inner-page-bg.jpg">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="page-title">Login</h2>
        <ol class="page-list">
          <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
          <li>Login</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<!-- inner-page-banner end -->

<!-- login-section start -->
<section class="login-section pt-120 pb-120">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="login-block text-center">
          <div class="login-block-inner">
            <h3 class="title">Login to your account</h3>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form class="login-form" method="POST" action="">
              <div class="frm-group">
                <input type="email" name="email" placeholder="Your Email" required>
              </div>
              <div class="frm-group">
                <input type="password" name="password" placeholder="Your Password" required>
              </div>
              <div class="frm-group">
                <input type="submit" value="Login Account">
              </div>
              <div class="frm-group text-center">
                <span class="or">or</span>
              </div>
            </form>
            <p>
              <a href="registration.php">Haven't created an account yet?</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- login-section end -->

<!-- footer start -->
<?php include 'footer.php'; ?>
<!-- footer end -->

<?php include 'footerlink.php'; ?>
</body>
</html>
