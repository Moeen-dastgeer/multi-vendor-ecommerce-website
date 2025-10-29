<?php
include 'db_connect.php';
session_start();
include 'includes/header.php';
?>
<div class="container-fluid mt-4 mb-5">
  <h3 class="text-center mb-4">🛍 Browse Products</h3>

  <div class="row">
    <!-- Filter Sidebar -->
    <div class="col-md-3">
      <div class="card p-3 shadow-sm">
        <h5>Filter</h5>
        <div class="form-group">
          <label>Search</label>
          <input type="text" id="searchInput" class="form-control" placeholder="Search by name">
        </div>

        <div class="form-group">
          <label>Category</label>
          <select id="categoryFilter" class="form-control">
            <option value="">All Categories</option>
            <?php
            $cat_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
            while ($cat = mysqli_fetch_assoc($cat_query)) {
              echo '<option value="' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</option>';
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Price Range</label>
          <div class="d-flex">
            <input type="number" id="minPrice" class="form-control mr-2" placeholder="Min">
            <input type="number" id="maxPrice" class="form-control" placeholder="Max">
          </div>
        </div>

        <div class="form-group">
          <label>Sort By</label>
          <select id="sortBy" class="form-control">
            <option value="new">Newest</option>
            <option value="low_high">Price: Low to High</option>
            <option value="high_low">Price: High to Low</option>
            <option value="popular">Most Reviewed</option>
          </select>
        </div>

        <button id="filterBtn" class="btn btn-primary btn-block">Apply Filters</button>
      </div>
    </div>

    <!-- Product Grid -->
    <div class="col-md-9">
      <div id="productContainer" class="row">
        <!-- Products will be loaded here -->
      </div>
      <div id="pagination" class="text-center mt-3"></div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>


