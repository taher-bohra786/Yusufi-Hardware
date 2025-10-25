<?php
// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Always load DB + constants first
include 'config/db.php';
include 'user/includes/navbar.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yusufi Hardware - Home</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #0A3D62;
            --secondary: #74B9FF;
            --accent: #2F3542;
            --neutral: #F1F2F6;
            --cta: #E17055;
        }

        body {
            background-color: var(--neutral);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-section {
            background: linear-gradient(rgba(10, 61, 98, 0.8), rgba(10, 61, 98, 0.8)),
                url('assets/images/hero-bg.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 4rem 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .section-title {
            color: var(--primary);
            border-bottom: 2px solid var(--cta);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="home-page">
    <!-- Main Container -->
    <main class="container-fluid px-0">
        <div class="container mb-4">
            <?php include 'user/includes/sidebar.php'; ?>
        </div>
        <?php include 'user/includes/header.php'; ?>
        <!-- Hero Section -->
        <section class="hero-section my-2">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <h1 class="display-4 fw-bold">Quality Hardware Solutions</h1>
                        <p class="lead">Your trusted partner for all hardware needs since 1985</p>
                        <a href="user/products.php" class="btn btn-cta btn-lg mt-3">
                            Shop Now <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                    <div class="col-md-6 text-center mt-4 mt-md-0">
                        <img src="assets/images/tools-hero.png" alt="Hardware Tools" class="img-fluid"
                            style="max-height: 300px;">
                    </div>
                </div>
            </div>
        </section>
        

        <!-- Promotional Banner -->
        <!-- <section class="container mb-5">
            <div class="bg-primary text-white rounded-3 p-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-3">Summer Sale - Up to 30% Off!</h2>
                        <p class="mb-4">Limited time offer on selected hardware items. Don't miss out on these amazing
                            deals.</p>
                        <a href="sale.php" class="btn btn-light btn-lg">Explore Deals</a>
                    </div>
                    <div class="col-md-4 text-center">
                        <img src="assets/images/sale-banner.png" alt="Summer Sale" class="img-fluid"
                            style="max-height: 200px;">
                    </div>
                </div>
            </div>
        </section> -->


        <!-- Categories Carousel -->
        <section class="container mb-5">
            <?php include 'user/includes/categories-carousel.php'; ?>
        </section>

        <!-- Featured Categories -->
        <section class="container mb-5">
            <h2 class="section-title">Shop by Category</h2>
            <?php include 'user/includes/categories.php'; ?>
        </section>

        <!-- Featured Products -->
        <section class="container mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="user/products.php" class="btn btn-outline-primary">View All <i
                        class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <?php include 'user/includes/product-widgets.php'; ?>
        </section>
    </main>

    <!-- Footer -->
    <?php include 'user/includes/footer.php'; ?>    
    
</body>

</html>