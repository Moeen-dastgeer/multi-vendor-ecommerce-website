<?php
include 'db_connect.php';
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM vendors WHERE email = '$email' AND status = 'approved'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $vendor = mysqli_fetch_assoc($result);

    if (password_verify($password, $vendor['password'])) {
        $_SESSION['vendor_id'] = $vendor['id'];
        $_SESSION['vendor_name'] = $vendor['name'];
        header("Location: vendor_dashboard.php");
    } else {
        echo "Invalid Password";
    }
} else {
    echo "Invalid Login or Vendor not approved yet.";
}
?>
