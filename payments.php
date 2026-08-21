<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Payments';
$page = 'payments';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Billing and settlements</div>
      <h3>Cash, card, and configurable payment methods</h3>
    </div>
  </div>
  <div class="row g-3">
    <div class="col-12 col-lg-8">
      <div class="content-card">
        <table class="table page-table align-middle mb-0">
          <thead>
            <tr><th>Bill</th><th>Table</th><th>Method</th><th>Status</th><th>Total</th></tr>
          </thead>
          <tbody>
            <tr><td>#B1025</td><td>T05</td><td>Card</td><td><span class="status-badge ready">Paid</span></td><td>Rs. 3,850</td></tr>
            <tr><td>#B1024</td><td>T09</td><td>Cash</td><td><span class="status-badge available">Paid</span></td><td>Rs. 2,620</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-12 col-lg-4">
      <div class="setting-card">
        <h5>Payment Screen</h5>
        <div class="text-white-50 small mb-3">Subtotal, service charge, discount, grand total, paid amount, and change.</div>
        <button class="btn btn-accent w-100 mb-2">Open Payment Modal</button>
        <button class="btn btn-outline-light w-100">Print Receipt</button>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

