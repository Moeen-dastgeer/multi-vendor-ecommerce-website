<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$product_id = $_GET['id'];

// Step 1: Approve product
mysqli_query($conn, "UPDATE products SET status = 'approved' WHERE id = $product_id");

// Step 2: Insert into product_status_history
mysqli_query($conn, "INSERT INTO product_status_history (product_id, status, note) 
                     VALUES ($product_id, 'approved', 'Approved by admin')");

header("Location: admin_products.php");
