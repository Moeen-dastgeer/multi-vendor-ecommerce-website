<?php
include 'admin_auth.php';
include 'includes/admin_header.php';
include 'includes/admin_sidebar.php';
include 'db_connect.php';

$result = mysqli_query($conn, "SELECT * FROM vendors ORDER BY created_at DESC");
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Vendor Approvals</h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Vendor Name</th>
              <th>Email</th>
              <th>Shop Name</th>
              <th>Address</th>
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
              echo "<td>".$row['email']."</td>";
              echo "<td>".$row['shop_name']."</td>";
              echo "<td>".$row['address']."</td>";
              echo "<td><span class='label label-".($row['status'] == 'approved' ? 'success' : 'warning')."'>".$row['status']."</span></td>";
              echo "<td>";
              if ($row['status'] == 'pending') {
                echo "<a href='vendor_approve.php?id=".$row['id']."' class='btn btn-xs btn-success'>Approve</a> ";
              }
              echo "<a href='vendor_delete.php?id=".$row['id']."' class='btn btn-xs btn-danger' onclick=\"return confirm('Are you sure?')\">Delete</a>";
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
