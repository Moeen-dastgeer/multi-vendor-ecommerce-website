<?php include 'vendor_auth.php'; ?>
<?php include 'includes/vendor_header.php'; ?>
<?php include 'includes/vendor_sidebar.php'; ?>
<?php
include 'db_connect.php';
$product_id = $_GET['id'];
$vendor_id = $_SESSION['vendor_id'];

$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id AND vendor_id = $vendor_id"));
$gallery_result = mysqli_query($conn, "SELECT * FROM product_images WHERE product_id = $product_id");
$category_result = mysqli_query($conn, "SELECT * FROM categories WHERE vendor_id = $vendor_id ORDER BY name ASC");
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1>Edit Product</h1>
  </section>

  <section class="content">
    <div class="card p-4" style="max-width: 800px; margin: auto; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
      <form action="update_product.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

        <div class="form-group">
          <label><strong>Product Name</strong></label>
          <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
        </div>

        <div class="form-group">
          <label><strong>Category</strong></label>
          <select name="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php while ($cat = mysqli_fetch_assoc($category_result)) { ?>
              <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cat['name']); ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="form-group">
          <label><strong>Description</strong></label>
          <textarea name="description" class="form-control" rows="4" required><?php echo $product['description']; ?></textarea>
        </div>

        <div class="form-group">
          <label><strong>Price (Rs.)</strong></label>
          <input type="number" name="price" step="0.01" class="form-control" value="<?php echo $product['price']; ?>" required>
        </div>

        <div class="form-group">
          <label><strong>Current Main Image</strong></label><br>
          <img src="<?php echo $product['main_image']; ?>" id="mainPreview" class="img-thumbnail mb-2" width="150">
          <input type="file" name="main_image" id="mainImageInput" class="form-control-file mt-2" accept="image/*">
        </div>

        <div class="form-group">
          <label><strong>Gallery Images</strong></label>
          <div class="row mb-3" id="existingGallery">
            <?php while ($img = mysqli_fetch_assoc($gallery_result)) { ?>
              <div class="col-md-2 text-center mb-3" id="img-<?php echo $img['id']; ?>">
                <div class="position-relative d-inline-block">
                  <img src="<?php echo $img['image_path']; ?>" class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
                  <button type="button" class="btn btn-sm btn-danger position-absolute delete-gallery" data-id="<?php echo $img['id']; ?>" 
                    style="top: -8px; right: -8px; border-radius: 50%; padding: 4px 6px;">
                    <i class="fa fa-trash"></i>
                  </button>
                </div>
              </div>
            <?php } ?>
          </div>

          <input type="file" id="galleryInput" name="gallery_images[]" class="form-control-file mt-2" accept="image/*" multiple>
          <div class="row mt-2" id="galleryPreview"></div>
        </div>

        <button type="submit" class="btn btn-success btn-block mt-3"><i class="fa fa-save"></i> Update Product</button>
        <a href="vendor_products.php" class="btn btn-secondary btn-block mt-2">Cancel</a>
      </form>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>

<!-- JS for image preview + delete -->
<script>
  document.getElementById('mainImageInput').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function (event) {
        document.getElementById('mainPreview').src = event.target.result;
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('galleryInput').addEventListener('change', function (event) {
    const previewContainer = document.getElementById('galleryPreview');
    previewContainer.innerHTML = '';
    let files = Array.from(event.target.files);

    files.forEach((file, index) => {
      const reader = new FileReader();
      reader.onload = function (e) {
        const col = document.createElement('div');
        col.classList.add('col-md-2', 'text-center', 'mb-3');
        col.innerHTML = `
          <div class="position-relative d-inline-block">
            <img src="${e.target.result}" class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
            <span class="btn btn-sm btn-danger position-absolute remove-image" data-index="${index}" 
              style="top: -8px; right: -8px; border-radius: 50%; padding: 4px 6px;">
              <i class="fa fa-trash"></i>
            </span>
          </div>
        `;
        previewContainer.appendChild(col);

        col.querySelector('.remove-image').addEventListener('click', () => {
          files.splice(index, 1);
          const dataTransfer = new DataTransfer();
          files.forEach(f => dataTransfer.items.add(f));
          event.target.files = dataTransfer.files;
          col.remove();
        });
      };
      reader.readAsDataURL(file);
    });
  });

  document.querySelectorAll('.delete-gallery').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      if (confirm('Delete this image?')) {
        fetch('delete_gallery_image.php?id=' + id)
          .then(res => res.text())
          .then(() => {
            document.getElementById('img-' + id).remove();
          });
      }
    });
  });
</script>
