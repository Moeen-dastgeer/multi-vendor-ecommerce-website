<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['vendor_id'])) {
    exit;
}

$id = $_GET['id'];

// Make sure image belongs to this vendor
$query = "DELETE pi FROM product_images pi
          INNER JOIN products p ON pi.product_id = p.id
          WHERE pi.id = $id AND p.vendor_id = {$_SESSION['vendor_id']}";

mysqli_query($conn, $query);
echo "deleted";
?>
