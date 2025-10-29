<?php
session_start();
include 'db_connect.php';

$product_id = $_POST['product_id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, name, price FROM products WHERE id = $product_id"));

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$product_id])) {
  $_SESSION['cart'][$product_id]['quantity'] += 1;
} else {
  $_SESSION['cart'][$product_id] = [
    'id' => $product['id'],
    'name' => $product['name'],
    'price' => $product['price'],
    'quantity' => 1
  ];
}

// prepare cart HTML
$total_price = 0;
$cart_html = '';
foreach ($_SESSION['cart'] as $item) {
  $subtotal = $item['price'] * $item['quantity'];
  $total_price += $subtotal;

  $cart_html .= "
    <div class='d-flex justify-content-between align-items-center mb-2'>
      <div style='max-width: 75%;'>
        <strong>{$item['name']}</strong><br>
        <small>Qty: {$item['quantity']} x Rs. {$item['price']}</small>
      </div>
      <button class='btn btn-sm btn-danger remove-item' data-id='{$item['id']}'>&times;</button>
    </div>";
}

$cart_html .= "<hr><div class='text-right font-weight-bold'>Total: Rs. " . number_format($total_price) . "</div>";
$cart_html .= "<a href='cart.php' class='btn btn-sm btn-primary btn-block'>View Cart</a>";

echo json_encode([
  'count' => count($_SESSION['cart']),
  'html' => $cart_html
]);
