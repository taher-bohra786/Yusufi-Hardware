<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

$page = 'orders';

// ✅ Handle updates before HTML or includes
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['order_status']);
    $conn->query("UPDATE orders SET order_status='$status' WHERE order_id=$order_id");
    header("Location: orders.php");
    exit();
}

// ✅ Only include UI after all logic
include 'includes/navbar.php';
include 'includes/sidebar.php';


// Fetch all orders with user info
$orders = $conn->query("
    SELECT o.*, u.name AS user_name 
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    ORDER BY o.order_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
</head>
<body>
    <!-- Mobile Toggle Button -->
    <div class="sidebar-toggle" id="sidebarToggle">
        <i class='bx bx-menu'></i>
    </div>

    <!-- Overlay for mobile when sidebar is open -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Main Content -->
        <main class="main-content p-3 w-100">
            <div class="d-flex justify-content-between mb-3">
                <h3>Orders</h3>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table id="ordersTable" class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $orders->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $order['order_id'] ?></td>
                                    <td><?= htmlspecialchars($order['user_name']) ?></td>
                                    <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                                    <td>
                                        <span class="badge order-status-<?= strtolower(str_replace(' ', '-', $order['order_status'])) ?>">
                                            <?= htmlspecialchars($order['order_status']) ?>
                                        </span>
                                    </td>
                                    <td><?= $order['created_at'] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewModal<?= $order['order_id'] ?>">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <?php
    // Reset pointer to generate modals
    $orders->data_seek(0);
    while ($order = $orders->fetch_assoc()):
        $items = $conn->query("
            SELECT oi.*, p.name AS product_name 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.product_id
            WHERE oi.order_id = {$order['order_id']}
        ");
        $statuses = $conn->query("SELECT * FROM order_status WHERE is_active = 1");
    ?>
    <!-- View Modal -->
    <div class="modal fade" id="viewModal<?= $order['order_id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="post" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order #<?= $order['order_id'] ?> Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>User:</strong> <?= htmlspecialchars($order['user_name']) ?></p>
                    <p><strong>Total Amount:</strong> ₹<?= number_format($order['total_amount'], 2) ?></p>
                    <p><strong>Order Date:</strong> <?= $order['created_at'] ?></p>

                    <hr>
                    <h6>Ordered Items</h6>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = $items->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td>₹<?= number_format($item['price'], 2) ?></td>
                                    <td>₹<?= number_format($item['quantity'] * $item['price'], 2) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <div class="mt-3">
                        <label class="form-label">Update Order Status</label>
                        <select name="order_status" class="form-select">
                            <?php while ($s = $statuses->fetch_assoc()): ?>
                                <option value="<?= htmlspecialchars($s['status_name']) ?>" 
                                    <?= $order['order_status'] == $s['status_name'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($s['status_name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="update_status" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    <?php endwhile; ?>

    <script>
        $(document).ready(function () {
            $('#ordersTable').DataTable();
        });
    </script>
</body>
</html>
