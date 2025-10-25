<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../config/db.php";

$page = 'customers';

include 'includes/navbar.php';
include 'includes/sidebar.php';

// Fetch all users (customers)
$customers = $conn->query("
    SELECT user_id, name, email, phone, image, created_at , address , city, state, pincode
    FROM users 
    ORDER BY user_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers</title>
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
                <h3>Customers</h3>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table id="customersTable" class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Registered At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $counter = 1;
                             while ($c = $customers->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $counter++ ?></td>
                                    <td>
                                        <img src="../assets/images/<?= htmlspecialchars($c['image'] ?: 'default-user.png') ?>"
                                            alt="Customer" width="40" height="40" class="rounded-circle border">
                                        <?= htmlspecialchars($c['name']) ?>
                                    </td>
                                    <td><?= htmlspecialchars($c['email']) ?></td>
                                    <td><?= htmlspecialchars($c['phone']) ?></td>
                                    <td><?= htmlspecialchars($c['created_at'] ?? '—') ?></td>
                                    <td>
                                        <!-- View Button -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#viewCustomer<?= $c['user_id'] ?>">
                                            <i class="fa fa-eye"></i>
                                        </button>

                                        <!-- Edit Button -->
                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                            data-bs-target="#editCustomer<?= $c['user_id'] ?>">
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <form method="POST" action="delete_users.php" style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                            <input type="hidden" name="user_id" value="<?= $c['user_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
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
    // Reset pointer for modals
    $customers->data_seek(0);
    while ($c = $customers->fetch_assoc()):
        $orders = $conn->query("
            SELECT o.order_id, o.total_amount, o.order_status, o.created_at 
            FROM orders o 
            WHERE o.user_id = {$c['user_id']}
            ORDER BY o.order_id DESC
        ");
        ?>
        <!-- Customer View Modal -->
        <div class="modal fade" id="viewCustomer<?= $c['user_id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Customer Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex align-items-center mb-3">
                            <img src="../assets/images/<?= htmlspecialchars($c['image'] ?: 'default-user.png') ?>" width="80"
                                height="80" class="rounded-circle border me-3">
                            <div>
                                <h5><?= htmlspecialchars($c['name']) ?></h5>
                                <p class="mb-0"><strong>Email:</strong> <?= htmlspecialchars($c['email']) ?></p>
                                <p class="mb-0"><strong>Phone:</strong> <?= htmlspecialchars($c['phone']) ?></p>
                                <p class="mb-0"><strong>Address:</strong> <?= htmlspecialchars($c['address'] . ', ' . $c['city'] . ', ' . $c['state'] . ' - ' . $c['pincode']) ?></p>
                            </div>
                        </div>

                        <hr>
                        <h6>Order History</h6>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($orders->num_rows > 0): ?>
                                    <?php while ($o = $orders->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $o['order_id'] ?></td>
                                            <td>₹<?= number_format($o['total_amount'], 2) ?></td>
                                            <td>
                                                <span class="badge bg-secondary"><?= htmlspecialchars($o['order_status']) ?></span>
                                            </td>
                                            <td><?= $o['created_at'] ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No orders found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Edit Customer Modal -->
        <div class="modal fade" id="editCustomer<?= $c['user_id'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="edit_users.php" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Customer #<?= $c['user_id'] ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="user_id" value="<?= $c['user_id'] ?>">

                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" value="<?= htmlspecialchars($c['name']) ?>"
                                    class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($c['email']) ?>"
                                    class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars($c['phone']) ?>"
                                    class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Profile Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="update" class="btn btn-success">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php endwhile; ?>

    <script>
        $(document).ready(function () {
            $('#customersTable').DataTable();
        });
    </script>
</body>

</html>