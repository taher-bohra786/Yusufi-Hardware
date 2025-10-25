<style>
  .category-card {
    text-align: center;
    padding: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
  }

  .category-card img {
    max-height: 160px;
    object-fit: contain;
    margin-bottom: 10px;
    transition: transform 0.3s ease;
  }

  .category-card h6 {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
    color: #333;
    margin-bottom: 5px;
  }

  .view-btn {
    font-size: 0.8rem;
    padding: 4px 8px;
    margin-top: 5px;
    display: inline-block;
    border-radius: 20px;
    background-color: #007bff;
    color: white;
    transition: background-color 0.3s ease;
    text-decoration: none;

  }


  .view-btn:hover {
    background-color: #0056b3;
    text-decoration: none;
  }

  .carousel-wrapper {
    position: relative;
    padding-bottom: 70px;
  }

  .product-carousel-wrapper .carousel-indicators {
    position: absolute;
    bottom: -65px;
    left: 50%;
    transform: translateX(-50%);
    margin: 0;
  }

  .product-carousel-wrapper .carousel-indicators [data-bs-target] {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: #333;
    opacity: 0.5;
    transition: opacity 0.3s ease;
  }

  .product-carousel-wrapper .carousel-indicators .active {
    opacity: 1;
    background-color: #007bff;
  }
</style>

<?php
// Fetch all active products with images
$query = "SELECT product_id, name, images 
          FROM products 
          WHERE status = 1 AND images IS NOT NULL AND images != '' 
          ORDER BY product_id DESC";
$result = mysqli_query($conn, $query);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
  $products[] = $row;
}

// Show 4 products per slide
$itemsPerSlide = 4;
$productChunks = array_chunk($products, $itemsPerSlide);
?>

<?php if (count($products) > 0): ?>
  <div class="product-carousel-wrapper mt-5">
    <div id="productCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

      <!-- Dots (Indicators) -->
      <div class="carousel-indicators justify-content-center">
        <?php foreach ($productChunks as $index => $chunk): ?>
          <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="<?= $index ?>"
            class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
            aria-label="Slide <?= $index + 1 ?>"></button>
        <?php endforeach; ?>
      </div>

      <!-- Slides -->
      <div class="carousel-inner">
        <?php foreach ($productChunks as $index => $chunk): ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
            <div class="row justify-content-center">
              <?php foreach ($chunk as $product): ?>
                <div class="col-6 col-md-3">
                  <div class="category-card bg-white rounded shadow-sm h-100">
                    <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= $product['product_id'] ?>"
                      class="text-decoration-none text-dark">
                      <img src="assets/images/products/<?= htmlspecialchars($product['images']) ?>"
                        class="d-block w-100 rounded-top" alt="<?= htmlspecialchars($product['name']) ?>">
                      <h6><?= htmlspecialchars($product['name']) ?></h6>
                    </a>
                    <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= $product['product_id'] ?>" class="view-btn">
                      View
                    </a>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php else: ?>
  <p class="text-center mt-4">No products found.</p>
<?php endif; ?>