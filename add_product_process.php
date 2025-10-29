<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit;
}

$vendor_id = $_SESSION['vendor_id'];
$name = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$price = $_POST['price'];
$category_id = $_POST['category_id'];

// Main image upload
$main_image = $_FILES['main_image']['name'];
$main_tmp = $_FILES['main_image']['tmp_name'];
$main_path = 'uploads/' . time() . '_' . basename($main_image);

if (!move_uploaded_file($main_tmp, $main_path)) {
    echo "<script>alert('Failed to upload main image.'); window.location='add_product.php';</script>";
    exit;
}

// Insert into products table
$insert = "INSERT INTO products (vendor_id, category_id, name, description, price, main_image, status)
           VALUES ('$vendor_id', '$category_id', '$name', '$description', '$price', '$main_path', 'pending')";

if (mysqli_query($conn, $insert)) {
    $product_id = mysqli_insert_id($conn);

    // Upload gallery images if any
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

    echo "<script>alert('Product added successfully! Awaiting admin approval.'); window.location='vendor_products.php';</script>";
} else {
    echo "<script>alert('Failed to save product.'); window.location='add_product.php';</script>";
}
