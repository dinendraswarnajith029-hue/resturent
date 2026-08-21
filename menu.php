<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Menu Management';
$page = 'menu';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Menu architecture</div>
      <h3>Category → Food → Variant → Portion → Price</h3>
    </div>
    <button class="btn btn-accent btn-sm">Add Food</button>
  </div>

  <div class="row g-3">
    <?php foreach (app_menu_items() as $item): ?>
      <div class="col-12 col-md-6 col-xl-3">
        <div class="menu-card h-100">
          <div class="thumb"></div>
          <div class="d-flex justify-content-between align-items-start gap-2">
            <div>
              <h5 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h5>
              <div class="text-white-50 small"><?php echo htmlspecialchars($item['category']); ?></div>
            </div>
            <span class="status-badge available">Available</span>
          </div>
          <div class="d-flex justify-content-between align-items-center mt-3">
            <strong><?php echo htmlspecialchars($item['price']); ?></strong>
            <button class="btn btn-outline-light btn-sm">Edit</button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

