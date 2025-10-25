<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once("../config/db.php");

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET['order_id'])) {
  header("Location: orders.php");
  exit;
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

// Fetch order details
$order_sql = "SELECT * FROM orders WHERE order_id=? AND user_id=?";
$stmt = $conn->prepare($order_sql);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
  header("Location: orders.php");
  exit;
}

// Fetch order items
$items_sql = "SELECT oi.*, p.name, p.images 
              FROM order_items oi 
              JOIN products p ON oi.product_id = p.product_id 
              WHERE oi.order_id=?";
$item_stmt = $conn->prepare($items_sql);
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Complete - Yusufi Hardware</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>

<body>

  <?php include "includes/navbar.php"; ?>
  <?php include "includes/sidebar.php"; ?>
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


  <div class="container py-5">
    <div class="text-center mb-5">
      <i class="fa fa-check-circle text-success" style="font-size:4rem;"></i>
      <h2 class="mt-3">Thank you! Your order has been placed 🎉</h2>
      <p class="lead">Order #<?= htmlspecialchars($order['order_id']) ?> has been successfully placed.</p>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Order Summary</h5>
      </div>
      <div class="card-body">
        <table class="table table-bordered align-middle">
          <thead>
            <tr>
              <th>Product</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $items->fetch_assoc()): ?>
              <tr>
                <td>
                  <img src="<?= BASE_URL ?>assets/images/products/<?= htmlspecialchars($row['images']) ?>"
                    alt="<?= htmlspecialchars($row['name']) ?>"
                    style="width:60px;height:60px;object-fit:cover;border-radius:6px;">
                  <?= htmlspecialchars($row['name']) ?>
                </td>
                <td><?= $row['quantity'] ?></td>
                <td>₹<?= number_format($row['price'], 2) ?></td>
                <td>₹<?= number_format($row['price'] * $row['quantity'], 2) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total</th>
              <th>₹<?= number_format($order['total_amount'], 2) ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="orders.php" class="btn btn-primary">View My Orders</a>
      <a href="products.php" class="btn btn-cta">Continue Shopping</a>
    </div>
  </div>

  <?php include "includes/footer.php"; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>