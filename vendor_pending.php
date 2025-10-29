<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Approval Pending</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    body {
      background-color: #f4f6f9;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }

    .message-box {
      background: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 500px;
    }

    .fa-clock-o {
      font-size: 60px;
      color: #f0ad4e;
      margin-bottom: 20px;
    }

    .btn {
      border-radius: 30px;
    }
  </style>
</head>
<body>

<div class="message-box">
  <i class="fa fa-clock-o"></i>
  <h3>Your account is pending approval</h3>
  <p>Please wait while the admin reviews and approves your account.</p>
  <a href="vendor_login.php" class="btn btn-primary mt-3">Back to Login</a>
</div>

</body>
</html>
