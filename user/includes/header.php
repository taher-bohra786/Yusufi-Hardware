<!-- hero-carousel.php -->
  <style>
    .carousel-item img {
      object-fit: cover;
      height: 65vh;
    }
    .carousel-caption {
      bottom: 20%;
    }
    .carousel-caption h1 {
      font-weight: 800;
      font-size: 3rem;
      text-shadow: 2px 2px 8px rgba(0,0,0,.6);
    }
    .carousel-caption p {
      font-size: 1.2rem;
      margin-top: .5rem;
    }
    .btn-hero {
      border: 2px solid #fff;
      padding: .7rem 1.5rem;
      font-weight: 700;
      border-radius: .3rem;
      background: transparent;
      color: #fff;
      margin-top: 1rem;
      transition: .3s;
    }
    .btn-hero:hover {
      background: #E17055; /* your CTA color */
      border-color: #E17055;
      color: #fff;
    }
  </style>


<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1504215680853-026ed2a45def?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Tools">
      <div class="carousel-caption text-center">
        <h1>ON TIME ! ON BUDGET ! GUARANTEED TO LAST</h1>
        <p>10% off on all your orders !!</p>
        <a href="products.php" class="btn-hero">SHOP NOW</a>
      </div>
    </div>
    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1605647540924-dcb33e27c8d1?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Hardware">
      <div class="carousel-caption text-center">
        <h1>QUALITY HARDWARE TOOLS</h1>
        <p>Best prices, top brands, quick delivery</p>
        <a href="products.php" class="btn-hero">SHOP NOW</a>
      </div>
    </div>
    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1604145559206-6cf5b0b0aa53?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Workshop">
      <div class="carousel-caption text-center">
        <h1>BUILD WITH CONFIDENCE</h1>
        <p>Durable tools for every project</p>
        <a href="products.php" class="btn-hero">SHOP NOW</a>
      </div>
    </div>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
