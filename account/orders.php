<?php

declare(strict_types=1);

require __DIR__ . '/_guard.php';

$email = (string) buynest_customer_email();
$orders = buynest_orders_list_for_customer($email);

$accountNav = 'orders';
$pageTitle = 'Orders';

require __DIR__ . '/layout_top.php';
?>
        <header class="account-page-head">
          <h1 class="account-page-title">Orders</h1>
          <p class="account-page-desc">Placed with this account (demo payments).</p>
        </header>

        <?php if ($orders === []) : ?>
          <section class="flow-card account-card account-empty">
            <p>No orders yet. <a href="../index.php">Browse the collection</a> and check out when you are ready.</p>
          </section>
        <?php else : ?>
          <ul class="account-order-list">
            <?php foreach ($orders as $o) : ?>
              <li class="flow-card account-card account-order-card">
                <div class="account-order-head">
                  <div>
                    <a class="account-order-id" href="order.php?id=<?= buynest_h(rawurlencode($o['id'])) ?>"><?= buynest_h($o['id']) ?></a>
                    <span class="account-order-date"><?= buynest_h(date('j M Y · g:i a', $o['created_at'])) ?></span>
                  </div>
                  <strong class="account-order-total"><?= buynest_h(buynest_format_money($o['subtotal'])) ?></strong>
                </div>
                <p class="account-order-meta">
                  <?= buynest_h(strtoupper($o['payment_method'])) ?>
                  <?php if ($o['payment_note'] !== null && $o['payment_note'] !== '') : ?>
                    · <?= buynest_h($o['payment_note']) ?>
                  <?php endif; ?>
                  · <span class="account-status"><?= buynest_h($o['status']) ?></span>
                </p>
                <ul class="account-order-lines">
                  <?php foreach ($o['items'] as $line) : ?>
                    <?php
                    if (!is_array($line)) {
                        continue;
                    }
                    $nm = (string) ($line['name'] ?? '');
                    $qty = (int) ($line['qty'] ?? 0);
                    ?>
                    <li><?= buynest_h($nm) ?> × <?= $qty ?></li>
                  <?php endforeach; ?>
                </ul>
                <a class="account-order-detail-link" href="order.php?id=<?= buynest_h(rawurlencode($o['id'])) ?>">View details</a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
<?php
require __DIR__ . '/layout_bottom.php';
