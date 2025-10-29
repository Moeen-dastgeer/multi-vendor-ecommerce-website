<?php include 'includes/header.php'; ?>

<div class="container mt-5 mb-5" style="max-width: 500px;">
  <div class="card p-4 shadow-sm">
    <h3 class="mb-4 text-center">Forgot Password</h3>
    <form action="forgot_process.php" method="POST">
      <div class="form-group">
        <label>Enter your registered email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
