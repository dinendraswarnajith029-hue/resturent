<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Customers';
$page = 'customers';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Customer management</div>
      <h3>Profile, history, and QR ordering-ready customers</h3>
    </div>
    <button class="btn btn-accent btn-sm">Add Customer</button>
  </div>

  <div class="empty-state">
    Customer list, registration, order history, and QR profile flows can be wired to MySQL next.
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

