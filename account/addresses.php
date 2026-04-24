<?php

declare(strict_types=1);

require __DIR__ . '/_guard.php';
require dirname(__DIR__) . '/includes/account_prefs.php';

$email = (string) buynest_customer_email();
$addresses = buynest_account_addresses();
$flash = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!buynest_store_verify_csrf($_POST['csrf'] ?? null)) {
        $error = 'Security check failed. Try again.';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'add') {
            $label = trim((string) ($_POST['label'] ?? ''));
            $line1 = trim((string) ($_POST['line1'] ?? ''));
            $line2 = trim((string) ($_POST['line2'] ?? ''));
            $city = trim((string) ($_POST['city'] ?? ''));
            $state = trim((string) ($_POST['state'] ?? ''));
            $pincode = trim((string) ($_POST['pincode'] ?? ''));
            $phone = trim((string) ($_POST['phone'] ?? ''));
            $isDefault = isset($_POST['is_default']);
            
            if ($label === '' || $line1 === '' || $city === '' || $state === '' || $pincode === '') {
                $error = 'Please fill in all required fields (Label, Address Line 1, City, State, Pincode).';
            } else {
                buynest_account_address_add([
                    'label' => $label,
                    'line1' => $line1,
                    'line2' => $line2,
                    'city' => $city,
                    'state' => $state,
                    'pincode' => $pincode,
                    'phone' => $phone,
                    'is_default' => $isDefault,
                ]);
                $flash = 'Address added successfully.';
            }
        } elseif ($action === 'delete') {
            $id = (string) ($_POST['address_id'] ?? '');
            if ($id !== '') {
                buynest_account_address_delete($id);
                $flash = 'Address removed.';
            }
        } elseif ($action === 'default') {
            $id = (string) ($_POST['address_id'] ?? '');
            if ($id !== '') {
                buynest_account_address_set_default($id);
                $flash = 'Default address updated.';
            }
        }
    }
    
    if ($error !== '') {
        $_SESSION['buynest_account_flash'] = $error;
    } else {
        $_SESSION['buynest_account_flash'] = $flash;
    }
    header('Location: addresses.php');
    exit;
}

$accountNav = 'addresses';
$pageTitle = 'Addresses';

require __DIR__ . '/layout_top.php';
?>
        <header class="account-page-head">
          <h1 class="account-page-title">Addresses</h1>
          <p class="account-page-desc">Manage your delivery addresses for faster checkout.</p>
        </header>

        <section class="flow-card account-card">
          <h2 class="account-section-title">Add New Address</h2>
          <form method="post" action="addresses.php" class="account-form address-form">
            <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />
            <input type="hidden" name="action" value="add" />
            
            <div class="form-row">
              <div class="form-group">
                <label class="flow-label" for="label">Label *</label>
                <input class="flow-input" id="label" name="label" type="text" placeholder="Home, Office, etc." required maxlength="30" />
              </div>
              <div class="form-group">
                <label class="flow-label" for="phone">Phone</label>
                <input class="flow-input" id="phone" name="phone" type="tel" placeholder="+91 98765 43210" maxlength="20" />
              </div>
            </div>
            
            <div class="form-group">
              <label class="flow-label" for="line1">Address Line 1 *</label>
              <input class="flow-input" id="line1" name="line1" type="text" placeholder="Street address, building name" required maxlength="100" />
            </div>
            
            <div class="form-group">
              <label class="flow-label" for="line2">Address Line 2</label>
              <input class="flow-input" id="line2" name="line2" type="text" placeholder="Apartment, floor, landmark (optional)" maxlength="100" />
            </div>
            
            <div class="form-row three-col">
              <div class="form-group">
                <label class="flow-label" for="city">City *</label>
                <input class="flow-input" id="city" name="city" type="text" placeholder="City" required maxlength="50" />
              </div>
              <div class="form-group">
                <label class="flow-label" for="state">State *</label>
                <input class="flow-input" id="state" name="state" type="text" placeholder="State" required maxlength="50" />
              </div>
              <div class="form-group">
                <label class="flow-label" for="pincode">Pincode *</label>
                <input class="flow-input" id="pincode" name="pincode" type="text" placeholder="560001" required maxlength="10" />
              </div>
            </div>
            
            <label class="account-check">
              <input type="checkbox" name="is_default" value="1" />
              <span>Set as default address</span>
            </label>
            
            <button type="submit" class="primary-btn account-save">Add Address</button>
          </form>
        </section>

        <?php if (empty($addresses)) : ?>
          <section class="flow-card account-card account-empty">
            <p>No saved addresses yet. Add your first address above.</p>
          </section>
        <?php else : ?>
          <section class="flow-card account-card">
            <h2 class="account-section-title">Saved Addresses</h2>
            <ul class="address-list">
              <?php foreach ($addresses as $addr) : ?>
                <li class="address-item<?= !empty($addr['is_default']) ? ' is-default' : '' ?>">
                  <div class="address-content">
                    <div class="address-header">
                      <span class="address-label"><?= buynest_h($addr['label']) ?></span>
                      <?php if (!empty($addr['is_default'])) : ?>
                        <span class="address-badge">Default</span>
                      <?php endif; ?>
                    </div>
                    <address class="address-text">
                      <?= buynest_h($addr['line1']) ?><br />
                      <?php if ($addr['line2'] !== '') : ?>
                        <?= buynest_h($addr['line2']) ?><br />
                      <?php endif; ?>
                      <?= buynest_h($addr['city']) ?>, <?= buynest_h($addr['state']) ?> - <?= buynest_h($addr['pincode']) ?>
                    </address>
                    <?php if ($addr['phone'] !== '') : ?>
                      <p class="address-phone"><?= buynest_h($addr['phone']) ?></p>
                    <?php endif; ?>
                  </div>
                  <div class="address-actions">
                    <?php if (empty($addr['is_default'])) : ?>
                      <form method="post" action="addresses.php" class="address-action-form">
                        <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />
                        <input type="hidden" name="action" value="default" />
                        <input type="hidden" name="address_id" value="<?= buynest_h($addr['id']) ?>" />
                        <button type="submit" class="text-btn">Set as default</button>
                      </form>
                    <?php endif; ?>
                    <form method="post" action="addresses.php" class="address-action-form" onsubmit="return confirm('Delete this address?');">
                      <input type="hidden" name="csrf" value="<?= buynest_h(buynest_store_csrf_token()) ?>" />
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="address_id" value="<?= buynest_h($addr['id']) ?>" />
                      <button type="submit" class="text-btn text-btn--danger">Delete</button>
                    </form>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endif; ?>
<?php
require __DIR__ . '/layout_bottom.php';
