<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? APP_NAME;
$page = $page ?? 'dashboard';
$user = app_current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
  <aside class="app-sidebar">
    <div class="brand-block">
      <div class="brand-badge">RF</div>
      <div>
        <div class="text-uppercase small text-white-50">Restaurant OS</div>
        <h1 class="brand-title mb-0">RestoFlow</h1>
      </div>
    </div>

    <div class="sidebar-user">
      <div class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></div>
      <div class="text-white-50 small"><?php echo htmlspecialchars(app_role_label($user['role'])); ?></div>
    </div>

    <nav class="nav flex-column gap-1">
      <a class="nav-link <?php echo $page === 'dashboard' ? 'active' : ''; ?>" href="index.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
      <a class="nav-link <?php echo $page === 'orders' ? 'active' : ''; ?>" href="orders.php"><i class="bi bi-receipt me-2"></i>Orders</a>
      <a class="nav-link <?php echo $page === 'pos' ? 'active' : ''; ?>" href="pos.php"><i class="bi bi-cash-stack me-2"></i>POS</a>
      <a class="nav-link <?php echo $page === 'tables' ? 'active' : ''; ?>" href="tables.php"><i class="bi bi-grid-3x3-gap me-2"></i>Tables</a>
      <a class="nav-link <?php echo $page === 'reservations' ? 'active' : ''; ?>" href="reservations.php"><i class="bi bi-calendar2-check me-2"></i>Reservations</a>
      <a class="nav-link <?php echo $page === 'kitchen' ? 'active' : ''; ?>" href="kitchen.php"><i class="bi bi-fire me-2"></i>Kitchen</a>
      <a class="nav-link <?php echo $page === 'menu' ? 'active' : ''; ?>" href="menu.php"><i class="bi bi-menu-button-wide me-2"></i>Menu</a>
      <a class="nav-link <?php echo $page === 'customers' ? 'active' : ''; ?>" href="customers.php"><i class="bi bi-people me-2"></i>Customers</a>
      <a class="nav-link <?php echo $page === 'payments' ? 'active' : ''; ?>" href="payments.php"><i class="bi bi-credit-card me-2"></i>Payments</a>
      <a class="nav-link <?php echo $page === 'reports' ? 'active' : ''; ?>" href="reports.php"><i class="bi bi-bar-chart-line me-2"></i>Reports</a>
      <a class="nav-link <?php echo $page === 'settings' ? 'active' : ''; ?>" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a>
      <a class="nav-link <?php echo $page === 'audit' ? 'active' : ''; ?>" href="audit-logs.php"><i class="bi bi-shield-check me-2"></i>Audit Logs</a>
      <a class="nav-link mt-2 text-danger" href="login.php?logout=1"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
    </nav>

    <div class="sidebar-note mt-auto">
      <div class="d-flex align-items-center gap-2 mb-2">
        <span class="dot bg-success"></span>
        <span class="small">Kitchen synced</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="dot bg-warning"></span>
        <span class="small">3 tables awaiting payment</span>
      </div>
    </div>
  </aside>

  <main class="app-main">
    <header class="topbar card-surface">
      <div>
        <div class="section-kicker">Premium restaurant POS + QR ordering</div>
        <h2 class="topbar-title"><?php echo htmlspecialchars($pageTitle); ?></h2>
      </div>
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <div class="btn-group role-switch" role="group">
          <button class="btn btn-outline-light btn-sm role-btn active" data-role="admin">Admin</button>
          <button class="btn btn-outline-light btn-sm role-btn" data-role="cashier">Cashier</button>
          <button class="btn btn-outline-light btn-sm role-btn" data-role="kitchen">Kitchen</button>
          <button class="btn btn-outline-light btn-sm role-btn" data-role="customer">Customer</button>
        </div>
        <a href="tables.php" class="btn btn-accent btn-sm">Generate QR</a>
      </div>
    </header>
