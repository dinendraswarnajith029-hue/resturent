<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if (app_is_logged_in() && !isset($_GET['logout'])) {
    header('Location: index.php');
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - <?php echo APP_NAME; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
  <div class="login-shell">
    <div class="login-card">
      <div class="brand-block mb-4">
        <div class="brand-badge">RF</div>
        <div>
          <div class="text-uppercase small text-white-50">Restaurant OS</div>
          <h1 class="brand-title mb-0">RestoFlow Login</h1>
        </div>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post" class="vstack gap-3">
        <input type="hidden" name="demo_login" value="1">
        <div>
          <label class="form-label">Demo Username</label>
          <select class="form-select" name="username" id="demo-username">
            <option value="admin">admin</option>
            <option value="cashier">cashier</option>
            <option value="kitchen">kitchen</option>
            <option value="customer">customer</option>
          </select>
        </div>
        <div>
          <label class="form-label d-flex justify-content-between align-items-center">
            <span>Demo Password</span>
            <span class="text-white-50 small">Visible for easier testing</span>
          </label>
          <div class="input-group">
            <input type="text" class="form-control" name="password" id="demo-password" placeholder="admin123 / cashier123 / kitchen123 / customer123" autocomplete="off">
            <button class="btn btn-outline-light" type="button" id="toggle-password">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn btn-outline-light btn-sm demo-fill" data-user="admin" data-pass="admin123">Admin</button>
          <button type="button" class="btn btn-outline-light btn-sm demo-fill" data-user="cashier" data-pass="cashier123">Cashier</button>
          <button type="button" class="btn btn-outline-light btn-sm demo-fill" data-user="kitchen" data-pass="kitchen123">Kitchen</button>
          <button type="button" class="btn btn-outline-light btn-sm demo-fill" data-user="customer" data-pass="customer123">Customer</button>
        </div>
        <button class="btn btn-accent w-100" type="submit">Login</button>
      </form>

      <div class="mt-4 text-white-50 small">
        Demo accounts are built in for the UI scaffold. Next step can connect real auth + MySQL.
      </div>
    </div>
  </div>
</body>
</html>
