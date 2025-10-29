<?php
session_start();
$product_id = $_POST['product_id'];
unset($_SESSION['cart'][$product_id]);

// prepare updated HTML
$total_price = 0;
$cart_html = '';

if (!empty($_SESSION['cart'])) {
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
} else {
  $cart_html = "<p class='text-muted mb-0'>Cart is empty</p>";
}

echo json_encode([
  'count' => count($_SESSION['cart']),
  'html' => $cart_html
]);
