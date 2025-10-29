<?php
session_start();
if (!isset($_SESSION['vendor_id'])) {
  header("Location: vendor_login.php");
  exit;
}

include 'db_connect.php';

$vendor_id = $_SESSION['vendor_id'];
$id = $_GET['id'] ?? 0;

// Fetch existing category
$query = mysqli_query($conn, "SELECT * FROM categories WHERE id = $id AND vendor_id = $vendor_id");
if (mysqli_num_rows($query) != 1) {
  echo "<script>alert('Invalid category.'); window.location='vendor_categories.php';</script>";
  exit;
}
$category = mysqli_fetch_assoc($query);

// Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  mysqli_query($conn, "UPDATE categories SET name = '$name' WHERE id = $id AND vendor_id = $vendor_id");
  echo "<script>alert('Category updated successfully!'); window.location='vendor_categories.php';</script>";
  exit;
}

include 'includes/vendor_header.php';
include 'includes/vendor_sidebar.php';
?>

<div class="content-wrapper" style="padding: 20px;">
  <h3 class="mb-4">Edit Category</h3>
  <form method="POST">
    <div class="form-group">
      <label>Category Name</label>
      <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($category['name']); ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="vendor_categories.php" class="btn btn-secondary ml-2">Cancel</a>
  </form>
</div>

<?php include 'includes/vendor_footer.php'; ?>
