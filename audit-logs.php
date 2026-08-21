<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Audit Logs';
$page = 'audit';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Security trail</div>
      <h3>Track price changes, order edits, payments, discounts, and settings updates</h3>
    </div>
  </div>

  <div class="empty-state">
    Audit trail UI is ready. Hook it to the `audit_logs` table to show user, action, module, old value, new value, and timestamp.
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

