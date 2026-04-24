<?php

declare(strict_types=1);

function buynest_admin_logged_in(): bool
{
    return !empty($_SESSION['buynest_admin']);
}

function buynest_admin_require_login(): void
{
    if (!buynest_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function buynest_admin_login(string $username, string $password): bool
{
    $cfg = buynest_config();
    if ($cfg['admin_username'] !== $username) {
        return false;
    }
    if (!password_verify($password, $cfg['admin_password_hash'])) {
        return false;
    }
    $_SESSION['buynest_admin'] = true;
    buynest_admin_regenerate_csrf();

    return true;
}

function buynest_admin_logout(): void
{
    unset($_SESSION['buynest_admin'], $_SESSION['buynest_csrf']);
}

function buynest_admin_regenerate_csrf(): void
{
    $_SESSION['buynest_csrf'] = bin2hex(random_bytes(32));
}

function buynest_admin_csrf_token(): string
{
    if (empty($_SESSION['buynest_csrf']) || !is_string($_SESSION['buynest_csrf'])) {
        buynest_admin_regenerate_csrf();
    }

    return (string) $_SESSION['buynest_csrf'];
}

function buynest_admin_verify_csrf(?string $token): bool
{
    if ($token === null || $token === '') {
        return false;
    }
    $expected = $_SESSION['buynest_csrf'] ?? '';

    return is_string($expected) && $expected !== '' && hash_equals($expected, $token);
}
