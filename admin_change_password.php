<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1>Change Password</h1>
  </section>

  <section class="content">
    <div class="card p-4" style="max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.05);">
      <form action="process_change_password.php" method="POST">
        <div class="form-group">
          <label>Old Password</label>
          <input type="password" name="old_password" class="form-control" required>
        </div>

        <div class="form-group">
          <label>New Password</label>
          <input type="password" name="new_password" class="form-control" required minlength="6">
        </div>

        <div class="form-group">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success btn-block mt-3"><i class="fa fa-key"></i> Change Password</button>
      </form>
    </div>
  </section>
</div>

<?php include 'includes/admin_footer.php'; ?>
