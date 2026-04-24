<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/includes/store_auth.php';
require __DIR__ . '/includes/cart.php';
require __DIR__ . '/includes/orders.php';

if (!buynest_customer_logged_in()) {
    header('Location: login.php?next=' . rawurlencode('checkout.php'));
    exit;
}

buynest_cart_init();
$totals = buynest_cart_totals();
if ($totals['count'] === 0) {
    $_SESSION['buynest_flash'] = 'Your cart is empty.';
    header('Location: index.php');
    exit;
}

$email = buynest_customer_email();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!buynest_store_verify_csrf($_POST['csrf'] ?? null)) {
        $error = 'Security check failed. Refresh and try again.';
    } else {
        $method = (string) ($_POST['payment_method'] ?? '');
        $allowed = ['upi', 'card', 'cod'];
        if (!in_array($method, $allowed, true)) {
            $error = 'Choose a payment method.';
        } else {
            $note = null;
            if ($method === 'upi') {
                $vpa = trim((string) ($_POST['upi_id'] ?? ''));
                if ($vpa === '') {
                    $error = 'Enter your UPI ID for this demo checkout.';
                } else {
                    $note = 'UPI: ' . substr($vpa, 0, 80);
                }
            } elseif ($method === 'card') {
                $num = preg_replace('/\D/', '', (string) ($_POST['card_number'] ?? '')) ?? '';
                $name = trim((string) ($_POST['card_name'] ?? ''));
                if (strlen($num) < 12 || $name === '') {
                    $error = 'Enter card number (12+ digits) and name on card (demo).';
                } else {
                    $note = 'Card ****' . substr($num, -4) . ' · ' . substr($name, 0, 40);
                }
            } else {
                $note = 'Cash on delivery';
            }

            if ($error === '') {
                $lines = [];
                foreach ($_SESSION['buynest_cart'] as $pid => $line) {
                    $qty = (int) ($line['qty'] ?? 0);
                    if ($qty < 1) {
                        continue;
                    }
                    $name = (string) ($line['name'] ?? '');
                    $price = (float) ($line['price'] ?? 0);
                    $lines[] = [
                        'product_id' => (string) $pid,
                        'name' => $name,
                        'qty' => $qty,
                        'unit_price' => $price,
                        'line_total' => round($qty * $price, 2),
                    ];
                }
                $subtotal = (int) round((float) $totals['subtotal']);
                try {
                    $orderId = buynest_order_create(
                        (string) $email,
                        $method,
                        $note,
                        $subtotal,
                        $lines
                    );
                    buynest_cart_clear();
                    $_SESSION['buynest_flash'] = 'Payment received — order ' . $orderId . ' is confirmed (demo).';
                    header('Location: index.php');
                    exit;
                } catch (Throwable $e) {
                    $error = 'Could not complete order. Try again.';
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout — BuyNest</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body class="flow-body">
  <div class="scene-root" aria-hidden="true">
    <div class="orb orb-a"></div>
    <div class="orb orb-b"></div>
    <div class="grid-floor"></div>
  </div>

  <header class="site-header flow-header">
    <a class="logo" href="index.php"><span class="logo-cube" aria-hidden="true"></span> BuyNest</a>
    <nav class="nav" aria-label="Checkout">
      <a href="account/profile.php">Account</a>
      <a href="index.php">← Continue shopping</a>
    </nav>
  </header>

  <main class="flow-main flow-main--wide">
    <div class="checkout-grid">
      <section class="flow-card checkout-summary">
        <p class="flow-eyebrow">Order</p>
        <h1 class="flow-title">Checkout</h1>
        <p class="flow-lede">Signed in as <strong><?= buynest_h((string) $email) ?></strong></p>
        <ul class="checkout-lines">
          <?php foreach ($_SESSION['buynest_cart'] as $pid => $line) : ?>
            <?php
            $qty = (int) ($line['qty'] ?? 0);
            $name = (string) ($line['name'] ?? '');
            $price = (float) ($line['price'] ?? 0);
            if ($qty < 1) {
                continue;
            }
            ?>
            <li class="checkout-line">
              <span><?= buynest_h($name) ?> × <?= $qty ?></span>
              <span><?= buynest_h(buynest_format_money($qty * $price)) ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="checkout-subtotal">
          <span>Subtotal</span>
          <strong><?= buynest_h(buynest_format_money($totals['subtotal'])) ?></strong>
        </div>
      </section>

      <section class="flow-card payment-panel">
        <p class="flow-eyebrow">Payment</p>
        <h2 class="flow-title flow-title--sm">Choose how to pay</h2>
        <p class="flow-lede">Demo only — no real money is charged. Details are stored with your order for testing.</p>

        <?php if ($error !== '') : ?>
          <div class="flow-flash flow-flash--err" role="alert"><?= buynest_h($error) ?></div>
        <?php endif; ?>

        <form method="post" action="checkout.php" class="flow-form payment-form" id="payForm">
          <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />

          <fieldset class="pay-methods">
            <legend class="sr-only">Payment method</legend>
            <label class="pay-option">
              <input type="radio" name="payment_method" value="upi" checked />
              <span class="pay-option-body">
                <span class="pay-option-title">UPI</span>
                <span class="pay-option-desc">Pay with any UPI app (demo)</span>
              </span>
            </label>
            <label class="pay-option">
              <input type="radio" name="payment_method" value="card" />
              <span class="pay-option-body">
                <span class="pay-option-title">Card</span>
                <span class="pay-option-desc">Visa, Mastercard, RuPay (demo)</span>
              </span>
            </label>
            <label class="pay-option">
              <input type="radio" name="payment_method" value="cod" />
              <span class="pay-option-body">
                <span class="pay-option-title">Cash on delivery</span>
                <span class="pay-option-desc">Pay when your order arrives</span>
              </span>
            </label>
          </fieldset>

          <div class="pay-fields" data-panel="upi">
            <label class="flow-label" for="upi_id">UPI ID</label>
            <input class="flow-input" id="upi_id" name="upi_id" type="text" inputmode="email" placeholder="name@bank" autocomplete="off" />
          </div>

          <div class="pay-fields pay-fields--hidden" data-panel="card">
            <label class="flow-label" for="card_number">Card number</label>
            <input class="flow-input" id="card_number" name="card_number" type="text" inputmode="numeric" placeholder="4111 1111 1111 1111" autocomplete="off" />
            <label class="flow-label" for="card_name">Name on card</label>
            <input class="flow-input" id="card_name" name="card_name" type="text" placeholder="A. Sharma" autocomplete="cc-name" />
          </div>

          <div class="pay-fields pay-fields--hidden" data-panel="cod">
            <p class="flow-muted">No extra fields. You will pay the courier in cash.</p>
          </div>

          <button type="submit" class="primary-btn flow-submit">Pay <?= buynest_h(buynest_format_money($totals['subtotal'])) ?></button>
        </form>
      </section>
    </div>
  </main>

  <script>
    (function () {
      var form = document.getElementById("payForm");
      if (!form) return;
      var radios = form.querySelectorAll('input[name="payment_method"]');
      var panels = form.querySelectorAll("[data-panel]");
      function sync() {
        var m = form.querySelector('input[name="payment_method"]:checked');
        var v = m ? m.value : "upi";
        panels.forEach(function (p) {
          p.classList.toggle("pay-fields--hidden", p.getAttribute("data-panel") !== v);
        });
      }
      radios.forEach(function (r) {
        r.addEventListener("change", sync);
      });
      sync();
    })();
  </script>
</body>
</html>
