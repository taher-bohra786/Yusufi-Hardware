<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yusufi Hardware - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>admin/includes/sidebar/style.css">

</head>

<body>
    <!-- Navbar -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Mobile Toggle Button -->
    <div class="sidebar-toggle" id="sidebarToggle">
        <i class='bx bx-menu'></i>
    </div>

    <!-- Overlay for mobile when sidebar is open -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">Dashboard Overview</h3>
                <span class="text-muted"><?php echo date('l, F j, Y'); ?></span>
            </div>

            <!-- Stats Cards Row -->
            <div class="row mb-4">
                <?php
                // Get total products
                $product_query = $conn->query("SELECT COUNT(*) as total FROM products");
                $product_data = $product_query->fetch_assoc();

                // Get total categories
                $category_query = $conn->query("SELECT COUNT(*) as total FROM categories WHERE status = 1");
                $category_data = $category_query->fetch_assoc();

                // Get total users
                $user_query = $conn->query("SELECT COUNT(*) as total FROM users");
                $user_data = $user_query->fetch_assoc();

                // Get total orders
                $order_query = $conn->query("SELECT COUNT(*) as total FROM orders");
                $order_data = $order_query->fetch_assoc();

                // Get total revenue
                $revenue_query = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE order_status = 'Delivered'");
                $revenue_data = $revenue_query->fetch_assoc();
                $total_revenue = $revenue_data['total'] ? $revenue_data['total'] : 0;

                // Get pending orders
                $pending_query = $conn->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'Pending'");
                $pending_data = $pending_query->fetch_assoc();
                ?>

                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div class="stat-value"><?php echo $product_data['total']; ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div class="stat-value"><?php echo $category_data['total']; ?></div>
                        <div class="stat-label">Product Categories</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-value"><?php echo $user_data['total']; ?></div>
                        <div class="stat-label">Registered Users</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-value"><?php echo $order_data['total']; ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-value">₹<?php echo number_format($total_revenue, 2); ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-value"><?php echo $pending_data['total']; ?></div>
                        <div class="stat-label">Pending Orders</div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row mb-4">
                <div class="col-lg-8 mb-3">
                    <div class="chart-container">
                        <h5 class="chart-title">Sales Overview</h5>
                        <canvas id="salesChart" height="250"></canvas>
                    </div>
                </div>

                <div class="col-lg-4 mb-3">
                    <div class="chart-container">
                        <h5 class="chart-title">Order Status Distribution</h5>
                        <canvas id="orderStatusChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            <!-- Additional Charts Row -->
            <div class="row mb-4">
                <div class="col-lg-6 mb-3">
                    <div class="chart-container">
                        <h5 class="chart-title">Top Selling Categories</h5>
                        <canvas id="categoryChart" height="250"></canvas>
                    </div>
                </div>

                <div class="col-lg-6 mb-3">
                    <div class="chart-container">
                        <h5 class="chart-title">Monthly Revenue Trend</h5>
                        <canvas id="revenueChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Orders & Products -->
            <div class="row">
                <div class="col-lg-6 mb-3">
                    <div class="recent-table">
                        <h5 class="chart-title">Recent Orders</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recent_orders = $conn->query("
                                        SELECT o.order_id, o.total_amount, o.order_status, u.name 
                                        FROM orders o 
                                        LEFT JOIN users u ON o.user_id = u.user_id 
                                        ORDER BY o.created_at DESC 
                                        LIMIT 5
                                    ");

                                    if ($recent_orders->num_rows > 0) {
                                        while ($order = $recent_orders->fetch_assoc()) {
                                            $status_class = 'status-' . strtolower($order['order_status']);
                                            echo "
                                            <tr>
                                                <td>#{$order['order_id']}</td>
                                                <td>{$order['name']}</td>
                                                <td>₹{$order['total_amount']}</td>
                                                <td><span class='status-badge $status_class'>{$order['order_status']}</span></td>
                                            </tr>
                                            ";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center'>No orders found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-3">
                    <div class="recent-table">
                        <h5 class="chart-title">Recently Added Products</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recent_products = $conn->query("
                                        SELECT p.name, p.price, c.category_name 
                                        FROM products p 
                                        LEFT JOIN categories c ON p.category_id = c.category_id 
                                        ORDER BY p.product_id DESC 
                                        LIMIT 5
                                    ");

                                    if ($recent_products->num_rows > 0) {
                                        while ($product = $recent_products->fetch_assoc()) {
                                            echo "
                                            <tr>
                                                <td>{$product['name']}</td>
                                                <td>{$product['category_name']}</td>
                                                <td>₹{$product['price']}</td>
                                            </tr>
                                            ";
                                        }
                                    } else {
                                        echo "<tr><td colspan='3' class='text-center'>No products found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>admin/includes/sidebar/script.js"></script>

    <script>
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Sales (₹)',
                    data: [12000, 19000, 15000, 25000, 22000, 30000, 28000, 35000, 32000, 40000, 38000, 45000],
                    backgroundColor: 'rgba(116, 185, 255, 0.2)',
                    borderColor: 'rgba(116, 185, 255, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Order Status Chart
        const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
        const orderStatusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Processing', 'Pending', 'Shipped', 'Cancelled','Refunded'],
                datasets: [{
                    data: [45, 20, 15, 15, 5],
                    backgroundColor: [
                        '#55efc4',
                        '#81ecec',
                        '#ffeaa7',
                        '#74b9ff',
                        '#fab1a0'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                },
                cutout: '70%'
            }
        });

        // Category Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryChart = new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: ['Safety', 'Ropes', 'Mix Hardware'],
                datasets: [{
                    label: 'Products Sold',
                    data: [65, 59, 80],
                    backgroundColor: [
                        'rgba(116, 185, 255, 0.7)',
                        'rgba(10, 61, 98, 0.7)',
                        'rgba(47, 53, 66, 0.7)'
                    ],
                    borderColor: [
                        'rgba(116, 185, 255, 1)',
                        'rgba(10, 61, 98, 1)',
                        'rgba(47, 53, 66, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue (₹)',
                    data: [25000, 32000, 28000, 40000, 35000, 45000],
                    backgroundColor: 'rgba(225, 112, 85, 0.2)',
                    borderColor: 'rgba(225, 112, 85, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>