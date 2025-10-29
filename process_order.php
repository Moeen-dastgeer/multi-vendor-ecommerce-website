<?php
include 'db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $cart = $_SESSION['cart'];
    $total = 0;

    foreach ($cart as $id => $item) {
        $res = mysqli_query($conn, "SELECT price FROM products WHERE id = $id");
        $product = mysqli_fetch_assoc($res);
        $total += $product['price'] * $item['quantity'];
    }

    // Insert into orders
    mysqli_query($conn, "INSERT INTO orders (customer_name, phone, address, total_amount) 
                         VALUES ('$name', '$phone', '$address', '$total')");
    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach ($cart as $id => $item) {
        $quantity = $item['quantity'];
        $res = mysqli_query($conn, "SELECT price FROM products WHERE id = $id");
        $product = mysqli_fetch_assoc($res);
        $price = $product['price'];

        mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                             VALUES ('$order_id', '$id', '$quantity', '$price')");
    }

    unset($_SESSION['cart']);
    // ✅ Redirect to order_success page
    header("Location: order_success.php?id=$order_id");
    exit;
} else {
    header("Location: cart.php");
    exit;
}
