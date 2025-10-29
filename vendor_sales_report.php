<?php include 'vendor_auth.php'; ?>
<?php include 'includes/vendor_header.php'; ?>
<?php include 'includes/vendor_sidebar.php'; ?>

<?php
$vendor_id = $_SESSION['vendor_id'];
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$filter = '';

if ($from && $to) {
    $filter = "AND o.created_at BETWEEN '$from' AND '$to'";
}

$query = "
SELECT oi.*, p.name, o.customer_name, o.created_at 
FROM order_items oi 
JOIN products p ON oi.product_id = p.id 
JOIN orders o ON oi.order_id = o.id 
WHERE p.vendor_id = $vendor_id $filter
ORDER BY o.created_at DESC
";

$result = mysqli_query($conn, $query);

// Totals
$total_sales = 0;
$total_qty = 0;
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>Sales Report</h1>
  </section>

  <section class="content">
    <form method="GET" class="row mb-4">
      <div class="col-md-3">
        <input type="date" name="from" class="form-control" value="<?php echo $from; ?>" required>
      </div>
      <div class="col-md-3">
        <input type="date" name="to" class="form-control" value="<?php echo $to; ?>" required>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Filter</button>
      </div>
      <div class="col-md-2">
        <a href="vendor_sales_report.php" class="btn btn-secondary btn-block">Reset</a>
      </div>
    </form>

    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card p-3 shadow-sm">
          <h5>Total Quantity Sold</h5>
          <h3 class="text-success">
            <?php
            foreach ($result as $row) {
              $total_qty += $row['quantity'];
            }
            echo $total_qty;
            ?>
          </h3>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card p-3 shadow-sm">
          <h5>Total Sales Amount</h5>
          <h3 class="text-primary">
            Rs. <?php
            mysqli_data_seek($result, 0); // Reset pointer
            foreach ($result as $row) {
              $total_sales += $row['quantity'] * $row['price'];
            }
            echo number_format($total_sales);
            ?>
          </h3>
        </div>
      </div>
    </div>

    <div class="table-responsive card p-3">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Product</th>
            <th>Customer</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Subtotal</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php
          mysqli_data_seek($result, 0);
          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              $subtotal = $row['quantity'] * $row['price'];
              echo "<tr>
                      <td>{$row['name']}</td>
                      <td>{$row['customer_name']}</td>
                      <td>{$row['quantity']}</td>
                      <td>Rs. {$row['price']}</td>
                      <td>Rs. {$subtotal}</td>
                      <td>{$row['created_at']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='6' class='text-center'>No sales found for selected period.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>
