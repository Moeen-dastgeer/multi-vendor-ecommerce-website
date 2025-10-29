<?php include 'vendor_auth.php'; ?>
<?php include 'includes/vendor_header.php'; ?>
<?php include 'includes/vendor_sidebar.php'; ?>

<?php
$vendor_id = $_SESSION['vendor_id'];

// Filters
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$search = $_GET['search'] ?? '';

$where = "WHERE p.vendor_id = $vendor_id";
if ($from && $to) {
  $where .= " AND DATE(o.created_at) BETWEEN '$from' AND '$to'";
}
if ($search) {
  $where .= " AND (o.customer_name LIKE '%$search%' OR p.name LIKE '%$search%')";
}

$query = "
SELECT oi.*, p.name AS product_name, o.customer_name, o.phone, o.created_at, o.status, o.id AS order_id
FROM order_items oi
JOIN products p ON oi.product_id = p.id
JOIN orders o ON oi.order_id = o.id
$where
ORDER BY o.created_at DESC
";

$result = mysqli_query($conn, $query);
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1>My Orders</h1>
  </section>

  <section class="content">
    <form method="GET" class="form-inline mb-4">
      <input type="date" name="from" class="form-control mr-2" value="<?php echo $from; ?>" required>
      <input type="date" name="to" class="form-control mr-2" value="<?php echo $to; ?>" required>
      <input type="text" name="search" class="form-control mr-2" placeholder="Search by customer/product" value="<?php echo $search; ?>">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="vendor_orders.php" class="btn btn-secondary ml-2">Reset</a>
    </form>

    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-dark">
            <tr>
              <th>Product</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Subtotal</th>
              <th>Date</th>
              <th>Status & Note</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                  <td><?php echo $row['product_name']; ?></td>
                  <td><?php echo $row['customer_name']; ?></td>
                  <td><?php echo $row['phone']; ?></td>
                  <td><?php echo $row['quantity']; ?></td>
                  <td>Rs. <?php echo $row['price']; ?></td>
                  <td>Rs. <?php echo $row['price'] * $row['quantity']; ?></td>
                  <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                  <td>
                    <select class="form-control form-control-sm order-status" data-order="<?php echo $row['order_id']; ?>">
                      <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                      <option value="Processing" <?= $row['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                      <option value="Completed" <?= $row['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                      <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <?php
                        $is_cancelled = $row['status'] === 'Cancelled';
                    ?>
<input type="text" class="form-control form-control-sm mt-1 status-note"  placeholder="Note (for cancel)" value="<?php echo $row['vendor_note'] ; ?>"
       <?php echo $is_cancelled ? 'readonly' : ''; ?>>
                  </td>
                  <td>
                    <a href="vendor_order_items.php?id=<?php echo $row['order_id']; ?>" class="btn btn-sm btn-info">View</a>
                  </td>
                </tr>
              <?php } ?>
            <?php else: ?>
              <tr><td colspan="9" class="text-center">No orders found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>

<script>
$(document).ready(function () {
  $('.order-status').change(function () {
    const orderId = $(this).data('order');
    const newStatus = $(this).val();
    const noteInput = $(this).closest('td').find('.status-note');
    const note = noteInput.val().trim();

    if (confirm("Change status to " + newStatus + "?")) {
      if (newStatus === 'Cancelled' && note === '') {
        alert("Note is required when cancelling.");
        return;
      }

      $.post('vendor_update_order_ajax.php', {
        order_id: orderId,
        status: newStatus,
        note: (newStatus === 'Cancelled') ? note : ''
      }, function (res) {
        alert(res);
      });
    }
  });
});
</script>
