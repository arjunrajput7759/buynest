<?php

declare(strict_types=1);

function buynest_cart_init(): void
{
    if (!isset($_SESSION['buynest_cart']) || !is_array($_SESSION['buynest_cart'])) {
        $_SESSION['buynest_cart'] = [];
    }
}

/**
 * @param array{id:string,name:string,category:string,price:int,image:string,tag:string}|null $product
 */
function buynest_cart_add(?array $product): void
{
    if ($product === null) {
        return;
    }
    buynest_cart_init();
    $id = $product['id'];
    if (!isset($_SESSION['buynest_cart'][$id])) {
        $_SESSION['buynest_cart'][$id] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'qty' => 0,
        ];
    }
    $_SESSION['buynest_cart'][$id]['qty']++;
}

function buynest_cart_remove_line(string $productId): void
{
    buynest_cart_init();
    unset($_SESSION['buynest_cart'][$productId]);
}

function buynest_cart_decrement(string $productId): void
{
    buynest_cart_init();
    if (!isset($_SESSION['buynest_cart'][$productId])) {
        return;
    }
    $_SESSION['buynest_cart'][$productId]['qty']--;
    if ($_SESSION['buynest_cart'][$productId]['qty'] < 1) {
        unset($_SESSION['buynest_cart'][$productId]);
    }
}

function buynest_cart_clear(): void
{
    $_SESSION['buynest_cart'] = [];
}

/**
 * @return array{count:int,subtotal:float}
 */
function buynest_cart_totals(): array
{
    buynest_cart_init();
    $count = 0;
    $subtotal = 0.0;
    foreach ($_SESSION['buynest_cart'] as $line) {
        $qty = (int) ($line['qty'] ?? 0);
        $price = (float) ($line['price'] ?? 0);
        $count += $qty;
        $subtotal += $qty * $price;
    }
    return ['count' => $count, 'subtotal' => $subtotal];
}
