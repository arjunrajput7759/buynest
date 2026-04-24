<?php

declare(strict_types=1);

require __DIR__ . '/_guard.php';
require dirname(__DIR__) . '/includes/account_prefs.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!buynest_store_verify_csrf($_POST['csrf'] ?? null)) {
        $_SESSION['buynest_account_flash'] = 'Security check failed. Try again.';
    } else {
        buynest_account_prefs_save([
            'notify_orders' => isset($_POST['notify_orders']),
            'notify_promos' => isset($_POST['notify_promos']),
        ]);
        $_SESSION['buynest_account_flash'] = 'Settings saved (session demo).';
    }
    header('Location: settings.php');
    exit;
}

$prefs = buynest_account_prefs();
$accountNav = 'settings';
$pageTitle = 'Settings';

require __DIR__ . '/layout_top.php';
?>
        <header class="account-page-head">
          <h1 class="account-page-title">Settings</h1>
          <p class="account-page-desc">Notification preferences are stored in your browser session for this demo.</p>
        </header>

        <section class="flow-card account-card">
          <form method="post" action="settings.php" class="account-settings-form">
            <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />

            <label class="account-check">
              <input type="checkbox" name="notify_orders" value="1"<?= $prefs['notify_orders'] ? ' checked' : '' ?> />
              <span>Email me order updates and receipts (demo)</span>
            </label>

            <label class="account-check">
              <input type="checkbox" name="notify_promos" value="1"<?= $prefs['notify_promos'] ? ' checked' : '' ?> />
              <span>Tell me about new drops and offers (demo)</span>
            </label>

            <button type="submit" class="primary-btn account-save">Save settings</button>
          </form>
        </section>
<?php
require __DIR__ . '/layout_bottom.php';
