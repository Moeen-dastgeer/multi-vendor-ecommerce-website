<?php
include 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM customers WHERE email = '$email'");
  $user = mysqli_fetch_assoc($query);

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['customer_id'] = $user['id'];
    $_SESSION['customer_name'] = $user['name'];
    echo "<script>window.location='customer_dashboard.php';</script>";
  } else {
    echo "<script>alert('Invalid email or password'); window.location='login.php';</script>";
  }
} else {
  header("Location: login.php");
}
