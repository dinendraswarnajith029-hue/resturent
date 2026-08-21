<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Reports';
$page = 'reports';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Analytics and exports</div>
      <h3>Sales, profit, cash, card, products, categories, and audit logs</h3>
    </div>
  </div>
  <div class="row g-3">
    <?php foreach (app_reports() as $report): ?>
      <div class="col-6 col-md-4 col-xl-3">
        <div class="report-chip text-center"><?php echo htmlspecialchars($report); ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

