<?php
include 'admin_auth.php';
include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
include 'db_connect.php';

$result = mysqli_query($conn, "SELECT p.*, v.shop_name FROM products p JOIN vendors v ON p.vendor_id = v.id ORDER BY p.created_at DESC");
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Product Approvals</h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Product</th>
              <th>Vendor Shop</th>
              <th>Price</th>
              <th>Main Image</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $count = 1;
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>".$count++."</td>";
              echo "<td>".$row['name']."</td>";
              echo "<td>".$row['shop_name']."</td>";
              echo "<td>Rs. ".$row['price']."</td>";
              echo "<td><img src='".$row['main_image']."' width='50'></td>";
              echo "<td><span class='label label-".($row['status'] == 'approved' ? 'success' : 'warning')."'>".$row['status']."</span></td>";
              echo "<td>";
              if ($row['status'] == 'pending') {
                echo "<a href='product_approve.php?id=".$row['id']."' class='btn btn-xs btn-success'>Approve</a> ";
                echo "<a href='product_reject_form.php?id=".$row['id']."' class='btn btn-xs btn-danger'>Reject</a> ";
              }
              echo "<a href='product_delete.php?id=".$row['id']."' class='btn btn-xs btn-danger' onclick=\"return confirm('Are you sure?')\">Delete</a>";
              echo "</td>";
              echo "</tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/admin_footer.php'; ?>
