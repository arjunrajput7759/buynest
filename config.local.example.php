<?php

/**
 * Copy to config.local.php (same folder as index.php) to override defaults.
 *
 * Generate a new password hash:
 *   php -r "echo password_hash('your_password', PASSWORD_DEFAULT), PHP_EOL;"
 */

return [
    // 'admin_username' => 'admin',
    // 'admin_password_hash' => '…paste hash…',
    // 'db_path' => __DIR__ . '/data/buynest.db',
    // 'demo_show_otp' => false,
    // 'otp_ttl_seconds' => 600,
    // 'mail_from' => 'BuyNest <shop@yourdomain.com>',
];
