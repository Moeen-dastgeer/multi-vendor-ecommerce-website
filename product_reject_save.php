<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$product_id = $_POST['product_id'];
$note = mysqli_real_escape_string($conn, $_POST['note']);

// Step 1: Reject the product
mysqli_query($conn, "UPDATE products SET status = 'rejected' WHERE id = $product_id");

// Step 2: Save note to history
mysqli_query($conn, "INSERT INTO product_status_history (product_id, status, note) 
                     VALUES ($product_id, 'rejected', '$note')");

echo "<script>alert('Product rejected with note saved.'); window.location='admin_products.php';</script>";
