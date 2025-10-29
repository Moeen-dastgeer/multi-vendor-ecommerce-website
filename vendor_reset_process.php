<?php
include 'db_connect.php';
session_start();

$token = $_POST['token'] ?? '';
$new_password = $_POST['new_password'] ?? '';

if (empty($token) || empty($new_password)) {
  echo "<script>alert('Missing data.'); window.location='vendor_login.php';</script>";
  exit;
}

$hashed = password_hash($new_password, PASSWORD_DEFAULT);

$check = mysqli_query($conn, "SELECT id FROM vendors WHERE reset_token = '$token'");

if (mysqli_num_rows($check) === 1) {
  mysqli_query($conn, "UPDATE vendors SET password = '$hashed', reset_token = NULL WHERE reset_token = '$token'");
  echo "<script>alert('Password updated successfully!'); window.location='vendor_login.php';</script>";
} else {
  echo "<script>alert('Invalid or expired token.'); window.location='vendor_login.php';</script>";
}
