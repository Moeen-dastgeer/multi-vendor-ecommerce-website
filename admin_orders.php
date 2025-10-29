<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit;
}

include 'db_connect.php';
include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$customer = $_GET['customer'] ?? '';
$where = [];

if ($from && $to) {
  $where[] = "DATE(created_at) BETWEEN '$from' AND '$to'";
}
if ($customer) {
  $where[] = "customer_name LIKE '%$customer%'";
}

$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$query = "SELECT * FROM orders $where_clause ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1>All Orders</h1>
  </section>

  <section class="content">
    <form method="GET" class="form-inline mb-4">
      <input type="date" name="from" class="form-control mr-2" value="<?php echo $from; ?>" required>
      <input type="date" name="to" class="form-control mr-2" value="<?php echo $to; ?>" required>
      <input type="text" name="customer" class="form-control mr-2" placeholder="Customer name" value="<?php echo $customer; ?>">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="admin_orders.php" class="btn btn-secondary ml-2">Reset</a>
    </form>

    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-dark">
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Total (Rs.)</th>
              <th>Date</th>
              <th>Items</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['customer_name']; ?></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo number_format($row['total_amount']); ?></td>
                <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                <td>
                  <a href="admin_order_items.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">View Items</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/admin_footer.php'; ?>
