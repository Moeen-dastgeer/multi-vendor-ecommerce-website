<?php
include 'db_connect.php';
session_start();
include 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$product_data = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(",", array_keys($cart));
    $result = mysqli_query($conn, "SELECT id, name, price, main_image FROM products WHERE id IN ($ids)");

    while ($row = mysqli_fetch_assoc($result)) {
        $product_data[$row['id']] = $row;
    }
}
?>

<div class="container mt-5 mb-5">
  <h3 class="mb-4 text-center">🛒 Your Shopping Cart</h3>

  <?php if (empty($cart)): ?>
    <div class="alert alert-info text-center">Your cart is empty.</div>
    <div class="text-center">
      <a href="index.php" class="btn btn-primary">Back to Shop</a>
    </div>
  <?php else: ?>
    <form action="update_cart.php" method="POST">
      <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
          <thead class="thead-dark">
            <tr class="text-center">
              <th>Product</th>
              <th>Image</th>
              <th>Price</th>
              <th style="width: 100px;">Qty</th>
              <th>Subtotal</th>
              <th>Remove</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart as $product_id => $item):
              $product = $product_data[$product_id];
              $quantity = $item['quantity'];
              $subtotal = $quantity * $product['price'];
              $total += $subtotal;
            ?>
              <tr class="text-center align-middle">
                <td><?php echo $product['name']; ?></td>
                <td><img src="<?php echo $product['main_image']; ?>" width="70" height="70" style="object-fit: cover;" class="rounded"></td>
                <td>Rs. <?php echo number_format($product['price']); ?></td>
                <td>
                  <input type="number" name="quantities[<?php echo $product_id; ?>]" value="<?php echo $quantity; ?>" min="1" class="form-control text-center">
                </td>
                <td>Rs. <?php echo number_format($subtotal); ?></td>
                <td>
                  <a href="remove_item.php?id=<?php echo $product_id; ?>" class="btn btn-sm btn-danger">
                    <i class="fa fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
            <tr class="text-right font-weight-bold">
              <td colspan="4" class="text-right">Total:</td>
              <td colspan="2">Rs. <?php echo number_format($total); ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between mt-3">
        <a href="index.php" class="btn btn-secondary">← Continue Shopping</a>
        <div>
          <button type="submit" class="btn btn-info">Update Cart</button>
          <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
        </div>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
