<?php
include 'db_connect.php';
session_start();
include 'includes/header.php';

$product_id = $_GET['id'];
$query = "SELECT * FROM products WHERE id = $product_id AND status = 'approved'";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

// Gallery images
$gallery = mysqli_query($conn, "SELECT * FROM product_images WHERE product_id = $product_id");

// Get reviews
$reviews = mysqli_query($conn, "SELECT r.*, c.name FROM reviews r JOIN customers c ON r.customer_id = c.id WHERE r.product_id = $product_id ORDER BY r.created_at DESC");
?>

<link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/css/lightbox.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-bar-rating/1.2.2/themes/fontawesome-stars.css">

<div class="container mt-5">
  <div class="row">
    <!-- Images -->
    <div class="col-md-6">
      <a href="<?php echo $product['main_image']; ?>" data-lightbox="product-gallery">
        <img src="<?php echo $product['main_image']; ?>" class="img-fluid img-thumbnail mb-3" style="width:100%; max-height:350px; object-fit:cover;">
      </a>
      <?php if (mysqli_num_rows($gallery) > 0): ?>
        <div class="mb-3">
          <h5>Gallery</h5>
          <div class="row">
            <?php while ($img = mysqli_fetch_assoc($gallery)) { ?>
              <div class="col-4 mb-2">
                <a href="<?php echo $img['image_path']; ?>" data-lightbox="product-gallery">
                  <img src="<?php echo $img['image_path']; ?>" class="img-thumbnail" style="width:100%; height:100px; object-fit:cover;">
                </a>
              </div>
            <?php } ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Details -->
    <div class="col-md-6">
      <h2><?php echo $product['name']; ?></h2>
      <h4 class="text-danger">Rs. <?php echo number_format($product['price']); ?></h4>
      <p><?php echo nl2br($product['description']); ?></p>

      <!-- <form action="add_to_cart.php" method="POST"> -->
        <!-- <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>"> -->
        <button type="button" class="btn btn-success btn-lg mt-2 add-to-cart" data-id="<?php echo $product['id']; ?>">Add to Cart</button>
      </form>
    </div>
  </div>

  <!-- Reviews Section -->
  <div class="mt-5">
    <h4>Customer Reviews</h4>
    <?php if (mysqli_num_rows($reviews) > 0): ?>
      <?php while ($rev = mysqli_fetch_assoc($reviews)) { ?>
        <div class="border rounded p-3 mb-3">
          <strong><?php echo htmlspecialchars($rev['name']); ?></strong>
          <p class="mb-1 mt-2">"<?php echo nl2br(htmlspecialchars($rev['comment'])); ?>"</p>
          <div class="d-flex justify-content-between align-items-center">
            <span class="rating">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="fa<?= $i <= $rev['stars'] ? 's' : 'r'; ?> fa-star text-warning"></i>
              <?php endfor; ?><br>
              <small class="text-muted"><?php echo date('d M Y, h:i A', strtotime($rev['created_at'])); ?></small>
            </span>
          </div>
        </div>
      <?php } ?>
    <?php else: ?>
      <p class="text-muted">No reviews yet. Be the first to review this product.</p>
    <?php endif; ?>

    <?php if (isset($_SESSION['customer_id'])): ?>
      <form action="submit_review.php" method="POST" class="mt-4">
        <h5>Write a Review</h5>
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        <input type="hidden" name="stars" id="selectedStars">

        <div class="form-group">
          <label>Rating</label>
          <select id="starRating" name="stars" required>
            <option value="">Select rating</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div class="form-group">
          <label>Comment</label>
          <textarea name="comment" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Review</button>
      </form>
    <?php else: ?>
      <p class="mt-4"><a href="login.php">Login</a> to write a review.</p>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
