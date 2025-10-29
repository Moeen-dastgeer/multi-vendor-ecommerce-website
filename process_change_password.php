<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

// 1. Check confirm match
if ($new_password !== $confirm_password) {
    echo "<script>alert('New password and confirmation do not match.'); window.location='admin_change_password.php';</script>";
    exit;
}

// 2. Get current hashed password from DB
$result = mysqli_query($conn, "SELECT password FROM admins WHERE id = $admin_id");
$row = mysqli_fetch_assoc($result);

if (!password_verify($old_password, $row['password'])) {
    echo "<script>alert('Old password is incorrect.'); window.location='admin_change_password.php';</script>";
    exit;
}

// 3. Hash new password
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

// 4. Update DB
mysqli_query($conn, "UPDATE admins SET password = '$hashed' WHERE id = $admin_id");

echo "<script>alert('Password changed successfully.'); window.location='admin_dashboard.php';</script>";
