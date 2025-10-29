<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vendor Registration</title>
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

    .register-card {
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 500px;
    }

    .register-card h3 {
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

    .btn-register {
      background-color: #3c8dbc;
      border: none;
      border-radius: 30px;
      padding: 12px;
      font-size: 16px;
      color: #fff;
      width: 100%;
      transition: 0.3s ease;
    }

    .btn-register:hover {
      background-color: #367fa9;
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

<div class="register-card">
  <h3>Vendor Registration</h3>

  <form action="vendor_register_process.php" method="POST" onsubmit="showLoading()">
    <div class="form-group">
      <i class="fa fa-user"></i>
      <input type="text" name="name" class="form-control" placeholder="Full Name" required>
    </div>

    <div class="form-group">
      <i class="fa fa-envelope"></i>
      <input type="email" name="email" class="form-control" placeholder="Email address" required>
    </div>

    <div class="form-group">
      <i class="fa fa-lock"></i>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <div class="form-group">
      <i class="fa fa-shopping-bag"></i>
      <input type="text" name="shop_name" class="form-control" placeholder="Shop Name" required>
    </div>

    <div class="form-group">
      <i class="fa fa-map-marker"></i>
      <textarea name="address" class="form-control" placeholder="Shop Address" rows="3" required></textarea>
    </div>

    <button type="submit" class="btn btn-register mt-3">Register <i class="fa fa-user-plus"></i></button>

    <div class="loading-spinner" id="loadingSpinner">
      <i class="fa fa-spinner fa-spin text-primary mt-3"></i> Submitting...
    </div>
  </form>

  <div class="form-links">
    Already registered? <a href="vendor_login.php">Login here</a>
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
