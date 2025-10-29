<?php
session_start();
if (!isset($_SESSION['vendor_id'])) {
  header("Location: vendor_login.php");
  exit;
}

include 'db_connect.php';
$vendor_id = $_SESSION['vendor_id'];
$id = $_GET['id'] ?? 0;

// Check ownership
$check = mysqli_query($conn, "SELECT * FROM categories WHERE id = $id AND vendor_id = $vendor_id");
if (mysqli_num_rows($check) != 1) {
  echo "<script>alert('Invalid or unauthorized category.'); window.location='vendor_categories.php';</script>";
  exit;
}

// Delete
mysqli_query($conn, "DELETE FROM categories WHERE id = $id AND vendor_id = $vendor_id");

echo "<script>alert('Category deleted successfully.'); window.location='vendor_categories.php';</script>";
