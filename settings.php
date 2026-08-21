<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Settings';
$page = 'settings';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">System configuration</div>
      <h3>Restaurant info, bill settings, service charge, payment methods, and roles</h3>
    </div>
  </div>
  <div class="row g-3">
    <div class="col-12 col-lg-4"><div class="setting-card"><h5>Restaurant Settings</h5><div class="text-white-50 small">Name, address, telephone, footer message.</div></div></div>
    <div class="col-12 col-lg-4"><div class="setting-card"><h5>Receipt Settings</h5><div class="text-white-50 small">Prefix, number format, date format, print layout.</div></div></div>
    <div class="col-12 col-lg-4"><div class="setting-card"><h5>Service Charge</h5><div class="text-white-50 small">Enable/disable and set admin-only percentage.</div></div></div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

