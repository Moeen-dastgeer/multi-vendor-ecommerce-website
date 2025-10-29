<?php
include 'db_connect.php';
session_start();

$token = $_POST['token'] ?? '';
$new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

$check = mysqli_query($conn, "SELECT id FROM customers WHERE reset_token = '$token'");
if (mysqli_num_rows($check) === 1) {
  mysqli_query($conn, "UPDATE customers SET password = '$new_password', reset_token = NULL WHERE reset_token = '$token'");
  echo "<script>alert('Password updated! Please login.'); window.location='login.php';</script>";
} else {
  echo "<script>alert('Invalid token'); window.location='login.php';</script>";
}
