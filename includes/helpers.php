<?php

declare(strict_types=1);

function buynest_h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function buynest_format_money(int|float $n): string
{
    return '₹' . number_format((float) $n, 0, '.', ',');
}

/**
 * @param list<array{id:string,name:string,category:string,price:int,image:string,tag:string}> $products
 * @return list<array{id:string,name:string,category:string,price:int,image:string,tag:string}>
 */
function buynest_filter_products(array $products, string $cat): array
{
    if ($cat === '' || $cat === 'all') {
        return $products;
    }
    return array_values(array_filter($products, static fn ($p) => $p['category'] === $cat));
}

/**
 * @param list<array{id:string,name:string,category:string,price:int,image:string,tag:string}> $products
 * @return list<array{id:string,name:string,category:string,price:int,image:string,tag:string}>
 */
function buynest_sort_products(array $products, string $sort): array
{
    if ($sort === 'low') {
        usort($products, static fn ($a, $b) => $a['price'] <=> $b['price']);
    } elseif ($sort === 'high') {
        usort($products, static fn ($a, $b) => $b['price'] <=> $a['price']);
    }
    return $products;
}

/**
 * @param list<array{id:string,name:string,category:string,price:int,image:string,tag:string}> $products
 * @return array{id:string,name:string,category:string,price:int,image:string,tag:string}|null
 */
function buynest_find_product(array $products, string $id): ?array
{
    foreach ($products as $p) {
        if ($p['id'] === $id) {
            return $p;
        }
    }
    return null;
}

/**
 * @param array<string, string> $query
 */
function buynest_build_url(array $query = []): string
{
    $base = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $q = http_build_query($query);
    return $q === '' ? $base : $base . '?' . $q;
}
