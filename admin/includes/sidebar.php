<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($adminName) . "&background=0D8ABC&color=fff";
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="<?= BASE_URL ?>admin/sidebar/style.css">
</head>
<!-- Sidebar -->
<nav class="sidebar" id="sidebar">
    <div class="menu_content">

        <!-- Dashboard -->
        <ul class="menu_items">
            <li class="item <?php if ($page == 'dashboard')
                echo 'active'; ?>">
                <a href="index.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-home-alt"></i></span>
                    <span class="navlink">Dashboard</span>
                </a>
            </li>
        </ul>

        <!-- Customers -->
        <ul class="menu_items">
            <li class="item <?php if ($page == 'users')
                echo 'active'; ?>">
                <a href="users.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bxs-user-account"></i></span>
                    <span class="navlink">Customers</span>
                </a>
            </li>
        </ul>

        <!-- Admin Settings -->
        <ul class="menu_items">
            <li class="item <?php if ($page == 'admin')
                echo 'active'; ?>">
                <a href="admin.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bxs-user-badge"></i></span>
                    <span class="navlink">Admin Users</span>
                </a>
            </li>
            <li class="item <?php if ($page == 'roles')
                echo 'active'; ?>">
                <a href="roles.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bxs-lock-alt"></i></span>
                    <span class="navlink">Roles</span>
                </a>
            </li>
        </ul>

        <!-- Orders -->
        <ul class="menu_items">
            <li class="item <?php if ($page == 'order')
                echo 'active'; ?>">
                <a href="orders.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-cart-alt"></i></span>
                    <span class="navlink">Orders</span>
                </a>
            </li>
            <li class="item <?php if ($page == 'category')
                echo 'active'; ?>">
                <a href="categories.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-category"></i></span>
                    <span class="navlink">Category</span>
                </a>
            </li>
            <li class="item <?php if ($page == 'products')
                echo 'active'; ?>">
                <a href="products.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-package"></i></span>
                    <span class="navlink">Products</span>
                </a>
            </li>
        </ul>

        <!-- Reports -->
        <ul class="menu_items">
            <li class="item <?php if ($page == 'order_report')
                echo 'active'; ?>">
                <a href="order_report.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-box"></i></span>
                    <span class="navlink">Order Report</span>
                </a>
            </li>
            <li class="item <?php if ($page == 'ledger')
                echo 'active'; ?>">
                <a href="user_ledger.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-book"></i></span>
                    <span class="navlink">Ledger Report</span>
                </a>
            </li>
        </ul>

        <!-- Settings -->
        <ul class="menu_items">
            <li class="item <?php if ($page == 'settings')
                echo 'active'; ?>">
                <a href="setting.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-cog"></i></span>
                    <span class="navlink">Settings</span>
                </a>
            </li>
            <li class="item <?php if ($page == 'change password')
                echo 'active'; ?>">
                <a href="change_pwd.php" class="nav_link">
                    <span class="navlink_icon"><i class="bx bx-lock-alt"></i></span>
                    <span class="navlink">Change Password</span>
                </a>
            </li>
            <li class="item">
                <a href="logout.php" class="nav_link text-danger">
                    <span class="navlink_icon"><i class="bx bx-log-out-circle"></i></span>
                    <span class="navlink">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= BASE_URL ?>admin/sidebar/script.js"></script>