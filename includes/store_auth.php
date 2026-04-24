<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function buynest_store_csrf_token(): string
{
    if (empty($_SESSION['buynest_store_csrf']) || !is_string($_SESSION['buynest_store_csrf'])) {
        $_SESSION['buynest_store_csrf'] = bin2hex(random_bytes(16));
    }

    return (string) $_SESSION['buynest_store_csrf'];
}

function buynest_store_verify_csrf(?string $token): bool
{
    $expected = $_SESSION['buynest_store_csrf'] ?? '';

    return is_string($expected) && $expected !== '' && is_string($token) && hash_equals($expected, $token);
}

function buynest_store_normalize_email(string $email): string
{
    return strtolower(trim($email));
}

function buynest_store_sanitize_next(?string $next): string
{
    $next = trim((string) $next);
    if ($next === '' || str_contains($next, '..') || str_contains($next, "\n") || str_contains($next, "\r")) {
        return 'index.php';
    }
    if (!preg_match('#^[a-z][a-z0-9_.?=&/-]*$#i', $next)) {
        return 'index.php';
    }

    return $next;
}

function buynest_customer_logged_in(): bool
{
    return !empty($_SESSION['buynest_customer_email']) && is_string($_SESSION['buynest_customer_email']);
}

function buynest_customer_email(): ?string
{
    if (!buynest_customer_logged_in()) {
        return null;
    }

    return (string) $_SESSION['buynest_customer_email'];
}

function buynest_customer_display_name(): string
{
    $n = $_SESSION['buynest_display_name'] ?? '';
    if (is_string($n)) {
        $n = trim($n);
        if ($n !== '') {
            return $n;
        }
    }
    $e = buynest_customer_email();
    if ($e === null) {
        return 'Guest';
    }
    $parts = explode('@', $e, 2);

    return $parts[0] !== '' ? $parts[0] : $e;
}

function buynest_customer_login(string $email): void
{
    $_SESSION['buynest_customer_email'] = buynest_store_normalize_email($email);
    unset($_SESSION['buynest_otp_pending_email']);
}

function buynest_customer_logout(): void
{
    unset(
        $_SESSION['buynest_customer_email'],
        $_SESSION['buynest_otp_pending_email'],
        $_SESSION['buynest_after_login'],
        $_SESSION['buynest_account_prefs'],
        $_SESSION['buynest_display_name'],
        $_SESSION['buynest_addresses']
    );
}

function buynest_otp_pending_email(): ?string
{
    $e = $_SESSION['buynest_otp_pending_email'] ?? null;

    return is_string($e) && $e !== '' ? $e : null;
}

/**
 * @return array{ok:bool,error?:string,demo_otp?:string}
 */
function buynest_otp_request(string $email): array
{
    $email = buynest_store_normalize_email($email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Enter a valid email address.'];
    }
    $otp = (string) random_int(100000, 999999);
    $hash = password_hash($otp, PASSWORD_DEFAULT);
    $cfg = buynest_config();
    $ttl = max(60, (int) ($cfg['otp_ttl_seconds'] ?? 600));
    $expires = time() + $ttl;
    $pdo = buynest_pdo();
    $pdo->exec('DELETE FROM otp_challenges WHERE expires_at < ' . (int) time());
    $pdo->prepare('DELETE FROM otp_challenges WHERE email = ?')->execute([$email]);
    $stmt = $pdo->prepare(
        'INSERT INTO otp_challenges (email, otp_hash, expires_at, attempts, created_at) VALUES (?,?,?,?,?)'
    );
    $stmt->execute([$email, $hash, $expires, 0, time()]);
    $_SESSION['buynest_otp_pending_email'] = $email;

    $sent = buynest_mail_otp($email, $otp);
    $demo = !empty($cfg['demo_show_otp']);
    $out = ['ok' => true];
    if ($demo || !$sent) {
        $out['demo_otp'] = $otp;
    }

    return $out;
}

function buynest_mail_otp(string $to, string $otp): bool
{
    $cfg = buynest_config();
    $from = (string) ($cfg['mail_from'] ?? 'BuyNest <noreply@localhost>');
    $subject = 'Your BuyNest verification code';
    $body = "Your one-time code is: {$otp}\r\n\r\nIt expires in a few minutes. If you did not request this, ignore this message.";
    $headers = 'MIME-Version: 1.0' . "\r\n"
        . 'Content-Type: text/plain; charset=UTF-8' . "\r\n"
        . 'From: ' . $from;

    return @mail($to, $subject, $body, $headers);
}

/**
 * @return array{ok:bool,error?:string}
 */
function buynest_otp_verify(string $email, string $otp): array
{
    $email = buynest_store_normalize_email($email);
    $otp = preg_replace('/\D/', '', $otp) ?? '';
    if (strlen($otp) !== 6) {
        return ['ok' => false, 'error' => 'Enter the 6-digit code.'];
    }
    $pdo = buynest_pdo();
    $stmt = $pdo->prepare(
        'SELECT id, otp_hash, expires_at, attempts FROM otp_challenges WHERE email = ? ORDER BY id DESC LIMIT 1'
    );
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
        return ['ok' => false, 'error' => 'No active code for this email. Request a new one.'];
    }
    if ((int) $row['attempts'] >= 5) {
        $pdo->prepare('DELETE FROM otp_challenges WHERE id = ?')->execute([(int) $row['id']]);

        return ['ok' => false, 'error' => 'Too many attempts. Request a new code.'];
    }
    if ((int) $row['expires_at'] < time()) {
        $pdo->prepare('DELETE FROM otp_challenges WHERE id = ?')->execute([(int) $row['id']]);

        return ['ok' => false, 'error' => 'Code expired. Request a new one.'];
    }
    if (!password_verify($otp, (string) $row['otp_hash'])) {
        $pdo->prepare('UPDATE otp_challenges SET attempts = attempts + 1 WHERE id = ?')->execute([(int) $row['id']]);

        return ['ok' => false, 'error' => 'Incorrect code. Try again.'];
    }
    $pdo->prepare('DELETE FROM otp_challenges WHERE id = ?')->execute([(int) $row['id']]);

    return ['ok' => true];
}
