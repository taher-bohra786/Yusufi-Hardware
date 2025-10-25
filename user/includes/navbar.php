<?php include 'sidebar.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$cartCount = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($cartCount);
    $stmt->fetch();
    $stmt->close();
    $cartCount = $cartCount ?: 0; // fallback to 0 if null
} else if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += isset($item['quantity']) ? intval($item['quantity']) : 1;
    }
}

// Refresh profile image from DB if available so navbar shows updated image immediately
if (isset($_SESSION['user_id']) && isset($conn)) {
    $uid = intval($_SESSION['user_id']);
    $img_stmt = $conn->prepare("SELECT image FROM users WHERE user_id = ? LIMIT 1");
    if ($img_stmt) {
        $img_stmt->bind_param("i", $uid);
        $img_stmt->execute();
        $img_stmt->bind_result($dbImage);
        if ($img_stmt->fetch()) {
            $dbImage = $dbImage ?: 'default.png';
            // If DB image differs from session, update and set timestamp to bust cache
            if (!isset($_SESSION['image']) || $_SESSION['image'] !== $dbImage) {
                $_SESSION['image'] = $dbImage;
                $_SESSION['image_ts'] = time();
            } elseif (!isset($_SESSION['image_ts'])) {
                $_SESSION['image_ts'] = time();
            }
        }
        $img_stmt->close();
    }
}

// Ensure defaults
$profileImage = htmlspecialchars($_SESSION['image'] ?? 'default.png');
$profileImageTs = intval($_SESSION['image_ts'] ?? 0);
$profileImageUrl = UPLOADS_URL . $profileImage . ($profileImageTs ? "?v={$profileImageTs}" : '');
?>


<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
<style>
    .cart-badge.animate {
        animation: bump 0.4s;
    }

    @keyframes bump {
        0% {
            transform: scale(1);
        }

        20% {
            transform: scale(1.3);
        }

        50% {
            transform: scale(0.95);
        }

        100% {
            transform: scale(1);
        }
    }
</style>



<!-- ===== Top White Bar ===== -->
<nav class="topbar">
    <div class="container-xxl">
        <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-2">

            <!-- Left: Logo + Brand -->
            <a class="d-flex align-items-center text-decoration-none" href="<?= BASE_URL ?>index.php">
                <img class="brand-logo" src="<?= BASE_URL ?>assets/images/logo.png" alt="Hardware Shack">
                <span class="h4 mb-0 brand-text">YUSUFI HARDWARE</span>
            </a>

            <!-- Center: Category + Search -->
            <form class="search-wrap d-flex" role="search" action="search.php" method="get">
                <!-- Hamburger for sidebar -->
                <button class="btn btn-outline-secondary me-2" type="button" id="sidebarToggle">
                    <i class="fa fa-bars"></i>
                </button>

                <div class="input-group w-100">
                    <!-- Category dropdown (static demo options - wire up dynamically later) -->
                    <button class="btn btn-cat dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        All
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault();">All</a></li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault();">Safety</a></li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault();">Ropes</a></li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault();">Mix Hardware</a>
                        </li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault();">Wire Mesh</a></li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault();">Bitumen products</a>
                        </li>
                        <li><a class="dropdown-item" href="#" onclick="event.preventDefault();">Wooden Handel</a>
                        </li>
                    </ul>

                    <input name="q" class="form-control search-input" type="search" placeholder="Search..."
                        aria-label="Search">
                    <button class="btn btn-search" type="submit" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>

            <!-- Right: Auth + Cart -->
            <div class="d-flex align-items-center gap-2">
                <?php if (isset($_SESSION['name'])): ?>
                    <div class="dropdown">
                        <button
                            class="btn dropdown-toggle d-flex align-items-center fw-bold text-primary border-0 bg-transparent p-0"
                            type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Hi <?= htmlspecialchars(explode(' ', $_SESSION['name'])[0]) ?>!
                            <img src="<?= $profileImageUrl ?>" alt="Profile"
                                style="width:32px;height:32px;border-radius:50%;margin-left:8px;border:2px solid var(--primary);">
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="profileDropdown">
                            <li>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="<?= BASE_URL ?>user/edit_profile.php">
                                    <i class="fa-solid fa-user-pen me-2"></i> Edit Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="<?= BASE_URL ?>user/orders.php">
                                    <i class="fa-solid fa-box me-2"></i> My Orders
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center text-danger"
                                    href="<?= BASE_URL ?>user/logout.php">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>user/login.php" class="btn btn-cta">LOGIN / REGISTER</a>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>user/cart.php" class="btn btn-cta">
                    <i class="fa-solid fa-cart-shopping"></i>
                    CART
                    <span class="cart-badge"><?= $cartCount ?></span>
                </a>
            </div>

        </div>
    </div>
</nav>

<!-- ===== Main Menu (Primary) ===== -->
<nav class="navbar navbar-expand-lg navbar-dark mainmenu">
    <div class="container-xxl">
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
            aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="mainMenu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php">HOME</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">SHOP</a></li>
                <li class="nav-item"><a class="nav-link" href="#">SAFETY</a></li>
                <li class="nav-item"><a class="nav-link" href="#">ROPES</a></li>
                <li class="nav-item"><a class="nav-link" href="#">MIX HARDWARE</a></li>
                <li class="nav-item"><a class="nav-link" href="#">WIRE MESH</a></li>
                <li class="nav-item"><a class="nav-link" href="#">BITUMEN PRODUCTS</a></li>
                <li class="nav-item"><a class="nav-link" href="#">WOODEN HANDEL</a></li>
                <li class="nav-item"><a class="nav-link" href="tracking.php">TRACKING</a></li>
            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sidebar = document.getElementById("sidebar");
        const sidebarToggle = document.getElementById("sidebarToggle");
        const closeSidebar = document.getElementById("closeSidebar");

        sidebarToggle.addEventListener("click", function () {
            sidebar.classList.toggle("active");
        });

        closeSidebar.addEventListener("click", function () {
            sidebar.classList.remove("active");
        });
    });
    const badge = document.querySelector('.cart-badge');
    if (badge) {
        badge.classList.add('animate');
        setTimeout(() => badge.classList.remove('animate'), 400);
    }
</script>