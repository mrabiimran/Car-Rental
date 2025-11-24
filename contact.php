<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['contact_name'];
    $email = $_POST['contact_email'];
    $message = $_POST['contact_message'];

    if (!empty($name) && !empty($email) && !empty($message)) {
        $query = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
        if (mysqli_query($con, $query)) {
            echo "<script>alert('Your message has been sent successfully!'); window.location.href='contact.php';</script>";
        } else {
            echo "<script>alert('Error sending message.'); window.location.href='contact.php';</script>";
        }
    } else {
        echo "<script>alert('All fields are required.'); window.location.href='contact.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <title>Renten - Car Rental Service HTML Template</title>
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
          <h2 class="page-title">Get in Touch with Us</h2>
          <ol class="page-list">
            <li><a href="index.html"><i class="fa fa-home"></i> Home</a></li>
            <li>Contact</li>
          </ol>
        </div>
      </div>
    </div>
  </section>
  <!-- inner-page-banner end -->

  <!-- contact-section start -->
  <section class="contact-section pt-120 pb-120">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="contact-item text-center">
            <div class="icon"><i class="fa fa-home"></i></div>
            <div class="content">
              <h4 class="title">Office Address</h4>
              <p>4920 Northwest 21st Avenue<br /> Medford, MN 55049 <br />Kigkong, USA</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="contact-item text-center">
            <div class="icon"><i class="fa fa-phone"></i></div>
            <div class="content">
              <h4 class="title">Phone Number</h4>
              <p>+888-555-333-221, 096545245<br />878454545, 45784521<br />02-3254789645</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="contact-item text-center">
            <div class="icon"><i class="fa fa-envelope-o"></i></div>
            <div class="content">
              <h4 class="title">Email Address</h4>
              <p>renten450info@gmail.com<br />rentensupport.com<br />facebook/renten.net</p>
            </div>
          </div>
        </div>
      </div>

      <!-- contact form start -->
      <div class="row">
        <div class="col-lg-12">
          <div class="contact-form-area">
            <h3 class="title">Send Your Message</h3>
            <form class="contact-form" method="POST" action="">
              <div class="row">
                <div class="col-lg-6">
                  <div class="frm-group">
                    <input type="text" name="contact_name" id="contact_name" placeholder="Name*" required>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="frm-group">
                    <input type="email" name="contact_email" id="contact_email" placeholder="Email*" required>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="frm-group">
                    <textarea name="contact_message" id="contact_message" placeholder="Write your comment" required></textarea>
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="frm-group">
                    <input type="submit" name="contact_submit" id="contact_submit" value="Send Your Message">
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- contact form end -->

    </div>
  </section>
  <!-- contact-section end -->

  <!-- footer start -->
  <?php include 'footer.php'; ?>
  <!-- footer end -->

  <?php include 'footerlink.php'; ?>
</body>

</html>
