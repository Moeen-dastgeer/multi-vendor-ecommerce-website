<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Complete</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & FontAwesome -->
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

    .success-card {
      background: #ffffff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 450px;
      text-align: center;
    }

    .success-card h3 {
      color: #28a745;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .success-card p {
      color: #555;
      font-size: 15px;
    }

    .btn {
      margin-top: 20px;
      border-radius: 30px;
    }

    .fa-check-circle {
      font-size: 60px;
      color: #28a745;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<div class="success-card">
  <i class="fa fa-check-circle"></i>
  <h3>Registration Successful!</h3>
  <p>Your account has been created. Please wait for admin approval.</p>
  <a href="vendor_login.php" class="btn btn-success btn-block">Go to Login</a>
</div>

</body>
</html>
