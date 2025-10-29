<?php
include 'vendor_auth.php';
include 'includes/vendor_header.php';
include 'includes/vendor_sidebar.php';

$order_id = $_GET['id'];
$vendor_id = $_SESSION['vendor_id'];

// Fetch order + items for this vendor only
$order_query = mysqli_query($conn, "
  SELECT * FROM orders WHERE id = $order_id
");
$order = mysqli_fetch_assoc($order_query);

// Order Items
$item_query = mysqli_query($conn, "
  SELECT oi.*, p.name AS product_name, p.main_image
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = $order_id AND p.vendor_id = $vendor_id
");
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1>Order #<?php echo $order_id; ?> – View & Update</h1>
    <a href="vendor_orders.php" class="btn btn-secondary btn-sm">← Back to Orders</a>
  </section>

  <section class="content mt-3">
    <div class="card p-4 mb-3">
      <h5>Customer: <?php echo $order['customer_name']; ?> | Phone: <?php echo $order['phone']; ?></h5>
      <p><strong>Address:</strong> <?php echo $order['address']; ?></p>
      <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>

      <form method="POST" action="vendor_update_order.php">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

        <div class="form-group">
          <label>Order Status</label>
          <select name="status" class="form-control" required>
            <option value="Pending" <?= $order['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Processing" <?= $order['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
            <option value="Completed" <?= $order['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
            <option value="Cancelled" <?= $order['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
          </select>
        </div>

        <div class="form-group">
          <label>Note to Customer (Optional for Processing, Required if Cancelled)</label>
          <textarea name="note" class="form-control" rows="3"><?php echo $order['vendor_note']; ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Order</button>
      </form>
    </div>

    <div class="card p-3">
      <h5 class="mb-3">Ordered Items</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-light">
            <tr>
              <th>Product</th>
              <th>Image</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $total = 0;
            while ($row = mysqli_fetch_assoc($item_query)) {
              $subtotal = $row['price'] * $row['quantity'];
              $total += $subtotal;
            ?>
              <tr>
                <td><?php echo $row['product_name']; ?></td>
                <td><img src="<?php echo $row['main_image']; ?>" width="60"></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>Rs. <?php echo $row['price']; ?></td>
                <td>Rs. <?php echo $subtotal; ?></td>
              </tr>
            <?php } ?>
            <tr class="font-weight-bold text-right">
              <td colspan="4">Total:</td>
              <td>Rs. <?php echo number_format($total); ?></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>
