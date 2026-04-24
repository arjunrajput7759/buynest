<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/store_auth.php';

/**
 * @param list<array{product_id:string,name:string,qty:int,unit_price:float,line_total:float}> $lines
 */
function buynest_order_create(
    string $customerEmail,
    string $paymentMethod,
    ?string $paymentNote,
    int $subtotalRupees,
    array $lines
): string {
    $id = 'ord-' . bin2hex(random_bytes(8));
    $stmt = buynest_pdo()->prepare(
        'INSERT INTO orders (id, customer_email, subtotal, items_json, payment_method, payment_note, status, created_at)
         VALUES (?,?,?,?,?,?,?,?)'
    );
    $stmt->execute([
        $id,
        $customerEmail,
        $subtotalRupees,
        json_encode($lines, JSON_THROW_ON_ERROR),
        $paymentMethod,
        $paymentNote,
        'paid',
        time(),
    ]);

    return $id;
}

/**
 * @return list<array{
 *   id:string,
 *   subtotal:int,
 *   payment_method:string,
 *   payment_note:?string,
 *   status:string,
 *   created_at:int,
 *   items:list<array<string,mixed>>
 * }>
 */
function buynest_orders_list_for_customer(string $email): array
{
    $email = buynest_store_normalize_email($email);
    $stmt = buynest_pdo()->prepare(
        'SELECT id, subtotal, items_json, payment_method, payment_note, status, created_at
         FROM orders WHERE customer_email = ? ORDER BY created_at DESC'
    );
    $stmt->execute([$email]);
    $out = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($row === false) {
            break;
        }
        $items = json_decode((string) $row['items_json'], true);
        if (!is_array($items)) {
            $items = [];
        }
        $out[] = [
            'id' => (string) $row['id'],
            'subtotal' => (int) $row['subtotal'],
            'payment_method' => (string) $row['payment_method'],
            'payment_note' => $row['payment_note'] !== null && $row['payment_note'] !== '' ? (string) $row['payment_note'] : null,
            'status' => (string) $row['status'],
            'created_at' => (int) $row['created_at'],
            'items' => $items,
        ];
    }

    return $out;
}

/**
 * @return array{
 *   id:string,
 *   subtotal:int,
 *   payment_method:string,
 *   payment_note:?string,
 *   status:string,
 *   tracking_number:?string,
 *   courier:?string,
 *   created_at:int,
 *   items:list<array<string,mixed>>
 * }|null
 */
