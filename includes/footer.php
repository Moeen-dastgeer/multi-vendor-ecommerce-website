<!-- Footer -->
<footer class="bg-dark text-white mt-5 pt-4 pb-3">
  <div class="container text-center">
    <p class="mb-0">&copy; <?php echo date('Y'); ?> <strong>MyShop</strong> — All rights reserved.</p>
  </div>
</footer>
<!-- jQuery & Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/js/lightbox.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-bar-rating/1.2.2/jquery.barrating.min.js"></script>
<script>
  $(document).ready(function () {
    $('#starRating').barrating({
      theme: 'fontawesome-stars',
      onSelect: function(value, text, event) {
        if (typeof(event) !== 'undefined') {
          $('#selectedStars').val(value);
        }
      }
    });
 

    $('#cartDropdown').on('click', function (e) {
      e.preventDefault();
      $(this).parent().toggleClass('show');
    });
    $(document).on('click', function (e) {
      if (!$(e.target).closest('.nav-item.dropdown').length) {
        $('.nav-item.dropdown').removeClass('show');
      }
    });

    function fetchProducts(page = 1) {
      const search = $('#searchInput').val();
      const category = $('#categoryFilter').val();
      const min = $('#minPrice').val();
      const max = $('#maxPrice').val();
      const sort = $('#sortBy').val();

      $.ajax({
        url: 'fetch_products.php',
        type: 'GET',
        data: { search, category, min, max, sort, page },
        success: function (data) {
          const res = JSON.parse(data);
          $('#productContainer').html(res.products);
          $('#pagination').html(res.pagination);
        }
      });
    }

    fetchProducts();

    $('#filterBtn').click(function () {
      fetchProducts();
    });

    $(document).on('click', '.page-link', function (e) {
      e.preventDefault();
      const page = $(this).data('page');
      fetchProducts(page);
    });
 
  // Add to Cart via AJAX
 
    // Add to Cart
    $(document).on('click', '.add-to-cart', function () {
  const productId = $(this).data("id");
  $.post('add_to_cart.php', { product_id: productId }, function (res) {
    const data = JSON.parse(res);
    $('#cart-count').text(data.count);
    $('#cart-dropdown').html(data.html);
  });
});

    // Remove from Cart (event delegation)
    $(document).on('click', '.remove-item', function () {
      const productId = $(this).data("id");
      $.post('remove_from_cart.php', { product_id: productId }, function (res) {
        const data = JSON.parse(res);
        $('#cart-count').text(data.count);
        $('#cart-dropdown').html(data.html);
      });
    });


    $('.cancel-order').click(function () {
    const orderId = $(this).data('id');
    const reason = prompt("Why do you want to cancel this order?");
    if (!reason) return;

    $.post('cancel_order_ajax.php', {
      order_id: orderId,
      reason: reason
    }, function (res) {
      alert(res);
      location.reload(); // refresh to update status
    });
  });

  });


  
</script>


</body>
</html>
