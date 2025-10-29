<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit;
}

include 'db_connect.php';
include 'includes/header.php';

$customer_id = $_SESSION['customer_id'];
?>

<div class="container-fluid mt-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
      <div class="list-group shadow-sm">
        <a href="customer_dashboard.php" class="list-group-item list-group-item-action">
          <i class="fa fa-dashboard mr-2"></i> Dashboard
        </a>
        <a href="my_orders.php" class="list-group-item list-group-item-action active">
          <i class="fa fa-list-alt mr-2"></i> My Orders
        </a>
        <a href="profile.php" class="list-group-item list-group-item-action">
          <i class="fa fa-user mr-2"></i> Profile Settings
        </a>
        <a href="logout.php" class="list-group-item list-group-item-action text-danger">
          <i class="fa fa-sign-out mr-2"></i> Logout
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-9">
      <h3 class="mb-4">📦 My Orders</h3>
      <?php
      $query = "
        SELECT o.id AS order_id, o.status, o.vendor_note, o.created_at,
               oi.quantity, oi.price, p.name AS product_name
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE o.customer_id = $customer_id
        ORDER BY o.created_at DESC
      ";
      $result = mysqli_query($conn, $query);
      ?>

      <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
          <table class="table table-bordered table-hover bg-white">
            <thead class="thead-dark">
              <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Subtotal</th>
                <th>Date</th>
                <th>Status</th>
                <th>Note</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = mysqli_fetch_assoc($result)):
                $subtotal = $row['quantity'] * $row['price'];
              ?>
                <tr>
                  <td><?php echo $row['product_name']; ?></td>
                  <td><?php echo $row['quantity']; ?></td>
                  <td>Rs. <?php echo $row['price']; ?></td>
                  <td>Rs. <?php echo $subtotal; ?></td>
                  <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                  <td><span class="badge badge-info"><?php echo $row['status']; ?></span></td>
                  <td><?php echo $row['vendor_note'] ?: '-'; ?></td>
                  <td>
                    <?php if ($row['status'] == 'Pending'): ?>
                      <button class="btn btn-sm btn-danger cancel-order" data-id="<?php echo $row['order_id']; ?>">Cancel</button>
                    <?php else: ?>
                      
                    <?php endif; ?>
                    <a href="customer_order_detail.php?id=<?php echo $row['order_id']; ?>" class="btn btn-sm btn-info">View</a>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="text-muted">You have not placed any orders yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
