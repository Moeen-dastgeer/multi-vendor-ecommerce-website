<?php session_start(); ?>
<?php include 'includes/header.php'; ?>

<div class="container mt-5 mb-5" style="max-width: 600px;">
  <div class="card p-4 shadow-sm">
    <h3 class="mb-4 text-center">Create Your Account</h3>

    <form action="register_process.php" method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required minlength="6">
      </div>

      <button type="submit" class="btn btn-primary btn-block">Register</button>
      <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
