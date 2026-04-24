<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require dirname(__DIR__) . '/includes/store_auth.php';
require dirname(__DIR__) . '/includes/orders.php';

if (!buynest_customer_logged_in()) {
    header('Location: ../login.php?next=' . rawurlencode('account/profile.php'));
    exit;
}
