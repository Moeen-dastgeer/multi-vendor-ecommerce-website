<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    .product-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 10px;
      transition: 0.3s ease;
    }
    .product-card:hover {
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .product-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 5px;
    }
    .product-title {
      font-size: 15px;
      font-weight: 600;
      margin-top: 8px;
      height: 40px;
      overflow: hidden;
    }
    .btn-success {
      font-size: 14px;
      padding: 8px 10px;
    }
    .dropdown-menu {
      transition: all 0.3s ease;
      max-height: 0;
      overflow: hidden;
      opacity: 0;
    }
    .show .dropdown-menu {
      max-height: 600px;
      opacity: 1;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">MyShop</a>
    <button class="navbar-toggler" data-toggle="collapse" data-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>

        <!-- Cart Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link" href="#" id="cartDropdown" data-toggle="dropdown">
            <i class="fa fa-shopping-cart"></i>
            <span class="badge badge-danger" id="cart-count">
              <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
            </span>
          </a>
          <div class="dropdown-menu dropdown-menu-right p-3" style="min-width: 250px;" id="cart-dropdown">
            <?php
            $total = 0;
            if (!empty($_SESSION['cart'])) {
              foreach ($_SESSION['cart'] as $item) {
                $total += $item['price'] * $item['quantity'];
                echo "<div class='d-flex justify-content-between align-items-center mb-2'>
                        <div style='max-width: 75%;'>
                          <strong>{$item['name']}</strong><br>
                          <small>Qty: {$item['quantity']} x Rs. {$item['price']}</small>
                        </div>
                        <button class='btn btn-sm btn-danger remove-item' data-id='{$item['id']}'>&times;</button>
                      </div>";
              }
              echo "<hr>
                    <div class='text-right font-weight-bold mb-2'>Total: Rs. " . number_format($total) . "</div>
                    <a href='cart.php' class='btn btn-sm btn-primary btn-block'>View Cart</a>";
            } else {
              echo "<p class='text-muted mb-0'>Cart is empty</p>";
            }
            ?>
          </div>
        </li>

        <?php if (isset($_SESSION['customer_id'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" data-toggle="dropdown">
              <i class="fa fa-user"></i> Account
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <a class="dropdown-item" href="customer_dashboard.php">Dashboard</a>
              <a class="dropdown-item" href="logout.php">Logout</a>
            </div>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
