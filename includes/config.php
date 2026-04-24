<?php

declare(strict_types=1);

/**
 * @return array{
 *   db_path:string,
 *   admin_username:string,
 *   admin_password_hash:string,
 *   otp_ttl_seconds:int,
 *   demo_show_otp:bool,
 *   mail_from:string
 * }
 */
function buynest_config(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $base = dirname(__DIR__);
    $cached = [
        'db_path' => $base . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'buynest.db',
        'admin_username' => 'admin',
        // Default password: admin — change via config.local.php (admin_password_hash) after first login
        'admin_password_hash' => '$2y$10$kdbkxkgVRQSpobTI9D1Y6eZ9fXV.YMMuCX7G4fYnhzGLXes2AJVeK',
        'otp_ttl_seconds' => 600,
        // When true, OTP is shown on-screen after request (for local/demo without working mail)
        'demo_show_otp' => true,
        'mail_from' => 'BuyNest <noreply@buynest.local>',
    ];
    $local = $base . DIRECTORY_SEPARATOR . 'config.local.php';
    if (is_file($local)) {
        $extra = require $local;
        if (is_array($extra)) {
            $cached = array_merge($cached, $extra);
        }
    }

    return $cached;
}
