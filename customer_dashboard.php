<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit;
}
include 'includes/header.php';

$customer_name = $_SESSION['customer_name'];
$last_login = $_SESSION['last_login'] ?? date('d M Y, h:i A');
?>

<div class="container-fluid mt-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
      <div class="list-group shadow-sm">
        <a href="customer_dashboard.php" class="list-group-item list-group-item-action active">
          <i class="fa fa-dashboard mr-2"></i> Dashboard
        </a>
        <a href="my_orders.php" class="list-group-item list-group-item-action">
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
      <div class="text-center mb-4">
        <h2 class="mb-1">Welcome, <?php echo $customer_name; ?> 👋</h2>
        <p class="text-muted">Last login: <?php echo $last_login; ?></p>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="card text-center shadow-sm p-4 mb-4">
            <i class="fa fa-history fa-3x text-info mb-3"></i>
            <h5 class="mb-2">Recent Orders</h5>
            <p class="text-muted small">See your last 5 orders quickly.</p>
            <a href="my_orders.php" class="btn btn-outline-info btn-sm">View Orders</a>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card text-center shadow-sm p-4 mb-4">
            <i class="fa fa-user fa-3x text-success mb-3"></i>
            <h5 class="mb-2">Profile Settings</h5>
            <p class="text-muted small">Edit your info and change password.</p>
            <a href="profile.php" class="btn btn-outline-success btn-sm">Update Profile</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
