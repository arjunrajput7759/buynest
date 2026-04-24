<?php

declare(strict_types=1);

/** @var string $accountNav */
/** @var string $pageTitle */

if (!isset($accountNav)) {
    $accountNav = 'profile';
}
if (!isset($pageTitle)) {
    $pageTitle = 'Account';
}

$accountEmail = buynest_customer_email();
$displayName = buynest_customer_display_name();
$flash = isset($_SESSION['buynest_account_flash']) ? (string) $_SESSION['buynest_account_flash'] : '';
unset($_SESSION['buynest_account_flash']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= buynest_h($pageTitle) ?> — BuyNest</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body class="flow-body account-body">
  <div class="scene-root" aria-hidden="true">
    <div class="orb orb-a"></div>
    <div class="orb orb-b"></div>
    <div class="grid-floor"></div>
  </div>

  <header class="site-header account-topbar">
    <a class="logo" href="../index.php"><span class="logo-cube" aria-hidden="true"></span> BuyNest</a>
    <nav class="nav" aria-label="Store">
      <a href="../index.php">Store</a>
      <a href="../checkout.php">Checkout</a>
      <a href="../logout.php">Sign out</a>
    </nav>
  </header>

  <div class="account-shell">
    <aside class="account-sidebar" aria-label="Account menu">
      <div class="account-sidebar-head">
        <div class="account-avatar" aria-hidden="true"><?= buynest_h(strtoupper(substr($displayName, 0, 1))) ?></div>
        <div class="account-sidebar-meta">
          <strong class="account-sidebar-name"><?= buynest_h($displayName) ?></strong>
          <span class="account-sidebar-email"><?= buynest_h((string) $accountEmail) ?></span>
        </div>
      </div>
      <nav class="account-nav">
        <a class="account-nav-link<?= $accountNav === 'profile' ? ' is-active' : '' ?>" href="profile.php">Profile</a>
        <a class="account-nav-link<?= $accountNav === 'orders' ? ' is-active' : '' ?>" href="orders.php">Orders</a>
        <a class="account-nav-link<?= $accountNav === 'addresses' ? ' is-active' : '' ?>" href="addresses.php">Addresses</a>
        <a class="account-nav-link<?= $accountNav === 'settings' ? ' is-active' : '' ?>" href="settings.php">Settings</a>
      </nav>
    </aside>

    <main class="account-main">
      <?php if ($flash !== '') : ?>
        <div class="account-flash" role="status"><?= buynest_h($flash) ?></div>
      <?php endif; ?>
      <div class="account-main-inner">
