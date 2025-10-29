<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit;
}

include 'db_connect.php';
include 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$customer_id = $_SESSION['customer_id'];
$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customers WHERE id = $customer_id"));

$total = 0;
?>

<div class="container mt-5 mb-5">
  <h3 class="mb-4">🛒 Checkout</h3>

  <?php if (empty($cart)): ?>
    <div class="alert alert-info">Your cart is empty.</div>
    <a href="index.php" class="btn btn-primary">Back to Shop</a>
  <?php else: ?>
    <form action="place_order.php" method="POST">
      <div class="row">
        <div class="col-md-6">
          <h5>Customer Details</h5>
          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $customer['name']; ?>" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Email (optional)</label>
            <input type="email" name="email" value="<?php echo $customer['email']; ?>" class="form-control" readonly>
          </div>

          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required placeholder="e.g. 0300-1234567">
          </div>

          <div class="form-group">
            <label>Address</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
          </div>
        </div>

        <div class="col-md-6">
          <h5>Order Summary</h5>
          <ul class="list-group mb-3">
            <?php foreach ($cart as $item): 
              $subtotal = $item['price'] * $item['quantity'];
              $total += $subtotal;
            ?>
              <li class="list-group-item d-flex justify-content-between">
                <div>
                  <strong><?php echo $item['name']; ?></strong><br>
                  <small>Qty: <?php echo $item['quantity']; ?> x Rs. <?php echo $item['price']; ?></small>
                </div>
                <span>Rs. <?php echo $subtotal; ?></span>
              </li>
            <?php endforeach; ?>
            <li class="list-group-item d-flex justify-content-between font-weight-bold">
              <span>Total</span>
              <span>Rs. <?php echo number_format($total); ?></span>
            </li>
          </ul>

          <button type="submit" class="btn btn-success btn-block mt-2">Place Order</button>
        </div>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
