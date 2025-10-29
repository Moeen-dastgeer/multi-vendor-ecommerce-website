<?php
session_start();
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit;
}

include 'db_connect.php';

$vendor_id = $_SESSION['vendor_id'];
$product_id = $_GET['id'];

$query = "DELETE FROM products WHERE id = $product_id AND vendor_id = $vendor_id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Product deleted successfully.');window.location='vendor_products.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
