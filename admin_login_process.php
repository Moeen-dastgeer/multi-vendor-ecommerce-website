<?php
include 'db_connect.php';
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM admins WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 1) {
    $admin = mysqli_fetch_assoc($result);
    
    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: admin_dashboard.php");
    } else {
        echo "<script>alert('Incorrect password!'); window.location='admin_login.php';</script>";
    }
} else {
    echo "<script>alert('Admin not found!'); window.location='admin_login.php';</script>";
}
?>
