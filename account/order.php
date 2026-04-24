<?php

declare(strict_types=1);

require __DIR__ . '/_guard.php';

$id = preg_replace('/[^a-zA-Z0-9-]/', '', (string) ($_GET['id'] ?? ''));
$email = (string) buynest_customer_email();
$order = $id !== '' ? buynest_order_for_customer($id, $email) : null;

if ($order === null) {
    $_SESSION['buynest_account_flash'] = 'Order not found.';
    header('Location: orders.php');
    exit;
}

$accountNav = 'orders';
$pageTitle = 'Order ' . $order['id'];

require __DIR__ . '/layout_top.php';
?>
        <header class="account-page-head">
          <p class="account-back"><a href="orders.php">← All orders</a></p>
          <h1 class="account-page-title"><?= buynest_h($order['id']) ?></h1>
          <p class="account-page-desc"><?= buynest_h(date('l, j F Y · g:i a', $order['created_at'])) ?></p>
        </header>

        <?php
        $statusClass = match ($order['status']) {
            'paid' => 'status-paid',
            'processing' => 'status-processing',
            'shipped' => 'status-shipped',
            'delivered' => 'status-delivered',
            'cancelled' => 'status-cancelled',
            default => 'status-default',
        };
        ?>

        <section class="flow-card account-card">
          <dl class="account-dl account-dl--inline">
            <div>
              <dt>Total</dt>
              <dd><strong><?= buynest_h(buynest_format_money($order['subtotal'])) ?></strong></dd>
            </div>
            <div>
              <dt>Payment</dt>
              <dd><?= buynest_h(strtoupper($order['payment_method'])) ?></dd>
            </div>
            <div>
              <dt>Status</dt>
              <dd><span class="account-status-badge <?= $statusClass ?>"><?= buynest_h(ucfirst($order['status'])) ?></span></dd>
            </div>
          </dl>
          <?php if ($order['payment_note'] !== null && $order['payment_note'] !== '') : ?>
            <p class="account-order-note"><?= buynest_h($order['payment_note']) ?></p>
          <?php endif; ?>
        </section>

        <?php if ($order['tracking_number'] !== null && $order['tracking_number'] !== '') : ?>
          <section class="flow-card account-card account-tracking">
            <h2 class="account-subtitle">Tracking Information</h2>
            <div class="tracking-box">
              <div class="tracking-row">
                <span class="tracking-label">Courier:</span>
                <span class="tracking-value"><?= buynest_h($order['courier'] ?? 'Shipping Partner') ?></span>
              </div>
              <div class="tracking-row">
                <span class="tracking-label">Tracking Number:</span>
                <span class="tracking-number"><?= buynest_h($order['tracking_number']) ?></span>
              </div>
              <p class="tracking-hint">Use this tracking number on the courier's website to track your package.</p>
            </div>
          </section>
        <?php endif; ?>

        <section class="flow-card account-card">
          <h2 class="account-subtitle">Items</h2>
          <table class="account-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Line</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($order['items'] as $line) : ?>
                <?php
                if (!is_array($line)) {
                    continue;
                }
                $nm = (string) ($line['name'] ?? '');
                $qty = (int) ($line['qty'] ?? 0);
                $lt = isset($line['line_total']) ? (float) $line['line_total'] : 0.0;
                ?>
                <tr>
                  <td><?= buynest_h($nm) ?></td>
                  <td><?= $qty ?></td>
                  <td><?= buynest_h(buynest_format_money($lt)) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </section>
<?php
require __DIR__ . '/layout_bottom.php';
