<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . "/../config/db.php";

// Set page for sidebar highlight
$page = 'order_report';

// Fetch all orders with user info (if available)
$query = "
    SELECT o.*, u.name AS user_name 
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.user_id
    ORDER BY o.order_id DESC
";
$orders = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Report</title>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Page Content -->
    <main class="main-content p-3 w-100">
        <div class="d-flex justify-content-between mb-3">
            <h3>Order Report</h3>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <table id="orderReportTable" class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Total Items</th>
                            <th>Total Amount (₹)</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $orders->fetch_assoc()): ?>
                            <?php
                            // Get item count
                            $itemCountResult = $conn->query("SELECT COUNT(*) as cnt FROM order_items WHERE order_id={$order['order_id']}");
                            $itemCount = $itemCountResult->fetch_assoc()['cnt'];

                            // Status badge
                            $status = $order['order_status'];
                            $badge = match($status) {
                                'Pending' => 'bg-warning text-dark',
                                'Processing' => 'bg-info text-dark',
                                'Shipped' => 'bg-primary',
                                'Delivered' => 'bg-success',
                                'Cancelled' => 'bg-danger',
                                'Refunded' => 'bg-dark',
                                default => 'bg-secondary'
                            };
                            ?>
                            <tr>
                                <td><?= $order['order_id'] ?></td>
                                <td><?= htmlspecialchars($order['user_name'] ?? 'Guest') ?></td>
                                <td><?= $itemCount ?></td>
                                <td>₹<?= number_format($order['total_amount'], 2) ?></td>
                                <td><span class="badge <?= $badge ?>"><?= $status ?></span></td>
                                <td><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#orderModal<?= $order['order_id'] ?>">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal for order details -->
                            <div class="modal fade" id="orderModal<?= $order['order_id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Order #<?= $order['order_id'] ?> Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <h6>User: <?= htmlspecialchars($order['user_name'] ?? 'Guest') ?></h6>
                                            <p><strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Qty</th>
                                                        <th>Price</th>
                                                        <th>Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $items = $conn->query("
                                                        SELECT oi.*, p.name AS product_name 
                                                        FROM order_items oi
                                                        LEFT JOIN products p ON oi.product_id = p.product_id
                                                        WHERE oi.order_id = {$order['order_id']}
                                                    ");
                                                    $total = 0;
                                                    while ($item = $items->fetch_assoc()):
                                                        $subtotal = $item['quantity'] * $item['price'];
                                                        $total += $subtotal;
                                                    ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                                                            <td><?= $item['quantity'] ?></td>
                                                            <td>₹<?= number_format($item['price'], 2) ?></td>
                                                            <td>₹<?= number_format($subtotal, 2) ?></td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="3" class="text-end">Grand Total:</th>
                                                        <th>₹<?= number_format($total, 2) ?></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            $('#orderReportTable').DataTable();
        });
    </script>
</body>
</html>
