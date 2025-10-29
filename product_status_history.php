<?php include 'vendor_auth.php'; ?>
<?php include 'includes/vendor_header.php'; ?>
<?php include 'includes/vendor_sidebar.php'; ?>

<?php
$vendor_id = $_SESSION['vendor_id'];

// Get products belonging to vendor
$products = mysqli_query($conn, "
SELECT p.id AS product_id, p.name AS product_name, h.status, h.changed_at, h.note 
FROM product_status_history h
JOIN products p ON h.product_id = p.id
WHERE p.vendor_id = $vendor_id
ORDER BY h.changed_at DESC
");
?>

<div class="content-wrapper" style="padding: 20px;">
  <section class="content-header">
    <h1>Product Status History</h1>
  </section>

  <section class="content">
    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-bordered table-hover">
          <thead class="thead-light">
            <tr>
              <th>Product</th>
              <th>Status</th>
              <th>Date</th>
              <th>Note</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($products) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($products)) { ?>
                <tr>
                  <td><?php echo $row['product_name']; ?></td>
                  <td>
                    <span class="badge badge-<?php
                      echo $row['status'] == 'approved' ? 'success' :
                           ($row['status'] == 'rejected' ? 'danger' : 'warning');
                    ?>">
                      <?php echo ucfirst($row['status']); ?>
                    </span>
                  </td>
                  <td><?php echo date('d M Y, h:i A', strtotime($row['changed_at'])); ?></td>
                  <td><?php echo $row['note'] ?? '-'; ?></td>
                </tr>
              <?php } ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center">No status changes recorded yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/vendor_footer.php'; ?>
