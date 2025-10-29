<?php session_start(); ?>
<?php include 'includes/header.php'; ?>

<div class="container mt-5 mb-5" style="max-width: 600px;">
  <div class="card p-4 shadow-sm">
    <h3 class="mb-4 text-center">Customer Login</h3>

    <form action="login_process.php" method="POST">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Login</button>
      <p class="text-center mt-3">
        <a href="register.php">Don't have an account? Register now</a><br>
        <a href="forgot_password.php" class="text-muted small">Forgot Password?</a>
      </p>

      <hr>
      <p class="text-center">
        <a href="vendor_login.php" class="btn btn-outline-secondary btn-sm">Vendor Login</a>
        <a href="admin_login.php" class="btn btn-outline-secondary btn-sm ml-2">Admin Login</a>
      </p>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
