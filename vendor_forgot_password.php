<?php include 'db_connect.php'; ?>
<?php session_start(); ?>
<?php include 'includes/header.php'; ?>

<div class="container mt-5" style="max-width: 500px;">
  <div class="card p-4 shadow-sm">
    <h3 class="text-center mb-4">Vendor Forgot Password</h3>

    <form action="vendor_forgot_process.php" method="POST">
      <div class="form-group">
        <label>Enter your registered email address</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
