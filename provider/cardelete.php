<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'provider_login_check.php';
include 'connection.php';

if (isset($_GET['id'])) {
    $car_id = intval($_GET['id']);
    $provider_id = $_SESSION['provider_id'];

    // Secure delete only if the car belongs to this provider
    $stmt = $con->prepare("DELETE FROM cars WHERE id = ? AND provider_id = ?");
    $stmt->bind_param("ii", $car_id, $provider_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['car_delete_success'] = "Car deleted successfully.";
    } else {
        $_SESSION['car_delete_error'] = "Car not found or unauthorized.";
    }
} else {
    $_SESSION['car_delete_error'] = "Invalid delete request.";
}

header("Location: index.php");
exit();
?>
