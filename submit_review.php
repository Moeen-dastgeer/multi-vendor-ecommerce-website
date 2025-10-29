<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit;
}

$customer_id = $_SESSION['customer_id'];
$product_id = $_POST['product_id'];
$stars = intval($_POST['stars']);
$comment = mysqli_real_escape_string($conn, $_POST['comment']);

// Validation
if ($stars < 1 || $stars > 5 || empty($comment)) {
  echo "<script>alert('Invalid review data.'); window.history.back();</script>";
  exit;
}

// Optional: Check if user already reviewed
$check = mysqli_query($conn, "SELECT id FROM reviews WHERE product_id = $product_id AND customer_id = $customer_id");
if (mysqli_num_rows($check) > 0) {
  echo "<script>alert('You have already reviewed this product.'); window.location='product_detail.php?id=$product_id';</script>";
  exit;
}

// Save review
mysqli_query($conn, "
  INSERT INTO reviews (product_id, customer_id, stars, comment)
  VALUES ('$product_id', '$customer_id', '$stars', '$comment')
");

echo "<script>alert('Thank you for your review!'); window.location='product_detail.php?id=$product_id';</script>";
