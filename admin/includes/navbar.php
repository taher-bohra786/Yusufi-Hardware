<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';
$initials = strtoupper(substr($adminName, 0, 2));
?>

<!-- Admin Navbar -->
<nav class="navbar">
    <!-- Left: Website Name -->
    <a class="navbar-brand" href="index.php">
        Yusufi Hardware
    </a>

    <!-- Right: User Info -->
    <div class="navbar-user">
        <!-- Avatar -->
        <div class="user-avatar">
            <?= $initials ?>
        </div>

        <!-- Name -->
        <span class="user-name"><?= htmlspecialchars($adminName) ?></span>

        <!-- Logout -->
        <a href="logout.php" class="logout-link">
            Logout
        </a>
    </div>
</nav>