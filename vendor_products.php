<?php include 'vendor_auth.php'; ?>
<?php include 'includes/vendor_header.php'; ?>
<?php include 'includes/vendor_sidebar.php'; ?>

<?php
$vendor_id = $_SESSION['vendor_id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE vendor_id = $vendor_id ORDER BY created_at DESC");
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>My Products</h1>
    <a href="add_product.php" class="btn btn-primary">+ Add New Product</a>
  </section>

  <section class="content">
    <div class="card p-3">
        <div class="form-group col-md-3">
          <input type="text" id="searchInput" class="form-control" placeholder="Search by product name...">
        </div>
      

      <div class="table-responsive mt-3">
        <table class="table table-bordered table-hover" id="productsTable">
          <thead class="thead-dark">
            <tr>
              <th>Image</th>
              <th>Name</th>
              <th>Price</th>
              <th>Status</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><img src="<?php echo $row['main_image']; ?>" width="70" class="img-thumbnail"></td>
                <td><?php echo $row['name']; ?></td>
                <td>Rs. <?php echo $row['price']; ?></td>
                <td>
                  <span class="badge badge-<?php echo $row['status'] == 'approved' ? 'success' : 'warning'; ?>">
                    <?php echo ucfirst($row['status']); ?>
                  </span>
                </td>
                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                <td>
                  <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                  <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>

<script>
  $(document).ready(function () {
    $('#productsTable').DataTable({
      dom: 'Bfrtip',
      buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
      ],
      pageLength: 10,
      columnDefs: [
        { orderable: false, targets: [0, 5] } // Image & Actions not sortable
      ]
    });
  });
</script>
