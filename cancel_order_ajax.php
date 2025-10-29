<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['customer_id'])) {
  exit('Unauthorized');
}

$order_id = $_POST['order_id'];
$reason = mysqli_real_escape_string($conn, $_POST['reason']);

$customer_id = $_SESSION['customer_id'];
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM orders WHERE id = $order_id AND customer_id = $customer_id"));

if (!$order) {
  exit("Order not found.");
}

// Only allow cancellation if still pending
$current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM orders WHERE id = $order_id"));
if ($current['status'] != 'Pending') {
  exit("Order cannot be cancelled now.");
}

// Update order
mysqli_query($conn, "UPDATE orders SET status = 'Cancelled', vendor_note = '$reason' WHERE id = $order_id");
echo "Your order has been cancelled.";
