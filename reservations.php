<?php
$pageTitle = 'Reservations';
$activePage = 'reservations';

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $success = true;
}

include 'includes/header.php';
?>

<section class="section-pad">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-5 reveal">
        <h1 class="section-title">Book a Table</h1>
        <p class="section-lead">Reserve your preferred date and time. We will confirm your booking shortly.</p>
        <div class="panel mt-4">
          <h2 class="h5">Reservation Policy</h2>
          <ul class="mb-0">
            <li>Please arrive within 15 minutes of your reservation.</li>
            <li>For groups of 8+, our team may contact you for a deposit.</li>
            <li>Allergies and dietary requests can be added in the notes.</li>
          </ul>
        </div>
      </div>
      <div class="col-lg-7 reveal delay-1">
        <div class="form-card">
          <?php if ($success): ?>
            <div class="alert alert-success" role="alert">
              Thank you. Your reservation request has been received.
            </div>
          <?php endif; ?>

          <form method="post" action="reservations.php" class="row g-3" novalidate>
            <div class="col-md-6">
              <label for="fullName" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="fullName" name="full_name" required>
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="col-md-6">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="tel" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="col-md-6">
              <label for="guests" class="form-label">Number of Guests</label>
              <select class="form-select" id="guests" name="guests" required>
                <option value="">Choose...</option>
                <option>1</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
                <option>6</option>
                <option>7</option>
                <option>8+</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="date" class="form-label">Reservation Date</label>
              <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="col-md-6">
              <label for="time" class="form-label">Reservation Time</label>
              <input type="time" class="form-control" id="time" name="time" required>
            </div>
            <div class="col-md-6">
              <label for="occasion" class="form-label">Occasion</label>
              <select class="form-select" id="occasion" name="occasion">
                <option value="">Optional</option>
                <option>Birthday</option>
                <option>Anniversary</option>
                <option>Date Night</option>
                <option>Business Meal</option>
                <option>Other</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="seating" class="form-label">Seating Preference</label>
              <select class="form-select" id="seating" name="seating">
                <option value="">Optional</option>
                <option>Indoor</option>
                <option>Window Side</option>
                <option>Quiet Corner</option>
              </select>
            </div>
            <div class="col-12">
              <label for="notes" class="form-label">Special Requests</label>
              <textarea class="form-control" id="notes" name="notes" rows="4" placeholder="Allergies, dietary needs, celebration details..."></textarea>
            </div>
            <div class="col-12 d-flex justify-content-end">
              <button type="submit" class="btn btn-brand px-4">Submit Reservation</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
