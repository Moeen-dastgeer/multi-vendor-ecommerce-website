<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit;
}

$id = $_SESSION['customer_id'];
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$new_password = $_POST['new_password'];

if (!empty($new_password)) {
  $hashed = password_hash($new_password, PASSWORD_DEFAULT);
  $update = "UPDATE customers SET name = '$name', email = '$email', password = '$hashed' WHERE id = $id";
} else {
  $update = "UPDATE customers SET name = '$name', email = '$email' WHERE id = $id";
}

if (mysqli_query($conn, $update)) {
  $_SESSION['customer_name'] = $name;
  echo "<script>alert('Profile updated successfully!'); window.location='profile.php';</script>";
} else {
  echo "<script>alert('Something went wrong!'); window.location='profile.php';</script>";
}
