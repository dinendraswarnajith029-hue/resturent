<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Cashier POS';
$page = 'pos';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Fast cashier workflow</div>
      <h3>Two-panel POS for table orders, kitchen send, and billing</h3>
    </div>
    <span class="status-badge occupied">Table T05</span>
  </div>

  <div class="row g-3 pos-grid">
    <div class="col">
      <div class="content-card h-100">
        <div class="pill-strip mb-3">
          <?php foreach (app_menu_categories() as $i => $cat): ?>
            <span class="pill <?php echo $i === 0 ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat); ?></span>
          <?php endforeach; ?>
        </div>
        <div class="row g-3">
          <?php foreach (app_menu_items() as $i => $item): ?>
            <div class="col-12 col-md-6 col-xxl-3">
              <div class="menu-card h-100" data-category="<?php echo htmlspecialchars(strtolower($item['category'])); ?>">
                <div class="thumb <?php echo $i % 4 === 1 ? 'red' : ($i % 4 === 2 ? 'blue' : ($i % 4 === 3 ? 'green' : '')); ?>"></div>
                <h5 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h5>
                <div class="text-white-50 small mb-2">Search English + Sinhala ready</div>
                <div class="d-flex justify-content-between align-items-center">
                  <strong><?php echo htmlspecialchars($item['price']); ?></strong>
                  <span class="status-badge available"><?php echo htmlspecialchars($item['status']); ?></span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="col-12 col-xl-4">
      <div class="pos-cart h-100">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="section-kicker">Order #1025</div>
            <h3 class="display-heading h4 mb-0">Table T05</h3>
          </div>
          <span class="status-badge occupied">Occupied</span>
        </div>

        <div class="vstack gap-3">
          <div class="order-row">
            <div>
              <strong>Chicken Fried Rice</strong>
              <div class="text-white-50 small">Large x 2</div>
            </div>
            <strong>Rs. 2,900</strong>
          </div>
          <div class="order-row">
            <div>
              <strong>Coke</strong>
              <div class="text-white-50 small">Regular x 2</div>
            </div>
            <strong>Rs. 600</strong>
          </div>
        </div>

        <div class="summary-box">
          <div class="d-flex justify-content-between"><span>Subtotal</span><strong>Rs. 3,500</strong></div>
          <div class="d-flex justify-content-between"><span>Service Charge</span><strong>Rs. 350</strong></div>
          <div class="d-flex justify-content-between total"><span>Total</span><strong>Rs. 3,850</strong></div>
        </div>

        <div class="d-grid gap-2 mt-3">
          <button class="btn btn-accent">Send to Kitchen</button>
          <button class="btn btn-outline-light">Generate Bill</button>
          <button class="btn btn-outline-light">Print Receipt</button>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

