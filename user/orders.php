<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
require_once("../config/db.php");
include("includes/sidebar.php");
include("includes/navbar.php");

$user_id = $_SESSION['user_id'] ?? 0;

// Fetch all orders for the user
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?> 
<!-- css for progress checker only -->
<style>
  .order-tracker .circle {
  width: 40px;
  height: 40px;
  line-height: 40px;
  border-radius: 50%;
  background: #ccc;
  color: #fff;
  margin: auto;
  font-weight: bold;
}
.order-tracker .circle.active {
  background: var(--primary);
}
.order-tracker .line {
  flex: 1;
  height: 4px;
  background: #ccc;
  margin-top: 18px;
}
.order-tracker .line.active {
  background: var(--primary);
}

</style>

<div class="container py-5">
  <h2 class="section-title">My Orders</h2>

  <?php if ($orders->num_rows > 0): ?>
    <div class="accordion" id="ordersAccordion">
      <?php while ($order = $orders->fetch_assoc()): ?>
        <?php
        // Fetch order items
        $items_sql = "SELECT oi.*, p.name, p.images 
                      FROM order_items oi 
                      JOIN products p ON oi.product_id = p.product_id
                      WHERE oi.order_id = ?";
        $items_stmt = $conn->prepare($items_sql);
        $items_stmt->bind_param("i", $order['order_id']);
        $items_stmt->execute();
        $items = $items_stmt->get_result();
        ?>

        <div class="accordion-item mb-3">
          <h2 class="accordion-header" id="heading<?= $order['order_id'] ?>">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#collapse<?= $order['order_id'] ?>" aria-expanded="false">
              Order #<?= $order['order_id'] ?> -
              <span class="ms-2 badge order-status-<?= strtolower(str_replace(' ', '-', $order['order_status'])) ?>">
                <?= $order['order_status'] ?>
              </span>
              <span class="ms-auto">Placed on <?= date("d M Y, h:i A", strtotime($order['created_at'])) ?></span>
            </button>
          </h2>
          <div id="collapse<?= $order['order_id'] ?>" class="accordion-collapse collapse" data-bs-parent="#ordersAccordion">
            <div class="accordion-body">

              <!-- Progress Tracker -->
              <div class="order-tracker my-4">
                <div class="d-flex justify-content-between text-center">
                  <?php
                  $steps = ['Pending', 'Processing', 'Shipped', 'Delivered'];
                  foreach ($steps as $index => $step):
                    $isActive = array_search($order['order_status'], $steps) >= $index;
                    ?>
                    <div class="flex-fill">
                      <div class="circle <?= $isActive ? 'active' : '' ?>"><?= $index + 1 ?></div>
                      <p class="mt-2 mb-0"><?= $step ?></p>
                    </div>
                    <?php if ($index < count($steps) - 1): ?>
                      <div class="line <?= $isActive ? 'active' : '' ?>"></div>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              </div>



              <!-- Order Items -->
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $subTotal = 0; ?>
                  <?php while ($item = $items->fetch_assoc()): ?>
                    <?php $lineTotal = $item['price'] * $item['quantity']; ?>
                    <?php $subTotal += $lineTotal; ?>
                    <tr>
                      <td width="80">
                        <img src="<?= BASE_URL . 'assets/images/products/' . htmlspecialchars($item['images']) ?>"
                          alt="<?= htmlspecialchars($item['name']) ?>" class="img-fluid rounded" style="max-height:60px;">
                      </td>
                      <td><?= htmlspecialchars($item['name']) ?></td>
                      <td>₹<?= number_format($item['price'], 2) ?></td>
                      <td><?= $item['quantity'] ?></td>
                      <td>₹<?= number_format($lineTotal, 2) ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>

              <!-- Summary -->
              <div class="text-end fw-bold">
                Grand Total: ₹<?= number_format($order['total_amount'], 2) ?>
              </div>

            </div>
          </div>
        </div>

      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">You haven’t placed any orders yet.</div>
  <?php endif; ?>
</div>

<?php include("includes/footer.php"); ?>