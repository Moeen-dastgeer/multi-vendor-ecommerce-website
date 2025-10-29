<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$product_id = $_GET['id'];

// Step 1: Mark product as rejected
mysqli_query($conn, "UPDATE products SET status = 'rejected' WHERE id = $product_id");

// Step 2: Insert status history
mysqli_query($conn, "INSERT INTO product_status_history (product_id, status, note) 
                     VALUES ($product_id, 'rejected', 'Rejected by admin')");

echo "<script>alert('Product rejected.'); window.location='admin_products.php';</script>";
