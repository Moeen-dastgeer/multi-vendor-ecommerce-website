<?php
include 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  // Check if email already exists
  $check = mysqli_query($conn, "SELECT id FROM customers WHERE email = '$email'");
  if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('Email already registered! Please login.'); window.location='login.php';</script>";
    exit;
  }

  // Insert into customers table
  $insert = mysqli_query($conn, "INSERT INTO customers (name, email, password) VALUES ('$name', '$email', '$password')");

  if ($insert) {
    echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
  } else {
    echo "<script>alert('Something went wrong. Try again.'); window.location='register.php';</script>";
  }
} else {
  header("Location: register.php");
}
