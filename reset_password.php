<?php
include 'db_connect.php';
session_start();

$token = $_GET['token'] ?? '';
$check = mysqli_query($conn, "SELECT id FROM customers WHERE reset_token = '$token'");

if (mysqli_num_rows($check) === 0) {
  echo "<script>alert('Invalid or expired token'); window.location='login.php';</script>";
  exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5 mb-5" style="max-width: 600px;">
  <div class="card p-4 shadow-sm">
    <h3 class="mb-4 text-center">Reset Password</h3>
    <form action="reset_process.php" method="POST">
      <input type="hidden" name="token" value="<?php echo $token; ?>">
      <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Save New Password</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
