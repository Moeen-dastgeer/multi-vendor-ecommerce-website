<?php
session_start();
if (!isset($_SESSION['vendor_id'])) {
  header("Location: vendor_login.php");
  exit;
}

include 'db_connect.php';
include 'includes/vendor_header.php';
include 'includes/vendor_sidebar.php';

$vendor_id = $_SESSION['vendor_id'];
$search = $_GET['search'] ?? '';
$where = $search ? "AND name LIKE '%$search%'" : "";

// Insert category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  mysqli_query($conn, "INSERT INTO categories (name, vendor_id) VALUES ('$name', '$vendor_id')");
  header("Location: vendor_categories.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM categories WHERE vendor_id = $vendor_id $where ORDER BY name ASC");
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header d-flex justify-content-between align-items-center">
    <h1>Manage Categories</h1>
  </section>

  <section class="content">
    <form method="GET" class="form-inline mb-3">
      <input type="text" name="search" class="form-control mr-2" placeholder="Search categories..." value="<?php echo htmlspecialchars($search); ?>">
      <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <form method="POST" class="form-inline mb-4">
      <input type="text" name="name" class="form-control mr-2" placeholder="Add new category" required>
      <button type="submit" class="btn btn-success">Add</button>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $count = 1;
          if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
          ?>
            <tr>
              <td><?php echo $count++; ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td>
                <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                <a href="delete_category.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this category?');" class="btn btn-sm btn-danger">Delete</a>
              </td>
            </tr>
          <?php endwhile; else: ?>
            <tr><td colspan="3" class="text-center">No categories found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>
