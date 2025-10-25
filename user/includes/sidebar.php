
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">


<div id="sidebar" class="sidebar d-flex flex-column">
  <div class="sidebar-header d-flex justify-content-between align-items-center p-3 border-bottom">
    <h5 class="mb-0">Menu</h5>
    <button class="btn-close btn-close-white" id="closeSidebar" aria-label="Close"></button>
  </div>

  <ul class="list-unstyled px-3 flex-grow-1">
    <li><a href="index.php" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-house me-2"></i> Home</a></li>
    <li><a href="products.php" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-bag me-2"></i> Shop</a></li>
    <li><a href="#" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-brush me-2"></i> Paints</a></li>
    <li><a href="#" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-lightbulb me-2"></i> Electricals</a></li>
    <li><a href="#" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-droplet-half me-2"></i> Sanitary</a></li>
    <li><a href="#" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-box-seam me-2"></i> Cements & POP</a></li>
    <li><a href="#" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-stickies me-2"></i> Adhesive</a></li>
    <li><a href="#" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-bucket me-2"></i> Cleaning</a></li>
    <li><a href="#" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-tools me-2"></i> Tools</a></li>
    <li><a href="tracking.php" class="d-flex align-items-center py-2 sidebar-link"><i class="bi bi-geo-alt me-2"></i> Tracking</a></li>
  </ul>

  <!-- Logout Button -->
  <div class="p-3 border-top">
    <a href="<?= BASE_URL ?>user/logout.php" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center">
      <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>
  </div>
</div>




<script>
  document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const sidebarToggle = document.getElementById("sidebarToggle");
    const closeSidebar = document.getElementById("closeSidebar");

    sidebarToggle.addEventListener("click", function () {
      sidebar.classList.toggle("active");
    });

    closeSidebar.addEventListener("click", function () {
      sidebar.classList.remove("active");
    });
  });
</script>
