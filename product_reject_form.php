<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$product_id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM products WHERE id = $product_id"));
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Reject Product</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body style="padding: 40px; font-family: sans-serif; background: #f7f9fc;">

<div class="container" style="max-width: 600px;">
  <div class="card p-4 shadow">
    <h4 class="mb-3">Reject Product: <strong><?php echo $product['name']; ?></strong></h4>

    <form action="product_reject_save.php" method="POST">
      <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

      <div class="form-group">
        <label>Reason for Rejection</label>
        <textarea name="note" class="form-control" rows="4" placeholder="Enter reason or note..." required></textarea>
      </div>

      <div class="d-flex justify-content-between">
        <a href="admin_products.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-danger">Reject Product</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
