<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/includes/store_auth.php';

buynest_customer_logout();
$_SESSION['buynest_flash'] = 'You are signed out.';
header('Location: index.php');
exit;
