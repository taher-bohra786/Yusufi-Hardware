<?php
require_once "../config/db.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/yusufi/');
}
define('PRODUCTS_PER_PAGE', 12);
$page = max(isset($_GET['page']) ? intval($_GET['page']) : 1, 1);

// ====== GET PARAMETERS ======
$category_id = isset($_GET['category_id']) && is_numeric($_GET['category_id']) ? intval($_GET['category_id']) : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : "";

// ====== CATEGORY NAME ======
$category_name = "All Products";
if ($category_id) {
    $stmt = $conn->prepare("SELECT category_name FROM categories WHERE category_id = ? AND status = 1");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $stmt->bind_result($cat_name);
    if ($stmt->fetch()) $category_name = $cat_name;
    $stmt->close();
}

// ====== FETCH CATEGORIES ======
$categories = [];
$catRes = $conn->query("SELECT category_id, category_name FROM categories WHERE status = 1 ORDER BY category_name");
while ($row = $catRes->fetch_assoc()) $categories[] = $row;

// ====== BUILD PRODUCT QUERY (with pagination) ======
$sql = "SELECT SQL_CALC_FOUND_ROWS p.*, c.category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        WHERE p.status = 1";
$params = [];
$types = "";

if ($category_id) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}
if (!empty($search)) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}
switch ($sort) {
    case "price_asc":
        $sql .= " ORDER BY p.price ASC";
        break;
    case "price_desc":
        $sql .= " ORDER BY p.price DESC";
        break;
    case "name_asc":
        $sql .= " ORDER BY p.name ASC";
        break;
    default:
        $sql .= " ORDER BY p.product_id DESC";
}
$offset = ($page - 1) * PRODUCTS_PER_PAGE;
$sql .= " LIMIT ?, ?";
$params[] = $offset;
$params[] = PRODUCTS_PER_PAGE;
$types .= "ii";

$stmt = $conn->prepare($sql);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$totalRowsRes = $conn->query("SELECT FOUND_ROWS() as total");
$totalRows = $totalRowsRes->fetch_assoc()['total'];
$totalPages = ceil($totalRows / PRODUCTS_PER_PAGE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($category_name) ?> | Yusufi Hardware</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body class="products-page">
<?php include "includes/navbar.php"; ?>
<div class="container-fluid">
    <div class="row">
        <?php include "includes/sidebar.php"; ?>
        <div class="col-12 my-2">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="section-title"><?= htmlspecialchars($category_name) ?></h1>
                <?php if ($category_id): ?>
                    <a href="products.php" class="btn btn-outline-secondary btn-sm">Show All Products</a>
                <?php endif; ?>
            </div>
            <form method="get" class="row mb-2 g-2 my-1">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search products..."
                        value="<?= htmlspecialchars($search) ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <select name="category_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= ($cat['category_id'] == $category_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="">Sort by: Featured</option>
                        <option value="price_asc" <?= $sort == "price_asc" ? "selected" : "" ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $sort == "price_desc" ? "selected" : "" ?>>Price: High to Low</option>
                        <option value="name_asc" <?= $sort == "name_asc" ? "selected" : "" ?>>Name: A to Z</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="products.php" class="btn btn-highlight w-100"><i class="fas fa-undo"></i> Reset</a>
                </div>
            </form>
            <div class="row" id="products-container">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()):
                        $imagePath = !empty($row['images'])
                            ? BASE_URL . "assets/images/products/" . $row['images']
                            : "https://via.placeholder.com/300x200?text=No+Image"; ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100">
                                <img src="<?= $imagePath ?>"
                                    alt="<?= htmlspecialchars($row['name']) ?>"
                                    loading="lazy"
                                    class="card-img-top product-image">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                                    <p class="text-muted small mb-1">
                                        Category: <?= htmlspecialchars($row['category_name'] ?? 'Uncategorized') ?>
                                    </p>
                                    <p class="card-text small flex-grow-1">
                                        <?= htmlspecialchars(substr($row['description'], 0, 100)) ?>...
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="price">₹<?= number_format($row['price'], 2) ?></span>
                                        <a href="<?= BASE_URL ?>user/product_detail.php?id=<?= $row['product_id'] ?>"
                                           class="btn btn-highlight btn-sm">
                                           <i class="fas fa-eye"></i> View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12"><div class="alert alert-info">No products found.</div></div>
                <?php endif; ?>
            </div>
            <!-- Pagination controls -->
            <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for ($i=1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page'=>$i])) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>
<section class="container mb-5">
    <?php include 'includes/product-widgets.php'; ?>
</section>
<?php include "includes/footer.php"; ?>
</body>
</html>