function buynest_order_for_customer(string $orderId, string $email): ?array
{
    $email = buynest_store_normalize_email($email);
    $stmt = buynest_pdo()->prepare(
        'SELECT id, subtotal, items_json, payment_method, payment_note, status, tracking_number, courier, created_at
         FROM orders WHERE id = ? AND customer_email = ? LIMIT 1'
    );
    $stmt->execute([$orderId, $email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
        return null;
    }
    $items = json_decode((string) $row['items_json'], true);

    return [
        'id' => (string) $row['id'],
        'subtotal' => (int) $row['subtotal'],
        'payment_method' => (string) $row['payment_method'],
        'payment_note' => $row['payment_note'] !== null && $row['payment_note'] !== '' ? (string) $row['payment_note'] : null,
        'status' => (string) $row['status'],
        'tracking_number' => $row['tracking_number'] !== null ? (string) $row['tracking_number'] : null,
        'courier' => $row['courier'] !== null ? (string) $row['courier'] : null,
        'created_at' => (int) $row['created_at'],
        'items' => is_array($items) ? $items : [],
    ];
}

/**
 * @return int|null Unix timestamp of first order, or null if none
 */
function buynest_orders_first_at_for_customer(string $email): ?int
{
    $email = buynest_store_normalize_email($email);
    $stmt = buynest_pdo()->prepare(
        'SELECT MIN(created_at) AS t FROM orders WHERE customer_email = ?'
    );
    $stmt->execute([$email]);
    $v = $stmt->fetchColumn();
    if ($v === false || $v === null) {
        return null;
    }
    $t = (int) $v;

    return $t > 0 ? $t : null;
}

/* Admin order functions */

/**
 * @return list<array{
 *   id:string,
 *   customer_email:string,
 *   subtotal:int,
 *   payment_method:string,
 *   payment_note:?string,
 *   status:string,
 *   tracking_number:?string,
 *   courier:?string,
 *   created_at:int
 * }>
 */
function buynest_admin_orders_list(string $search = '', int $limit = 50, int $offset = 0): array
{
    $pdo = buynest_pdo();
    $sql = 'SELECT id, customer_email, subtotal, payment_method, payment_note, status, tracking_number, courier, created_at FROM orders';
    $params = [];

    if ($search !== '') {
        $sql .= ' WHERE id LIKE ? OR customer_email LIKE ?';
        $like = '%' . $search . '%';
        $params[] = $like;
        $params[] = $like;
    }

    $sql .= ' ORDER BY created_at DESC LIMIT ? OFFSET ?';
    $params[] = $limit;
    $params[] = $offset;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $out = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($row === false) {
            break;
        }
        $out[] = [
            'id' => (string) $row['id'],
            'customer_email' => (string) $row['customer_email'],
            'subtotal' => (int) $row['subtotal'],
            'payment_method' => (string) $row['payment_method'],
            'payment_note' => $row['payment_note'] !== null && $row['payment_note'] !== '' ? (string) $row['payment_note'] : null,
            'status' => (string) $row['status'],
            'tracking_number' => $row['tracking_number'] !== null ? (string) $row['tracking_number'] : null,
            'courier' => $row['courier'] !== null ? (string) $row['courier'] : null,
            'created_at' => (int) $row['created_at'],
        ];
    }

    return $out;
}

function buynest_admin_orders_count(string $search = ''): int
{
    $pdo = buynest_pdo();
    $sql = 'SELECT COUNT(*) FROM orders';
    $params = [];

    if ($search !== '') {
        $sql .= ' WHERE id LIKE ? OR customer_email LIKE ?';
        $like = '%' . $search . '%';
        $params[] = $like;
        $params[] = $like;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $v = $stmt->fetchColumn();

    return $v === false ? 0 : (int) $v;
}

/**
 * @return array{
 *   id:string,
 *   customer_email:string,
 *   subtotal:int,
 *   payment_method:string,
 *   payment_note:?string,
 *   status:string,
 *   tracking_number:?string,
 *   courier:?string,
 *   created_at:int,
 *   items:list<array<string,mixed>>
 * }|null
 */
function buynest_admin_order_get(string $orderId): ?array
{
    $pdo = buynest_pdo();
    $stmt = $pdo->prepare(
        'SELECT id, customer_email, subtotal, items_json, payment_method, payment_note, status, tracking_number, courier, created_at
         FROM orders WHERE id = ? LIMIT 1'
    );
    $stmt->execute([$orderId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row === false) {
        return null;
    }
    $items = json_decode((string) $row['items_json'], true);

    return [
        'id' => (string) $row['id'],
        'customer_email' => (string) $row['customer_email'],
        'subtotal' => (int) $row['subtotal'],
        'payment_method' => (string) $row['payment_method'],
        'payment_note' => $row['payment_note'] !== null && $row['payment_note'] !== '' ? (string) $row['payment_note'] : null,
        'status' => (string) $row['status'],
        'tracking_number' => $row['tracking_number'] !== null ? (string) $row['tracking_number'] : null,
        'courier' => $row['courier'] !== null ? (string) $row['courier'] : null,
        'created_at' => (int) $row['created_at'],
        'items' => is_array($items) ? $items : [],
    ];
}

function buynest_admin_order_update(
    string $orderId,
    string $status,
    ?string $trackingNumber,
    ?string $courier
): bool {
    $pdo = buynest_pdo();
    $stmt = $pdo->prepare(
        'UPDATE orders SET status = ?, tracking_number = ?, courier = ? WHERE id = ?'
    );
    $stmt->execute([
        $status,
        $trackingNumber,
        $courier,
        $orderId,
    ]);

    return $stmt->rowCount() > 0;
}
