<?php
include 'db_connect.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

session_start();

if (!isset($_SESSION['customer_id']) || empty($_SESSION['cart'])) {
  header("Location: index.php");
  exit;
}

$customer_id = $_SESSION['customer_id'];
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);

$cart = $_SESSION['cart'];
$total = 0;

// Insert order
foreach ($cart as $item) {
  $total += $item['price'] * $item['quantity'];
}

mysqli_query($conn, "INSERT INTO orders (customer_id, customer_name, email,phone, address, total_amount) 
                     VALUES ('$customer_id', '$name', '$email','$phone', '$address', '$total')");
$order_id = mysqli_insert_id($conn);

// Insert order items
$order_summary = "<h3>Thank you for your order!</h3><p>Order ID: <strong>$order_id</strong></p><table border='1' cellpadding='6'><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead><tbody>";

foreach ($cart as $item) {
  $product_id = $item['id'];
  $quantity = $item['quantity'];
  $price = $item['price'];
  $subtotal = $quantity * $price;
  mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                       VALUES ('$order_id', '$product_id', '$quantity', '$price')");
  $order_summary .= "<tr><td>{$item['name']}</td><td>$quantity</td><td>Rs. $price</td><td>Rs. $subtotal</td></tr>";
}
$order_summary .= "</tbody></table><p><strong>Total: Rs. " . number_format($total) . "</strong></p>";

// Send confirmation email
$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'moeendastgir@gmail.com';         // 🔁 change
$mail->Password = 'dotf uikw ccve unga';      // 🔁 use App Password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
$mail->Port       = 465; 

$mail->setFrom('moeendastgir@gmail.com', 'MyShop');
$mail->addAddress($email, $name);
$mail->isHTML(true);
$mail->Subject = 'Order Confirmation - MyShop';
$mail->Body = $order_summary;

if ($mail->send()) {
  unset($_SESSION['cart']);
  echo "<script>alert('Order placed and confirmation email sent!'); window.location='my_orders.php';</script>";
} else {
  echo "<script>alert('Order placed but email failed.'); window.location='my_orders.php';</script>";
}
