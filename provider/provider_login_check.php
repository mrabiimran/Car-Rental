<?php
include 'connection.php'; // Ensure DB connection is available


// Check if provider is logged in
if (!isset($_SESSION['providerloginsuccessfull']) || !isset($_SESSION['provider_id'])) {
    echo "<script>
        alert('You are not logged in as Provider');
        window.location.href='login.php';
    </script>";
    exit();
}

// Get provider ID from session
$provider_id = intval($_SESSION['provider_id']);

// Query to check ban status
$result = mysqli_query($con, "SELECT is_banned FROM providers WHERE id = $provider_id");
$row = mysqli_fetch_assoc($result);

// If banned, destroy session and block access
if ($row && $row['is_banned'] == 1) {
 
    echo "<script>
        alert('Access denied. Your account has been banned by the admin.');
        window.location.href='login.php';
    </script>";
    exit();
}
?>
