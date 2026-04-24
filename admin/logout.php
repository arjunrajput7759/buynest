<?php

declare(strict_types=1);

session_start();

require dirname(__DIR__) . '/includes/config.php';
require dirname(__DIR__) . '/includes/admin_auth.php';

buynest_admin_logout();
header('Location: login.php');
exit;
