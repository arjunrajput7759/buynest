<?php

declare(strict_types=1);

require __DIR__ . '/_guard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!buynest_store_verify_csrf($_POST['csrf'] ?? null)) {
        $_SESSION['buynest_account_flash'] = 'Security check failed. Try again.';
    } else {
        $name = trim((string) ($_POST['display_name'] ?? ''));
        if (strlen($name) > 80) {
            $_SESSION['buynest_account_flash'] = 'Display name is too long (80 characters max).';
        } else {
            $_SESSION['buynest_display_name'] = $name;
            $_SESSION['buynest_account_flash'] = 'Profile updated.';
        }
    }
    header('Location: profile.php');
    exit;
}

$accountNav = 'profile';
$pageTitle = 'Profile';
$memberSince = buynest_orders_first_at_for_customer((string) buynest_customer_email());
$rawDisplayName = '';
if (isset($_SESSION['buynest_display_name']) && is_string($_SESSION['buynest_display_name'])) {
    $rawDisplayName = $_SESSION['buynest_display_name'];
}

require __DIR__ . '/layout_top.php';
?>
        <header class="account-page-head">
          <h1 class="account-page-title">Profile</h1>
          <p class="account-page-desc">How you appear in emails and receipts (demo — stored in your session).</p>
        </header>

        <section class="flow-card account-card">
          <dl class="account-dl">
            <div>
              <dt>Email</dt>
              <dd><?= buynest_h((string) buynest_customer_email()) ?></dd>
            </div>
            <div>
              <dt>Sign-in</dt>
              <dd>OTP verification (no password on file)</dd>
            </div>
            <?php if ($memberSince !== null) : ?>
              <div>
                <dt>Customer since</dt>
                <dd><?= buynest_h(date('j M Y', $memberSince)) ?></dd>
              </div>
            <?php endif; ?>
          </dl>

          <form method="post" action="profile.php" class="account-form">
            <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />
            <label class="flow-label" for="display_name">Display name</label>
            <input class="flow-input" id="display_name" name="display_name" type="text" maxlength="80" placeholder="How we greet you" value="<?= buynest_h($rawDisplayName) ?>" />
            <button type="submit" class="primary-btn account-save">Save</button>
          </form>
        </section>
<?php
require __DIR__ . '/layout_bottom.php';
