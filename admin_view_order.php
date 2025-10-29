<?php
include 'admin_auth.php';
include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
include 'db_connect.php';

$order_id = $_GET['id'];
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id"));
$items = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE order_id = $order_id");
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Order #<?php echo $order_id; ?></h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-header"><h3>Customer Info</h3></div>
      <div class="box-body">
        <p><strong>Name:</strong> <?php echo $order['customer_name']; ?></p>
        <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
        <p><strong>Address:</strong> <?php echo $order['address']; ?></p>
        <p><strong>Total:</strong> Rs. <?php echo $order['total_amount']; ?></p>
      </div>
    </div>

    <div class="box">
      <div class="box-header"><h3>Order Items</h3></div>
      <div class="box-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Product</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($item = mysqli_fetch_assoc($items)) { ?>
              <tr>
                <td><?php echo $item['name']; ?></td>
                <td>Rs. <?php echo $item['price']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>Rs. <?php echo $item['price'] * $item['quantity']; ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/admin_footer.php'; ?>
