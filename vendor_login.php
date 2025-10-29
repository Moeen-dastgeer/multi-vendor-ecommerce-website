<?php
session_start();
if (isset($_SESSION['vendor_id'])) {
    header("Location: vendor_dashboard.php");
    exit;
}

// Show error message if login failed
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vendor Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & FontAwesome via CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Inter', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-card {
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
      position: relative;
    }

    .login-card h3 {
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
      color: #3c8dbc;
    }

    .form-control {
      height: 45px;
      border-radius: 30px;
      padding-left: 45px;
      font-size: 15px;
    }

    .form-group {
      position: relative;
    }

    .form-group .fa {
      position: absolute;
      left: 15px;
      top: 13px;
      color: #999;
    }

    .btn-login {
      background-color: #3c8dbc;
      border: none;
      border-radius: 30px;
      padding: 12px;
      font-size: 16px;
      color: #fff;
      width: 100%;
      transition: 0.3s ease;
    }

    .btn-login:hover {
      background-color: #367fa9;
    }

    .login-icon {
      font-size: 60px;
      color: #3c8dbc;
      text-align: center;
      margin-bottom: 15px;
    }

    .form-links {
      text-align: center;
      margin-top: 15px;
    }

    .form-links a {
      font-size: 14px;
      color: #555;
      text-decoration: none;
    }

    .form-links a:hover {
      text-decoration: underline;
    }

    .loading-spinner {
      display: none;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<div class="login-card">
  <div class="login-icon">
    <i class="fa fa-user"></i>
  </div>
  <h3>Vendor Panel Login</h3>

  <?php if ($error): ?>
    <div class="alert alert-danger text-center py-2"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form id="loginForm" action="vendor_login_process.php" method="POST" onsubmit="showLoading()">
    <div class="form-group">
      <i class="fa fa-envelope"></i>
      <input type="email" name="email" class="form-control" placeholder="Email address" required>
    </div>

    <div class="form-group">
      <i class="fa fa-lock"></i>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <button type="submit" class="btn btn-login mt-3">Login <i class="fa fa-sign-in"></i></button>

    <div class="loading-spinner" id="loadingSpinner">
      <i class="fa fa-spinner fa-spin text-primary mt-3"></i> Logging in...
    </div>
  </form>

  <div class="form-links">
    <a href="vendor_forgot_password.php">Forgot Password?</a> | <a href="vendor_register.php">Register Now</a>
  </div>
</div>

<script>
  function showLoading() {
    document.getElementById('loadingSpinner').style.display = 'block';
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
