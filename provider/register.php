<?php
session_start();
include 'connection.php'; // Your DB connection file

$success = "";
$error = "";

// When the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $identity_card = trim($_POST['identity_card']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $check = $con->prepare("SELECT id FROM providers WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            // All good — register provider
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $con->prepare("INSERT INTO providers (name, email, identity_card, phone, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $identity_card, $phone, $hashed_password);

            if ($stmt->execute()) {
                $success = "Provider registered successfully!";
                header("refresh:2; url=login.php");
                exit();
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Provider - BorrowMyCar</title>
    <?php include 'headlink.php'; ?>
</head>
<body class="bg-primary">
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <div class="card shadow-lg border-0 rounded-lg">
                            <div class="card-header text-center">
                                <h3 class="font-weight-light my-3">Provider Registration</h3>
                            </div>
                            <div class="card-body">
                                <?php if ($success): ?>
                                    <div class="alert alert-success"><?= $success ?></div>
                                <?php elseif ($error): ?>
                                    <div class="alert alert-danger"><?= $error ?></div>
                                <?php endif; ?>

                                <form method="POST">
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="name" type="text" placeholder="Full Name" required />
                                        <label>Full Name</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="email" type="email" placeholder="Email" required />
                                        <label>Email</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="phone" type="text" placeholder="Phone" />
                                        <label>Phone</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="identity_card" type="text" placeholder="CNIC / ID Card" />
                                        <label>Identity Card</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="password" type="password" placeholder="Password" required />
                                        <label>Password</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="confirm_password" type="password" placeholder="Confirm Password" required />
                                        <label>Confirm Password</label>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Register</button>
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer text-center">
                                <div class="small">
                                    <a href="login.php">Already have an account? Login</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include 'footerlink.php'; ?>
</body>
</html>
