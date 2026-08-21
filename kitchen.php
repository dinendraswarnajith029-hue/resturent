<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Kitchen Board';
$page = 'kitchen';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Touch-friendly workflow</div>
      <h3>NEW → PREPARING → READY → COMPLETED</h3>
    </div>
  </div>

  <div class="row g-3 kitchen-grid">
    <div class="col">
      <div class="kitchen-ticket">
        <h5>New</h5>
        <strong>Order #1026</strong>
        <div class="text-white-50 small mb-2">Table T11</div>
        <div>2 × Mongolian Fried Rice - Large</div>
        <div>1 × Chicken Kottu - Regular</div>
        <button class="btn btn-accent btn-sm mt-3">Start Preparing</button>
      </div>
    </div>
    <div class="col">
      <div class="kitchen-ticket">
        <h5>Preparing</h5>
        <strong>Order #1025</strong>
        <div class="text-white-50 small mb-2">Table T05</div>
        <div>No onions</div>
        <div>3 items in progress</div>
        <button class="btn btn-outline-light btn-sm mt-3">Mark Ready</button>
      </div>
    </div>
    <div class="col">
      <div class="kitchen-ticket">
        <h5>Ready</h5>
        <strong>Order #1024</strong>
        <div class="text-white-50 small mb-2">Counter</div>
        <div>Bill generated</div>
        <div>Waiting for pickup</div>
        <button class="btn btn-outline-light btn-sm mt-3">Complete</button>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

