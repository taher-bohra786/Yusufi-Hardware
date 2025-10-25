<?php
session_start();  // Start the session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once("../config/db.php");
include("includes/sidebar.php");
include("includes/navbar.php");

$user_id = $_SESSION['user_id'] ?? 0;

// Fetch cart items with product details
$sql = "SELECT c.cart_id, c.quantity, p.product_id, p.name, p.price, p.images 
        FROM cart c
        JOIN products p ON c.product_id = p.product_id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cartItems = [];
$grandTotal = 0;
while ($row = $result->fetch_assoc()) {
  $row['total'] = $row['price'] * $row['quantity'];
  $grandTotal += $row['total'];
  $cartItems[] = $row;
}
?>

<div class="container py-5">

  <!-- Progress Bar -->
  <div class="container my-4">
    <div class="d-flex justify-content-center align-items-center">
      <div class="step text-center mx-3">
        <a href="cart.php" class="circle <?= basename($_SERVER['PHP_SELF']) == 'cart.php' ? 'active' : '' ?>">1</a>
        <p class="mt-2 mb-0">Shopping Cart</p>
      </div>
      <div class="line"></div>
      <div class="step text-center mx-3">
        <a href="checkout.php"
          class="circle <?= basename($_SERVER['PHP_SELF']) == 'checkout.php' ? 'active' : '' ?>">2</a>
        <p class="mt-2 mb-0">Checkout</p>
      </div>
      <div class="line"></div>
      <div class="step text-center mx-3">
        <span class="circle <?= basename($_SERVER['PHP_SELF']) == 'order_complete.php' ? 'active' : '' ?>">3</span>
        <p class="mt-2 mb-0">Complete</p>
      </div>
    </div>
  </div>


  <h2 class="section-title">Your Shopping Cart</h2>

  <?php if (count($cartItems) > 0): ?>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-light">
          <tr>
            <th>Product</th>
            <th class="text-center">Price</th>
            <th class="text-center">Quantity</th>
            <th class="text-center">Total</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cartItems as $item): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <img src="<?= BASE_URL . 'assets/images/products/' . htmlspecialchars($item['images']) ?>"
                    alt="<?= htmlspecialchars($item['name']) ?>" class="img-thumbnail me-3"
                    style="width:80px; height:80px; object-fit:cover;">
                  <span class="fw-bold"><?= htmlspecialchars($item['name']) ?></span>
                </div>
              </td>
              <td class="text-center">₹<?= number_format($item['price'], 2) ?></td>
              <td class="text-center">
                <input type="number" class="form-control text-center quantity-input" data-cart-id="<?= $item['cart_id'] ?>"
                  value="<?= $item['quantity'] ?>" min="1" style="width:70px; display:inline-block;">

              </td>
              <td class="text-center fw-bold">₹<?= number_format($item['total'], 2) ?></td>
              <td class="text-center">
                <a href="remove_cart.php?id=<?= $item['cart_id'] ?>" class="btn btn-sm btn-danger">
                  <i class="bi bi-trash"></i> Remove
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Cart Summary -->
    <div
      class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 p-3 bg-white rounded shadow-sm">
      <h4 class="fw-bold mb-3 mb-md-0">Grand Total: <span
          class="text-primary">₹<?= number_format($grandTotal, 2) ?></span></h4>
      <a href="checkout.php" class="btn btn-cta">Proceed to Checkout</a>
    </div>

  <?php else: ?>
    <div class="alert alert-info text-center">
      Your cart is empty. <a href="products.php" class="btn btn-primary ms-2">Shop Now</a>
    </div>
  <?php endif; ?>
</div>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".quantity-input").forEach(input => {
      input.addEventListener("change", function () {
        const cartId = this.dataset.cartId;
        const newQty = this.value;

        fetch("update_cart.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
          body: `cart_id=${cartId}&quantity=${newQty}`
        })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              // Reload to update totals (or you can update totals dynamically instead)
              location.reload();
            } else {
              alert("Failed to update cart. Please try again.");
            }
          })
          .catch(err => console.error("Error:", err));
      });
    });
  });
</script>


<?php include("includes/footer.php"); ?>