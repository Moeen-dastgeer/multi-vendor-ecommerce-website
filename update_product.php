<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit;
}

$vendor_id = $_SESSION['vendor_id'];
$product_id = $_POST['product_id'];

$name = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$price = $_POST['price'];
$category_id = $_POST['category_id'];

// Get existing product & main image
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT main_image FROM products WHERE id = $product_id AND vendor_id = $vendor_id"));
$main_image_path = $product['main_image'];

// If new main image uploaded
if (!empty($_FILES['main_image']['name'])) {
    $file = $_FILES['main_image'];
    $main_image_path = 'uploads/' . time() . '_' . basename($file['name']);
    move_uploaded_file($file['tmp_name'], $main_image_path);
}

// Update product info
$update = "UPDATE products SET 
            name = '$name', 
            description = '$description', 
            price = '$price', 
            category_id = '$category_id', 
            main_image = '$main_image_path', 
            status = 'pending'
           WHERE id = $product_id AND vendor_id = $vendor_id";

mysqli_query($conn, $update);

// Upload new gallery images
if (!empty($_FILES['gallery_images']['name'][0])) {
    foreach ($_FILES['gallery_images']['tmp_name'] as $key => $tmp_name) {
        $file_name = $_FILES['gallery_images']['name'][$key];
        $file_tmp = $_FILES['gallery_images']['tmp_name'][$key];
        $gallery_path = 'uploads/' . time() . '_' . basename($file_name);

        if (move_uploaded_file($file_tmp, $gallery_path)) {
            mysqli_query($conn, "INSERT INTO product_images (product_id, image_path) VALUES ('$product_id', '$gallery_path')");
        }
    }
}

echo "<script>alert('Product updated successfully! Sent for admin approval.'); window.location='vendor_products.php';</script>";
