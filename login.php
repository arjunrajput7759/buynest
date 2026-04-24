<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/includes/store_auth.php';

if (isset($_GET['restart'])) {
    unset($_SESSION['buynest_otp_pending_email']);
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['restart'])) {
    if (isset($_GET['next'])) {
        $_SESSION['buynest_after_login'] = buynest_store_sanitize_next((string) $_GET['next']);
    } elseif (buynest_otp_pending_email() === null) {
        $_SESSION['buynest_after_login'] = 'index.php';
    }
}

$afterLogin = buynest_store_sanitize_next($_SESSION['buynest_after_login'] ?? 'index.php');

if (buynest_customer_logged_in()) {
    header('Location: ' . $afterLogin);
    exit;
}

$flash = isset($_SESSION['buynest_login_flash']) ? (string) $_SESSION['buynest_login_flash'] : '';
$error = isset($_SESSION['buynest_login_error']) ? (string) $_SESSION['buynest_login_error'] : '';
unset($_SESSION['buynest_login_flash'], $_SESSION['buynest_login_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!buynest_store_verify_csrf($_POST['csrf'] ?? null)) {
        $_SESSION['buynest_login_error'] = 'Security check failed. Refresh the page.';
        header('Location: login.php');
        exit;
    }
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'request_otp' || $action === 'resend') {
        $email = buynest_store_normalize_email((string) ($_POST['email'] ?? ''));
        if ($action === 'resend') {
            $email = buynest_otp_pending_email() ?? '';
        }
        $r = buynest_otp_request($email);
        if (!$r['ok']) {
            $_SESSION['buynest_login_error'] = $r['error'] ?? 'Could not send code.';
        } else {
            $msg = 'We sent a 6-digit code to your email.';
            if (!empty($r['demo_otp'])) {
                $msg .= ' Demo / offline: your code is ' . $r['demo_otp'] . '.';
            }
            $_SESSION['buynest_login_flash'] = $msg;
        }
        header('Location: login.php');
        exit;
    }
    if ($action === 'verify_otp') {
        $email = buynest_store_normalize_email((string) ($_POST['email'] ?? ''));
        $pending = buynest_otp_pending_email();
        if ($pending === null || $email !== $pending) {
            $_SESSION['buynest_login_error'] = 'Session expired. Request a new code.';
            unset($_SESSION['buynest_otp_pending_email']);
            header('Location: login.php');
            exit;
        }
        $otp = (string) ($_POST['otp'] ?? '');
        $v = buynest_otp_verify($email, $otp);
        if (!$v['ok']) {
            $_SESSION['buynest_login_error'] = $v['error'] ?? 'Verification failed.';
            header('Location: login.php');
            exit;
        }
        buynest_customer_login($email);
        unset($_SESSION['buynest_after_login']);
        header('Location: ' . $afterLogin);
        exit;
    }
    header('Location: login.php');
    exit;
}

$pending = buynest_otp_pending_email();
$stepVerify = $pending !== null;

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign in — BuyNest</title>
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
    <nav class="nav" aria-label="Account">
      <a href="index.php">Store</a>
      <a href="checkout.php">Checkout</a>
    </nav>
  </header>

  <main class="flow-main">
    <div class="flow-card">
      <p class="flow-eyebrow">Account</p>
      <h1 class="flow-title"><?= $stepVerify ? 'Enter code' : 'Sign in with email' ?></h1>
      <p class="flow-lede">
        <?= $stepVerify
            ? 'We emailed a one-time code to ' . buynest_h($pending) . '.'
            : 'We will email you a 6-digit code — no password to remember.' ?>
      </p>

      <?php if ($flash !== '') : ?>
        <div class="flow-flash flow-flash--ok" role="status"><?= buynest_h($flash) ?></div>
      <?php endif; ?>
      <?php if ($error !== '') : ?>
        <div class="flow-flash flow-flash--err" role="alert"><?= buynest_h($error) ?></div>
      <?php endif; ?>

      <?php if (!$stepVerify) : ?>
        <form method="post" action="login.php" class="flow-form">
          <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />
          <input type="hidden" name="action" value="request_otp" />
          <label class="flow-label" for="email">Email</label>
          <input class="flow-input" id="email" name="email" type="email" autocomplete="email" required placeholder="you@example.com" />
          <button type="submit" class="primary-btn flow-submit">Send code</button>
        </form>
      <?php else : ?>
        <form method="post" action="login.php" class="flow-form">
          <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />
          <input type="hidden" name="action" value="verify_otp" />
          <input type="hidden" name="email" value="<?= buynest_h($pending) ?>" />
          <label class="flow-label" for="otp">6-digit code</label>
          <input class="flow-input flow-input--otp" id="otp" name="otp" inputmode="numeric" pattern="[0-9]*" maxlength="6" autocomplete="one-time-code" required placeholder="••••••" />
          <button type="submit" class="primary-btn flow-submit">Verify &amp; continue</button>
        </form>
        <div class="flow-row">
          <form method="post" action="login.php" class="flow-inline">
            <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />
            <input type="hidden" name="action" value="resend" />
            <button type="submit" class="ghost-btn flow-ghost">Resend code</button>
          </form>
          <a class="flow-link" href="login.php?restart=1">Use different email</a>
        </div>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
