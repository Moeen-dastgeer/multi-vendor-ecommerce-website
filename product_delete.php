<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'];

// Delete product gallery images
mysqli_query($conn, "DELETE FROM product_images WHERE product_id = $id");

// Delete product
mysqli_query($conn, "DELETE FROM products WHERE id = $id");

header("Location: admin_products.php");
