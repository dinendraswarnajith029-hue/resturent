<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if (!app_is_logged_in()) { header('Location: login.php'); exit; }
$pageTitle = 'Orders';
$page = 'orders';
require __DIR__ . '/includes/header.php';
?>

<section class="content-card">
  <div class="section-heading">
    <div>
      <div class="section-kicker">Central workflow</div>
      <h3>Cashier and QR orders in the same queue</h3>
    </div>
    <button class="btn btn-accent btn-sm">New Order</button>
  </div>

  <div class="table-responsive">
    <table class="table page-table align-middle mb-0">
      <thead>
        <tr>
          <th>Order</th>
          <th>Table</th>
          <th>Source</th>
          <th>Status</th>
          <th>Items</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (app_orders() as $order): ?>
          <tr>
            <td>#<?php echo htmlspecialchars($order['id']); ?></td>
            <td><?php echo htmlspecialchars($order['table']); ?></td>
            <td><?php echo htmlspecialchars($order['source']); ?></td>
            <td><span class="status-badge <?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $order['status']))); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
            <td><?php echo (int)$order['items']; ?></td>
            <td><?php echo htmlspecialchars($order['total']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

