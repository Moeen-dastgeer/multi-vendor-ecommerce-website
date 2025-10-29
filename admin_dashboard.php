<?php
include 'db_connect.php';
include 'admin_auth.php'; 
include 'includes/admin_header.php'; 
include 'includes/admin_sidebar.php'; 
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Admin Dashboard
      <small>Welcome, <?php echo $_SESSION['admin_username']; ?></small>
    </h1>
  </section>

  <section class="content">
    <div class="row">
      <!-- Total Vendors -->
      <div class="col-lg-4 col-xs-6">
        <div class="small-box bg-aqua">
          <div class="inner">
            <?php
            $vendors = mysqli_query($conn, "SELECT COUNT(*) AS total FROM vendors");
            $vendorCount = mysqli_fetch_assoc($vendors)['total'];
            ?>
            <h3><?php echo $vendorCount; ?></h3>
            <p>Total Vendors</p>
          </div>
          <div class="icon">
            <i class="fa fa-users"></i>
          </div>
          <a href="admin_vendors.php" class="small-box-footer">View Vendors <i class="fa fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Total Products -->
      <div class="col-lg-4 col-xs-6">
        <div class="small-box bg-green">
          <div class="inner">
            <?php
            $products = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
            $productCount = mysqli_fetch_assoc($products)['total'];
            ?>
            <h3><?php echo $productCount; ?></h3>
            <p>Total Products</p>
          </div>
          <div class="icon">
            <i class="fa fa-cube"></i>
          </div>
          <a href="admin_products.php" class="small-box-footer">View Products <i class="fa fa-arrow-circle-right"></i></a>
        </div>
      </div>

      <!-- Logout Box -->
      <div class="col-lg-4 col-xs-6">
        <div class="small-box bg-red">
          <div class="inner">
            <h3><i class="fa fa-sign-out"></i></h3>
            <p>Logout</p>
          </div>
          <div class="icon">
            <i class="fa fa-power-off"></i>
          </div>
          <a href="admin_logout.php" class="small-box-footer">Logout <i class="fa fa-arrow-circle-right"></i></a>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/admin_footer.php'; ?>
