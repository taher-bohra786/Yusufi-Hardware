<?php
// Start session & DB connection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../config/db.php";
include "includes/navbar.php";
// Validate and get product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Product ID.");
}
$product_id = intval($_GET['id']);

// Fetch product with category
$stmt = $conn->prepare("SELECT p.*, c.category_name 
                            FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.category_id 
                            WHERE p.product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($product['name']) ?> - Yusufi Hardware</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS (for modal & layout) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        /* Spacing below navbar */
        main.container {
            margin-top: 80px;
            /* adjust as needed */
        }

        /* Product Detail Specific */
        .product-title {
            color: var(--primary, #007bff);
            font-weight: 700;
        }

        .price {
            color: var(--cta, #dc3545);
            font-size: 1.5rem;
            font-weight: bold;
        }

        .stock {
            font-weight: 500;
        }

        .stock.in {
            color: green;
        }

        .stock.out {
            color: red;
        }

        .btn-cart {
            background-color: var(--secondary, #6c757d);
            color: #fff;
        }

        .btn-buy {
            background-color: var(--cta, #dc3545);
            color: #fff;
        }

        /* Make product image clickable */
        .product-image {
            cursor: pointer;
            max-height: 400px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .product-image:hover {
            transform: scale(1.05);
        }

        /* Modal image styling */
        .modal-img {
            max-width: 90vw;
            max-height: 80vh;
            object-fit: contain;
            margin: auto;
            display: block;
        }

        /* Related Products card */
        .btn-highlight {
            background-color: var(--primary, #007bff);
            color: white;
            border-radius: 20px;
            transition: background-color 0.3s ease;
        }

        .btn-highlight:hover {
            background-color: #0056b3;
            color: white;
            text-decoration: none;
        }

        .delivery-info {
            background-color: #fff8e1;
            border-color: #ffe082;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .delivery-info:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>


    <main class="container d-flex justify-content-center">
        <div class="row w-100" style="max-width: 1200px;">
            <!-- Sidebar -->
            <?php include "includes/sidebar.php"; ?>

            <!-- Product Details -->
            <div class="col-lg-9 mx-auto">
                <div class="row g-4">
                    <!-- Product Image -->
                    <div class="col-lg-5 text-center">
                        <div class="card shadow-sm">
                            <img src="<?= BASE_URL . "assets/images/products/" . htmlspecialchars($product['images'] ?: 'default-product.png') ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded product-image"
                                id="productImage" />
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="col-lg-7">
                        <h2 class="product-title"><?= htmlspecialchars($product['name']) ?></h2>
                        <p class="text-muted mb-2">Category: <?= htmlspecialchars($product['category_name']) ?></p>
                        <p class="price mb-2">₹<?= number_format($product['price'], 2) ?></p>
                        <p class="stock <?= $product['stock'] > 0 ? 'in' : 'out' ?>">
                            <?= $product['stock'] > 0 ? "In Stock ({$product['stock']} available)" : "Out of Stock"; ?>
                        </p>
                        <p class="mt-3"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                        <!-- Delivery Info -->
                        <div class="delivery-info mt-5 d-flex align-items-start p-3 border rounded shadow-sm">
                            <div class="me-3 fs-1">
                                🚚
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Delivering all over India</h5>
                                <p class="text-muted mb-0">All Orders delivered within 6-8 working days.</p>
                            </div>
                        </div>


                        <div class="d-flex gap-3 mt-4">
                            <form action="add_to_cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">
                                <button type="submit" class="btn btn-cta px-4">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Related Products -->
                <div class="mt-5">
                    <h4 class="section-title">Related Products</h4>
                    <div class="row">
                        <?php
                        $related_stmt = $conn->prepare("SELECT product_id, name, price, images 
                                                            FROM products 
                                                            WHERE category_id = ? AND product_id != ? 
                                                            LIMIT 4");
                        $related_stmt->bind_param("ii", $product['category_id'], $product_id);
                        $related_stmt->execute();
                        $related = $related_stmt->get_result();
                        if ($related->num_rows > 0):
                            while ($r = $related->fetch_assoc()): ?>
                                <div class="col-md-6 col-lg-3 mb-4">
                                    <div class="card h-100 shadow-sm">
                                        <img src="<?= BASE_URL . "assets/images/products/" . htmlspecialchars($r['images'] ?: 'default-product.png') ?>"
                                            class="card-img-top product-image" alt="<?= htmlspecialchars($r['name']) ?>">
                                        <div class="card-body text-center">
                                            <h6 class="card-title"><?= htmlspecialchars($r['name']) ?></h6>
                                            <p class="price">₹<?= number_format($r['price'], 2) ?></p>
                                            <a href="product_detail.php?id=<?= $r['product_id'] ?>"
                                                class="btn btn-sm btn-highlight">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; else: ?>
                            <div class="col-12">
                                <div class="alert alert-info">No related products found.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-0">
                    <img src="" alt="" id="modalImage" class="modal-img rounded" />
                </div>
            </div>
        </div>
    </div>
    <section class="container mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="products.php" class="btn btn-outline-primary">View All <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
        <?php include 'includes/product-widgets.php'; ?>
    </section>
    <?php include "includes/footer.php"; ?>

    <script>
        // Open modal on clicking product image
        const productImage = document.getElementById('productImage');
        const modalImage = document.getElementById('modalImage');
        const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));

        productImage.addEventListener('click', () => {
            modalImage.src = productImage.src;
            modalImage.alt = productImage.alt;
            imageModal.show();
        });
    </script>
</body>

</html>