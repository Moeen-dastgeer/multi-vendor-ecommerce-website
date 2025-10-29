<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
  header("Location: login.php");
  exit;
}

include 'db_connect.php';
include 'includes/header.php';

$customer_id = $_SESSION['customer_id'];
$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customers WHERE id = $customer_id"));
?>

<div class="container-fluid mt-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3">
      <div class="list-group shadow-sm">
        <a href="customer_dashboard.php" class="list-group-item list-group-item-action">
          <i class="fa fa-dashboard mr-2"></i> Dashboard
        </a>
        <a href="my_orders.php" class="list-group-item list-group-item-action">
          <i class="fa fa-list-alt mr-2"></i> My Orders
        </a>
        <a href="profile.php" class="list-group-item list-group-item-action active">
          <i class="fa fa-user mr-2"></i> Profile Settings
        </a>
        <a href="logout.php" class="list-group-item list-group-item-action text-danger">
          <i class="fa fa-sign-out mr-2"></i> Logout
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-9">
      <div class="card p-4 shadow-sm">
        <h3 class="mb-4 text-center">Update Profile</h3>

        <form action="profile_update.php" method="POST">
          <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $customer['name']; ?>" required>
          </div>

          <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" value="<?php echo $customer['email']; ?>" required>
          </div>

          <hr>

          <h6 class="text-muted">Change Password (optional)</h6>
          <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep same">
          </div>

          <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
