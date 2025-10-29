<?php
session_start();
include 'db_connect.php';
include 'includes/header.php';

$order_id = $_GET['id'];
$customer_id = $_SESSION['customer_id'];

// Check ownership
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id AND customer_id = $customer_id"));
if (!$order) {
  echo "<div class='container mt-5'><div class='alert alert-danger'>Invalid or unauthorized access.</div></div>";
  include 'includes/footer.php';
  exit;
}

$result = mysqli_query($conn, "
  SELECT oi.*, p.name AS product_name, p.main_image
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = $order_id
");
?>

<div class="container mt-5 mb-5">
  <div class="card shadow-sm p-4 mb-4">
    <h4 class="mb-3">Order <span class="text-primary">#<?php echo $order_id; ?></span></h4>
    <div class="row mb-3">
      <div class="col-md-4">
        <p><strong>Status:</strong> <span class="badge badge-info"><?php echo $order['status']; ?></span></p>
      </div>
      <div class="col-md-4">
        <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
      </div>
      <div class="col-md-4">
        <p><strong>Vendor Note:</strong> <?php echo $order['vendor_note'] ?: '<span class="text-muted">-</span>'; ?></p>
      </div>
    </div>
  </div>

  <div class="card p-3 shadow-sm">
    <h5 class="mb-3">Ordered Products</h5>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>Product</th>
            <th>Image</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php $total = 0; while ($row = mysqli_fetch_assoc($result)):
            $subtotal = $row['price'] * $row['quantity'];
            $total += $subtotal;
          ?>
            <tr>
              <td><?php echo $row['product_name']; ?></td>
              <td><img src="<?php echo $row['main_image']; ?>" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;"></td>
              <td><?php echo $row['quantity']; ?></td>
              <td>Rs. <?php echo number_format($row['price']); ?></td>
              <td>Rs. <?php echo number_format($subtotal); ?></td>
            </tr>
          <?php endwhile; ?>
          <tr class="font-weight-bold text-right">
            <td colspan="4" class="text-right">Total:</td>
            <td>Rs. <?php echo number_format($total); ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
