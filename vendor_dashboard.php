<?php include 'vendor_auth.php'; ?>
<?php include 'includes/vendor_header.php'; ?>
<?php include 'includes/vendor_sidebar.php'; ?>

<?php
$vendor_id = $_SESSION['vendor_id'];

// Get total products
$product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE vendor_id = $vendor_id"))['total'];

// Get total orders (per product)
$order_query = "
SELECT COUNT(*) AS total_orders, SUM(oi.quantity * oi.price) AS total_sales
FROM order_items oi
JOIN products p ON oi.product_id = p.id
WHERE p.vendor_id = $vendor_id
";
$order_data = mysqli_fetch_assoc(mysqli_query($conn, $order_query));
$total_orders = $order_data['total_orders'] ?? 0;
$total_sales = $order_data['total_sales'] ?? 0;
?>
<?php
// Monthly sales (last 6 months)
$sales_data = [];
$labels = [];

for ($i = 5; $i >= 0; $i--) {
  $month = date('Y-m', strtotime("-$i months"));
  $labels[] = date('M Y', strtotime($month));

  $sql = "
    SELECT SUM(oi.quantity * oi.price) AS total
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE p.vendor_id = $vendor_id
      AND DATE_FORMAT(o.created_at, '%Y-%m') = '$month'
  ";

  $res = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($res);
  $sales_data[] = $row['total'] ?? 0;
}
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1 class="mb-4">Welcome, <?php echo $_SESSION['vendor_name']; ?> 👋</h1>
    <p class="text-muted">Here’s an overview of your performance:</p>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card p-4 shadow-sm text-center" style="border-radius: 10px;">
          <h6>Total Products</h6>
          <h3 class="text-primary"><?php echo $product_count; ?></h3>
        </div>
      </div>
      
      <div class="col-md-4 mb-4">
        <div class="card p-4 shadow-sm text-center" style="border-radius: 10px;">
          <h6>Total Orders</h6>
          <h3 class="text-success"><?php echo $total_orders; ?></h3>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card p-4 shadow-sm text-center" style="border-radius: 10px;">
          <h6>Total Sales</h6>
          <h3 class="text-danger">Rs. <?php echo number_format($total_sales); ?></h3>
        </div>
      </div>

      <div class="card p-4 mb-4" style="border-radius: 10px;">
        <h5 class="mb-3">Monthly Sales (Rs.)</h5>
        <canvas id="salesChart" height="100"></canvas>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>
