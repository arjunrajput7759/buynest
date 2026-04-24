<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
require dirname(__DIR__) . '/includes/orders.php';

buynest_admin_require_login();

$search = trim((string) ($_GET['search'] ?? ''));
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;

$orders = buynest_admin_orders_list($search, $perPage, ($page - 1) * $perPage);
$total = buynest_admin_orders_count($search);
$totalPages = max(1, (int) ceil($total / $perPage));

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Orders — BuyNest Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admin.css" />
</head>
<body class="admin-body">
  <header class="admin-header">
    <div class="admin-header-inner">
      <strong class="admin-brand">BuyNest</strong>
      <nav class="admin-nav">
        <a href="products.php">Products</a>
        <a href="orders.php" aria-current="page">Orders</a>
        <a href="../index.php" target="_blank" rel="noopener">View store</a>
        <a href="logout.php">Sign out</a>
      </nav>
    </div>
  </header>

  <main class="admin-main">
    <div class="admin-toolbar">
      <h1 class="admin-page-title">Orders</h1>
    </div>

    <form method="get" action="orders.php" class="admin-search-form">
      <input type="search" name="search" class="admin-input" placeholder="Search by order ID or email..." value="<?= buynest_h($search) ?>" />
      <button type="submit" class="admin-btn admin-btn--secondary">Search</button>
      <?php if ($search !== '') : ?>
        <a href="orders.php" class="admin-link">Clear</a>
      <?php endif; ?>
    </form>

    <div class="admin-table-wrap">
      <table class="admin-table admin-table--orders">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Tracking</th>
            <th>Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if ($orders === []) : ?>
            <tr>
              <td colspan="8" class="admin-muted">No orders found.</td>
            </tr>
          <?php else : ?>
            <?php foreach ($orders as $o) : ?>
              <?php
              $statusClass = match ($o['status']) {
                  'paid' => 'status-paid',
                  'shipped' => 'status-shipped',
                  'delivered' => 'status-delivered',
                  'cancelled' => 'status-cancelled',
                  default => 'status-default',
              };
              ?>
              <tr>
                <td><code><?= buynest_h($o['id']) ?></code></td>
                <td><?= buynest_h($o['customer_email']) ?></td>
                <td><?= buynest_h(buynest_format_money($o['subtotal'])) ?></td>
                <td><?= buynest_h(strtoupper($o['payment_method'])) ?></td>
                <td><span class="admin-status <?= $statusClass ?>"><?= buynest_h(ucfirst($o['status'])) ?></span></td>
                <td>
                  <?php if ($o['tracking_number'] !== null && $o['tracking_number'] !== '') : ?>
                    <small><?= buynest_h($o['courier'] ?? 'Courier') ?>: <?= buynest_h($o['tracking_number']) ?></small>
                  <?php else : ?>
                    <span class="admin-muted">—</span>
                  <?php endif; ?>
                </td>
                <td><?= buynest_h(date('j M Y', $o['created_at'])) ?></td>
                <td class="admin-table-actions">
                  <a class="admin-link" href="order.php?id=<?= buynest_h(rawurlencode($o['id'])) ?>">View / Edit</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php if ($totalPages > 1) : ?>
      <nav class="admin-pagination" aria-label="Page navigation">
        <div class="pagination-info">Page <?= $page ?> of <?= $totalPages ?> (<?= $total ?> orders)</div>
        <div class="pagination-links">
          <?php if ($page > 1) : ?>
            <a class="admin-link" href="?<?= buynest_h(http_build_query(array_merge($_GET, ['page' => $page - 1]))) ?>">← Previous</a>
          <?php endif; ?>
          <?php if ($page < $totalPages) : ?>
            <a class="admin-link" href="?<?= buynest_h(http_build_query(array_merge($_GET, ['page' => $page + 1]))) ?>">Next →</a>
          <?php endif; ?>
        </div>
      </nav>
    <?php endif; ?>
  </main>
</body>
</html>
