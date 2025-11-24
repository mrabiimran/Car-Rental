<?php
session_start();
include 'connection.php'; // your DB connection ($con)

$error = "";

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Include is_banned in SELECT query
    $stmt = $con->prepare("SELECT id, name, password, is_banned FROM providers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($provider_id, $provider_name, $hashed_password, $is_banned);
        $stmt->fetch();

        if ($is_banned == 1) {
            $error = "You cannot login because your account has been banned by the admin.";
        } elseif (password_verify($password, $hashed_password)) {
            $_SESSION['providerloginsuccessfull'] = true;
            $_SESSION['provider_id'] = $provider_id;
            $_SESSION['provider_name'] = $provider_name;
            $_SESSION['provider_email'] = $email;

            header("Location: index.php"); // redirect to provider dashboard
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Email not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Provider Login - BorrowMyCar</title>
    <?php include 'headlink.php'; ?>
</head>
<body class="bg-primary">
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">Provider Login</h3>
                            </div>
                            <div class="card-body">
                                <?php if ($error): ?>
                                    <div class="alert alert-danger"><?= $error ?></div>
                                <?php endif; ?>
                                <form method="POST" action="">
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="inputEmail" name="email" type="email" placeholder="Email" required />
                                        <label for="inputEmail">Email</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="inputPassword" name="password" type="password" placeholder="Password" required />
                                        <label for="inputPassword">Password</label>
                                    </div>
                                    <div class="text-center mt-4 mb-0">
                                        <button type="submit" class="btn btn-primary">Login</button>
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer text-center py-3">
                                <div class="small">
                                    <a href="register.php">Need an account? Register here!</a>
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
