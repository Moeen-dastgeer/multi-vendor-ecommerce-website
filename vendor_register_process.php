<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $shop_name  = mysqli_real_escape_string($conn, $_POST['shop_name']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM vendors WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Email already registered!'); window.location='vendor_register.php';</script>";
        exit;
    }

    // Insert vendor with pending status
    $query = "INSERT INTO vendors (name, email, password, shop_name, address, status)
              VALUES ('$name', '$email', '$password', '$shop_name', '$address', 'pending')";

    if (mysqli_query($conn, $query)) {
        header("Location: vendor_register_success.php");
        exit;
    } else {
        echo "<script>alert('Something went wrong. Try again.'); window.location='vendor_register.php';</script>";
    }
} else {
    header("Location: vendor_register.php");
}
