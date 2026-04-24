<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
require dirname(__DIR__) . '/includes/orders.php';

buynest_admin_require_login();

$id = preg_replace('/[^a-zA-Z0-9-]/', '', (string) ($_GET['id'] ?? ''));
$order = $id !== '' ? buynest_admin_order_get($id) : null;

if ($order === null) {
    $_SESSION['buynest_admin_flash'] = 'Order not found.';
    header('Location: orders.php');
    exit;
}

$errors = [];
$flash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!buynest_admin_verify_csrf($_POST['csrf'] ?? null)) {
        $errors[] = 'Security check failed. Try again.';
    } else {
        $status = (string) ($_POST['status'] ?? 'paid');
        $trackingNumber = trim((string) ($_POST['tracking_number'] ?? ''));
        $courier = trim((string) ($_POST['courier'] ?? ''));
        
        if ($trackingNumber === '') {
            $trackingNumber = null;
        }
        if ($courier === '') {
            $courier = null;
        }
        
        $allowedStatuses = ['paid', 'processing', 'shipped', 'delivered', 'cancelled'];
        if (!in_array($status, $allowedStatuses, true)) {
            $errors[] = 'Invalid status.';
        } else {
            if (buynest_admin_order_update($id, $status, $trackingNumber, $courier)) {
                $flash = 'Order updated successfully.';
                // Refresh order data
                $order = buynest_admin_order_get($id);
            } else {
                $errors[] = 'Could not update order.';
            }
        }
    }
}

$statusOpts = [
    'paid' => 'Paid',
    'processing' => 'Processing',
    'shipped' => 'Shipped',
    'delivered' => 'Delivered',
    'cancelled' => 'Cancelled',
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order <?= buynest_h($order['id']) ?> — BuyNest Admin</title>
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
        <a href="orders.php">Orders</a>
        <a href="../index.php" target="_blank" rel="noopener">View store</a>
        <a href="logout.php">Sign out</a>
      </nav>
    </div>
  </header>

  <main class="admin-main admin-main--narrow">
    <?php if ($flash !== '') : ?>
      <div class="admin-alert admin-alert--ok" role="status"><?= buynest_h($flash) ?></div>
    <?php endif; ?>
    <?php if ($errors !== []) : ?>
      <div class="admin-alert admin-alert--error" role="alert">
        <?php foreach ($errors as $err) : ?>
          <div><?= buynest_h($err) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <p class="admin-back"><a href="orders.php">← All orders</a></p>
    <h1 class="admin-page-title"><?= buynest_h($order['id']) ?></h1>
    <p class="admin-muted">Placed on <?= buynest_h(date('j F Y · g:i a', $order['created_at'])) ?></p>

    <section class="admin-section">
      <h2 class="admin-section-title">Customer</h2>
      <dl class="admin-dl">
        <div>
          <dt>Email</dt>
          <dd><?= buynest_h($order['customer_email']) ?></dd>
        </div>
      </dl>
    </section>

    <section class="admin-section">
      <h2 class="admin-section-title">Payment</h2>
      <dl class="admin-dl">
        <div>
          <dt>Method</dt>
          <dd><?= buynest_h(strtoupper($order['payment_method'])) ?></dd>
        </div>
        <div>
          <dt>Total</dt>
          <dd><strong><?= buynest_h(buynest_format_money($order['subtotal'])) ?></strong></dd>
        </div>
        <?php if ($order['payment_note'] !== null && $order['payment_note'] !== '') : ?>
          <div>
            <dt>Note</dt>
            <dd><?= buynest_h($order['payment_note']) ?></dd>
          </div>
        <?php endif; ?>
      </dl>
    </section>

    <section class="admin-section">
      <h2 class="admin-section-title">Items</h2>
      <table class="admin-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Unit Price</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($order['items'] as $item) : ?>
            <?php
            if (!is_array($item)) {
                continue;
            }
            $name = (string) ($item['name'] ?? '');
            $qty = (int) ($item['qty'] ?? 0);
            $unitPrice = (float) ($item['unit_price'] ?? 0);
            $lineTotal = (float) ($item['line_total'] ?? 0);
            ?>
            <tr>
              <td><?= buynest_h($name) ?></td>
              <td><?= $qty ?></td>
              <td><?= buynest_h(buynest_format_money($unitPrice)) ?></td>
              <td><?= buynest_h(buynest_format_money($lineTotal)) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>

    <section class="admin-section">
      <h2 class="admin-section-title">Status & Tracking</h2>
      <form method="post" action="order.php?id=<?= buynest_h(rawurlencode($id)) ?>" class="admin-form">
        <input type="hidden" name="csrf" value="<?= buynest_h(buynest_admin_csrf_token()) ?>" />

        <div class="admin-field">
          <label class="admin-label" for="status">Order Status</label>
          <select class="admin-input" id="status" name="status">
            <?php foreach ($statusOpts as $val => $label) : ?>
              <option value="<?= buynest_h($val) ?>"<?= $order['status'] === $val ? ' selected' : '' ?>><?= buynest_h($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="admin-field">
          <label class="admin-label" for="courier">Courier / Shipping Partner</label>
          <input class="admin-input" id="courier" name="courier" type="text" maxlength="50" placeholder="e.g., Delhivery, Blue Dart, FedEx" value="<?= buynest_h($order['courier'] ?? '') ?>" />
        </div>

        <div class="admin-field">
          <label class="admin-label" for="tracking_number">Tracking Number</label>
          <input class="admin-input" id="tracking_number" name="tracking_number" type="text" maxlength="100" placeholder="Enter tracking number" value="<?= buynest_h($order['tracking_number'] ?? '') ?>" />
        </div>

        <div class="admin-field admin-actions">
          <button type="submit" class="admin-btn admin-btn--primary">Update Order</button>
        </div>
      </form>
    </section>

    <section class="admin-section">
      <h2 class="admin-section-title">Customer Link</h2>
      <p class="admin-muted">Customer can view this order and tracking at:</p>
      <p><code><?= buynest_h('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/buynest/account/order.php?id=' . rawurlencode($id)) ?></code></p>
    </section>
  </main>
</body>
</html>
