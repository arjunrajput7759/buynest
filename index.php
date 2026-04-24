<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/includes/products.php';
require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/cart.php';
require __DIR__ . '/includes/store_auth.php';

$allProducts = buynest_all_products();
$customerEmail = buynest_customer_email();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $cat = (string) ($_POST['cat'] ?? 'all');
    $sort = (string) ($_POST['sort'] ?? 'featured');
    $allowedCat = ['all', 'tops', 'bottoms', 'outerwear', 'dresses', 'activewear', 'accessories'];
    if (!in_array($cat, $allowedCat, true)) {
        $cat = 'all';
    }
    $allowedSort = ['featured', 'low', 'high'];
    if (!in_array($sort, $allowedSort, true)) {
        $sort = 'featured';
    }

    if ($action === 'add') {
        $id = (string) ($_POST['product_id'] ?? '');
        buynest_cart_add(buynest_find_product($allProducts, $id));
        header('Location: ' . buynest_build_url(array_filter(['cat' => $cat !== 'all' ? $cat : null, 'sort' => $sort !== 'featured' ? $sort : null, 'open_cart' => '1'])));
        exit;
    }
    if ($action === 'remove') {
        $id = (string) ($_POST['product_id'] ?? '');
        buynest_cart_remove_line($id);
        header('Location: ' . buynest_build_url(array_filter(['cat' => $cat !== 'all' ? $cat : null, 'sort' => $sort !== 'featured' ? $sort : null, 'open_cart' => '1'])));
        exit;
    }
    if ($action === 'decrement') {
        $id = (string) ($_POST['product_id'] ?? '');
        buynest_cart_decrement($id);
        header('Location: ' . buynest_build_url(array_filter(['cat' => $cat !== 'all' ? $cat : null, 'sort' => $sort !== 'featured' ? $sort : null, 'open_cart' => '1'])));
        exit;
    }
    if ($action === 'newsletter') {
        $_SESSION['buynest_flash'] = 'You are on the list (demo).';
        header('Location: ' . buynest_build_url(array_filter(['cat' => $cat !== 'all' ? $cat : null, 'sort' => $sort !== 'featured' ? $sort : null])));
        exit;
    }
}

$flash = isset($_SESSION['buynest_flash']) ? (string) $_SESSION['buynest_flash'] : '';
unset($_SESSION['buynest_flash']);

$currentCat = (string) ($_GET['cat'] ?? 'all');
$currentSort = (string) ($_GET['sort'] ?? 'featured');
$allowedCat = ['all', 'tops', 'bottoms', 'outerwear', 'dresses', 'activewear', 'accessories'];
if (!in_array($currentCat, $allowedCat, true)) {
    $currentCat = 'all';
}
$allowedSort = ['featured', 'low', 'high'];
if (!in_array($currentSort, $allowedSort, true)) {
    $currentSort = 'featured';
}

