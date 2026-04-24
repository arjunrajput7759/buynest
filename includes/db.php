<?php

declare(strict_types=1);

function buynest_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $path = buynest_config()['db_path'];
    $dir = dirname($path);
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Cannot create database directory: ' . $dir);
    }
    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    buynest_db_migrate($pdo);

    return $pdo;
}

function buynest_db_migrate(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id TEXT PRIMARY KEY,
            name TEXT NOT NULL,
            category TEXT NOT NULL,
            price INTEGER NOT NULL,
            image TEXT NOT NULL,
            tag TEXT NOT NULL,
            sort_order INTEGER NOT NULL DEFAULT 0
        )'
    );
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_products_category ON products(category)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_products_sort ON products(sort_order, id)');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS otp_challenges (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL,
            otp_hash TEXT NOT NULL,
            expires_at INTEGER NOT NULL,
            attempts INTEGER NOT NULL DEFAULT 0,
            created_at INTEGER NOT NULL
        )'
    );
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_otp_email ON otp_challenges(email)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_otp_expires ON otp_challenges(expires_at)');

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS orders (
            id TEXT PRIMARY KEY,
            customer_email TEXT NOT NULL,
            subtotal INTEGER NOT NULL,
            items_json TEXT NOT NULL,
            payment_method TEXT NOT NULL,
            payment_note TEXT,
            status TEXT NOT NULL DEFAULT 'paid',
            tracking_number TEXT,
            courier TEXT,
            created_at INTEGER NOT NULL
        )"
    );
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_orders_email ON orders(customer_email)');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_orders_created ON orders(created_at)');

    // Migrate: add tracking columns if they don't exist (SQLite doesn't support ALTER ADD COLUMN easily)
    try {
        $pdo->exec('ALTER TABLE orders ADD COLUMN tracking_number TEXT');
    } catch (PDOException $e) {
        // Column likely exists
    }
    try {
        $pdo->exec('ALTER TABLE orders ADD COLUMN courier TEXT');
    } catch (PDOException $e) {
        // Column likely exists
    }
}
