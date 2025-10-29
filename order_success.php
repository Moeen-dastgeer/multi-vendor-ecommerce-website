<?php
session_start();
$order_id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order Confirmation</title>
  <link rel="stylesheet" href="adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5 text-center">
  <h2>Thank You for Your Order!</h2>
  <p>Your order has been placed successfully.</p>
  <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
  <a href="index.php" class="btn btn-primary mt-3">Back to Shop</a>
</div>
</body>
</html>
