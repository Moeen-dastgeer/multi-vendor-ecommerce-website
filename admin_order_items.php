<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit;
}

include 'db_connect.php';
include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';

$order_id = $_GET['id'];
$query = "
  SELECT oi.*, p.name AS product_name, p.main_image
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = $order_id
";
$result = mysqli_query($conn, $query);
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1>Order #<?php echo $order_id; ?> - Items</h1>
    <a href="admin_orders.php" class="btn btn-secondary btn-sm">← Back to Orders</a>
  </section>

  <section class="content mt-3">
    <div class="card p-3">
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
            $grand_total = 0;
            while ($row = mysqli_fetch_assoc($result)) {
              $subtotal = $row['price'] * $row['quantity'];
              $grand_total += $subtotal;
              ?>
              <tr>
                <td><?php echo $row['product_name']; ?></td>
                <td><img src="<?php echo $row['main_image']; ?>" width="60" height="60" style="object-fit: cover;"></td>
                <td><?php echo $row['quantity']; ?></td>
                <td>Rs. <?php echo number_format($row['price']); ?></td>
                <td>Rs. <?php echo number_format($subtotal); ?></td>
              </tr>
            <?php } ?>
            <tr class="font-weight-bold text-right">
              <td colspan="4">Total:</td>
              <td>Rs. <?php echo number_format($grand_total); ?></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/admin_footer.php'; ?>
