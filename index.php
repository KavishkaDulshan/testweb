<?php
$pageTitle = 'Home';
$activePage = 'home';
include 'includes/header.php';
?>

<section class="hero">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-7">
        <div class="hero-card">
          <p class="text-uppercase small fw-semibold text-danger mb-2">Contemporary Japanese Dining</p>
          <h1 class="mb-3">A calm place for sushi, ramen, and memorable evenings.</h1>
          <p class="mb-4">Sakura Table blends Japanese tradition with a modern, minimal atmosphere. From hand-cut sashimi to rich ramen broths, every dish is crafted with precision and balance.</p>
          <div class="d-flex flex-wrap gap-2">
            <a href="reservations.php" class="btn btn-brand px-4">Reserve Now</a>
            <a href="menu.php" class="btn btn-outline-dark px-4">View Menu</a>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <img class="hero-image" src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=900&q=80" alt="Sushi platter">
      </div>
    </div>
  </div>
</section>

<section class="section-pad pt-0">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4 reveal">
        <div class="feature-card h-100">
          <h3 class="h4 mb-2">Fresh Ingredients</h3>
          <p class="mb-0">Daily seafood, seasonal produce, and premium Japanese pantry selections.</p>
        </div>
      </div>
      <div class="col-md-4 reveal delay-1">
        <div class="feature-card h-100">
          <h3 class="h4 mb-2">Chef Curated</h3>
          <p class="mb-0">A balanced menu designed for both classic tastes and adventurous diners.</p>
        </div>
      </div>
      <div class="col-md-4 reveal delay-2">
        <div class="feature-card h-100">
          <h3 class="h4 mb-2">Warm Omotenashi</h3>
          <p class="mb-0">Quiet elegance and thoughtful service from welcome to final tea.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <h2 class="section-title">Signature Favorites</h2>
    <p class="section-lead mb-4">A quick look at dishes our guests come back for.</p>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3 reveal">
        <div class="panel h-100">
          <h3 class="h5">Salmon Nigiri Set</h3>
          <p class="small mb-1">Buttery salmon, hand-pressed rice, citrus soy.</p>
          <span class="menu-price">$16</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal delay-1">
        <div class="panel h-100">
          <h3 class="h5">Tonkotsu Ramen</h3>
          <p class="small mb-1">18-hour pork broth, chashu, egg, and spring onion.</p>
          <span class="menu-price">$18</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal delay-2">
        <div class="panel h-100">
          <h3 class="h5">Dragon Roll</h3>
          <p class="small mb-1">Eel, cucumber, avocado, sweet soy glaze.</p>
          <span class="menu-price">$19</span>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 reveal delay-3">
        <div class="panel h-100">
          <h3 class="h5">Matcha Cheesecake</h3>
          <p class="small mb-1">Velvety and earthy with toasted sesame crumble.</p>
          <span class="menu-price">$9</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-6 reveal">
        <div class="form-card h-100">
          <h2 class="section-title h1 mb-3">Opening Hours</h2>
          <ul class="list-unstyled mb-0">
            <li class="menu-item d-flex justify-content-between"><span>Monday - Thursday</span><strong>11:30 AM - 10:00 PM</strong></li>
            <li class="menu-item d-flex justify-content-between"><span>Friday - Saturday</span><strong>11:30 AM - 11:30 PM</strong></li>
            <li class="menu-item d-flex justify-content-between"><span>Sunday</span><strong>12:00 PM - 9:30 PM</strong></li>
          </ul>
        </div>
      </div>
      <div class="col-lg-6 reveal delay-1">
        <div class="form-card h-100 d-flex flex-column justify-content-center">
          <h2 class="section-title h1 mb-3">Ready for Dinner?</h2>
          <p class="mb-4">Reserve your table now and enjoy a serene Japanese dining experience in the heart of the city.</p>
          <a href="reservations.php" class="btn btn-brand align-self-start px-4">Book Your Table</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
