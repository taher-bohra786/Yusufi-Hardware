<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once("../config/db.php");
include("includes/sidebar.php");
include("includes/navbar.php");

$user_id = $_SESSION['user_id'] ?? 0;

// 🟢 Fetch user info for autofill
$userData = [
  'name' => '',
  'email' => '',
  'phone' => '',
  'address' => ''
];

if ($user_id > 0) {
  $userQuery = "SELECT name, email, phone, address,city,pincode FROM users WHERE user_id = ?";
  $stmtUser = $conn->prepare($userQuery);
  $stmtUser->bind_param("i", $user_id);
  $stmtUser->execute();
  $resultUser = $stmtUser->get_result();
  if ($resultUser->num_rows > 0) {
    $userData = $resultUser->fetch_assoc();
  }
  $stmtUser->close();
}

// Fetch cart items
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

  <h2 class="section-title">Checkout</h2>

  <?php if (count($cartItems) > 0): ?>
    <div class="row g-4">

      <!-- Billing Details -->
      <div class="col-md-7">
        <div class="card p-4">
          <h5 class="mb-3">Billing Information</h5>
          <form method="post" action="process_checkout.php">
            <div class="mb-3">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($userData['name']) ?>"
                required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($userData['email']) ?>"
                required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($userData['phone']) ?>"
                required>
            </div>
            <div class="mb-3">
              <label class="form-label">Address</label>
              <textarea name="address" class="form-control" rows="3"
                required><?= htmlspecialchars($userData['address']) ?></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">City</label>
              <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($userData['city'] ?? '') ?>"
                required>
            </div>
            <div class="mb-3">
              <label class="form-label">Pincode</label>
              <input type="text" name="pincode" class="form-control"
                value="<?= htmlspecialchars($userData['pincode'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Payment Method</label>
              <select name="payment_method" class="form-select" required>
                <option value="COD">Cash on Delivery</option>
                <option value="Card">Credit/Debit Card</option>
                <option value="UPI">UPI</option>
              </select>
            </div>
            <button type="submit" class="btn btn-cta btn-lg w-100">Place Order</button>
          </form>

        </div>
      </div>

      <!-- Order Summary -->
      <div class="col-md-5">
        <div class="card p-4">
          <h5 class="mb-3">Order Summary</h5>
          <ul class="list-group list-group-flush">
            <?php foreach ($cartItems as $item): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?>
                <span>₹<?= number_format($item['total'], 2) ?></span>
              </li>
            <?php endforeach; ?>
            <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
              Total
              <span>₹<?= number_format($grandTotal, 2) ?></span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">Your cart is empty.</div>
  <?php endif; ?>
</div>

<?php include("includes/footer.php"); ?>