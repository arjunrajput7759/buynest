<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

buynest_admin_require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim((string) ($_POST['id'] ?? ''));
} else {
    $id = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
}
$isNew = $id === '';
$product = $isNew ? null : buynest_product_get($id);
if (!$isNew && $product === null) {
    $_SESSION['buynest_admin_flash'] = 'Product not found.';
    header('Location: products.php');
    exit;
}

$errors = [];
$form = [
    'name' => $product['name'] ?? '',
    'category' => $product['category'] ?? 'tops',
    'price' => isset($product['price']) ? (string) $product['price'] : '',
    'image' => $product['image'] ?? '',
    'tag' => $product['tag'] ?? 'studio',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!buynest_admin_verify_csrf($_POST['csrf'] ?? null)) {
        $errors[] = 'Security check failed. Try again.';
    } else {
        $form = [
            'name' => (string) ($_POST['name'] ?? ''),
            'category' => (string) ($_POST['category'] ?? ''),
            'price' => (string) ($_POST['price'] ?? ''),
            'image' => (string) ($_POST['image'] ?? ''),
            'tag' => (string) ($_POST['tag'] ?? ''),
        ];
        $v = buynest_product_validate($form);
        if (!$v['ok']) {
            $errors = $v['errors'];
        } else {
            /** @var array{name:string,category:string,price:int,image:string,tag:string} $data */
            $data = $v['data'];
            try {
                if ($isNew) {
                    $newId = buynest_new_product_id();
                    buynest_product_insert($newId, $data);
                    $_SESSION['buynest_admin_flash'] = 'Product created.';
                    header('Location: product.php?id=' . rawurlencode($newId));
                    exit;
                }
                buynest_product_update($id, $data);
                $_SESSION['buynest_admin_flash'] = 'Product saved.';
                header('Location: product.php?id=' . rawurlencode($id));
                exit;
            } catch (Throwable $e) {
                $errors[] = 'Could not save (duplicate ID or database error).';
            }
        }
    }
}

$adminFlash = isset($_SESSION['buynest_admin_flash']) ? (string) $_SESSION['buynest_admin_flash'] : '';
unset($_SESSION['buynest_admin_flash']);

$catOpts = [
    'tops' => 'Tops',
    'bottoms' => 'Bottoms',
    'outerwear' => 'Outerwear',
    'dresses' => 'Dresses',
    'activewear' => 'Activewear',
    'accessories' => 'Accessories',
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $isNew ? 'Add' : 'Edit' ?> product — BuyNest Admin</title>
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
    <?php if ($adminFlash !== '') : ?>
      <div class="admin-alert admin-alert--ok" role="status"><?= buynest_h($adminFlash) ?></div>
    <?php endif; ?>
    <?php if ($errors !== []) : ?>
      <div class="admin-alert admin-alert--error" role="alert">
        <?php foreach ($errors as $err) : ?>
          <div><?= buynest_h($err) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <h1 class="admin-page-title"><?= $isNew ? 'Add product' : 'Edit product' ?></h1>
    <?php if (!$isNew) : ?>
      <p class="admin-muted">ID: <code><?= buynest_h($id) ?></code></p>
    <?php endif; ?>

    <form method="post" action="product.php" class="admin-form admin-form--grid">
      <input type="hidden" name="csrf" value="<?= buynest_h(buynest_admin_csrf_token()) ?>" />
      <?php if (!$isNew) : ?>
        <input type="hidden" name="id" value="<?= buynest_h($id) ?>" />
      <?php endif; ?>

      <div class="admin-field">
        <label class="admin-label" for="name">Name</label>
        <input class="admin-input" id="name" name="name" type="text" required maxlength="200" value="<?= buynest_h($form['name']) ?>" />
      </div>

      <div class="admin-field">
        <label class="admin-label" for="category">Category</label>
        <select class="admin-input" id="category" name="category">
          <?php foreach ($catOpts as $val => $label) : ?>
            <option value="<?= buynest_h($val) ?>"<?= $form['category'] === $val ? ' selected' : '' ?>><?= buynest_h($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="admin-field">
        <label class="admin-label" for="price">Price (₹)</label>
        <input class="admin-input" id="price" name="price" type="number" min="0" step="1" required value="<?= buynest_h($form['price']) ?>" />
      </div>

      <div class="admin-field admin-field--full">
        <label class="admin-label" for="image">Image URL</label>
        <input class="admin-input" id="image" name="image" type="text" required maxlength="2000" placeholder="https://… or /uploads/photo.jpg" value="<?= buynest_h($form['image']) ?>" />
      </div>

      <div class="admin-field">
        <label class="admin-label" for="tag">Tag</label>
        <input class="admin-input" id="tag" name="tag" type="text" required maxlength="64" placeholder="new, limited, studio…" value="<?= buynest_h($form['tag']) ?>" />
      </div>

      <div class="admin-field admin-field--full admin-actions">
        <button type="submit" class="admin-btn admin-btn--primary"><?= $isNew ? 'Create' : 'Save changes' ?></button>
        <a class="admin-btn admin-btn--ghost" href="products.php">Cancel</a>
      </div>
    </form>

    <?php if (!$isNew && $product !== null) : ?>
      <div class="admin-preview">
        <h2>Preview</h2>
        <div class="admin-preview-card">
          <img src="<?= buynest_h($form['image']) ?>" alt="" width="200" height="260" loading="lazy" onerror="this.style.display='none'" />
          <div>
            <strong><?= buynest_h($form['name']) ?></strong>
            <p class="admin-muted"><?= buynest_h($form['category']) ?> · <?= buynest_h($form['tag']) ?></p>
            <p><?= buynest_h(buynest_format_money((float) ($form['price'] === '' ? '0' : $form['price']))) ?></p>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
