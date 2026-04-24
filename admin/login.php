<?php

declare(strict_types=1);

session_start();

require dirname(__DIR__) . '/includes/config.php';
require dirname(__DIR__) . '/includes/helpers.php';
require dirname(__DIR__) . '/includes/admin_auth.php';

if (buynest_admin_logged_in()) {
    header('Location: products.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (buynest_admin_login($username, $password)) {
        header('Location: products.php');
        exit;
    }
    $error = 'Invalid username or password.';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin — BuyNest</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body class="admin-body admin-body--center">
  <div class="admin-card">
    <h1 class="admin-title">BuyNest admin</h1>
    <p class="admin-muted">Sign in to manage products.</p>
    <?php if ($error !== '') : ?>
      <div class="admin-alert admin-alert--error" role="alert"><?= buynest_h($error) ?></div>
    <?php endif; ?>
    <form method="post" action="login.php" class="admin-form">
      <label class="admin-label" for="username">Username</label>
      <input class="admin-input" id="username" name="username" type="text" autocomplete="username" required />
      <label class="admin-label" for="password">Password</label>
      <input class="admin-input" id="password" name="password" type="password" autocomplete="current-password" required />
      <button type="submit" class="admin-btn admin-btn--primary">Sign in</button>
    </form>
    <p class="admin-hint">Default: <code>admin</code> / <code>admin</code> — change in <code>config.local.php</code> for production.</p>
    <p class="admin-muted"><a href="../index.php">← Storefront</a></p>
  </div>
</body>
</html>
