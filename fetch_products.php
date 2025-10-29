<?php
include 'db_connect.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$min = $_GET['min'] ?? '';
$max = $_GET['max'] ?? '';
$sort = $_GET['sort'] ?? 'new';
$page = $_GET['page'] ?? 1;
$limit = 8;
$offset = ($page - 1) * $limit;

$where = "WHERE status = 'approved'";
if (!empty($search)) $where .= " AND name LIKE '%$search%'";
if (!empty($category)) $where .= " AND category_id = '$category'";
if ($min !== '') $where .= " AND price >= $min";
if ($max !== '') $where .= " AND price <= $max";

$order_by = "ORDER BY created_at DESC";
switch ($sort) {
  case 'low_high': $order_by = "ORDER BY price ASC"; break;
  case 'high_low': $order_by = "ORDER BY price DESC"; break;
  case 'popular': $order_by = "ORDER BY (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) DESC"; break;
}

$total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products p $where");
$total_rows = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_rows / $limit);

$query = "SELECT * FROM products p $where $order_by LIMIT $offset, $limit";
$result = mysqli_query($conn, $query);

$products_html = '';
while ($row = mysqli_fetch_assoc($result)) {
  $product_id = $row['id'];
  $review_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM reviews WHERE product_id = $product_id");
  $review_count = mysqli_fetch_assoc($review_q)['total'];

  $products_html .= '<div class="col-md-3 mb-4">
    <div class="product-card">
      <a href="product_detail.php?id=' . $row['id'] . '">
        <img src="' . $row['main_image'] . '" alt="Product">
        <div class="product-title">' . htmlspecialchars($row['name']) . '</div>
      </a>
      <p class="text-danger font-weight-bold mb-1">PKR ' . number_format($row['price']) . '</p>
      <p class="mb-2 text-muted" style="font-size: 14px;">
        <i class="fa fa-star text-warning"></i> ' . $review_count . ' Review' . ($review_count != 1 ? 's' : '') . '
      </p>
      <button class="btn btn-success btn-block add-to-cart" data-id="' . $row['id'] . '">
        <i class="fa fa-cart-plus"></i> Add to Cart
      </button>
    </div>
  </div>';
}

$pagination_html = '';
if ($total_pages > 1) {
  $pagination_html .= '<nav><ul class="pagination justify-content-center">';
  for ($i = 1; $i <= $total_pages; $i++) {
    $active = $i == $page ? 'active' : '';
    $pagination_html .= '<li class="page-item ' . $active . '"><a href="#" class="page-link" data-page="' . $i . '">' . $i . '</a></li>';
  }
  $pagination_html .= '</ul></nav>';
}

echo json_encode([
  'products' => $products_html,
  'pagination' => $pagination_html
]);
