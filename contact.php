<?php
$pageTitle = 'Contact';
$activePage = 'contact';

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sent = true;
}

include 'includes/header.php';
?>

<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5 reveal">
        <h1 class="section-title">Contact Us</h1>
        <p class="section-lead">Questions about bookings, events, or menu details? Send us a message.</p>

        <div class="panel mt-4">
          <h2 class="h5">Restaurant Details</h2>
          <p class="mb-1"><strong>Address:</strong> 18 Hanami Street, Downtown</p>
          <p class="mb-1"><strong>Phone:</strong> +1 (555) 347-8291</p>
          <p class="mb-1"><strong>Email:</strong> hello@sakuratable.com</p>
          <p class="mb-0"><strong>Hours:</strong> Mon-Sun, Lunch and Dinner</p>
        </div>
      </div>

      <div class="col-lg-7 reveal delay-1">
        <div class="form-card">
          <?php if ($sent): ?>
            <div class="alert alert-success" role="alert">
              Thank you for contacting us. We will reply as soon as possible.
            </div>
          <?php endif; ?>

          <form method="post" action="contact.php" class="row g-3" novalidate>
            <div class="col-md-6">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="col-md-6">
              <label for="contactEmail" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="contactEmail" name="email" required>
            </div>
            <div class="col-md-6">
              <label for="contactPhone" class="form-label">Phone Number</label>
              <input type="tel" class="form-control" id="contactPhone" name="phone">
            </div>
            <div class="col-md-6">
              <label for="subject" class="form-label">Subject</label>
              <input type="text" class="form-control" id="subject" name="subject" required>
            </div>
            <div class="col-12">
              <label for="message" class="form-label">Message</label>
              <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button type="submit" class="btn btn-brand px-4">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad pt-0">
  <div class="container">
    <div class="form-card reveal">
      <h2 class="h3 mb-3">Find Us</h2>
      <div class="ratio ratio-21x9 rounded overflow-hidden">
        <iframe title="Restaurant location" src="https://maps.google.com/maps?q=Tokyo%20restaurant&t=&z=13&ie=UTF8&iwloc=&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
