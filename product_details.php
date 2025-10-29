<?php
include 'db_connect.php';
$product_id = $_GET['id'];

$query = "SELECT * FROM products WHERE id = $product_id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

$gallery_query = "SELECT * FROM product_images WHERE product_id = $product_id";
$gallery_result = mysqli_query($conn, $gallery_query);
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1><?php echo $product['name']; ?></h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-body row">

        <div class="col-md-6">
          <img src="<?php echo $product['main_image']; ?>" class="img-responsive" style="max-height:300px; object-fit:cover;">
          
          <?php if (mysqli_num_rows($gallery_result) > 0): ?>
          <h4 class="mt-3">Gallery Images</h4>
          <div id="carousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
              <?php
              $active = true;
              while ($img = mysqli_fetch_assoc($gallery_result)) {
                  echo '<div class="item '.($active ? 'active' : '').'">';
                  echo '<img src="'.$img['image_path'].'" class="img-responsive" style="max-height:300px; margin:auto;">';
                  echo '</div>';
                  $active = false;
              }
              ?>
            </div>
            <a class="left carousel-control" href="#carousel" data-slide="prev">
              <span class="glyphicon glyphicon-chevron-left"></span>
            </a>
            <a class="right carousel-control" href="#carousel" data-slide="next">
              <span class="glyphicon glyphicon-chevron-right"></span>
            </a>
          </div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <h3>Price: Rs. <?php echo $product['price']; ?></h3>
          <p><strong>Description:</strong></p>
          <p><?php echo nl2br($product['description']); ?></p>
        </div>

      </div>
    </div>
  </section>
</div>

<?php include 'footer.php'; ?>
