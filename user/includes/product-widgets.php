<?php
// Fetch latest products
$latest_sql = "SELECT * FROM products WHERE is_latest = 1 ORDER BY product_id DESC LIMIT 10";
$latest_result = $conn->query($latest_sql);

// Fetch best selling products
$best_sql = "SELECT * FROM products WHERE is_best_selling = 1 ORDER BY product_id DESC LIMIT 10";
$best_result = $conn->query($best_sql);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  .scroll-section {
    position: relative;
    margin-bottom: 40px;
  }

  .scroll-container {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 10px 0;
  }

  .scroll-container::-webkit-scrollbar {
    display: none;
  }

  .product-card {
    flex: 0 0 auto;
    width: 200px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    padding: 10px;
    text-align: center;
    transition: transform 0.2s;
  }

  .product-card:hover {
    transform: translateY(-4px);
  }

  .product-card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 6px;
  }

  .product-card .title {
    font-size: 0.95rem;
    font-weight: 600;
    margin: 10px 0 5px;
    color: #0A3D62;
    display: block;
    text-decoration: none;
  }

  .product-card .price {
    color: #E17055;
    font-weight: 700;
    margin-bottom: 8px;
  }

  .add-cart-btn {
    background-color: #74B9FF;
    border: none;
    color: white;
    padding: 6px 10px;
    border-radius: 50%;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .add-cart-btn:hover {
    background-color: #0A3D62;
  }

  .section-title {
    font-weight: 700;
    text-transform: uppercase;
    color: #0A3D62;
    border-bottom: 2px solid #E17055;
    display: inline-block;
    margin-bottom: 15px;
    padding-bottom: 5px;
  }

  .scroll-btn {
    position: absolute;
    top: 40%;
    transform: translateY(-50%);
    background: #0A3D62;
    border: none;
    color: #fff;
    padding: 8px 12px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10;
    opacity: 0.8;
  }

  .scroll-btn:hover {
    opacity: 1;
  }

  .scroll-btn.left {
    left: -15px;
  }

  .scroll-btn.right {
    right: -15px;
  }
</style>

<div class="container-fluid py-5" style="background-color:#F1F2F6;">
  <div class="row g-4">

    <!-- Latest -->
    <div class="col-12">
      <h4 class="section-title">Latest</h4>
      <div class="scroll-section">
        <button class="scroll-btn left" onclick="scrollContent('latestScroll', -200)">
          <i class="fas fa-chevron-left"></i>
        </button>
        <div id="latestScroll" class="scroll-container">
          <?php if ($latest_result->num_rows > 0): ?>
            <?php while ($row = $latest_result->fetch_assoc()): ?>
              <div class="product-card">
                <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= urlencode($row['product_id']) ?>">
                  <img src="<?= BASE_URL . 'assets/images/products/' . htmlspecialchars($row['images']) ?>" alt="">
                </a>
                <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= urlencode($row['product_id']) ?>" class="title">
                  <?= htmlspecialchars($row['name']) ?>
                </a>
                <div class="price">₹<?= number_format($row['price'], 2) ?></div>
                <form action="<?= BASE_URL ?>user/add_to_cart.php" method="POST" style="display:inline;">
                  <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                  <button type="submit" class="add-cart-btn" title="Add to Cart">
                    <i class="fas fa-cart-plus"></i>
                  </button>
                </form>

              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p>No latest products found.</p>
          <?php endif; ?>
        </div>
        <button class="scroll-btn right" onclick="scrollContent('latestScroll', 200)">
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>
    </div>

    <!-- Best Selling -->
    <div class="col-12 mt-5">
      <h4 class="section-title">Best Selling</h4>
      <div class="scroll-section">
        <button class="scroll-btn left" onclick="scrollContent('bestScroll', -200)">
          <i class="fas fa-chevron-left"></i>
        </button>
        <div id="bestScroll" class="scroll-container">
          <?php if ($best_result->num_rows > 0): ?>
            <?php while ($row = $best_result->fetch_assoc()): ?>
              <div class="product-card">
                <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= urlencode($row['product_id']) ?>">
                  <img src="<?= BASE_URL . 'assets/images/products/' . htmlspecialchars($row['images']) ?>" alt="">
                </a>
                <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= urlencode($row['product_id']) ?>" class="title">
                  <?= htmlspecialchars($row['name']) ?>
                </a>
                <div class="price">₹<?= number_format($row['price'], 2) ?></div>
                <form action="<?= BASE_URL ?>user/add_to_cart.php" method="POST" style="display:inline;">
                  <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                  <button type="submit" class="add-cart-btn" title="Add to Cart">
                    <i class="fas fa-cart-plus"></i>
                  </button>
                </form>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p>No best selling products found.</p>
          <?php endif; ?>
        </div>
        <button class="scroll-btn right" onclick="scrollContent('bestScroll', 200)">
          <i class="fas fa-chevron-right"></i>
        </button>
      </div>
    </div>

  </div>
</div>

<script>
  function scrollContent(containerId, amount) {
    document.getElementById(containerId).scrollBy({ left: amount, behavior: 'smooth' });
  }
</script>