$visible = buynest_sort_products(buynest_filter_products($allProducts, $currentCat), $currentSort);
$featured = array_slice($allProducts, 0, 6);
$totals = buynest_cart_totals();
$cartOpen = isset($_GET['open_cart']) && $_GET['open_cart'] === '1';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BuyNest — 3D Fashion Lab (PHP)</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <?php if ($flash !== '') : ?>
    <div class="site-flash" role="status"><?= buynest_h($flash) ?></div>
  <?php endif; ?>

  <div class="scene-root" aria-hidden="true">
    <div class="orb orb-a"></div>
    <div class="orb orb-b"></div>
    <div class="grid-floor"></div>
  </div>

  <header class="site-header">
    <a class="logo" href="<?= buynest_h(buynest_build_url()) ?>">
      <span class="logo-cube" aria-hidden="true"></span>
      BuyNest
    </a>
    <nav class="nav" aria-label="Primary">
      <a href="#collection">Collection</a>
      <a href="#lookbook">Lookbook</a>
      <a href="#footer">Contact</a>
    </nav>
    <div class="header-actions">
      <div class="header-auth">
        <?php if ($customerEmail !== null) : ?>
          <a class="header-auth-link" href="account/profile.php">Account</a>
          <span class="header-email" title="<?= buynest_h($customerEmail) ?>"><?= buynest_h($customerEmail) ?></span>
          <a class="header-auth-link" href="logout.php">Sign out</a>
        <?php else : ?>
          <a class="header-auth-link" href="login.php">Sign in</a>
        <?php endif; ?>
      </div>
      <button type="button" class="ghost-btn" id="cartToggle" aria-expanded="<?= $cartOpen ? 'true' : 'false' ?>" aria-controls="cartPanel">
        Cart <span class="badge" id="cartCount"><?= (int) $totals['count'] ?></span>
      </button>
    </div>
  </header>

  <aside class="cart-panel<?= $cartOpen ? ' is-open' : '' ?>" id="cartPanel"<?= $cartOpen ? '' : ' hidden' ?>>
    <div class="cart-panel-inner">
      <h2>Your rack</h2>
      <ul id="cartList" class="cart-list">
        <?php buynest_cart_init(); ?>
        <?php foreach ($_SESSION['buynest_cart'] as $pid => $line) : ?>
          <?php
          $qty = (int) ($line['qty'] ?? 0);
          $name = (string) ($line['name'] ?? '');
          $price = (float) ($line['price'] ?? 0);
          if ($qty < 1) {
              continue;
          }
          ?>
          <li class="cart-line">
            <div class="cart-line-main">
              <span><?= buynest_h($name) ?> × <?= $qty ?></span>
              <span><?= buynest_h(buynest_format_money($qty * $price)) ?></span>
            </div>
            <div class="cart-line-actions">
              <form method="post" action="<?= buynest_h(buynest_build_url()) ?>" class="cart-action-form">
                <input type="hidden" name="action" value="decrement" />
                <input type="hidden" name="product_id" value="<?= buynest_h((string) $pid) ?>" />
                <input type="hidden" name="cat" value="<?= buynest_h($currentCat) ?>" />
                <input type="hidden" name="sort" value="<?= buynest_h($currentSort) ?>" />
                <button type="submit" class="linkish">−1</button>
              </form>
              <form method="post" action="<?= buynest_h(buynest_build_url()) ?>" class="cart-action-form">
                <input type="hidden" name="action" value="remove" />
                <input type="hidden" name="product_id" value="<?= buynest_h((string) $pid) ?>" />
                <input type="hidden" name="cat" value="<?= buynest_h($currentCat) ?>" />
                <input type="hidden" name="sort" value="<?= buynest_h($currentSort) ?>" />
                <button type="submit" class="linkish">Remove</button>
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php $emptyCart = $totals['count'] === 0; ?>
      <p class="cart-empty" id="cartEmpty"<?= $emptyCart ? '' : ' hidden' ?>>Nothing here yet — add a piece from the grid.</p>
      <div class="cart-total" id="cartTotalRow"<?= $emptyCart ? ' hidden' : '' ?>>
        <span>Subtotal</span>
        <strong id="cartSubtotal"><?= buynest_h(buynest_format_money($totals['subtotal'])) ?></strong>
      </div>
      <?php if ($emptyCart) : ?>
        <button type="button" class="primary-btn" id="checkoutBtn" disabled>Checkout</button>
      <?php else : ?>
        <a class="primary-btn" id="checkoutBtn" href="checkout.php">Checkout</a>
      <?php endif; ?>
    </div>
  </aside>
  <div class="cart-backdrop" id="cartBackdrop"<?= $cartOpen ? '' : ' hidden' ?>></div>

  <main>
    <section class="hero" id="lookbook" aria-label="Featured looks">
      <div class="hero-copy">
        <p class="eyebrow">Depth-first fashion</p>
        <h1>Wear the <span class="tilt-text">dimension</span></h1>
        <p class="lede">Every garment lives in a 3D stage — tilt, orbit, and shop without leaving the scene.</p>
        <a class="primary-btn" href="#collection">Browse 50+ drops</a>
      </div>

      <div class="slider-3d" data-slider>
        <button type="button" class="slider-nav prev" data-slider-prev aria-label="Previous slide"></button>
        <div class="slider-stage" data-slider-stage>
          <div class="slider-track" data-slider-track>
            <?php foreach ($featured as $i => $p) : ?>
              <div
                class="slide-card"
                role="group"
                aria-roledescription="slide"
                aria-label="<?= buynest_h((string) ($i + 1)) ?> of <?= count($featured) ?>"
                data-slide-index="<?= (int) $i ?>"
              >
                <img src="<?= buynest_h($p['image']) ?>" alt="" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" width="700" height="900" />
                <div class="slide-meta">
                  <h3><?= buynest_h($p['name']) ?></h3>
                  <p><?= buynest_h($p['category']) ?> · studio lighting</p>
                  <div class="slide-price"><?= buynest_h(buynest_format_money($p['price'])) ?></div>
                  <form method="post" action="<?= buynest_h(buynest_build_url()) ?>" class="slide-add-form">
                    <input type="hidden" name="action" value="add" />
                    <input type="hidden" name="product_id" value="<?= buynest_h($p['id']) ?>" />
                    <input type="hidden" name="cat" value="<?= buynest_h($currentCat) ?>" />
                    <input type="hidden" name="sort" value="<?= buynest_h($currentSort) ?>" />
                    <button type="submit" class="add-btn slide-add-btn">Add to cart</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <button type="button" class="slider-nav next" data-slider-next aria-label="Next slide"></button>
        <div class="slider-dots" data-slider-dots></div>
      </div>
    </section>

    <section class="collection" id="collection" aria-labelledby="collectionTitle">
      <div class="section-head">
        <h2 id="collectionTitle">The collection</h2>
        <form class="filters" method="get" action="<?= buynest_h(buynest_build_url()) ?>">
          <label class="sr-only" for="filterCat">Category</label>
          <select id="filterCat" class="filter-select" name="cat">
            <?php
            $opts = [
                'all' => 'All categories',
                'tops' => 'Tops',
                'bottoms' => 'Bottoms',
                'outerwear' => 'Outerwear',
                'dresses' => 'Dresses',
                'activewear' => 'Activewear',
                'accessories' => 'Accessories',
            ];
            foreach ($opts as $val => $label) :
                ?>
              <option value="<?= buynest_h($val) ?>"<?= $currentCat === $val ? ' selected' : '' ?>><?= buynest_h($label) ?></option>
            <?php endforeach; ?>
          </select>
          <label class="sr-only" for="sortPrice">Sort</label>
          <select id="sortPrice" class="filter-select" name="sort">
            <?php
            $sorts = ['featured' => 'Featured', 'low' => 'Price: low to high', 'high' => 'Price: high to low'];
            foreach ($sorts as $val => $label) :
                ?>
              <option value="<?= buynest_h($val) ?>"<?= $currentSort === $val ? ' selected' : '' ?>><?= buynest_h($label) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="ghost-btn filter-apply">Apply</button>
        </form>
      </div>
      <div class="product-grid" id="productGrid">
        <?php foreach ($visible as $p) : ?>
          <article class="product-card">
            <div class="product-card-inner">
              <div class="product-media">
                <span class="product-tag"><?= buynest_h($p['tag']) ?></span>
                <img src="<?= buynest_h($p['image']) ?>" alt="<?= buynest_h($p['name']) ?>" loading="lazy" width="600" height="800" />
              </div>
              <div class="product-body">
                <h3><?= buynest_h($p['name']) ?></h3>
                <p><?= buynest_h($p['category']) ?></p>
                <div class="product-row">
                  <span class="product-price"><?= buynest_h(buynest_format_money($p['price'])) ?></span>
                  <form method="post" action="<?= buynest_h(buynest_build_url()) ?>" class="inline-add-form">
                    <input type="hidden" name="action" value="add" />
                    <input type="hidden" name="product_id" value="<?= buynest_h($p['id']) ?>" />
                    <input type="hidden" name="cat" value="<?= buynest_h($currentCat) ?>" />
                    <input type="hidden" name="sort" value="<?= buynest_h($currentSort) ?>" />
                    <button type="submit" class="add-btn">Add</button>
                  </form>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer class="site-footer" id="footer">
    <div class="footer-3d">
      <div class="footer-panel">
        <h3>BuyNest</h3>
        <p>Experimental cloth physics, real shipping. Storefront demo in PHP with session cart.</p>
      </div>
      <div class="footer-panel">
        <h4>Shop</h4>
        <ul>
          <li><a href="#collection">New arrivals</a></li>
          <li><a href="#lookbook">Lookbook</a></li>
          <li><a href="<?= buynest_h(buynest_build_url()) ?>">Home</a></li>
          <li><a href="admin/products.php">Admin</a></li>
        </ul>
      </div>
      <div class="footer-panel">
        <h4>Support</h4>
        <ul>
          <li><a href="mailto:hello@buynest.style">hello@buynest.style</a></li>
          <li><a href="#">Returns</a></li>
          <li><a href="#">Care</a></li>
        </ul>
      </div>
      <div class="footer-panel">
        <h4>Stay angled</h4>
        <form class="newsletter" method="post" action="<?= buynest_h(buynest_build_url()) ?>">
          <input type="hidden" name="action" value="newsletter" />
          <input type="hidden" name="cat" value="<?= buynest_h($currentCat) ?>" />
          <input type="hidden" name="sort" value="<?= buynest_h($currentSort) ?>" />
          <input type="email" name="email" placeholder="Email" aria-label="Email for newsletter" />
          <button type="submit" class="primary-btn">Join</button>
        </form>
      </div>
    </div>
    <div class="footer-bar">
      <span>© 2026 BuyNest</span>
      <span class="footer-meta">PHP · Session cart · CSS 3D</span>
    </div>
  </footer>

  <script src="js/slider.js"></script>
  <script src="js/cart-drawer.js"></script>
</body>
</html>
