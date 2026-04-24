<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

buynest_admin_require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if (!buynest_admin_verify_csrf($_POST['csrf'] ?? null)) {
        $_SESSION['buynest_admin_flash'] = 'Security check failed. Try again.';
        $_SESSION['buynest_admin_flash_type'] = 'error';
    } elseif ($action === 'delete') {
        $id = trim((string) ($_POST['id'] ?? ''));
        if ($id !== '' && buynest_product_get($id) !== null) {
            buynest_product_delete($id);
            $_SESSION['buynest_admin_flash'] = 'Product removed.';
            $_SESSION['buynest_admin_flash_type'] = 'ok';
        } else {
            $_SESSION['buynest_admin_flash'] = 'Product not found.';
            $_SESSION['buynest_admin_flash_type'] = 'error';
        }
    }
    header('Location: products.php');
    exit;
}

$flash = isset($_SESSION['buynest_admin_flash']) ? (string) $_SESSION['buynest_admin_flash'] : '';
$flashType = isset($_SESSION['buynest_admin_flash_type']) ? (string) $_SESSION['buynest_admin_flash_type'] : 'ok';
unset($_SESSION['buynest_admin_flash'], $_SESSION['buynest_admin_flash_type']);

$products = buynest_all_products();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Products — BuyNest Admin</title>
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
        <a href="products.php" aria-current="page">Products</a>
        <a href="orders.php">Orders</a>
        <a href="../index.php" target="_blank" rel="noopener">View store</a>
        <a href="logout.php">Sign out</a>
      </nav>
    </div>
  </header>

  <main class="admin-main">
    <?php if ($flash !== '') : ?>
      <div class="admin-alert<?= $flashType === 'error' ? ' admin-alert--error' : ' admin-alert--ok' ?>" role="status"><?= buynest_h($flash) ?></div>
    <?php endif; ?>

    <div class="admin-toolbar">
      <h1 class="admin-page-title">Products</h1>
      <a class="admin-btn admin-btn--primary" href="product.php">Add product</a>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Tag</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if ($products === []) : ?>
            <tr>
              <td colspan="6" class="admin-muted">No products yet.</td>
            </tr>
          <?php else : ?>
            <?php foreach ($products as $p) : ?>
              <tr>
                <td><code><?= buynest_h($p['id']) ?></code></td>
                <td><?= buynest_h($p['name']) ?></td>
                <td><?= buynest_h($p['category']) ?></td>
                <td><?= buynest_h(buynest_format_money($p['price'])) ?></td>
                <td><?= buynest_h($p['tag']) ?></td>
                <td class="admin-table-actions">
                  <a class="admin-link" href="product.php?id=<?= buynest_h(rawurlencode($p['id'])) ?>">Edit</a>
                  <form method="post" action="products.php" class="admin-inline-form" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="csrf" value="<?= buynest_h(buynest_admin_csrf_token()) ?>" />
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?= buynest_h($p['id']) ?>" />
                    <button type="submit" class="admin-link admin-link--danger">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
