<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/data.php';

if (isset($_GET['logout'])) {
    app_logout();
    header('Location: login.php');
    exit;
}

if (isset($_POST['demo_login'])) {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = trim((string)($_POST['password'] ?? ''));
    if (app_login($username, $password)) {
        header('Location: index.php');
        exit;
    }
    $_SESSION['login_error'] = 'Invalid demo credentials.';
    header('Location: login.php');
    exit;
}

