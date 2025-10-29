<?php
include 'db_connect.php';
session_start();
include 'includes/vendor_header.php';

$token = $_GET['token'] ?? '';
$check = mysqli_query($conn, "SELECT id FROM vendors WHERE reset_token = '$token'");

if (mysqli_num_rows($check) === 0) {
  echo "<div class='container mt-5'><div class='alert alert-danger'>Invalid or expired reset link.</div></div>";
  include 'includes/vendor_footer.php';
  exit;
}
?>

<div class="container mt-5" style="max-width: 500px;">
  <div class="card p-4 shadow-sm">
    <h3 class="text-center mb-4">Reset Vendor Password</h3>

    <form action="vendor_reset_process.php" method="POST">
      <input type="hidden" name="token" value="<?php echo $token; ?>">
      <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Save New Password</button>
    </form>
  </div>
</div>

<?php include 'includes/vendor_footer.php'; ?>
