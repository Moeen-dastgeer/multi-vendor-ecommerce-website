<?php include 'vendor_auth.php'; ?>
<?php include 'includes/vendor_header.php'; ?>
<?php include 'includes/vendor_sidebar.php'; ?>
<?php
include 'db_connect.php';
$vendor_id = $_SESSION['vendor_id'];
$cat_result = mysqli_query($conn, "SELECT * FROM categories WHERE vendor_id = $vendor_id ORDER BY name ASC");
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>Add New Product</h1>
    <a href="vendor_products.php" class="btn btn-secondary">Back to Product List</a>
  </section>

  <section class="content">
    <div class="card p-4" style="max-width: 800px; margin: auto; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
      <form action="add_product_process.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label><strong>Product Name</strong></label>
          <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
        </div>

        <div class="form-group">
          <label><strong>Category</strong></label>
          <select name="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php while ($cat = mysqli_fetch_assoc($cat_result)) { ?>
              <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="form-group">
          <label><strong>Description</strong></label>
          <textarea name="description" class="form-control" rows="4" placeholder="Enter product description" required></textarea>
        </div>

        <div class="form-group">
          <label><strong>Price (PKR)</strong></label>
          <input type="number" name="price" step="0.01" class="form-control" placeholder="Enter price" required>
        </div>

        <div class="form-group">
          <label><strong>Main Image</strong></label>
          <input type="file" name="main_image" id="mainImageInput" class="form-control" accept="image/*" required>
          <div id="mainImagePreview" style="margin-top:10px;"></div>
        </div>

        <div class="form-group">
          <label><strong>Gallery Images</strong></label>
          <input type="file" id="galleryInput" name="gallery_images[]" class="form-control" accept="image/*" multiple>
          <div id="galleryPreview" class="row mt-3"></div>
        </div>

        <button type="submit" class="btn btn-success btn-block"><i class="fa fa-plus-circle"></i> Add Product</button>
      </form>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>

<!-- Image Preview Scripts -->
<script>
  // Main Image Preview
  document.getElementById('mainImageInput').addEventListener('change', function (event) {
    const preview = document.getElementById('mainImagePreview');
    preview.innerHTML = '';
    const file = event.target.files[0];

    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'img-thumbnail';
        img.style = 'width:150px;height:150px;object-fit:cover;';
        preview.appendChild(img);
      };
      reader.readAsDataURL(file);
    }
  });

  // Gallery Image Preview with Remove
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
          <div style="position:relative; display:inline-block;">
            <img src="${e.target.result}" class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
            <span class="remove-image" data-index="${index}" style="position:absolute; top:0; right:5px; color:red; cursor:pointer; font-size:20px;">&times;</span>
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
</script>
