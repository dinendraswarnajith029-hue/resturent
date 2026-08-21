<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Tables';
$page = 'tables';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Restaurant floor plan</div>
      <h3>Database-driven table structure with QR-ready cards</h3>
    </div>
    <button class="btn btn-accent btn-sm">Add Table</button>
  </div>

  <div class="row g-3">
    <?php foreach (app_tables() as $table): ?>
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="table-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <strong class="fs-4"><?php echo htmlspecialchars($table['id']); ?></strong>
            <span class="status-badge <?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $table['status']))); ?>"><?php echo htmlspecialchars(ucfirst($table['status'])); ?></span>
          </div>
          <div class="text-white-50"><?php echo (int)$table['seats']; ?> Seats</div>
          <div class="fw-bold"><?php echo htmlspecialchars($table['order']); ?></div>
          <div class="d-flex gap-2 mt-3">
            <button class="btn btn-outline-light btn-sm">View</button>
            <button class="btn btn-outline-light btn-sm">QR</button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

