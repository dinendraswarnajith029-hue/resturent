<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Reservations';
$page = 'reservations';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Table bookings</div>
      <h3>Reservations with date, time, guest count, and status</h3>
    </div>
    <button class="btn btn-accent btn-sm">Add Reservation</button>
  </div>

  <div class="empty-state">
    Reservation calendar, pending/confirmed/seated/completed/cancelled states, and table assignment can be attached to MySQL.
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

