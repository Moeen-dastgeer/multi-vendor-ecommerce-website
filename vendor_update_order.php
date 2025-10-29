<?php
include 'db_connect.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

session_start();
if (!isset($_SESSION['vendor_id'])) {
  header("Location: vendor_login.php");
  exit;
}

$order_id = $_POST['order_id'];
$status = $_POST['status'];
$note = trim($_POST['note']);

// Get customer email
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT email, customer_name FROM orders WHERE id = $order_id"));
$customer_email = $order['email'];
$customer_name = $order['customer_name'];

// Prevent cancelling without reason
if ($status === 'Cancelled' && empty($note)) {
  echo "<script>alert('Note is required when cancelling an order.'); history.back();</script>";
  exit;
}

// Update order
mysqli_query($conn, "
  UPDATE orders SET status = '$status', vendor_note = '$note'
  WHERE id = $order_id
");

// Send email to customer
$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'moeendastgir@gmail.com';         // 🔁 change
$mail->Password = 'dotf uikw ccve unga';      // 🔁 use App Password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
$mail->Port       = 465; 

$mail->setFrom('moeendastgir@gmail.com', 'MyShop');
$mail->addAddress($customer_email, $customer_name);
$mail->isHTML(true);
$mail->Subject = "Your Order #$order_id is now $status";
$mail->Body = "
  <h3>Hello, $customer_name</h3>
  <p>Your order <strong>#$order_id</strong> has been marked as: <strong>$status</strong>.</p>
  <p><strong>Note:</strong><br>$note</p>
  <p>Thank you for shopping with us.</p>
";

if ($mail->send()) {
  echo "<script>alert('Order updated and email sent.'); window.location='vendor_orders.php';</script>";
} else {
  echo "<script>alert('Order updated but email failed.'); window.location='vendor_orders.php';</script>";
}
