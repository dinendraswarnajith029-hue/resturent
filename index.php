<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if (!app_is_logged_in()) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Dashboard';
$page = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<section class="row g-3">
  <?php foreach (app_stats() as $stat): ?>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="metric-card h-100">
        <div class="label"><?php echo htmlspecialchars($stat['label']); ?></div>
        <div class="value"><?php echo htmlspecialchars($stat['value']); ?></div>
        <div class="trend text-<?php echo htmlspecialchars($stat['tone']); ?>"><?php echo htmlspecialchars($stat['trend']); ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Sales overview</div>
      <h3>Premium restaurant dashboard</h3>
    </div>
    <span class="status-badge ready">Live</span>
  </div>
  <div class="hero-panel mb-4">
    <div class="chart-bars">
      <span style="height: 24%"></span>
      <span style="height: 42%"></span>
      <span style="height: 36%"></span>
      <span style="height: 68%"></span>
      <span style="height: 56%"></span>
      <span style="height: 88%"></span>
      <span style="height: 60%"></span>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-12 col-xl-7">
      <div class="content-card h-100">
        <div class="section-heading">
          <div>
            <div class="section-kicker">Quick modules</div>
            <h3>Everything the restaurant needs in one place</h3>
          </div>
        </div>
        <div class="row g-3">
          <div class="col-6 col-lg-4"><a class="text-decoration-none" href="pos.php"><div class="menu-card text-center"><i class="bi bi-cash-stack fs-3"></i><div class="mt-2">POS</div></div></a></div>
          <div class="col-6 col-lg-4"><a class="text-decoration-none" href="tables.php"><div class="menu-card text-center"><i class="bi bi-grid-3x3-gap fs-3"></i><div class="mt-2">Tables</div></div></a></div>
          <div class="col-6 col-lg-4"><a class="text-decoration-none" href="kitchen.php"><div class="menu-card text-center"><i class="bi bi-fire fs-3"></i><div class="mt-2">Kitchen</div></div></a></div>
          <div class="col-6 col-lg-4"><a class="text-decoration-none" href="menu.php"><div class="menu-card text-center"><i class="bi bi-menu-button-wide fs-3"></i><div class="mt-2">Menu</div></div></a></div>
          <div class="col-6 col-lg-4"><a class="text-decoration-none" href="reports.php"><div class="menu-card text-center"><i class="bi bi-bar-chart-line fs-3"></i><div class="mt-2">Reports</div></div></a></div>
          <div class="col-6 col-lg-4"><a class="text-decoration-none" href="settings.php"><div class="menu-card text-center"><i class="bi bi-gear fs-3"></i><div class="mt-2">Settings</div></div></a></div>
        </div>
      </div>
    </div>
    <div class="col-12 col-xl-5">
      <div class="content-card h-100">
        <div class="section-heading">
          <div>
            <div class="section-kicker">Live queue</div>
            <h3>Orders flowing through the same workflow</h3>
          </div>
        </div>
        <div class="vstack gap-3">
          <?php foreach (app_orders() as $order): ?>
            <div class="kitchen-ticket">
              <div class="d-flex justify-content-between gap-2">
                <strong>Order #<?php echo htmlspecialchars($order['id']); ?></strong>
                <span class="status-badge <?php echo strtolower(str_replace(' ', '-', $order['status'])); ?>"><?php echo htmlspecialchars($order['status']); ?></span>
              </div>
              <div class="text-white-50 small">Table <?php echo htmlspecialchars($order['table']); ?> · <?php echo htmlspecialchars($order['source']); ?> · <?php echo (int)$order['items']; ?> items</div>
              <div class="fw-bold"><?php echo htmlspecialchars($order['total']); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

