<?php
// Fetch all active categories
$categories_query = $conn->query("SELECT * FROM categories WHERE status = 1 ORDER BY category_name");
$categories = $categories_query ? $categories_query->fetch_all(MYSQLI_ASSOC) : [];

// Fetch up to 5 products per category
$category_products = [];
foreach ($categories as $category) {
  $cat_id = (int) $category['category_id'];
  $products_result = $conn->query("
        SELECT * FROM products 
        WHERE category_id = $cat_id 
        ORDER BY name 
        LIMIT 5
    ");
  $category_products[$cat_id] = $products_result ? $products_result->fetch_all(MYSQLI_ASSOC) : [];
}
?>
<style>
  .category-card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transition: transform .3s ease;
    background: #fff;
    height: 100%;
  }

  .category-card:hover {
    transform: translateY(-5px);
  }

  .category-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
  }

  .category-body {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    height: 100%;
  }

  .category-body h5 a {
    font-weight: bold;
    color: #000;
    text-decoration: none;
  }

  .category-body h5 a:hover {
    color: #E17055;
  }

  .category-body ul {
    padding-left: 1.2rem;
    margin-bottom: 1rem;
  }

  .category-body ul li {
    margin-bottom: 0.3rem;
  }

  .category-body ul li a {
    color: #333;
    font-size: 0.9rem;
    text-decoration: none;
  }

  .category-body ul li a:hover {
    color: #E17055;
    text-decoration: underline;
  }

  .btn-shop {
    background: #000;
    color: #fff;
    border-radius: 30px;
    font-weight: 600;
    padding: .5rem 1.2rem;
    text-transform: uppercase;
    font-size: .9rem;
    border: none;
  }

  .btn-shop:hover {
    background: #E17055;
  }

  .no-products {
    color: #6c757d;
    font-style: italic;
    font-size: 0.9rem;
    flex-grow: 1;
  }
</style>
<div class="container my-5">
  <h2 class="fw-bold mb-4">Product Categories</h2>

  <?php if (!empty($categories)): ?>
    <div id="categoriesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-inner">
        <?php
        $slides = array_chunk($categories, 3);
        foreach ($slides as $slideIndex => $slideCategories): ?>
          <div class="carousel-item <?= $slideIndex === 0 ? 'active' : '' ?>">
            <div class="row">
              <?php foreach ($slideCategories as $category):
                $cat_id = (int) $category['category_id'];
                $cat_name = htmlspecialchars($category['category_name']);
                $cat_slug = urlencode($category['category_name']);
                $image_file = $category['images'] ?? '';

                // Build image URL
                $base_url = "/yusufi";
                $image_url = !empty($image_file)
                  ? $base_url . "/assets/images/categories/" . $image_file
                  : "https://via.placeholder.com/300x180/cccccc/999999?text=" . $cat_slug;
                $products = $category_products[$cat_id] ?? [];
                ?>
                <div class="col-md-4 mb-4">
                  <div class="category-card h-100">
                    <a href="<?= BASE_URL ?>user/products.php?category_id=<?= $cat_id ?>">
                      <img src="<?= $image_url ?>" alt="<?= $cat_name ?>"
                        onerror="handleImageError(this, '<?= $cat_slug ?>')">
                    </a>

                    <div class="category-body">
                      <h5><a href="<?= BASE_URL ?>user/products.php?category_id=<?= $cat_id ?>">
                          <?= $cat_name ?>
                        </a>
                      </h5>

                      <?php if (!empty($products)): ?>
                        <ul>
                          <?php foreach ($products as $product): ?>
                            <li>
                              <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= $product['product_id'] ?>">
                                <?= htmlspecialchars($product['name']) ?>
                                <?php if ($product['price'] > 0): ?>
                                  - ₹<?= number_format($product['price'], 2) ?>
                                <?php endif; ?>
                              </a>

                            </li>
                          <?php endforeach; ?>
                        </ul>
                      <?php else: ?>
                        <div class="no-products">No products available</div>
                      <?php endif; ?>

                      <div class="mt-auto">
                        <a href="<?= BASE_URL ?>user/products.php?category_id=<?= $cat_id ?>" class="btn btn-shop">Shop
                          Now</a>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if (count($slides) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#categoriesCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#categoriesCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
          <span class="visually-hidden">Next</span>
        </button>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info">No categories found. Please check back later.</div>
  <?php endif; ?>
</div>


<script>
  function handleImageError(img, catSlug) {
    if (!img.dataset.fallback) {
      img.src = "https://via.placeholder.com/300x180/cccccc/999999?text=" + catSlug;
      img.dataset.fallback = true;
    }
  }
</script>