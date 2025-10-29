<?php
include 'db_connect.php';
include 'includes/header.php';
?>
<div class="container mt-4">
  <h2 class="text-center mb-4">Latest Products</h2>
  <div class="row">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM products WHERE status = 'approved' ORDER BY created_at DESC");
    while ($row = mysqli_fetch_assoc($result)) {
      $product_id = $row['id'];
      $review_q = mysqli_query($conn, "SELECT COUNT(*) AS total_reviews FROM reviews WHERE product_id = $product_id");
      $review_data = mysqli_fetch_assoc($review_q);
      $review_count = $review_data['total_reviews'];
    ?>
      <div class="col-md-3 mb-4">
        <div class="product-card">
          <a href="product_detail.php?id=<?php echo $row['id']; ?>">
            <img src="<?php echo $row['main_image']; ?>" alt="Product">
            <div class="product-title"><?php echo $row['name']; ?></div>
          </a>
          <p class="text-danger font-weight-bold mb-1">PKR <?php echo number_format($row['price']); ?></p>
          <p class="mb-2 text-muted" style="font-size: 14px;">
            <?php echo $review_count; ?> Review<?php echo ($review_count == 1 ? '' : 's'); ?>
          </p>
          <button class="btn btn-success btn-block add-to-cart" data-id="<?php echo $row['id']; ?>">
            <i class="fa fa-cart-plus"></i> Add to Cart
          </button>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<?php
include("includes/footer.php");
?>
