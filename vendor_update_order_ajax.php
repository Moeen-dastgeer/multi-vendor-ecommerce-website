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
  exit('Unauthorized');
}

$order_id = $_POST['order_id'];
$status = $_POST['status'];
$note = trim($_POST['note']);

// Get order email & customer name
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT email, customer_name FROM orders WHERE id = $order_id"));
$customer_email = $order['email'];
$customer_name = $order['customer_name'];

if ($status === 'Cancelled' && empty($note)) {
  exit("Note is required for cancelled orders.");
}

mysqli_query($conn, "UPDATE orders SET status = '$status', vendor_note = '$note' WHERE id = $order_id");

// Send email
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
$mail->Subject = "Your Order #$order_id status updated: $status";
$mail->Body = "
  <p>Dear $customer_name,</p>
  <p>Your order <strong>#$order_id</strong> status is now: <strong>$status</strong></p>
  <p><strong>Note:</strong><br>$note</p>
  <p>Thank you for shopping with us!</p>
";

if ($mail->send()) {
  echo "Order updated and email sent.";
} else {
  echo "Order updated but email failed.";
}
